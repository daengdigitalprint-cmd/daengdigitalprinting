<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::ordered()->get();
        
        return Inertia::render('Admin/Banners/Index', [
            'banners' => $banners
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Banners/Create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'type' => 'nullable|in:main,small',
                'position' => 'nullable|in:left,right',
                'button_text' => 'nullable|string|max:255',
                'button_url' => 'nullable|string|max:255',
                'badge_text' => 'nullable|string|max:255',
                'badge_position' => 'nullable|in:top-right,top-left',
                'is_active' => 'nullable|in:0,1,true,false',
                'sort_order' => 'nullable|integer',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        }

        // Get all data including image
        $data = $request->only([
            'title', 'description', 'type', 'position', 'button_text', 
            'button_url', 'badge_text', 'badge_position', 'is_active', 'sort_order'
        ]);
        
        // Convert string values to proper types
        $data['is_active'] = isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN) : false;
        $data['sort_order'] = isset($data['sort_order']) ? (int) $data['sort_order'] : 0;
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('banners', 'public');
            $data['image'] = $imagePath;
        } else {
            $data['image'] = null;
        }

        Banner::create($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil dibuat!');
    }

    public function show(Banner $banner)
    {
        return Inertia::render('Admin/Banners/Show', [
            'banner' => $banner
        ]);
    }

    public function edit(Banner $banner)
    {
        return Inertia::render('Admin/Banners/Edit', [
            'banner' => $banner
        ]);
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'type' => 'nullable|in:main,small',
            'position' => 'nullable|in:left,right',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'badge_position' => 'nullable|in:top-right,top-left',
            'is_active' => 'nullable|in:0,1,true,false',
            'sort_order' => 'nullable|integer',
            'remove_image' => 'nullable|boolean',
        ]);

        // Get all data including image
        $data = $request->only([
            'title', 'description', 'type', 'position', 'button_text', 
            'button_url', 'badge_text', 'badge_position', 'is_active', 'sort_order'
        ]);
        
        // Convert string values to proper types
        $data['is_active'] = isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN) : false;
        $data['sort_order'] = isset($data['sort_order']) ? (int) $data['sort_order'] : 0;
        
        // Handle image upload and removal
        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            
            $imagePath = $request->file('image')->store('banners', 'public');
            $data['image'] = $imagePath;
        } elseif ($request->input('remove_image')) {
            // Remove existing image if remove_image flag is set
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = null;
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil diperbarui!');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }
        
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner berhasil dihapus!');
    }
}
