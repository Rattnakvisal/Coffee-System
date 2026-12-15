@extends('layouts.app')

@section('content')
    @php
        $cashierRows = collect($cashierRows ?? []);
        $attendanceFeedback = session('status') ?: ($errors->has('attendance') ? $errors->first('attendance') : '');
        $attendanceFeedbackIsError = !session('status') && $errors->has('attendance');
    @endphp

    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            <!-- Mobile Overlay -->
            <div data-cashier-overlay class="fixed inset-0 z-40 hidden bg-[#1f1713]/50 backdrop-blur-xs lg:hidden"></div>

            <!-- Left Navigation Sidebar -->
            @include('cashier.sidebar.sidebar', ['activeCashierMenu' => 'attendance'])

            <!-- Main Workspace -->
            <main data-attendance-page
                class="custom-scrollbar bg-[#f8f5f1] p-4 sm:p-5 lg:col-span-6 lg:p-6 xl:col-span-7">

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

                <!-- Feedback Banner -->
                <div data-attendance-feedback @class([
                    'mb-4 flex items-center gap-3 rounded-xl border px-4 py-3 text-xs font-semibold',
                    'hidden' => $attendanceFeedback === '',
                    'border-emerald-200 bg-emerald-50 text-emerald-800' =>
                        $attendanceFeedback !== '' && !$attendanceFeedbackIsError,
                    'border-rose-200 bg-rose-50 text-rose-800' =>
                        $attendanceFeedback !== '' && $attendanceFeedbackIsError,
                ])>
                    <span>{{ $attendanceFeedback }}</span>
                </div>

                <!-- Page Header -->
                <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#b45309]">Cashier Shifts</p>
                        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#231b17]">Daily Attendance</h1>
                        <p class="mt-0.5 text-xs text-[#7c6457]">ចុះវត្តមានប្រចាំថ្ងៃដើម្បីបើកដំណើរការ POS</p>
                    </div>
                    <span class="rounded-full bg-[#efe5dc] px-3 py-1 text-xs font-bold tabular-nums text-[#5c4438]">
                        {{ number_format($cashierRows->count()) }} {{ Str::plural('Cashier', $cashierRows->count()) }}
                    </span>
                </div>

                <!-- Attendance Card Section -->
                <section class="overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-2xs">
                    <div class="coffee-table-scroll overflow-x-auto">
                        <table class="min-w-[660px] w-full text-left text-xs">
                            <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                <tr>
                                    <th class="px-4 py-3.5">Cashier Staff</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-4 py-3.5">Check-In</th>
                                    <th class="px-4 py-3.5">Date</th>
                                    <th class="px-4 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2e7df]">
                                @forelse ($cashierRows as $row)
                                    @php
                                        $cashier = $row['cashier'] ?? null;
                                        $todayAttendance = $row['todayAttendance'] ?? null;
                                        $isChecked = $todayAttendance !== null;
                                        $cashierName = (string) ($row['name'] ?? '-');
                                        $avatarInitial = strtoupper(substr($cashierName, 0, 1));
                                    @endphp
                                    <tr data-attendance-card data-cashier-id="{{ (int) ($cashier?->id ?? 0) }}"
                                        class="align-middle transition-colors hover:bg-[#fcfaf8] {{ $isChecked ? 'bg-emerald-50/25' : 'bg-white' }}">
                                        <td class="px-4 py-3.5">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <span data-attendance-avatar-badge
                                                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold {{ $isChecked ? 'bg-emerald-100 text-emerald-800' : 'bg-[#fff1e6] text-[#b45309]' }}">
                                                    {{ $avatarInitial !== '' ? $avatarInitial : 'C' }}
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-bold text-[#231b17]">{{ $cashierName }}</p>
                                                    <p class="truncate text-[11px] text-[#8a7265]">{{ (string) ($row['email'] ?? '-') }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span data-attendance-status-badge
                                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $isChecked ? 'border border-emerald-200 bg-emerald-50 text-emerald-700' : 'border border-amber-200 bg-amber-50 text-amber-800' }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $isChecked ? 'bg-emerald-600' : 'bg-amber-600' }}"></span>
                                                {{ $isChecked ? 'Checked In' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <p data-attendance-time class="font-bold tabular-nums text-[#231b17]">
                                                {{ $todayAttendance?->checked_in_at?->format('H:i:s') ?? '--:--:--' }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <p data-attendance-date class="font-semibold tabular-nums text-[#5c4438]">
                                                {{ $todayAttendance?->attended_on?->format('d M Y') ?? now()->format('d M Y') }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <form method="POST" action="{{ route('cashier.attendance.check') }}"
                                                class="js-attendance-check-form flex justify-end">
                                                @csrf
                                                <input type="hidden" name="redirect" value="attendance">
                                                <input type="hidden" name="cashier_id"
                                                    value="{{ (int) ($cashier?->id ?? 0) }}">
                                                <button type="submit" data-attendance-submit
                                                    @disabled($isChecked || !$cashier)
                                                    class="inline-flex min-w-36 items-center justify-center rounded-xl px-4 py-2 text-xs font-bold text-white transition-colors disabled:cursor-not-allowed {{ $isChecked ? 'bg-emerald-600 opacity-90' : 'bg-[#231b17] hover:bg-[#3a2d26]' }}">
                                                    <span data-attendance-submit-label>
                                                        {{ $isChecked ? '✓ Checked In' : 'Check Attendance' }}
                                                    </span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center text-xs text-[#8a7265]">
                                            No cashier records found for today.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>

            <!-- Right Cart Sidebar -->
            @include('cashier.sidebar.cart', ['activeCashierMenu' => 'cart'])
        </div>
    </div>
@endsection
