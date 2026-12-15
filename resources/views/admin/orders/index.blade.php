@extends('layouts.app')

@section('content')
    @php
        $summary = $summary ?? [];
        $filters = $filters ?? [];
        $exchangeRate = (int) ($exchangeRate ?? 4000);
    @endphp

    <div class="min-h-screen w-full overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'orders',
                'showFloatingAdminMenuButton' => false,
            ])

            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-8 xl:col-span-10">
                @include('admin.partials.header')

                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-[#fff1e6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            <x-icon name="receipt" class="h-3.5 w-3.5" />
                            <span>Order Management</span>
                        </p>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">
                            Orders &amp; Refunds
                        </h1>
                        <p class="mt-1 text-sm text-[#7c6457]">
                            ពិនិត្យវិក្កយបត្រលម្អិត បោះពុម្ពបង្កាន់ដៃ និង Void / Refund ការកុម្ម៉ង់។
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.reports') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="bar-chart-3" class="h-3.5 w-3.5 text-[#b45309]" />
                            <span>View Reports</span>
                        </a>
                        <a href="{{ route('cashier.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#231b17] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            <x-icon name="store" class="h-3.5 w-3.5" />
                            <span>Open POS</span>
                        </a>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Summary KPI Cards -->
                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-2xl border border-[#e9dbd0] bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Total Orders</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#f5efe9] text-[#5c4438]">
                                <x-icon name="receipt" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            {{ number_format((int) ($summary['total_orders'] ?? 0)) }}
                        </p>
                        <p class="mt-1 text-xs text-[#8a7265]">All recorded orders</p>
                    </article>

                    <article class="rounded-2xl border border-emerald-200/80 bg-emerald-50/40 p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Today's Sales</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100/80 text-emerald-700">
                                <x-icon name="dollar-sign" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            ${{ number_format((float) ($summary['today_revenue'] ?? 0), 2) }}
                        </p>
                        <p class="mt-1 text-xs font-medium text-emerald-700">
                            ៛{{ number_format((int) ceil(round(((float) ($summary['today_revenue'] ?? 0)) * 100) * $exchangeRate / 100)) }}
                        </p>
                    </article>

                    <article class="rounded-2xl border border-[#e9dbd0] bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#b45309]">Net Completed Sales</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff3e8] text-[#b45309]">
                                <x-icon name="check-circle" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            ${{ number_format((float) ($summary['completed_revenue'] ?? 0), 2) }}
                        </p>
                        <p class="mt-1 text-xs text-[#8a7265]">Excludes voided orders</p>
                    </article>

                    <article class="rounded-2xl border border-rose-200/80 bg-rose-50/40 p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Voided / Refunded</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-100/80 text-rose-700">
                                <x-icon name="x-circle" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-rose-700">
                            {{ number_format((int) ($summary['voided_count'] ?? 0)) }}
                        </p>
                        <p class="mt-1 text-xs text-rose-700/80">Refunded in inventory</p>
                    </article>
                </div>

                <!-- Filter Bar -->
                <form method="GET" action="{{ route('admin.orders.index') }}"
                    class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-[#e9dbd0] bg-white p-4 shadow-2xs md:grid-cols-12">
                    <div class="md:col-span-3">
                        <label for="order-search" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">Search</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#9b8274]">
                                <x-icon name="search" class="h-3.5 w-3.5" />
                            </span>
                            <input id="order-search" name="search" type="text" value="{{ $filters['search'] ?? '' }}"
                                placeholder="Order # or reference..."
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] py-2 pl-9 pr-3 text-xs font-medium text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label for="order-payment" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">Payment</label>
                        <select id="order-payment" name="payment"
                            class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-semibold text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white">
                            <option value="all" @selected(($filters['payment'] ?? 'all') === 'all')>All Methods</option>
                            <option value="cash" @selected(($filters['payment'] ?? '') === 'cash')>Cash</option>
                            <option value="qr" @selected(($filters['payment'] ?? '') === 'qr')>KHQR</option>
                            <option value="card" @selected(($filters['payment'] ?? '') === 'card')>Card</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="order-status" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">Status</label>
                        <select id="order-status" name="status"
                            class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-semibold text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white">
                            <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All Status</option>
                            <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Completed</option>
                            <option value="voided" @selected(($filters['status'] ?? '') === 'voided')>Voided</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="order-date-from" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">From</label>
                        <input id="order-date-from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}"
                            class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-semibold text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white">
                    </div>

                    <div class="md:col-span-2">
                        <label for="order-date-to" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">To</label>
                        <input id="order-date-to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}"
                            class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-semibold text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white">
                    </div>

                    <div class="flex items-end gap-1.5 md:col-span-1">
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#231b17] px-3 py-2 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            <x-icon name="filter" class="h-3.5 w-3.5" />
                            <span>Filter</span>
                        </button>
                    </div>
                </form>

                <!-- Orders Table -->
                <section class="mt-5 overflow-hidden rounded-2xl border border-[#e9dbd0] bg-white shadow-2xs">
                    <div class="coffee-table-scroll overflow-x-auto">
                        <table class="min-w-[820px] w-full text-left text-xs">
                            <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                <tr>
                                    <th class="px-4 py-3.5">Order</th>
                                    <th class="px-4 py-3.5">Items</th>
                                    <th class="px-4 py-3.5">Payment</th>
                                    <th class="px-4 py-3.5 text-right">Total</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-4 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2e7df]">
                                @forelse ($orders as $order)
                                    @php
                                        $isVoided = strtolower((string) ($order->status ?? 'completed')) === 'voided';
                                        $details = is_array($order->payment_details) ? $order->payment_details : [];
                                        $cashierName = trim((string) (($order->cashier?->first_name ?? '') . ' ' . ($order->cashier?->last_name ?? '')));
                                        $cashierName = $cashierName !== '' ? $cashierName : (string) ($order->cashier?->name ?? 'POS Counter');
                                        $placedAt = $order->placed_at ?? $order->created_at;
                                        $method = strtoupper((string) ($order->payment_method ?? 'CASH'));
                                        $orderPayload = [
                                            'order_number' => $order->order_number,
                                            'placed_at' => $placedAt?->format('d/m/Y h:i A') ?? '-',
                                            'cashier' => $cashierName,
                                            'method' => $method,
                                            'status' => ucfirst((string) ($order->status ?? 'completed')),
                                            'subtotal' => number_format((float) $order->subtotal, 2),
                                            'discount' => number_format((float) $order->discount, 2),
                                            'total' => number_format((float) $order->total, 2),
                                            'reference' => (string) ($details['reference'] ?? ''),
                                            'void_reason' => (string) ($details['void_reason'] ?? ''),
                                            'voided_by' => (string) ($details['voided_by_name'] ?? ''),
                                            'items' => $order->items->map(fn ($it) => [
                                                'name' => $it->product_name,
                                                'size' => ucfirst((string) $it->size),
                                                'sugar' => (int) $it->sugar,
                                                'qty' => (int) $it->qty,
                                                'line_total' => number_format((float) $it->line_total, 2),
                                            ])->values()->all(),
                                        ];
                                    @endphp
                                    <tr class="transition-colors hover:bg-[#fcfaf8]">
                                        <td class="px-4 py-3.5">
                                            <p class="font-extrabold tabular-nums text-[#231b17]">{{ $order->order_number }}</p>
                                            <p class="mt-0.5 text-[11px] text-[#8a7265]">
                                                {{ $placedAt?->format('d/m/Y · h:i A') ?? '-' }} · {{ $cashierName }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-3.5">
                                            <p class="font-bold text-[#231b17]">
                                                {{ $order->items->sum('qty') }} {{ Str::plural('cup', $order->items->sum('qty')) }}
                                            </p>
                                            <p class="mt-0.5 max-w-[240px] truncate text-[11px] text-[#7c6457]">
                                                {{ $order->items->pluck('product_name')->implode(', ') ?: '—' }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-3.5">
                                            <span @class([
                                                'inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider',
                                                'bg-red-50 text-[#b91c1c]' => $method === 'QR',
                                                'bg-emerald-50 text-emerald-700' => $method === 'CASH',
                                                'bg-sky-50 text-sky-700' => $method === 'CARD',
                                            ])>
                                                @if ($method === 'QR')
                                                    <x-icon name="qr-code" class="h-3 w-3" />
                                                @elseif ($method === 'CARD')
                                                    <x-icon name="credit-card" class="h-3 w-3" />
                                                @else
                                                    <x-icon name="banknote" class="h-3 w-3" />
                                                @endif
                                                <span>{{ $method === 'QR' ? 'KHQR' : $method }}</span>
                                            </span>
                                            @if (!empty($details['reference']))
                                                <p class="mt-0.5 max-w-[150px] truncate text-[10px] font-mono text-[#8a7265]" title="{{ $details['reference'] }}">
                                                    Ref: {{ $details['reference'] }}
                                                </p>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5 text-right">
                                            <p @class([
                                                'text-sm font-extrabold tabular-nums',
                                                'text-[#a69285] line-through' => $isVoided,
                                                'text-[#231b17]' => !$isVoided,
                                            ])>
                                                ${{ number_format((float) $order->total, 2) }}
                                            </p>
                                            @if ((float) $order->discount > 0)
                                                <p class="text-[10px] font-semibold text-emerald-700">
                                                    Disc -${{ number_format((float) $order->discount, 2) }}
                                                </p>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5">
                                            @if ($isVoided)
                                                <span class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold text-rose-700">
                                                    Voided
                                                </span>
                                                @if (!empty($details['void_reason']))
                                                    <p class="mt-0.5 max-w-[160px] truncate text-[10px] text-rose-600" title="{{ $details['void_reason'] }}">
                                                        {{ $details['void_reason'] }}
                                                    </p>
                                                @endif
                                            @else
                                                <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                                                    Completed
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5 text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <button type="button" data-order-detail='@json($orderPayload)'
                                                    class="inline-flex items-center gap-1 rounded-lg border border-[#e5d5c9] bg-white px-2.5 py-1.5 text-[11px] font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]">
                                                    <x-icon name="eye" class="h-3.5 w-3.5 text-[#8a7265]" />
                                                    <span>Details</span>
                                                </button>
                                                <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" rel="noopener"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-[#e5d5c9] bg-white px-2.5 py-1.5 text-[11px] font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]">
                                                    <x-icon name="printer" class="h-3.5 w-3.5 text-[#8a7265]" />
                                                    <span>Receipt</span>
                                                </a>
                                                @unless ($isVoided)
                                                    <form method="POST" action="{{ route('admin.orders.void', $order) }}"
                                                        class="js-void-order-form inline"
                                                        data-order-number="{{ $order->order_number }}"
                                                        data-order-total="${{ number_format((float) $order->total, 2) }}">
                                                        @csrf
                                                        <input type="hidden" name="void_reason" value="">
                                                        <button type="button" data-void-trigger
                                                            class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-[11px] font-bold text-rose-700 transition-colors hover:bg-rose-100">
                                                            <x-icon name="rotate-ccw" class="h-3.5 w-3.5" />
                                                            <span>Void</span>
                                                        </button>
                                                    </form>
                                                @endunless
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-12 text-center text-sm text-[#8a7265]">
                                            No orders found matching your filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($orders->hasPages())
                        <div class="border-t border-[#efe3da] px-4 py-3">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="admin-order-detail-modal" hidden
        class="fixed inset-0 z-[95] hidden items-center justify-center bg-[#1c1410]/65 p-4 backdrop-blur-xs">
        <div class="w-full max-w-[460px] overflow-hidden rounded-[24px] border border-[#e8dbd0] bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#efe3da] bg-[#231b17] px-5 py-4 text-white">
                <div>
                    <h3 id="detail-order-number" class="text-base font-extrabold tabular-nums"></h3>
                    <p id="detail-order-meta" class="mt-0.5 text-[11px] text-[#cbbcb2]"></p>
                </div>
                <button type="button" data-close-detail
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white hover:bg-white/20">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
            <div class="p-5">
                <div id="detail-items-list" class="divide-y divide-dashed divide-[#e7dad0] rounded-xl border border-[#ece0d7] bg-[#fcfaf8] px-3.5 py-1 text-xs"></div>

                <div class="mt-4 space-y-1.5 rounded-xl bg-[#faf7f4] p-3.5 text-xs">
                    <div class="flex justify-between text-[#7c6457]">
                        <span>Subtotal</span>
                        <span id="detail-subtotal" class="font-bold tabular-nums text-[#231b17]"></span>
                    </div>
                    <div class="flex justify-between text-emerald-700">
                        <span>Discount</span>
                        <span id="detail-discount" class="font-bold tabular-nums"></span>
                    </div>
                    <div class="flex justify-between border-t border-[#e7dad0] pt-2 text-sm font-extrabold text-[#231b17]">
                        <span>Total</span>
                        <span id="detail-total" class="tabular-nums text-[#b45309]"></span>
                    </div>
                    <p id="detail-reference" class="hidden pt-1 font-mono text-[11px] text-[#7c6457] break-all"></p>
                    <p id="detail-void-info" class="hidden rounded-lg bg-rose-50 px-2.5 py-1.5 text-[11px] font-semibold text-rose-700"></p>
                </div>

                <button type="button" data-close-detail
                    class="mt-4 w-full rounded-xl bg-[#231b17] py-2.5 text-xs font-bold text-white hover:bg-[#3a2d26]">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertData = @json(session('alert'));
            if (alertData) {
                Swal.fire({
                    icon: alertData.icon ?? 'success',
                    title: alertData.title ?? 'Done',
                    text: alertData.text ?? '',
                    confirmButtonColor: '#231b17',
                });
            }

            // Order Detail Modal
            const modal = document.getElementById('admin-order-detail-modal');
            const closeModal = () => {
                if (!modal) return;
                modal.hidden = true;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.querySelectorAll('[data-order-detail]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.orderDetail || '{}');
                    document.getElementById('detail-order-number').textContent = data.order_number || '';
                    document.getElementById('detail-order-meta').textContent =
                        `${data.placed_at || ''} · ${data.cashier || ''} · ${data.method || ''} (${data.status || ''})`;
                    document.getElementById('detail-subtotal').textContent = '$' + (data.subtotal || '0.00');
                    document.getElementById('detail-discount').textContent = '-$' + (data.discount || '0.00');
                    document.getElementById('detail-total').textContent = '$' + (data.total || '0.00');

                    const refEl = document.getElementById('detail-reference');
                    if (data.reference) {
                        refEl.textContent = 'Ref: ' + data.reference;
                        refEl.classList.remove('hidden');
                    } else {
                        refEl.classList.add('hidden');
                    }

                    const voidEl = document.getElementById('detail-void-info');
                    if (data.void_reason) {
                        voidEl.textContent = `Voided by ${data.voided_by || 'Admin'}: ${data.void_reason}`;
                        voidEl.classList.remove('hidden');
                    } else {
                        voidEl.classList.add('hidden');
                    }

                    const list = document.getElementById('detail-items-list');
                    list.innerHTML = '';
                    (data.items || []).forEach((item) => {
                        const row = document.createElement('div');
                        row.className = 'flex items-center justify-between gap-2 py-2';
                        const left = document.createElement('div');
                        const title = document.createElement('p');
                        title.className = 'font-bold text-[#231b17]';
                        title.textContent = `${item.qty}× ${item.name}`;
                        const meta = document.createElement('p');
                        meta.className = 'text-[11px] text-[#7c6457]';
                        meta.textContent = `${item.size} · Sugar ${item.sugar}%`;
                        left.appendChild(title);
                        left.appendChild(meta);
                        const price = document.createElement('span');
                        price.className = 'font-extrabold tabular-nums text-[#231b17]';
                        price.textContent = '$' + item.line_total;
                        row.appendChild(left);
                        row.appendChild(price);
                        list.appendChild(row);
                    });

                    modal.hidden = false;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            modal?.querySelectorAll('[data-close-detail]').forEach((b) => b.addEventListener('click', closeModal));
            modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

            // Void / Refund with SweetAlert2
            document.querySelectorAll('.js-void-order-form').forEach((form) => {
                const trigger = form.querySelector('[data-void-trigger]');
                trigger?.addEventListener('click', async () => {
                    const orderNumber = form.dataset.orderNumber || '';
                    const orderTotal = form.dataset.orderTotal || '';
                    const { value: reason, isConfirmed } = await Swal.fire({
                        icon: 'warning',
                        title: `Void & Refund ${orderNumber}?`,
                        text: `Amount ${orderTotal} will be recorded as refund (money out) in Inventory.`,
                        input: 'text',
                        inputLabel: 'មូលហេតុ · Void Reason',
                        inputPlaceholder: 'ឧ. Cashier ចុចខុសភេសជ្ជៈ / Customer cancelled...',
                        showCancelButton: true,
                        confirmButtonText: 'Confirm Void',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d91f2a',
                        inputValidator: (val) => {
                            if (!val || val.trim().length < 3) {
                                return 'Please enter a reason (at least 3 characters).';
                            }
                        },
                    });

                    if (isConfirmed && reason) {
                        form.querySelector('input[name="void_reason"]').value = reason.trim();
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
