<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user = $request->user();
        
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                $oldAvatarPath = storage_path('app/public/' . $user->avatar);
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
            
            // Store new avatar
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            
            // Update user avatar
            $user->update([
                'avatar' => $avatarPath
            ]);
            
            return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
        }
        
        return redirect()->back()->with('error', 'Gagal mengupload foto profil.');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user = $request->user();

        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        // Email berubah: status verifikasi lama tidak berlaku lagi
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        
        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
} 