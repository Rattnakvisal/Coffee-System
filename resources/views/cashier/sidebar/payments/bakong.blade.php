<div data-bakong data-create="{{ route('cashier.bakong.store', [], false) }}"
    data-resume="{{ session('bakong_payment_id') ? route('cashier.bakong.check', session('bakong_payment_id'), false) : '' }}"
    class="overflow-hidden rounded-xl border border-[#efd4d1] bg-[#fffaf9]">
    <div class="flex items-center justify-between bg-[#b91c1c] px-3 py-2 text-white">
        <span class="text-xs font-black tracking-widest">KHQR</span>
        <span class="text-[11px] font-semibold">Bakong · {{ config('payments.bakong.environment') === 'production' ? 'Live' : 'TEST' }}</span>
    </div>
    <div class="space-y-2 p-3 text-center">
        <p class="break-words text-xs font-bold text-[#2c221e]">{{ config('payments.bakong.merchant_name') }}</p>
        <p data-digital-amount class="text-2xl font-black text-[#2c221e]"></p>
        <canvas data-bakong-qr hidden class="mx-auto h-auto w-full max-w-64 rounded-lg bg-white"
            aria-label="Scan this KHQR with a banking app"></canvas>
        <p data-bakong-clock class="text-xs font-bold tabular-nums text-[#73594b]"></p>
        <p data-bakong-message role="status" class="text-xs leading-relaxed text-[#73594b]">
            Generate a code for this order. The sale completes automatically after payment.
        </p>
        <button type="button" data-bakong-start class="w-full rounded-xl bg-[#b91c1c] px-3 py-3 text-xs font-bold text-white disabled:opacity-60">
            Generate KHQR
        </button>
        <button type="button" data-bakong-cancel hidden class="payment-text-button">Cancel payment</button>
    </div>
</div>
