@extends('layouts.app')

@section('content')
    @php
        $currentUser = auth()->user();
        $displayName = trim((string) ($currentUser->first_name ?? '') . ' ' . (string) ($currentUser->last_name ?? ''));
        $displayName = $displayName !== '' ? $displayName : (string) $currentUser->name;
        $initials = collect(explode(' ', $displayName))
            ->filter()
            ->map(fn(string $namePart): string => strtoupper(substr($namePart, 0, 1)))
            ->take(2)
            ->implode('');
        $avatarUrl = $currentUser->avatarUrl();

        $roleLabels = collect($charts['roleLabels'] ?? [])->values();
        $roleCounts = collect($charts['roleCounts'] ?? [])->values();
        $roleRows = $roleLabels->map(function ($label, $index) use ($roleCounts) {
            return [
                'label' => (string) $label,
                'count' => (int) ($roleCounts->get($index) ?? 0),
            ];
        });
        $teamUsers = (int) ($stats['cashiersCount'] ?? 0) + (int) ($stats['adminsCount'] ?? 0);
        $todayLabel = now()->format('D, M d, Y');
        $alertData = session('alert');
        $attendanceAlert = $attendanceAlert ?? null;
        $orderAlert = $orderAlert ?? null;
        $orderNotifications = collect($orderNotifications ?? []);
        $attendanceRows = collect($attendanceRows ?? []);
        $dailySales = $dailySales ?? [];
        $topSellingDrinks = collect($topSellingDrinks ?? []);
        $topDrinkMaxQty = (int) ($topSellingDrinks->max('total_qty') ?? 0);
        $exchangeRate = app(\App\Services\PosPaymentService::class)->exchangeRate();
        $todayTotalUsd = (float) ($dailySales['today_total'] ?? 0);
        $todayTotalKhr = (int) ceil(round($todayTotalUsd * 100) * $exchangeRate / 100);

        $dashboardNotifications = collect();

        if ($orderNotifications->isNotEmpty()) {
            $dashboardNotifications = $dashboardNotifications->merge(
                $orderNotifications->map(function ($notification): array {
                    return [
                        'type' => 'order',
                        'id' => (int) ($notification['id'] ?? 0),
                        'source' => (string) ($notification['source'] ?? ''),
                        'title' => (string) ($notification['title'] ?? 'New Order'),
                        'message' => (string) ($notification['message'] ?? ''),
                        'time' => (string) ($notification['time'] ?? now()->format('d/m/Y H:i')),
                    ];
                }),
            );
        } elseif ($orderAlert) {
            $dashboardNotifications->push([
                'type' => 'order',
                'title' => 'Order Update',
                'message' => (string) $orderAlert,
                'time' => now()->format('d/m/Y H:i'),
            ]);
        }

        if ($attendanceAlert) {
            $dashboardNotifications->push([
                'type' => 'attendance',
                'title' => 'Attendance Update',
                'message' => (string) $attendanceAlert,
                'time' => now()->format('d/m/Y H:i'),
            ]);
        }

        if (!empty($alertData['text'])) {
            $dashboardNotifications->push([
                'type' => 'success',
                'title' => 'System Update',
                'message' => (string) $alertData['text'],
                'time' => now()->format('d/m/Y H:i'),
            ]);
        }

        if (session('status')) {
            $dashboardNotifications->push([
                'type' => 'info',
                'title' => 'Status',
                'message' => (string) session('status'),
                'time' => now()->format('d/m/Y H:i'),
            ]);
        }

        if ($errors->any()) {
            $dashboardNotifications->push([
                'type' => 'warning',
                'title' => 'Action Required',
                'message' => (string) $errors->first(),
                'time' => now()->format('d/m/Y H:i'),
            ]);
        }

        $dashboardNotifications = $dashboardNotifications->take(5)->values();
        $notificationCount = (int) $dashboardNotifications->count();
    @endphp

    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'dashboard',
                'showFloatingAdminMenuButton' => false,
            ])

            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-7 xl:col-span-10">
                @include('admin.partials.header')

                <!-- System Feedback Alerts -->
                @if (!empty($searchFeedback))
                    <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-semibold text-amber-800">
                        {{ $searchFeedback }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 px-4 py-2.5 text-xs font-semibold text-sky-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($alertData)
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800">
                        {{ $alertData['text'] ?? 'Saved successfully.' }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Clean Page Header Bar -->
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            BrewLab Café · {{ $todayLabel }}
                        </p>
                        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">
                            Welcome back, {{ $displayName }}
                        </h1>
                        <p class="mt-0.5 text-sm text-[#7c6457]">
                            សង្ខេបការលក់ សាច់ប្រាក់ក្នុងថត និងស្ថានភាពហាងប្រចាំថ្ងៃ
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.orders.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#231b17] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            <x-icon name="receipt" class="h-3.5 w-3.5" />
                            <span>Manage Orders</span>
                        </a>
                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="coffee" class="h-3.5 w-3.5 text-[#b45309]" />
                            <span>Products</span>
                        </a>
                        <a href="{{ route('admin.reports') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="bar-chart-3" class="h-3.5 w-3.5 text-[#b45309]" />
                            <span>Reports</span>
                        </a>
                        <a href="{{ route('admin.settings.index') }}#shop"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="sliders" class="h-3.5 w-3.5 text-[#b45309]" />
                            <span>POS Rate · ៛{{ number_format($exchangeRate) }}</span>
                        </a>
                    </div>
                </div>

                <!-- Section 1: Today's Sales & Drawer Summary -->
                <section class="mb-6">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#7c6457]">
                            Today's Sales &amp; Payment Breakdown · សរុបការលក់ថ្ងៃនេះ
                        </h2>
                        <a href="{{ route('admin.orders.index') }}"
                            class="inline-flex items-center gap-1 text-xs font-bold text-[#b45309] hover:underline">
                            <span>View all orders</span>
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <!-- Hero Revenue Card -->
                        <article class="rounded-2xl bg-[#231b17] p-5 text-white shadow-xs">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-[#f5be8e]">
                                        <x-icon name="dollar-sign" class="h-4 w-4" />
                                    </span>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#cbbcb2]">Today's Revenue</p>
                                </div>
                                <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#f5be8e]">
                                    {{ number_format((int) ($dailySales['today_count'] ?? 0)) }} {{ Str::plural('order', (int) ($dailySales['today_count'] ?? 0)) }}
                                </span>
                            </div>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight tabular-nums text-white">
                                ${{ number_format($todayTotalUsd, 2) }}
                            </p>
                            <p class="mt-1 text-sm font-bold tabular-nums text-[#f5be8e]">
                                ៛{{ number_format($todayTotalKhr) }}
                            </p>
                            <p class="mt-3 border-t border-white/10 pt-2.5 text-xs font-semibold {{ ($dailySales['growth']['isPositive'] ?? true) ? 'text-emerald-300' : 'text-rose-300' }}">
                                {{ $dailySales['growth']['text'] ?? '+0.0% vs yesterday' }}
                            </p>
                        </article>

                        <!-- Cash Drawer Card -->
                        <article class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                        <x-icon name="banknote" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <p class="text-xs font-extrabold text-[#231b17]">Cash Drawer</p>
                                        <p class="text-[11px] text-[#8a7265]">សាច់ប្រាក់ក្នុងថត</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-emerald-700">
                                    {{ number_format((int) ($dailySales['cash_count'] ?? 0)) }} orders
                                </span>
                            </div>

                            <p class="mt-4 text-2xl font-extrabold tracking-tight tabular-nums text-[#231b17]">
                                ${{ number_format((float) ($dailySales['cash_total_usd'] ?? 0), 2) }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-[#f2e7df] pt-2.5 text-xs font-bold tabular-nums">
                                <span class="rounded-lg bg-[#faf7f4] px-2.5 py-1 text-[#4f3a2f]">
                                    USD ${{ number_format((float) ($dailySales['cash_usd'] ?? 0), 2) }}
                                </span>
                                <span class="rounded-lg bg-[#faf7f4] px-2.5 py-1 text-[#4f3a2f]">
                                    KHR ៛{{ number_format((int) ($dailySales['cash_khr'] ?? 0)) }}
                                </span>
                            </div>
                        </article>

                        <!-- Bakong KHQR Card -->
                        <article class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-[#d91f2a]">
                                        <x-icon name="qr-code" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <p class="text-xs font-extrabold text-[#231b17]">Bakong KHQR</p>
                                        <p class="text-[11px] text-[#8a7265]">ការទូទាត់តាមធនាគារ</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#b91c1c]">
                                    {{ number_format((int) ($dailySales['khqr_count'] ?? 0)) }} orders
                                </span>
                            </div>

                            <p class="mt-4 text-2xl font-extrabold tracking-tight tabular-nums text-[#231b17]">
                                ${{ number_format((float) ($dailySales['khqr_total_usd'] ?? 0), 2) }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-[#f2e7df] pt-2.5 text-xs font-bold tabular-nums">
                                <span class="rounded-lg bg-[#faf7f4] px-2.5 py-1 text-[#4f3a2f]">
                                    USD ${{ number_format((float) ($dailySales['khqr_usd'] ?? 0), 2) }}
                                </span>
                                <span class="rounded-lg bg-[#faf7f4] px-2.5 py-1 text-[#4f3a2f]">
                                    KHR ៛{{ number_format((int) ($dailySales['khqr_khr'] ?? 0)) }}
                                </span>
                            </div>
                        </article>
                    </div>
                </section>

                <!-- Section 2: Store Overview KPIs (Calm Uniform Cards) -->
                <section class="mb-6 grid grid-cols-2 gap-3.5 xl:grid-cols-4">
                    <a href="{{ route('admin.products.index') }}"
                        class="rounded-2xl border border-[#e8dbd0] bg-white p-4 transition-colors hover:border-[#d5bba8]">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Active Products</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff3e8] text-[#b45309]">
                                <x-icon name="coffee" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            {{ number_format((int) ($stats['activeProductsCount'] ?? 0)) }}
                        </p>
                        <p class="mt-1 text-xs font-semibold {{ ($stats['productsGrowth']['isPositive'] ?? true) ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $stats['productsGrowth']['text'] ?? '+0.0% vs last week' }}
                        </p>
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                        class="rounded-2xl border border-[#e8dbd0] bg-white p-4 transition-colors hover:border-[#d5bba8]">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Categories</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#f5efe9] text-[#5c4438]">
                                <x-icon name="layers" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            {{ number_format((int) ($stats['categoriesCount'] ?? 0)) }}
                        </p>
                        <p class="mt-1 text-xs text-[#8a7265]">Active menu groups</p>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-2xl border border-[#e8dbd0] bg-white p-4 transition-colors hover:border-[#d5bba8]">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Staff Team</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                                <x-icon name="users" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            {{ number_format($teamUsers) }}
                        </p>
                        <p class="mt-1 text-xs text-[#8a7265]">
                            {{ number_format((int) ($stats['adminsCount'] ?? 0)) }} admins · {{ number_format((int) ($stats['cashiersCount'] ?? 0)) }} cashiers
                        </p>
                    </a>

                    <a href="{{ route('admin.inventory.index') }}"
                        class="rounded-2xl border border-[#e8dbd0] bg-white p-4 transition-colors hover:border-[#d5bba8]">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Menu Value</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <x-icon name="wallet" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">
                            ${{ number_format((float) ($stats['inventoryValue'] ?? 0), 2) }}
                        </p>
                        <p class="mt-1 text-xs font-semibold {{ ($stats['inventoryGrowth']['isPositive'] ?? true) ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $stats['inventoryGrowth']['text'] ?? '+0.0% vs last month' }}
                        </p>
                    </a>
                </section>

                <!-- Section 3: Main Operations Grid -->
                <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
                    <!-- Left 8 Columns: Top Drinks + Attendance Table -->
                    <div class="space-y-6 xl:col-span-8">
                        <!-- Top Selling Drinks -->
                        <section class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#fff3e8] text-[#b45309]">
                                        <x-icon name="trending-up" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <h3 class="text-base font-extrabold text-[#231b17]">Top Selling Drinks</h3>
                                        <p class="text-xs text-[#7c6457]">ភេសជ្ជៈដែលលក់ដាច់ជាងគេតាមចំនួនកែវ</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.reports') }}"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#b45309] hover:underline">
                                    <span>Full Report</span>
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                </a>
                            </div>

                            @if ($topSellingDrinks->isNotEmpty())
                                <div class="space-y-3">
                                    @foreach ($topSellingDrinks as $drink)
                                        @php
                                            $pct = $topDrinkMaxQty > 0 ? round(((int) $drink->total_qty / $topDrinkMaxQty) * 100, 1) : 0;
                                        @endphp
                                        <div>
                                            <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                                                <div class="flex min-w-0 items-center gap-2">
                                                    <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-[#faf3ec] text-[10px] font-extrabold text-[#b45309]">
                                                        {{ $loop->iteration }}
                                                    </span>
                                                    <span class="truncate font-bold text-[#231b17]">{{ $drink->name }}</span>
                                                </div>
                                                <span class="shrink-0 font-bold tabular-nums text-[#5c4438]">
                                                    {{ number_format((int) $drink->total_qty) }} cups · <span class="text-[#b45309]">${{ number_format((float) $drink->total_sales, 2) }}</span>
                                                </span>
                                            </div>
                                            <div class="h-2 w-full overflow-hidden rounded-full bg-[#f4ece6]">
                                                <div class="h-full rounded-full bg-[#b45309]" style="width: {{ $pct }}%;"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border border-dashed border-[#e5d5c9] bg-[#fcfaf8] px-4 py-8 text-center">
                                    <p class="text-sm font-bold text-[#5c4438]">មិនទាន់មានទិន្នន័យការលក់នៅឡើយទេ</p>
                                    <p class="mt-1 text-xs text-[#8a7265]">Orders placed in Cashier POS will automatically rank here.</p>
                                </div>
                            @endif
                        </section>

                        <!-- Cashier Attendance Table -->
                        <section class="overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-2xs">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#f0e4db] px-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#f5efe9] text-[#5c4438]">
                                        <x-icon name="calendar-check" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <h3 class="text-base font-extrabold text-[#231b17]">Recent Cashier Attendance</h3>
                                        <p class="text-xs text-[#7c6457]">វត្តមានចូលបម្រើការងាររបស់ Cashier ថ្មីៗ</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.attendance.index') }}"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#b45309] hover:underline">
                                    <span>View all</span>
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                </a>
                            </div>

                            <div class="coffee-table-scroll overflow-x-auto">
                                <table class="min-w-full text-left text-xs">
                                    <thead class="border-b border-[#f0e4db] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                        <tr>
                                            <th class="px-5 py-3">Cashier</th>
                                            <th class="px-5 py-3">Email</th>
                                            <th class="px-5 py-3">Check-in Time</th>
                                            <th class="px-5 py-3 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#f2e7df]">
                                        @forelse ($attendanceRows as $attendance)
                                            <tr class="transition-colors hover:bg-[#fcfaf8]">
                                                <td class="px-5 py-3 font-bold text-[#231b17]">{{ $attendance['cashier_name'] }}</td>
                                                <td class="px-5 py-3 text-[#7c6457]">{{ $attendance['cashier_email'] }}</td>
                                                <td class="px-5 py-3 tabular-nums text-[#5c4438]">{{ $attendance['checked_in_at'] }}</td>
                                                <td class="px-5 py-3 text-right">
                                                    <span @class([
                                                        'inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold',
                                                        'bg-emerald-50 text-emerald-700 border border-emerald-200' => $attendance['is_new'],
                                                        'bg-[#f4ece6] text-[#6f5547]' => !$attendance['is_new'],
                                                    ])>
                                                        {{ $attendance['is_new'] ? 'New' : 'Recorded' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-5 py-8 text-center text-xs text-[#8a7265]">
                                                    No cashier attendance records yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    <!-- Right 4 Columns: Quick Panel, Team, Recent Products -->
                    <aside class="space-y-6 xl:col-span-4">
                        <!-- Quick Shortcuts -->
                        <section class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#fff3e8] text-[#b45309]">
                                    <x-icon name="sparkles" class="h-3.5 w-3.5" />
                                </span>
                                <h3 class="text-sm font-extrabold text-[#231b17]">Quick Shortcuts · ផ្លូវកាត់</h3>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2.5 text-xs">
                                <a href="{{ route('admin.orders.index') }}"
                                    class="rounded-xl border border-[#ece0d7] bg-[#fcfaf8] p-3 font-bold text-[#231b17] transition-colors hover:border-[#d5bba8] hover:bg-[#fff6ef]">
                                    <span class="mb-2 inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white text-[#5c4438] shadow-2xs">
                                        <x-icon name="receipt" class="h-3.5 w-3.5" />
                                    </span>
                                    <span class="block">Orders</span>
                                    <span class="mt-0.5 block text-[10px] font-medium text-[#8a7265]">Void &amp; Receipts</span>
                                </a>
                                <a href="{{ route('admin.inventory.index') }}"
                                    class="rounded-xl border border-[#ece0d7] bg-[#fcfaf8] p-3 font-bold text-[#231b17] transition-colors hover:border-[#d5bba8] hover:bg-[#fff6ef]">
                                    <span class="mb-2 inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white text-[#5c4438] shadow-2xs">
                                        <x-icon name="wallet" class="h-3.5 w-3.5" />
                                    </span>
                                    <span class="block">Inventory</span>
                                    <span class="mt-0.5 block text-[10px] font-medium text-[#8a7265]">Money In / Out</span>
                                </a>
                                <a href="{{ route('admin.settings.index') }}#shop"
                                    class="rounded-xl border border-[#ece0d7] bg-[#fcfaf8] p-3 font-bold text-[#231b17] transition-colors hover:border-[#d5bba8] hover:bg-[#fff6ef]">
                                    <span class="mb-2 inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white text-[#5c4438] shadow-2xs">
                                        <x-icon name="sliders" class="h-3.5 w-3.5" />
                                    </span>
                                    <span class="block">POS Rate</span>
                                    <span class="mt-0.5 block text-[10px] font-medium text-[#8a7265]">$1 = ៛{{ number_format($exchangeRate) }}</span>
                                </a>
                                <a href="{{ route('cashier.index') }}"
                                    class="rounded-xl border border-[#f2d4be] bg-[#fff4eb] p-3 font-bold text-[#9a450b] transition-colors hover:bg-[#fde8d7]">
                                    <span class="mb-2 inline-flex h-7 w-7 items-center justify-center rounded-lg bg-white text-[#b45309] shadow-2xs">
                                        <x-icon name="store" class="h-3.5 w-3.5" />
                                    </span>
                                    <span class="block">Cashier POS</span>
                                    <span class="mt-0.5 inline-flex items-center gap-1 text-[10px] font-medium text-[#b45309]">
                                        <span>Take orders</span>
                                        <x-icon name="arrow-right" class="h-3 w-3" />
                                    </span>
                                </a>
                            </div>
                        </section>

                        <!-- Team Members -->
                        <section class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                            <div class="mb-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-50 text-sky-700">
                                        <x-icon name="users" class="h-3.5 w-3.5" />
                                    </span>
                                    <h3 class="text-sm font-extrabold text-[#231b17]">Team Overview</h3>
                                </div>
                                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-[#b45309] hover:underline">Manage</a>
                            </div>

                            <div class="mb-3 flex flex-wrap gap-2">
                                @foreach ($roleRows as $roleRow)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#faf7f4] px-2.5 py-1 text-xs font-bold text-[#4f3a2f]">
                                        <span>{{ $roleRow['label'] }}</span>
                                        <span class="rounded bg-[#efe3da] px-1.5 py-0.5 text-[10px] tabular-nums text-[#231b17]">{{ $roleRow['count'] }}</span>
                                    </span>
                                @endforeach
                            </div>

                            <div class="space-y-2">
                                @forelse ($latestShoutouts as $member)
                                    @php
                                        $memberDisplayName = trim((string) ($member->first_name ?? '') . ' ' . (string) ($member->last_name ?? ''));
                                        $memberDisplayName = $memberDisplayName !== '' ? $memberDisplayName : (string) $member->name;
                                        $memberInitials = collect(explode(' ', $memberDisplayName))
                                            ->filter()
                                            ->map(fn(string $namePart): string => strtoupper(substr($namePart, 0, 1)))
                                            ->take(2)
                                            ->implode('');
                                        $memberAvatarUrl = $member->avatarUrl();
                                        $memberRoleLabel = str($member->role?->name ?? 'Team')->headline();
                                    @endphp
                                    <a href="{{ route('admin.users.index', ['search' => $memberDisplayName]) }}"
                                        class="flex items-center gap-2.5 rounded-xl border border-[#f0e4db] bg-[#fcfaf8] px-3 py-2 transition-colors hover:bg-[#fff6ef]">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#231b17] text-[11px] font-bold text-white">
                                            @if ($memberAvatarUrl)
                                                <img src="{{ $memberAvatarUrl }}" alt="{{ $memberDisplayName }}" class="h-full w-full object-cover">
                                            @else
                                                {{ $memberInitials !== '' ? $memberInitials : 'U' }}
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-xs font-bold text-[#231b17]">{{ $memberDisplayName }}</p>
                                            <p class="truncate text-[11px] text-[#8a7265]">{{ $memberRoleLabel }}</p>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-xs text-[#8a7265]">No other team members yet.</p>
                                @endforelse
                            </div>
                        </section>

                        <!-- Recent Products -->
                        <section class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                            <div class="mb-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#fff3e8] text-[#b45309]">
                                        <x-icon name="package" class="h-3.5 w-3.5" />
                                    </span>
                                    <h3 class="text-sm font-extrabold text-[#231b17]">Recent Products</h3>
                                </div>
                                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#b45309] hover:underline">View all</a>
                            </div>
                            <div class="divide-y divide-[#f2e7df]">
                                @forelse ($recentProducts->take(4) as $product)
                                    <div class="flex items-center justify-between gap-2 py-2.5 first:pt-0 last:pb-0">
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-[#231b17]">{{ $product->name }}</p>
                                            <p class="truncate text-[11px] text-[#8a7265]">
                                                {{ $product->category?->name ?? 'Uncategorized' }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 text-xs font-extrabold tabular-nums text-[#b45309]">
                                            ${{ number_format((float) $product->price, 2) }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="text-xs text-[#8a7265]">No products added yet.</p>
                                @endforelse
                            </div>
                        </section>
                    </aside>
                </div>
            </main>
        </div>
    </div>

    <script id="dashboard-chart-payload" type="application/json">@json($charts)</script>
@endsection
