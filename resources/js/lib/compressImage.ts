/**
 * Perkecil foto sebelum diunggah, supaya foto kamera HP (biasanya 2–8 MB)
 * tidak ditolak server. Foto diperkecil ke sisi terpanjang `maxSide` px dan
 * disimpan sebagai JPEG. GIF dan file yang sudah kecil dikirim apa adanya.
 */
export const MAX_UPLOAD_BYTES = 8 * 1024 * 1024;

const ACCEPTED = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

export interface PreparedImage {
    file: File;
    error?: string;
}

const loadImage = (file: File): Promise<HTMLImageElement> =>
    new Promise((resolve, reject) => {
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(url);
            resolve(img);
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            reject(new Error('unreadable'));
        };
        img.src = url;
    });

export async function prepareImage(file: File, maxSide = 1600, quality = 0.85): Promise<PreparedImage> {
    // HEIC dari iPhone biasanya sudah diubah ke JPEG oleh browser; selain itu ditolak dengan jelas
    if (!ACCEPTED.includes(file.type)) {
        return { file, error: `${file.name}: format tidak didukung. Gunakan JPG, PNG, GIF, atau WebP.` };
    }

    const small = file.size <= 1.5 * 1024 * 1024;
    if (file.type === 'image/gif' || small) {
        return file.size > MAX_UPLOAD_BYTES
            ? { file, error: `${file.name}: ukuran lebih dari 8 MB.` }
            : { file };
    }

    try {
        const img = await loadImage(file);
        const scale = Math.min(1, maxSide / Math.max(img.naturalWidth, img.naturalHeight));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(img.naturalWidth * scale);
        canvas.height = Math.round(img.naturalHeight * scale);
        const ctx = canvas.getContext('2d');
        if (!ctx) return { file };
        // Latar putih untuk PNG/WebP transparan (JPEG tidak punya transparansi)
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

        const blob: Blob | null = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality));
        if (!blob || blob.size >= file.size) {
            return file.size > MAX_UPLOAD_BYTES ? { file, error: `${file.name}: ukuran lebih dari 8 MB.` } : { file };
        }
        const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
        return { file: new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }) };
    } catch {
        return file.size > MAX_UPLOAD_BYTES
            ? { file, error: `${file.name}: gambar tidak bisa dibaca.` }
            : { file };
    }
}
