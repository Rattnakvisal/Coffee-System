@extends('layouts.app')

@section('content')
    @php
        $orders = $orders ?? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
        $period = (string) ($period ?? 'day');
        $search = (string) ($search ?? '');
        $selectedPayment = strtolower((string) ($selectedPayment ?? 'all'));
        $selectedStatus = strtolower((string) ($selectedStatus ?? 'all'));
        $paymentOptions = collect($paymentOptions ?? [])
            ->filter()
            ->unique()
            ->values();
        $statusOptions = collect($statusOptions ?? [])
            ->filter()
            ->unique()
            ->values();
    @endphp

    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            <!-- Mobile Overlay -->
            <div data-cashier-overlay class="fixed inset-0 z-40 hidden bg-[#1f1713]/50 backdrop-blur-xs lg:hidden"></div>

            <!-- Left Navigation Sidebar -->
            @include('cashier.sidebar.sidebar', ['activeCashierMenu' => 'history'])

            <!-- Main Workspace -->
            <main class="custom-scrollbar bg-[#f8f5f1] p-4 sm:p-5 lg:col-span-6 lg:p-6 xl:col-span-7">

                <!-- Mobile Navigation Bar -->
                <div class="sticky top-3 z-30 mb-4 flex items-center justify-between gap-2.5 rounded-2xl border border-[#e7d8cd] bg-white/95 p-2.5 shadow-sm backdrop-blur-md lg:hidden">
                    <button type="button" data-cashier-open-menu
                        class="inline-flex items-center gap-2 rounded-xl border border-[#e6d7cc] bg-[#faf6f2] px-3.5 py-2 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#f4e9e0]">
                        <x-icon name="menu" class="h-4 w-4 text-[#b45309]" />
                        <span>Menu</span>
                    </button>
                    <button type="button" data-cashier-open-cart
                        class="inline-flex items-center gap-2 rounded-xl bg-[#b45309] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#964307]">
                        <x-icon name="shopping-bag" class="h-4 w-4" />
                        <span>Order</span>
                    </button>
                </div>

                @if (session('status'))
                    <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                        <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-emerald-600" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                        <x-icon name="alert-circle" class="h-4 w-4 shrink-0 text-rose-600" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Page Header -->
                <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#b45309]">Cashier Transactions</p>
                        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#231b17]">Order History</h1>
                        <p class="mt-0.5 text-xs text-[#7c6457]">
                            @if ($orders->count() > 0)
                                Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders
                            @else
                                ប្រវត្តិការលក់ និងការទូទាត់
                            @endif
                        </p>
                    </div>

                    <button type="button" data-history-filter-open aria-controls="history-filter-panel"
                        aria-expanded="false"
                        class="inline-flex items-center gap-2 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                        <x-icon name="filter" class="h-4 w-4 text-[#b45309]" />
                        <span>Filter Orders</span>
                    </button>
                </div>

                <!-- Slide-out Filter Panel -->
                <div data-history-filter-backdrop
                    class="fixed inset-0 z-[60] hidden bg-[#1f1713]/45 backdrop-blur-xs"></div>

                <div id="history-filter-panel" data-history-filter-panel
                    class="fixed inset-y-0 right-0 z-[70] hidden w-full max-w-[400px] translate-x-full overflow-y-auto border-l border-[#e8dbd0] bg-white p-6 shadow-2xl transition-transform duration-200 ease-out custom-scrollbar"
                    role="dialog" aria-modal="true" aria-labelledby="history-filter-title">
                    <div class="mb-5 flex items-start justify-between gap-4 border-b border-[#efe3da] pb-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#b45309]">Search &amp; Filter</span>
                            <h4 id="history-filter-title" class="mt-1 text-lg font-extrabold text-[#231b17]">
                                Filter History
                            </h4>
                        </div>
                        <button type="button" data-history-filter-close
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#e5d5c9] bg-[#faf6f2] text-[#6f5547] transition-colors hover:bg-white"
                            aria-label="Close filter">
                            <x-icon name="x" class="h-4 w-4" />
                        </button>
                    </div>
                    <form method="GET" action="{{ route('cashier.history') }}" class="space-y-4">
                        <div>
                            <label for="history_search" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                Search Order
                            </label>
                            <input id="history_search" type="text" name="search" value="{{ $search }}"
                                placeholder="Order number, payment, or notes"
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-xs font-semibold text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                        </div>
                        <div>
                            <label for="history_period" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                Time Period
                            </label>
                            <select id="history_period" name="period"
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-xs font-semibold text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                <option value="day" {{ $period === 'day' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ $period === 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ $period === 'month' ? 'selected' : '' }}>This Month</option>
                            </select>
                        </div>
                        <div>
                            <label for="history_payment" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                Payment Method
                            </label>
                            <select id="history_payment" name="payment"
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-xs font-semibold text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                <option value="all" {{ $selectedPayment === 'all' ? 'selected' : '' }}>All Methods</option>
                                @foreach ($paymentOptions as $paymentOption)
                                    @php $paymentValue = strtolower((string) $paymentOption); @endphp
                                    <option value="{{ $paymentValue }}"
                                        {{ $selectedPayment === $paymentValue ? 'selected' : '' }}>
                                        {{ $paymentValue === 'qr' ? 'KHQR / Bakong' : str($paymentValue)->replace('_', ' ')->headline() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="history_status" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                Order Status
                            </label>
                            <select id="history_status" name="status"
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-xs font-semibold text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>All Statuses</option>
                                @foreach ($statusOptions as $statusOption)
                                    @php $statusOptionValue = strtolower((string) $statusOption); @endphp
                                    <option value="{{ $statusOptionValue }}"
                                        {{ $selectedStatus === $statusOptionValue ? 'selected' : '' }}>
                                        {{ str($statusOptionValue)->replace('_', ' ')->headline() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5 border-t border-[#efe3da] pt-4">
                            <a href="{{ route('cashier.history') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-[#e5d5c9] bg-white py-2.5 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]">
                                Reset
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[#231b17] py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                                Apply Filter
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Orders Table -->
                <section class="overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-2xs">
                    <div class="coffee-table-scroll overflow-x-auto">
                        <table class="min-w-[640px] w-full text-left text-xs">
                            <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                <tr>
                                    <th class="px-4 py-3.5">Order #</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-4 py-3.5">Items</th>
                                    <th class="px-4 py-3.5">Payment</th>
                                    <th class="px-4 py-3.5 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2e7df]">
                                @forelse ($orders as $order)
                                    @php
                                        $orderNumber = (string) ($order->order_number ?? '-');
                                        $orderDateValue = $order->placed_at ?? $order->created_at;
                                        $formattedOrderDate =
                                            $orderDateValue instanceof \Carbon\Carbon
                                                ? $orderDateValue->format('M d, Y h:i A')
                                                : ($orderDateValue
                                                    ? \Carbon\Carbon::parse((string) $orderDateValue)->format('M d, Y h:i A')
                                                    : '-');
                                        $statusValue = strtolower((string) ($order->status ?? 'completed'));
                                        $statusClasses = match ($statusValue) {
                                            'completed', 'paid' => 'border border-emerald-200 bg-emerald-50 text-emerald-700',
                                            'pending', 'processing' => 'border border-amber-200 bg-amber-50 text-amber-800',
                                            'failed', 'cancelled', 'canceled', 'refunded', 'voided' => 'border border-rose-200 bg-rose-50 text-rose-700',
                                            default => 'border border-[#e5d5c9] bg-[#faf7f4] text-[#5c4438]',
                                        };
                                        $itemNames = collect($order->items ?? [])
                                            ->pluck('product_name')
                                            ->filter()
                                            ->values();
                                        $itemNamePreview = $itemNames->take(3)->implode(', ') ?: '-';
                                        $extraItemCount = max(0, $itemNames->count() - 3);
                                        $itemsCount = (int) ($order->items_count ?? $itemNames->count());

                                        if ($extraItemCount > 0) {
                                            $itemNamePreview .= ' +' . $extraItemCount . ' more';
                                        }
                                    @endphp
                                    <tr class="align-middle transition-colors hover:bg-[#fcfaf8]">
                                        <td class="px-4 py-3.5">
                                            <p class="text-sm font-extrabold tabular-nums text-[#231b17]" title="{{ $orderNumber }}">
                                                {{ $orderNumber }}
                                            </p>
                                            <p class="mt-0.5 text-[11px] text-[#8a7265]">{{ $formattedOrderDate }}</p>
                                            <p class="mt-1 max-w-[240px] truncate text-[11px] text-[#5c4438]" title="{{ $itemNamePreview }}">
                                                <span class="font-bold text-[#b45309]">Items:</span>
                                                {{ $itemNamePreview }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $statusClasses }}">
                                                {{ str((string) ($order->status ?? 'completed'))->replace('_', ' ')->headline() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 font-bold tabular-nums text-[#231b17]">
                                            {{ number_format($itemsCount) }} {{ Str::plural('cup', $itemsCount) }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex items-center gap-1 rounded-md bg-[#f4ebe3] px-2 py-0.5 text-[11px] font-bold text-[#5c4438]">
                                                {{ $order->payment_method === 'qr' ? 'KHQR' : str((string) ($order->payment_method ?? 'cash'))->replace('_', ' ')->headline() }}
                                                @if ($currency = data_get($order->payment_details, 'currency'))
                                                    · {{ $currency === 'MIXED' ? 'USD + KHR' : $currency }}
                                                @endif
                                            </span>
                                            @if ($reference = data_get($order->payment_details, 'reference'))
                                                <p class="mt-1 max-w-44 truncate font-mono text-[10px] text-[#8a7265]" title="{{ $reference }}">Ref: {{ $reference }}</p>
                                            @endif
                                            @if ((float) data_get($order->payment_details, 'change_given', 0) > 0)
                                                <p class="mt-1 text-[10px] tabular-nums text-[#8a7265]">Change:
                                                    {{ data_get($order->payment_details, 'change_currency') === 'KHR' ? '៛'.number_format(data_get($order->payment_details, 'change_given')) : '$'.number_format(data_get($order->payment_details, 'change_given'), 2) }}
                                                </p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right text-sm font-extrabold tabular-nums text-[#b45309]">
                                            ${{ number_format((float) $order->total, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center text-xs text-[#8a7265]">
                                            No order transactions found with the current filters.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                @if ($orders->hasPages())
                    <div class="mt-4">
                        {{ $orders->withQueryString()->links() }}
                    </div>
                @endif
            </main>

            <!-- Right Cart Sidebar -->
            @include('cashier.sidebar.cart', ['activeCashierMenu' => 'cart'])
        </div>
    </div>
@endsection
