<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PromoController extends Controller
{
    public function index(): Response
    {
        $promos = Promo::latest()
            ->get()
            ->map(function ($promo) {
                return [
                    'id' => $promo->id,
                    'code' => $promo->code,
                    'name' => $promo->name,
                    'description' => $promo->description,
                    'type' => $promo->type,
                    'value' => $promo->value,
                    'min_purchase' => $promo->min_purchase,
                    'max_discount' => $promo->max_discount,
                    'usage_limit' => $promo->usage_limit,
                    'used_count' => $promo->used_count,
                    'status' => $promo->status,
                    'start_date' => $promo->start_date->format('Y-m-d'),
                    'end_date' => $promo->end_date->format('Y-m-d'),
                    'created_at' => $promo->created_at->toISOString(),
                ];
            });

        return Inertia::render('Admin/Promos/Index', [
            'promos' => $promos,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Promos/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:promos,code',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:percentage,fixed,shipping',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        Promo::create($validated);

        return redirect()->route('admin.promos.index')
            ->with('success', 'Kode promo berhasil ditambahkan');
    }

    public function edit(int $id): Response
    {
        $promo = Promo::findOrFail($id);

        return Inertia::render('Admin/Promos/Edit', [
            'promo' => $promo,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $promo = Promo::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:promos,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:percentage,fixed,shipping',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $promo->update($validated);

        return redirect()->route('admin.promos.index')
            ->with('success', 'Kode promo berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->route('admin.promos.index')
            ->with('success', 'Kode promo berhasil dihapus');
    }
} 