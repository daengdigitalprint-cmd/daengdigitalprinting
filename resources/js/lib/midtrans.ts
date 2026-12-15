/**
 * Helper pembayaran Midtrans Snap.
 *
 * Di layar kecil (HP/tablet) popup maupun embed Snap bisa tampil terpotong
 * di sebagian browser (iframe mengecil, muncul scroll horizontal). Karena itu
 * di layar < 1024px pembeli diarahkan ke halaman pembayaran Midtrans sendiri
 * (redirect), yang selalu responsif. Setelah bayar, Midtrans mengembalikan
 * pembeli ke URL finish/unfinish/error toko (lihat MidtransController).
 */

/** true bila pembayaran sebaiknya lewat redirect (layar < 1024px). */
export const shouldRedirectToSnap = (): boolean =>
    typeof window !== 'undefined' && !window.matchMedia('(min-width: 1024px)').matches;

/**
 * URL halaman pembayaran Snap untuk sebuah token, dibentuk dari alamat
 * snap.js (sandbox atau production) yang dikirim server.
 */
export const snapRedirectUrl = (snapJsUrl: string | undefined, token: string): string | null => {
    if (!snapJsUrl || !token) return null;
    try {
        return `${new URL(snapJsUrl).origin}/snap/v4/redirection/${encodeURIComponent(token)}`;
    } catch {
        return null;
    }
};
