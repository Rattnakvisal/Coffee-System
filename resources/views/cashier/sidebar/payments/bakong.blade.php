<div data-bakong data-create="{{ route('cashier.bakong.store', [], false) }}"
    data-resume="{{ session('bakong_payment_id') ? route('cashier.bakong.check', session('bakong_payment_id'), false) : '' }}"
    class="overflow-hidden rounded-2xl border border-[#efc9c6] bg-[#fffaf9] shadow-2xs">
    <!-- Sidebar Launcher Header -->
    <div class="flex items-center justify-between bg-[#d91f2a] px-3.5 py-2 text-white">
        <span class="text-xs font-black tracking-[0.16em]">KHQR</span>
        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold">
            Bakong · {{ config('payments.bakong.environment') === 'production' ? 'Live' : 'TEST' }}
        </span>
    </div>

    <!-- Sidebar Launcher Body -->
    <div class="space-y-2.5 p-3.5 text-center">
        <div class="flex items-center justify-center gap-3 text-left">
            <x-brand-logo :size="46" />
            <div class="min-w-0">
                <p class="break-words text-xs font-bold text-[#5c4438]">{{ config('payments.bakong.merchant_name') }}</p>
                <p data-digital-amount class="break-words text-2xl font-black tracking-tight tabular-nums text-[#2c221e]"></p>
            </div>
        </div>

        <p data-bakong-sidebar-hint class="text-[11px] leading-relaxed text-[#7c6457]">
            ចុច Generate ដើម្បីបង្ហាញ QR នៅកណ្តាលអេក្រង់។ ប្រព័ន្ធនឹងបញ្ជាក់ការទូទាត់ដោយស្វ័យប្រវត្តិ។
        </p>

        <!-- Active / Minimized Banner -->
        <div data-bakong-sidebar-active hidden class="space-y-2 rounded-xl border border-amber-200 bg-amber-50/90 p-2.5">
            <div class="flex items-center justify-center gap-1.5 text-[11px] font-extrabold text-amber-900">
                <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span>KHQR Active</span>
                <span data-bakong-sidebar-clock class="tabular-nums text-amber-700"></span>
            </div>
            <button type="button" data-bakong-reopen
                class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#d91f2a] px-3 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#b91c1c]">
                <x-icon name="qr-code" class="h-4 w-4" />
                <span>Show KHQR Center</span>
            </button>
        </div>

        <button type="button" data-bakong-start
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#d91f2a] px-3.5 py-3 text-xs font-bold text-white transition-colors hover:bg-[#b91c1c] disabled:cursor-not-allowed disabled:opacity-55">
            <x-icon name="qr-code" class="h-4 w-4" />
            <span>Generate KHQR</span>
        </button>
    </div>

    <!-- Centered KHQR Modal (teleported to document.body by bakong.js) -->
    <div data-bakong-modal hidden role="dialog" aria-modal="true" aria-labelledby="bakong-modal-title"
        class="fixed inset-0 z-[95] hidden items-center justify-center bg-[#1c1410]/70 p-4 backdrop-blur-sm">
        <div class="khqr-modal-card relative max-h-full w-full max-w-[400px] overflow-y-auto overscroll-contain rounded-[28px] bg-white shadow-2xl shadow-black/35">

            <!-- Modal Top KHQR Banner -->
            <div class="relative flex items-center justify-between bg-[#d91f2a] px-5 py-2.5 text-white">
                <div class="flex items-center gap-3">
                    <span class="grid place-items-center rounded-xl bg-white p-1">
                        <x-brand-logo full :size="52" />
                    </span>
                    <div>
                        <h3 id="bakong-modal-title" class="text-base font-black tracking-[0.14em] leading-none">KHQR</h3>
                        <p class="mt-0.5 text-[10px] font-semibold text-white/85">
                            Bakong · {{ config('payments.bakong.environment') === 'production' ? 'Live' : 'TEST' }}
                        </p>
                    </div>
                </div>
                <button type="button" data-bakong-minimize title="Hide temporarily"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/25"
                    aria-label="Minimize KHQR dialog">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>

            <!-- Pending / QR Stage View -->
            <div data-bakong-stage-pending class="p-5 sm:p-6">
                <!-- Merchant & Amount Header -->
                <div class="border-b border-dashed border-[#e5d5c9] pb-4 text-center">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#8a7265]">
                        {{ config('payments.bakong.merchant_name') }}
                    </p>
                    <p data-bakong-modal-amount class="mt-1 text-3xl font-black tracking-tight tabular-nums text-[#2c221e]"></p>
                    <p class="mt-1 text-[11px] font-medium text-[#8a7265]">ស្កេនដើម្បីទូទាត់ · Scan with any KHQR bank app</p>
                </div>

                <!-- QR Canvas Frame -->
                <div class="mt-5 flex flex-col items-center">
                    <div class="relative flex aspect-square w-full max-w-64 items-center justify-center rounded-2xl border-2 border-[#f2dedc] bg-white p-3 shadow-inner sm:max-w-72">
                        <!-- Loading Spinner -->
                        <div data-bakong-spinner class="flex flex-col items-center justify-center gap-3 text-center">
                            <span class="h-10 w-10 animate-spin rounded-full border-[3px] border-[#f4d3d0] border-t-[#d91f2a]"></span>
                            <p class="text-xs font-bold text-[#73594b]">កំពុងបង្កើត KHQR...</p>
                        </div>

                        <!-- Rendered QR Canvas -->
                        <canvas data-bakong-qr hidden class="h-full w-full rounded-lg bg-white"
                            aria-label="Scan this KHQR with a banking app"></canvas>
                    </div>

                    <!-- Countdown & Progress Bar -->
                    <div data-bakong-timer-wrap hidden class="mt-4 w-full max-w-72">
                        <div class="flex items-center justify-between text-[11px] font-bold">
                            <span class="text-[#8a7265]">Time remaining</span>
                            <span data-bakong-clock class="tabular-nums text-[#b91c1c]"></span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#f4e5e3]">
                            <div data-bakong-progress class="h-full rounded-full bg-[#d91f2a] transition-all duration-1000 ease-linear" style="width: 100%;"></div>
                        </div>
                    </div>

                    <!-- Live Status Message -->
                    <div data-bakong-status-box class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl border border-[#efe2d8] bg-[#faf6f2] px-3.5 py-2.5 text-center">
                        <span data-bakong-pulse class="h-2.5 w-2.5 shrink-0 rounded-full bg-amber-500 animate-pulse"></span>
                        <p data-bakong-message role="status" class="text-xs font-bold leading-snug text-[#5c4438]">
                            Generating KHQR…
                        </p>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="mt-4 space-y-2">
                    <button type="button" data-bakong-retry hidden
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#d91f2a] px-4 py-3 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#b91c1c] active:scale-[0.98] disabled:opacity-55">
                        <x-icon name="refresh-cw" class="h-4 w-4" />
                        <span data-bakong-retry-label>Retry verification</span>
                    </button>

                    <button type="button" data-bakong-cancel hidden
                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-[#e7d8cd] bg-white px-4 py-2.5 text-xs font-bold text-[#73594b] transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 disabled:opacity-55">
                        <span>Cancel Payment · បោះបង់ការទូទាត់</span>
                    </button>

                    <button type="button" data-bakong-close-error hidden
                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-[#e7d8cd] bg-white px-4 py-2.5 text-xs font-bold text-[#5c4438] transition hover:bg-[#faf6f2]">
                        <span>Close</span>
                    </button>
                </div>

                <p class="mt-3 text-center text-[10px] font-semibold tracking-wide text-[#9b8577]">
                    ABA · ACLEDA · Wing · Bakong · Other KHQR Apps
                </p>
            </div>

            <!-- Paid Success View -->
            <div data-bakong-stage-success hidden class="p-6 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50">
                    <x-icon name="check-circle" class="h-9 w-9" />
                </div>
                <h4 class="mt-4 text-lg font-black text-[#2c221e]">បានទទួលប្រាក់ជោគជ័យ!</h4>
                <p class="mt-1 text-xs font-semibold text-emerald-700">Payment Verified via Bakong</p>

                <div class="mt-4 space-y-1.5 rounded-2xl border border-emerald-200/80 bg-emerald-50/70 p-3.5 text-xs">
                    <div class="flex items-center justify-between text-emerald-900">
                        <span class="font-medium">Order Number</span>
                        <span data-bakong-success-order class="font-black tabular-nums"></span>
                    </div>
                    <div class="flex items-center justify-between text-emerald-900">
                        <span class="font-medium">Amount Paid</span>
                        <span data-bakong-success-amount class="font-black tabular-nums"></span>
                    </div>
                </div>

                <button type="button" data-bakong-done
                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-4 py-3.5 text-sm font-extrabold text-white shadow-md shadow-emerald-900/15 transition hover:bg-emerald-700 active:scale-[0.98]">
                    <x-icon name="check" class="h-4 w-4" />
                    <span>Done · New Order</span>
                </button>
            </div>
        </div>
    </div>
</div>
