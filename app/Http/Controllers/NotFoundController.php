<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class NotFoundController extends Controller
{
    public function index()
    {
        return Inertia::render('404')->withViewData([
            'meta' => [
                'title' => 'Halaman Tidak Ditemukan - ' . config('app.name'),
                'description' => 'Halaman yang Anda cari tidak ditemukan. Kembali ke beranda ' . config('app.name') . '.',
                'url' => url()->current(),
            ]
        ]);
    }
}
