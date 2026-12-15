<div class="overflow-hidden rounded-xl border border-[#efd4d1] bg-[#fffaf9]">
    <div class="flex items-center justify-between bg-[#b91c1c] px-3 py-2 text-white">
        <span class="text-xs font-black tracking-widest">KHQR</span><span class="text-[10px]">Bakong</span>
    </div>
    <div class="p-3 text-center">
        <p class="truncate text-xs font-bold text-[#2c221e]">{{ config('payments.khqr.merchant_name') }}</p>
        <p data-digital-amount class="mt-1 text-2xl font-black text-[#2c221e]">៛{{ number_format($totalKhr) }}</p>
        @foreach (['KHR' => 'khr_image', 'USD' => 'usd_image'] as $currency => $imageKey)
            <div data-qr-currency="{{ $currency }}" @if ($currency === 'USD') hidden @endif>
                @if ($image = config('payments.khqr.'.$imageKey))
                    <img src="{{ $image }}" alt="{{ $currency }} KHQR for {{ config('payments.khqr.merchant_name') }}"
                        class="mx-auto mt-3 max-h-52 max-w-full rounded-lg object-contain">
                    <p class="mt-2 text-[10px] text-[#8a7265]">Scan with a KHQR-supported banking app.</p>
                @else
                    <div class="mt-3 flex items-center gap-2.5 rounded-lg border border-dashed border-[#e8c9c3] bg-white p-3 text-left">
                        <x-icon name="qr-code" class="h-6 w-6 shrink-0 text-[#b91c1c]" />
                        <p class="text-[11px] leading-relaxed text-[#73594b]">Ask the customer to scan the shop's <strong>{{ $currency }} KHQR stand</strong> and enter the amount above.</p>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
<p class="mt-2 text-center text-[10px] text-[#8a7265]">ABA · ACLEDA · Wing · other KHQR apps</p>
