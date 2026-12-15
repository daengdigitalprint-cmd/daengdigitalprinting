<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
        ];

        $addresses = $user->addresses()
            ->orderBy('is_primary', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $statusCounts = $user->orders()
            ->selectRaw("status, COUNT(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status');

        // "Selesai" mencakup delivered (pembeli menekan Pesanan Diterima)
        // dan completed; total menghitung semua pesanan termasuk yang batal.
        $orderStatusCounts = [
            'pending' => (int) ($statusCounts['pending'] ?? 0),
            'processing' => (int) ($statusCounts['processing'] ?? 0),
            'shipped' => (int) ($statusCounts['shipped'] ?? 0),
            'completed' => (int) (($statusCounts['delivered'] ?? 0) + ($statusCounts['completed'] ?? 0)),
            'cancelled' => (int) ($statusCounts['cancelled'] ?? 0),
        ];

        return Inertia::render('Account/Index', [
            'user' => $userData,
            'addresses' => $addresses,
            'orderStatusCounts' => $orderStatusCounts,
            'totalOrders' => (int) $statusCounts->sum(),
        ])->withViewData([
            'meta' => [
                'title' => 'Akun Saya - ' . config('app.name'),
                'description' => 'Kelola akun, alamat, dan pesanan Anda di ' . config('app.name') . '.',
                'url' => route('account.index'),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ], [
            'avatar.required' => 'Pilih foto terlebih dahulu.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus JPG, PNG, WebP, atau GIF.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
            'avatar.uploaded' => 'Foto gagal diunggah. Coba foto lain.',
        ]);

        $user = $request->user();
        $oldAvatar = $user->avatar;

        $path = $request->file('avatar')->store('avatars', 'public');
        if (! $path) {
            return redirect()->back()->with('error', 'Foto profil gagal disimpan. Coba lagi.');
        }

        $user->update(['avatar' => $path]);

        // Hapus foto lama setelah foto baru tersimpan
        if ($oldAvatar && $oldAvatar !== $path) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        // Rapikan masukan sebelum divalidasi: spasi dan tanda hubung di nomor telepon
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => ($phone = preg_replace('/[\s\-().]/', '', (string) $request->input('phone'))) !== '' ? $phone : null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 huruf.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
        ]);

        $user->fill($validated);

        // Email berubah: status verifikasi lama tidak berlaku lagi
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if (! $user->isDirty()) {
            return redirect()->back()->with('success', 'Tidak ada perubahan.');
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
