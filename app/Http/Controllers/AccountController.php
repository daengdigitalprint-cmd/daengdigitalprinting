<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        // Get authenticated user
        $user = $request->user();
        
        // Mock user data for demo
        $userData = [
            'id' => $user ? $user->id : 1,
            'name' => $user ? $user->name : 'haerul hadi',
            'email' => $user ? $user->email : 'haerul@example.com',
            'phone' => $user ? $user->phone : null,
            'avatar' => $user && $user->avatar ? asset('storage/' . $user->avatar) : null,
            'balance' => 82246,
            'gopayBalance' => 0
        ];

        // Mock reviews data
        $reviews = [
            [
                'id' => 1,
                'productName' => 'Kamera Belakang Mundur',
                'productImage' => 'https://via.placeholder.com/60x60',
                'rating' => 5,
                'comment' => 'Produk bagus, pengiriman cepat'
            ]
        ];

        // Get user addresses
        $addresses = $user ? $user->addresses()->orderBy('is_primary', 'desc')->orderBy('created_at', 'desc')->get() : [];

        // Get order status counts for the user
        $orderStatusCounts = [];
        if ($user) {
            $orderStatusCounts = [
                'pending' => $user->orders()->where('status', 'pending')->count(),
                'processing' => $user->orders()->where('status', 'processing')->count(),
                'shipped' => $user->orders()->where('status', 'shipped')->count(),
                'completed' => $user->orders()->where('status', 'completed')->count(),
            ];
        } else {
            // Mock data for demo
            $orderStatusCounts = [
                'pending' => 2,
                'processing' => 1,
                'shipped' => 1,
                'completed' => 3,
            ];
        }

        return Inertia::render('Account/Index', [
            'user' => $userData,
            'reviews' => $reviews,
            'addresses' => $addresses,
            'orderStatusCounts' => $orderStatusCounts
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
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);
        
        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
} 