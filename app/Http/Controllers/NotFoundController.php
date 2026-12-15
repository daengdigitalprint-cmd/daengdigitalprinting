<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class NotFoundController extends Controller
{
    /**
     * Halaman 404 dengan status HTTP 404 sungguhan (bukan "soft 404" 200),
     * agar mesin pencari tidak mengindeks URL yang tidak ada.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('404')
            ->withViewData([
                'meta' => [
                    'title' => 'Halaman Tidak Ditemukan - ' . config('app.name'),
                    'description' => 'Halaman yang Anda cari tidak ditemukan. Kembali ke beranda ' . config('app.name') . '.',
                    'url' => url()->current(),
                    'robots' => 'noindex, follow',
                ],
            ])
            ->toResponse($request)
            ->setStatusCode(404);
    }
}
