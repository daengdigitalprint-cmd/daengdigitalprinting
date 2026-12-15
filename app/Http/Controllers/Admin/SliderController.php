<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $sliders = Slider::ordered()->get()->map(function ($slider) {
            return [
                'id' => $slider->id,
                'title' => $slider->title,
                'image' => $slider->image ? asset('storage/' . $slider->image) : null,
                'order' => $slider->order,
                'is_active' => $slider->is_active,
            ];
        });

        return Inertia::render('Admin/Sliders/Index', [
            'sliders' => $sliders,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Sliders/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'required|integer|min:0',
            'is_active' => 'required|in:0,1',
        ]);

        // Convert is_active to boolean
        $validated['is_active'] = (bool) $validated['is_active'];

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            // Ensure image is null if not provided
            $validated['image'] = null;
        }

        // Add defaults for required DB fields
        $validated['description'] = $request->input('description', '');
        $validated['button_text'] = $request->input('button_text', '');
        $validated['button_url'] = $request->input('button_url', '');

        Slider::create($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider): Response
    {
        $sliderData = [
            'id' => $slider->id,
            'title' => $slider->title,
            'image' => $slider->image ? asset('storage/' . $slider->image) : null,
            'order' => $slider->order,
            'is_active' => $slider->is_active,
        ];

        return Inertia::render('Admin/Sliders/Edit', [
            'slider' => $sliderData,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'required|integer|min:0',
            'is_active' => 'required|in:0,1',
        ]);

        // Convert is_active to boolean
        $validated['is_active'] = (bool) $validated['is_active'];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            $validated['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            // Don't overwrite existing image if no new file is uploaded
            unset($validated['image']);
        }

        // Add defaults for required DB fields
        if (!isset($validated['description'])) {
            $validated['description'] = $request->input('description', $slider->description ?? '');
        }
        if (!isset($validated['button_text'])) {
            $validated['button_text'] = $request->input('button_text', $slider->button_text ?? '');
        }

        $slider->update($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        // Delete image if exists
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil dihapus');
    }
}
