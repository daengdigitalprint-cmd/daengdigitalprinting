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
        // Pesanan yang dibatalkan setelah dibayar (refund) tidak dihitung
        $totalPaid = (int) $this->applyFilter($base(), 'lunas')->where('status', '!=', 'cancelled')->sum('total');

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
            // Hanya tagihan yang masih bisa dibayar (belum lewat batas bayar)
            'menunggu' => $query->where('status', 'pending')->whereNull('paid_at')
                ->whereNot(fn ($q) => $this->pastDeadline($q)),
            // Dibatalkan, atau lewat batas bayar tetapi belum dibatalkan penjadwal
            'batal' => $query->whereNull('paid_at')->where(fn ($q) => $q->where('status', 'cancelled')
                ->orWhere(fn ($pending) => $this->pastDeadline($pending->where('status', 'pending')))),
            default => $query,
        };
    }

    /** Sama dengan Order::paymentDeadline() / orders:expire-unpaid, dalam SQL. */
    private function pastDeadline($query)
    {
        $midtrans = now()->subHours((int) config('store.unpaid_order_hours.midtrans', 48));
        $transfer = now()->subHours((int) config('store.unpaid_order_hours.bank_transfer', 24));

        return $query->where(fn ($q) => $q
            ->where(fn ($m) => $m->where('payment_method', 'midtrans')->where('created_at', '<', $midtrans))
            ->orWhere(fn ($t) => $t->where('payment_method', '!=', 'midtrans')->where('created_at', '<', $transfer)));
    }

    private function formatTransaction(Order $order): array
    {
        $isPaid = (bool) $order->paid_at || in_array($order->status, self::PAID_STATUSES, true);

        // Batas bayar mengikuti pembatalan otomatis (orders:expire-unpaid)
        $deadline = $order->paymentDeadline();
        $paymentStatus = match (true) {
            $isPaid => 'lunas',
            $order->status === 'cancelled' => 'batal',
            $deadline && $deadline->isPast() => 'kedaluwarsa',
            default => 'menunggu',
        };

        $midtransType = $this->midtransDisplayType($order);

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
            'item_summary' => $firstName
                ? $firstName . ($items->count() > 1 ? ' +' . ($items->count() - 1) . ' produk lain' : '')
                : null,
        ];
    }
}
