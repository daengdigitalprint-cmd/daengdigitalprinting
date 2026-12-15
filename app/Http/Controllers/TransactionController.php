<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FormatsOrderDetails;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

/**
 * Riwayat pembayaran pembeli: fokus pada status bayar (lunas / menunggu /
 * batal), kapan dibayar dan lewat apa. Detail pesanan ada di /orders.
 */
class TransactionController extends Controller
{
    use FormatsOrderDetails;

    /** Status pesanan yang berarti pembayaran sudah diterima. */
    private const PAID_STATUSES = ['processing', 'shipped', 'delivered', 'completed'];

    private const FILTERS = ['semua', 'lunas', 'menunggu', 'batal'];

    public function index(Request $request)
    {
        $user = Auth::user();

        $filter = strtolower((string) $request->query('status', 'semua'));
        if (!in_array($filter, self::FILTERS, true)) {
            $filter = 'semua';
        }

        $base = fn () => Order::where('user_id', $user->id);

        $counts = [
            'semua' => $base()->count(),
            'lunas' => $this->applyFilter($base(), 'lunas')->count(),
            'menunggu' => $this->applyFilter($base(), 'menunggu')->count(),
            'batal' => $this->applyFilter($base(), 'batal')->count(),
        ];
        $totalPaid = (int) $this->applyFilter($base(), 'lunas')->sum('total');

        $transactions = $this->applyFilter($base(), $filter)
            ->with('items.product:id,name')
            ->latest('created_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Order $order) => $this->formatTransaction($order));

        return Inertia::render('Transactions/Index', [
            'transactions' => $transactions,
            'filter' => $filter,
            'counts' => $counts,
            'totalPaid' => $totalPaid,
        ])->withViewData([
            'meta' => [
                'title' => 'Riwayat Transaksi - ' . config('app.name'),
                'description' => 'Riwayat pembayaran pesanan Anda di ' . config('app.name') . '.',
                'url' => route('transactions.index'),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    private function applyFilter(Builder $query, string $filter): Builder
    {
        return match ($filter) {
            'lunas' => $query->where(fn ($q) => $q->whereNotNull('paid_at')->orWhereIn('status', self::PAID_STATUSES)),
            'menunggu' => $query->where('status', 'pending')->whereNull('paid_at'),
            'batal' => $query->where('status', 'cancelled')->whereNull('paid_at'),
            default => $query,
        };
    }

    private function formatTransaction(Order $order): array
    {
        $isPaid = (bool) $order->paid_at || in_array($order->status, self::PAID_STATUSES, true);
        $paymentStatus = $isPaid ? 'lunas' : ($order->status === 'cancelled' ? 'batal' : 'menunggu');

        // Batas bayar mengikuti pembatalan otomatis (orders:expire-unpaid)
        $deadline = null;
        if ($paymentStatus === 'menunggu' && $order->created_at) {
            $hours = (int) config('store.unpaid_order_hours.' . ($order->payment_method === 'midtrans' ? 'midtrans' : 'bank_transfer'), 24);
            $deadline = $order->created_at->copy()->addHours($hours);
        }

        $midtransType = $order->midtrans_payment_type ?: data_get($order->midtrans_response, 'payment_type');
        if ($midtransType === 'bank_transfer' && data_get($order->midtrans_response, 'va_numbers.0.bank')) {
            $midtransType = data_get($order->midtrans_response, 'va_numbers.0.bank') . '_va';
        }

        $items = $order->items;
        $firstName = $items->first()?->product?->name ?? ($items->isNotEmpty() ? 'Produk tidak tersedia' : null);

        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total' => (int) $order->total,
            'payment_status' => $paymentStatus,
            // Sudah dibayar tetapi pesanannya dibatalkan (perlu pengembalian dana)
            'order_cancelled' => $isPaid && $order->status === 'cancelled',
            'payment_name' => $this->getPaymentName($order),
            'payment_logo_key' => $order->payment_method === 'bank_transfer'
                ? data_get($order->bank_account, 'bank_name')
                : $midtransType,
            'created_at_label' => $this->localDateLabel($order->created_at),
            'paid_at_label' => $this->localDateLabel($order->paid_at),
            'deadline_label' => $this->localDateLabel($deadline),
            'deadline_passed' => $deadline ? $deadline->isPast() : false,
            'item_summary' => $firstName
                ? $firstName . ($items->count() > 1 ? ' +' . ($items->count() - 1) . ' produk lain' : '')
                : null,
        ];
    }
}
