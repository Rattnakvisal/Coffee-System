<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Services\PosPaymentService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    public function index(Request $request, PosPaymentService $payments): View
    {
        $search = trim((string) $request->query('search', ''));
        $payment = strtolower(trim((string) $request->query('payment', 'all')));
        $status = strtolower(trim((string) $request->query('status', 'all')));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $dateColumn = Schema::hasColumn('orders', 'placed_at') ? 'placed_at' : 'created_at';

        $query = Order::query()
            ->with(['cashier:id,name,first_name,last_name,email', 'items'])
            ->when($search !== '', function (Builder $builder) use ($search): void {
                $builder->where(function (Builder $nested) use ($search): void {
                    $nested->where('order_number', 'like', "%{$search}%");
                    if (Schema::hasColumn('orders', 'payment_details')) {
                        $nested->orWhere('payment_details', 'like', "%{$search}%");
                    }
                });
            })
            ->when($payment !== 'all' && $payment !== '', function (Builder $builder) use ($payment): void {
                $builder->whereRaw("LOWER(COALESCE(payment_method, 'cash')) = ?", [$payment]);
            })
            ->when($status !== 'all' && $status !== '', function (Builder $builder) use ($status): void {
                $builder->whereRaw("LOWER(COALESCE(status, 'completed')) = ?", [$status]);
            })
            ->when($dateFrom !== '', fn (Builder $builder) => $builder->whereDate($dateColumn, '>=', $dateFrom))
            ->when($dateTo !== '', fn (Builder $builder) => $builder->whereDate($dateColumn, '<=', $dateTo))
            ->orderByDesc($dateColumn)
            ->orderByDesc('id');

        $orders = $query->paginate(15)->withQueryString();

        $summary = [
            'total_orders' => (int) Order::query()->count(),
            'completed_revenue' => (float) Order::query()
                ->whereRaw("LOWER(COALESCE(status, 'completed')) != 'voided'")
                ->sum('total'),
            'today_revenue' => (float) Order::query()
                ->whereDate($dateColumn, now()->toDateString())
                ->whereRaw("LOWER(COALESCE(status, 'completed')) != 'voided'")
                ->sum('total'),
            'voided_count' => (int) Order::query()
                ->whereRaw("LOWER(COALESCE(status, 'completed')) = 'voided'")
                ->count(),
        ];

        return view('admin.orders.index', [
            'orders' => $orders,
            'summary' => $summary,
            'filters' => [
                'search' => $search,
                'payment' => $payment,
                'status' => $status,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
            'exchangeRate' => $payments->exchangeRate(),
        ]);
    }

    public function void(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'void_reason' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $reason = trim((string) $validated['void_reason']);
        $admin = $request->user();
        $adminName = trim((string) (($admin?->first_name ?? '').' '.($admin?->last_name ?? '')));
        $adminName = $adminName !== '' ? $adminName : (string) ($admin?->name ?? 'Admin');

        $alreadyVoided = false;

        DB::transaction(function () use ($order, $reason, $admin, $adminName, &$alreadyVoided): void {
            /** @var Order $locked */
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (strtolower((string) ($locked->status ?? 'completed')) === 'voided') {
                $alreadyVoided = true;

                return;
            }

            $details = is_array($locked->payment_details) ? $locked->payment_details : [];
            $details['void_reason'] = $reason;
            $details['voided_by'] = $admin?->id;
            $details['voided_by_name'] = $adminName;
            $details['voided_at'] = now()->toIso8601String();

            $locked->status = 'voided';
            if (Schema::hasColumn('orders', 'payment_status')) {
                $locked->payment_status = 'refunded';
            }
            if (Schema::hasColumn('orders', 'payment_details')) {
                $locked->payment_details = $details;
            }
            $locked->save();

            if (Schema::hasTable('inventory_transactions') && (float) $locked->total > 0) {
                InventoryTransaction::query()->create([
                    'type' => InventoryTransaction::TYPE_MONEY_OUT,
                    'amount' => (float) $locked->total,
                    'note' => 'Void/Refund Order '.$locked->order_number.': '.$reason,
                    'happened_at' => now(),
                    'created_by' => $admin?->id,
                ]);
            }
        });

        if ($alreadyVoided) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['order' => 'Order '.$order->order_number.' has already been voided.']);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('alert', [
                'icon' => 'success',
                'title' => 'Order Voided',
                'text' => 'Order '.$order->order_number.' has been voided and refunded in inventory.',
            ]);
    }

    public function receipt(Order $order, PosPaymentService $payments): View
    {
        $order->load(['cashier:id,name,first_name,last_name,email', 'items']);

        return view('admin.orders.receipt', [
            'order' => $order,
            'shopName' => $payments->shopName(),
            'exchangeRate' => (int) ($order->payment_details['exchange_rate'] ?? $payments->exchangeRate()),
        ]);
    }
}
