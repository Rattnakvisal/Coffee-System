<div data-manual-khqr class="overflow-hidden rounded-2xl border border-[#efc9c6] bg-[#fffaf9] shadow-2xs">
    <div class="flex items-center justify-between bg-[#d91f2a] px-3.5 py-2 text-white">
        <span class="text-xs font-black tracking-[0.16em]">KHQR</span>
        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold">Bakong</span>
    </div>
    <div class="space-y-2.5 p-3.5 text-center">
        <p class="truncate text-xs font-bold text-[#5c4438]">{{ config('payments.khqr.merchant_name') }}</p>
        <p data-digital-amount class="text-2xl font-black tracking-tight tabular-nums text-[#2c221e]">៛{{ number_format($totalKhr) }}</p>

        @foreach (['KHR' => 'khr_image', 'USD' => 'usd_image'] as $currency => $imageKey)
            <div data-qr-currency="{{ $currency }}" @if ($currency === 'USD') hidden @endif>
                @if ($image = config('payments.khqr.'.$imageKey))
                    <img src="{{ $image }}" alt="{{ $currency }} KHQR for {{ config('payments.khqr.merchant_name') }}"
                        class="mx-auto mt-1 max-h-44 max-w-full rounded-xl border border-[#f2dedc] bg-white p-1.5 object-contain">
                @else
                    <div class="mt-1 flex items-center gap-2.5 rounded-xl border border-dashed border-[#e8c9c3] bg-white p-3 text-left">
                        <x-icon name="qr-code" class="h-6 w-6 shrink-0 text-[#d91f2a]" />
                        <p class="text-[11px] leading-relaxed text-[#73594b]">
                            Ask the customer to scan the shop's <strong>{{ $currency }} KHQR stand</strong> and pay the amount above.
                        </p>
                    </div>
                @endif
            </div>
        @endforeach

        <button type="button" data-manual-khqr-open
            class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#d91f2a] px-3 py-2.5 text-xs font-extrabold text-white shadow-xs transition hover:bg-[#b91c1c] active:scale-[0.98]">
            <x-icon name="qr-code" class="h-4 w-4" />
            <span>Show KHQR Center</span>
        </button>
    </div>

    <!-- Centered Manual KHQR Modal (teleported to document.body) -->
    <div data-manual-khqr-modal hidden role="dialog" aria-modal="true" aria-label="KHQR payment display"
        class="fixed inset-0 z-[95] hidden items-center justify-center bg-[#1c1410]/70 p-4 backdrop-blur-sm">
        <div class="khqr-modal-card relative w-full max-w-[390px] overflow-hidden rounded-[28px] bg-white shadow-2xl shadow-black/35">
            <div class="flex items-center justify-between bg-[#d91f2a] px-5 py-4 text-white">
                <div>
                    <h3 class="text-base font-black tracking-[0.14em] leading-none">KHQR</h3>
                    <p class="mt-0.5 text-[10px] font-semibold text-white/85">Bakong · Merchant QR</p>
                </div>
                <button type="button" data-manual-khqr-close
                    class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/25"
                    aria-label="Close KHQR dialog">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
            <div class="p-6 text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-[#8a7265]">{{ config('payments.khqr.merchant_name') }}</p>
                <p data-manual-khqr-modal-amount class="mt-1 text-3xl font-black tracking-tight tabular-nums text-[#2c221e]">៛{{ number_format($totalKhr) }}</p>
                <div class="mt-4">
                    @foreach (['KHR' => 'khr_image', 'USD' => 'usd_image'] as $currency => $imageKey)
                        <div data-modal-qr-currency="{{ $currency }}" @if ($currency === 'USD') hidden @endif>
                            @if ($image = config('payments.khqr.'.$imageKey))
                                <img src="{{ $image }}" alt="{{ $currency }} KHQR for {{ config('payments.khqr.merchant_name') }}"
                                    class="mx-auto max-h-64 max-w-full rounded-2xl border-2 border-[#f2dedc] bg-white p-2 object-contain">
                            @else
                                <div class="rounded-2xl border-2 border-dashed border-[#e8c9c3] bg-[#fffaf9] p-5 text-center">
                                    <x-icon name="qr-code" class="mx-auto h-12 w-12 text-[#d91f2a]" />
                                    <p class="mt-3 text-xs font-bold text-[#5c4438]">
                                        Use the counter's {{ $currency }} KHQR stand
                                    </p>
                                    <p class="mt-1 text-[11px] text-[#8a7265]">
                                        Customer enters the exact amount displayed above.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <button type="button" data-manual-khqr-close
                    class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-[#2c221e] px-4 py-3 text-xs font-extrabold text-white transition hover:bg-[#43332c]">
                    Close · បិទផ្ទាំង QR
                </button>
                <p class="mt-3 text-[10px] font-semibold text-[#9b8577]">ABA · ACLEDA · Wing · other KHQR apps</p>
            </div>
        </div>
    </div>
</div>
<p class="mt-2 text-center text-[10px] font-medium text-[#8a7265]">ABA · ACLEDA · Wing · other KHQR apps</p>
