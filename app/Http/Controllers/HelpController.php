<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FormatsOrderDetails;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

/**
 * Pusat bantuan untuk semua pembeli (termasuk tamu). Setiap topik membuka
 * halaman yang sudah ada (href) atau berisi jawaban singkat (answer).
 */
class HelpController extends Controller
{
    use FormatsOrderDetails;

    public function index()
    {
        $transferHours = (int) config('store.unpaid_order_hours.bank_transfer', 24);
        $midtransHours = (int) config('store.unpaid_order_hours.midtrans', 48);
        $isLoggedIn = Auth::check();

        $helpCategories = [
            [
                'id' => 'shopping',
                'title' => 'Cara Berbelanja',
                'icon' => 'shopping-bag',
                'items' => [
                    [
                        'id' => 'how-to-order',
                        'title' => 'Cara Memesan Produk',
                        'description' => 'Langkah memesan dari memilih produk sampai membayar.',
                        'href' => route('how-to-order'),
                    ],
                    [
                        'id' => 'payment-methods',
                        'title' => 'Metode Pembayaran',
                        'description' => 'Transfer bank atau pembayaran otomatis.',
                        'answer' => "Ada dua cara membayar:\n"
                            . "• Pembayaran otomatis (Virtual Account, QRIS, e-wallet): pembayaran terkonfirmasi otomatis dalam hitungan detik.\n"
                            . "• Transfer bank manual: transfer ke rekening yang tampil setelah pesanan dibuat, lalu kirim bukti transfer lewat WhatsApp.\n\n"
                            . "Pesanan yang belum dibayar dibatalkan otomatis setelah {$transferHours} jam (transfer manual) atau {$midtransHours} jam (pembayaran otomatis).",
                    ],
                    [
                        'id' => 'shipping-info',
                        'title' => 'Informasi Pengiriman',
                        'description' => 'Kurir, ongkos kirim, dan estimasi waktu.',
                        'href' => route('shipping-info'),
                    ],
                ],
            ],
            [
                'id' => 'orders',
                'title' => 'Pesanan',
                'icon' => 'package',
                'items' => [
                    [
                        'id' => 'track-order',
                        'title' => 'Lacak Pesanan',
                        'description' => 'Cek status pesanan dengan nomor pesanan.',
                        'href' => route('orders.tracking'),
                    ],
                    [
                        'id' => 'order-status',
                        'title' => 'Arti Status Pesanan',
                        'description' => 'Penjelasan setiap status pesanan.',
                        'answer' => "• Menunggu Pembayaran: pesanan dibuat, menunggu pembayaran Anda.\n"
                            . "• Diproses: pembayaran diterima, pesanan sedang dikerjakan.\n"
                            . "• Dikirim: pesanan sudah diserahkan ke kurir.\n"
                            . "• Diterima / Selesai: pesanan sudah sampai.\n"
                            . "• Dibatalkan: pesanan dibatalkan, termasuk karena tidak dibayar sampai batas waktu.",
                    ],
                    [
                        'id' => 'return-refund',
                        'title' => 'Retur & Pengembalian Dana',
                        'description' => 'Jika pesanan rusak, salah, atau tidak sesuai.',
                        'answer' => "Jika pesanan yang Anda terima rusak, salah cetak, atau tidak sesuai pesanan, hubungi kami lewat WhatsApp dengan menyertakan nomor pesanan serta foto atau video produk yang diterima. Setiap pengajuan kami periksa dan kami kabari solusinya (cetak ulang atau pengembalian dana).",
                    ],
                ],
            ],
            [
                'id' => 'account',
                'title' => 'Akun',
                'icon' => 'user',
                'items' => array_values(array_filter([
                    [
                        'id' => 'password-reset',
                        'title' => 'Lupa Password',
                        'description' => 'Atur ulang password lewat email.',
                        'href' => route('password.request'),
                    ],
                    $isLoggedIn ? [
                        'id' => 'change-password',
                        'title' => 'Ubah Password',
                        'description' => 'Ganti password akun Anda.',
                        'href' => '/settings/password',
                    ] : null,
                    [
                        'id' => 'account-management',
                        'title' => 'Profil & Alamat',
                        'description' => 'Ubah data diri dan alamat pengiriman.',
                        'href' => $isLoggedIn ? route('account.index') : route('login'),
                    ],
                    [
                        'id' => 'digital-products',
                        'title' => 'Mengunduh Produk Digital',
                        'description' => 'Di mana file produk digital bisa diunduh.',
                        'answer' => "Setelah pembayaran diterima, file bisa diunduh dari tombol \"Unduh File\" di halaman detail pesanan. Jika Anda punya akun, semua file juga ada di menu Akun > Produk Digital Saya.",
                    ],
                ])),
            ],
            [
                'id' => 'info',
                'title' => 'Informasi Lainnya',
                'icon' => 'info',
                'items' => [
                    [
                        'id' => 'faqs',
                        'title' => 'Pertanyaan Umum (FAQ)',
                        'description' => 'Jawaban untuk pertanyaan yang sering ditanyakan.',
                        'href' => route('faqs'),
                    ],
                    [
                        'id' => 'privacy',
                        'title' => 'Kebijakan Privasi',
                        'description' => 'Cara kami menjaga data Anda.',
                        'href' => route('privacy-policy'),
                    ],
                    [
                        'id' => 'about',
                        'title' => 'Tentang Kami',
                        'description' => 'Kenali ' . config('app.name') . '.',
                        'href' => route('about-us'),
                    ],
                ],
            ],
        ];

        $contact = config('store.contact', []);
        $phone = preg_replace('/[^\d+]/', '', (string) ($contact['phone'] ?? ''));
        if ($phone && in_array(ltrim(str_replace('+', '', $phone), '0'), array_map(fn ($n) => ltrim($n, '0'), (array) config('store.placeholder_numbers', [])), true)) {
            $phone = '';
        }
        $whatsapp = $this->storeWhatsappNumber();

        return Inertia::render('Help/Index', [
            'helpCategories' => $helpCategories,
            'contactInfo' => [
                'whatsapp' => $whatsapp,
                // Tampilan 0812-xxxx-xxxx
                'whatsapp_label' => $whatsapp ? $this->phoneLabel('0' . substr($whatsapp, 2)) : null,
                'email' => $contact['email'] ?? null,
                'phone' => $phone ?: null,
                'phone_label' => $phone ? $this->phoneLabel($phone) : null,
                'hours' => $contact['hours'] ?? null,
                'address' => $contact['address'] ?? null,
            ],
            'isLoggedIn' => $isLoggedIn,
        ])->withViewData([
            'meta' => [
                'title' => 'Pusat Bantuan - ' . config('app.name'),
                'description' => 'Pusat bantuan ' . config('app.name') . ': cara memesan, pembayaran, pengiriman, lacak pesanan, dan kontak layanan pelanggan.',
                'url' => route('help.index'),
            ],
        ]);
    }

    /** "081234567890" -> "0812-3456-7890" */
    private function phoneLabel(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);
        if (strlen($digits) < 9 || !str_starts_with($digits, '08')) {
            return $number;
        }

        return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8);
    }
}
