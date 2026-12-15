@extends('layouts.app')

@section('content')
    @php
        $search = (string) ($search ?? '');
        $date = (string) ($date ?? '');
        $todayRows = collect($todayRows ?? []);
        $totalCashiers = (int) ($totalCashiers ?? 0);
        $checkedTodayCount = (int) ($checkedTodayCount ?? 0);
        $pendingTodayCount = (int) ($pendingTodayCount ?? 0);
        $checkedPercent = $totalCashiers > 0 ? ($checkedTodayCount / $totalCashiers) * 100 : 0;
        $pendingPercent = $totalCashiers > 0 ? ($pendingTodayCount / $totalCashiers) * 100 : 0;
    @endphp

    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'attendance',
                'showFloatingAdminMenuButton' => false,
            ])

            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-7 xl:col-span-10">
                @include('admin.partials.header')

                <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-[#fff1e6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            <x-icon name="calendar-check" class="h-3.5 w-3.5" />
                            <span>Cashier Attendance</span>
                        </p>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">
                            Attendance Overview
                        </h1>
                        <p class="mt-1 text-sm text-[#7c6457]">
                            {{ now()->format('l, M d, Y') }} · វត្តមានប្រចាំថ្ងៃ និងប្រវត្តិចូលបម្រើការងារ
                        </p>
                    </div>

                    <a href="{{ route('admin.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                        <x-icon name="arrow-left" class="h-3.5 w-3.5 text-[#8a7265]" />
                        <span>Dashboard</span>
                    </a>
                </header>

                <!-- KPI Strip -->
                <section class="grid grid-cols-2 gap-3.5 xl:grid-cols-4">
                    <article class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Today</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#f5efe9] text-[#5c4438]">
                                <x-icon name="calendar" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">{{ now()->format('d M Y') }}</p>
                        <p class="mt-1 text-xs text-[#8a7265]">{{ now()->format('l') }}</p>
                    </article>

                    <article class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Total Cashiers</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                                <x-icon name="users" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">{{ number_format($totalCashiers) }}</p>
                        <p class="mt-1 text-xs text-[#8a7265]">Active cashier accounts</p>
                    </article>

                    <article class="rounded-2xl border border-emerald-200/80 bg-emerald-50/40 p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Checked Today</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100/80 text-emerald-700">
                                <x-icon name="check-circle" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">{{ number_format($checkedTodayCount) }}</p>
                        <p class="mt-1 text-xs font-semibold text-emerald-700">{{ number_format($checkedPercent, 1) }}% checked in</p>
                    </article>

                    <article class="rounded-2xl border border-amber-200/80 bg-amber-50/40 p-5 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Pending</p>
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100/80 text-amber-800">
                                <x-icon name="clock" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#231b17]">{{ number_format($pendingTodayCount) }}</p>
                        <p class="mt-1 text-xs font-semibold text-amber-800">{{ number_format($pendingPercent, 1) }}% waiting</p>
                    </article>
                </section>

                <section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
                    <!-- Today Live Status -->
                    <section class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs xl:col-span-5">
                        <div class="mb-4 flex items-center justify-between gap-2 border-b border-[#f0e4db] pb-3.5">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#fff3e8] text-[#b45309]">
                                    <x-icon name="users" class="h-4 w-4" />
                                </span>
                                <div>
                                    <h2 class="text-base font-extrabold text-[#231b17]">Today Status</h2>
                                    <p class="text-xs text-[#7c6457]">ស្ថានភាពវត្តមានបុគ្គលិកថ្ងៃនេះ</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-[#fff1e6] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#b45309]">
                                {{ number_format($todayRows->count()) }} cashiers
                            </span>
                        </div>

                        <div class="space-y-3 xl:max-h-[48rem] xl:overflow-y-auto xl:pr-1 custom-scrollbar">
                            @forelse ($todayRows as $row)
                                @php
                                    $cashierName = (string) ($row['cashier_name'] ?? 'Cashier');
                                    $initial = strtoupper(substr($cashierName, 0, 1));
                                @endphp
                                <article class="rounded-xl border border-[#ece0d7] bg-[#fcfaf8] p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold {{ $row['is_checked'] ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $initial !== '' ? $initial : 'C' }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold text-[#231b17]">{{ $cashierName }}</p>
                                                <p class="truncate text-xs text-[#8a7265]">{{ $row['cashier_email'] }}</p>
                                            </div>
                                        </div>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $row['is_checked'] ? 'border border-emerald-200 bg-emerald-50 text-emerald-700' : 'border border-amber-200 bg-amber-50 text-amber-800' }}">
                                            {{ $row['is_checked'] ? 'Checked' : 'Pending' }}
                                        </span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-2 gap-2.5">
                                        <div class="rounded-lg border border-[#efe3da] bg-white px-3 py-2">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#8a7265]">Check-In Time</p>
                                            <p class="mt-0.5 text-xs font-extrabold tabular-nums text-[#231b17]">
                                                {{ $row['checked_in_at']?->format('H:i:s') ?? '--:--:--' }}
                                            </p>
                                        </div>
                                        <div class="rounded-lg border border-[#efe3da] bg-white px-3 py-2">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#8a7265]">State</p>
                                            <p class="mt-0.5 text-xs font-bold {{ $row['is_checked'] ? 'text-emerald-700' : 'text-amber-700' }}">
                                                {{ $row['is_checked'] ? 'Recorded' : 'Waiting' }}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <p class="rounded-xl border border-dashed border-[#e5d5c9] bg-[#fcfaf8] px-4 py-8 text-center text-xs text-[#8a7265]">
                                    No cashier users found.
                                </p>
                            @endforelse
                        </div>
                    </section>

                    <!-- Attendance History Table -->
                    <section class="rounded-2xl border border-[#e8dbd0] bg-white p-5 shadow-2xs xl:col-span-7">
                        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#f5efe9] text-[#5c4438]">
                                    <x-icon name="history" class="h-4 w-4" />
                                </span>
                                <div>
                                    <h2 class="text-base font-extrabold text-[#231b17]">Attendance History</h2>
                                    <p class="text-xs text-[#7c6457]">ប្រវត្តិវត្តមានតាមឈ្មោះ និងកាលបរិច្ឆេទ</p>
                                </div>
                            </div>

                            <form method="GET" action="{{ route('admin.attendance.index') }}"
                                class="grid w-full grid-cols-1 gap-2 sm:grid-cols-4 sm:items-end">
                                <div class="sm:col-span-2">
                                    <label for="attendance_search" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">Search</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#9b8274]">
                                            <x-icon name="search" class="h-3.5 w-3.5" />
                                        </span>
                                        <input id="attendance_search" type="text" name="search" value="{{ $search }}"
                                            placeholder="Cashier name or email"
                                            class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] py-2 pl-9 pr-3 text-xs font-medium text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                    </div>
                                </div>
                                <div>
                                    <label for="attendance_date" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">Date</label>
                                    <input id="attendance_date" type="date" name="date" value="{{ $date }}"
                                        class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-semibold text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                </div>
                                <div class="flex gap-1.5">
                                    <button type="submit"
                                        class="inline-flex flex-1 items-center justify-center gap-1 rounded-xl bg-[#231b17] px-3 py-2 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                                        <x-icon name="filter" class="h-3.5 w-3.5" />
                                        <span>Apply</span>
                                    </button>
                                    <a href="{{ route('admin.attendance.index') }}"
                                        class="inline-flex items-center justify-center gap-1 rounded-xl border border-[#e5d5c9] bg-white px-3 py-2 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]"
                                        title="Reset filters">
                                        <x-icon name="rotate-ccw" class="h-3.5 w-3.5" />
                                        <span>Reset</span>
                                    </a>
                                </div>
                            </form>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-[#ece0d7] bg-white">
                            <div class="coffee-table-scroll overflow-x-auto">
                                <table class="min-w-full text-left text-xs">
                                    <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                        <tr>
                                            <th class="px-4 py-3">Cashier</th>
                                            <th class="px-4 py-3">Date</th>
                                            <th class="px-4 py-3">Check-In</th>
                                            <th class="px-4 py-3">Notified</th>
                                            <th class="px-4 py-3 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#f2e7df]">
                                        @forelse ($attendanceRows as $attendance)
                                            @php
                                                $cashier = $attendance->cashier;
                                                $cashierName = trim((string) ($cashier?->first_name ?? '') . ' ' . (string) ($cashier?->last_name ?? ''));
                                                $cashierName = $cashierName !== '' ? $cashierName : (string) ($cashier?->name ?? 'Cashier');
                                                $initial = strtoupper(substr($cashierName, 0, 1));
                                            @endphp
                                            <tr class="align-middle transition-colors hover:bg-[#fcfaf8]">
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#fff1e6] text-xs font-extrabold text-[#b45309]">
                                                            {{ $initial !== '' ? $initial : 'C' }}
                                                        </span>
                                                        <div class="min-w-0">
                                                            <p class="truncate font-bold text-[#231b17]">{{ $cashierName }}</p>
                                                            <p class="truncate text-[11px] text-[#8a7265]">{{ $cashier?->email ?? '-' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <p class="font-semibold tabular-nums text-[#231b17]">{{ $attendance->attended_on?->format('d M Y') ?? '-' }}</p>
                                                    <p class="text-[11px] text-[#8a7265]">{{ $attendance->attended_on?->format('l') ?? '' }}</p>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <p class="font-bold tabular-nums text-[#231b17]">{{ $attendance->checked_in_at?->format('H:i:s') ?? '-' }}</p>
                                                    <p class="text-[11px] tabular-nums text-[#8a7265]">{{ $attendance->checked_in_at?->format('d/m/Y') ?? '' }}</p>
                                                </td>
                                                <td class="px-4 py-3">
                                                    @if ($attendance->admin_notified_at)
                                                        <p class="font-semibold tabular-nums text-emerald-700">{{ $attendance->admin_notified_at->format('d M Y') }}</p>
                                                        <p class="text-[11px] tabular-nums text-emerald-600">{{ $attendance->admin_notified_at->format('H:i') }}</p>
                                                    @else
                                                        <p class="font-semibold text-amber-700">Pending</p>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $attendance->admin_notified_at ? 'border border-emerald-200 bg-emerald-50 text-emerald-700' : 'border border-amber-200 bg-amber-50 text-amber-800' }}">
                                                        {{ $attendance->admin_notified_at ? 'Completed' : 'Waiting' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-10 text-center text-xs text-[#8a7265]">
                                                    No attendance records found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if ($attendanceRows->hasPages())
                            <div class="mt-4 border-t border-[#f0e4db] pt-3">
                                {{ $attendanceRows->links() }}
                            </div>
                        @endif
                    </section>
                </section>
            </main>
        </div>
    </div>
@endsection
