@php($bakongEnabled = config('payments.bakong.enabled'))
<form method="POST" action="{{ route('cashier.order.place') }}" class="js-place-order-form space-y-3.5"
    data-order-total="{{ number_format($cartTotal, 2, '.', '') }}" data-exchange-rate="{{ $exchangeRate }}"
    data-cart-empty="{{ $cartItems->isEmpty() ? '1' : '0' }}">
    @csrf
    <input type="hidden" name="exchange_rate" value="{{ $exchangeRate }}">

    <fieldset class="min-w-0 space-y-3.5 disabled:opacity-55" @disabled($cartItems->isEmpty())>
        <legend class="sr-only">Payment / ការទូទាត់</legend>

        <!-- Segmented Payment Method Bar -->
        <div>
            <div class="mb-2 flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#6f5547]">Payment</span>
                <span class="text-[11px] font-medium text-[#8a7265]">វិធីទូទាត់ប្រាក់</span>
            </div>
            <div class="grid grid-cols-2 gap-1 rounded-xl bg-[#f3ece6] p-1">
                @foreach ([['cash', 'banknote', 'Cash', 'សាច់ប្រាក់'], ['qr', 'qr-code', 'KHQR', 'បាគង QR']] as [$value, $icon, $label, $subtitle])
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="{{ $value }}" class="peer sr-only" @checked($value === 'cash')>
                        <span class="payment-option-card">
                            <x-icon :name="$icon" class="h-4 w-4 shrink-0" />
                            <span class="text-left leading-tight">
                                <span class="block text-xs font-extrabold">{{ $label }}</span>
                                <span class="block text-[10px] font-medium opacity-75">{{ $subtitle }}</span>
                            </span>
                        </span>
                    </label>
                @endforeach
                @if (app(\App\Services\PosPaymentService::class)->cardEnabled())
                    <label class="payment-option col-span-2">
                        <input type="radio" name="payment_method" value="card" class="peer sr-only">
                        <span class="payment-option-card">
                            <x-icon name="credit-card" class="h-4 w-4 shrink-0" />
                            <span class="text-xs font-extrabold">Card Terminal</span>
                        </span>
                    </label>
                @endif
            </div>
        </div>

        <!-- Cash Tender Panel -->
        <fieldset data-cash-panel class="min-w-0 space-y-3 rounded-2xl border border-[#ece0d7] bg-[#fcfaf8] p-3.5">
            <legend class="sr-only">Cash received</legend>

            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-semibold text-[#6f5547]">ទទួលប្រាក់ · USD ឬ រៀល</span>
                <button type="button" data-cash-clear
                    class="text-[11px] font-bold text-[#9a7f70] transition-colors hover:text-rose-600">
                    Clear
                </button>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <div class="mb-1 flex items-center justify-between gap-1">
                        <label for="cash-usd" class="payment-label">USD ($)</label>
                        <button type="button" data-exact="USD" class="payment-exact-pill">Exact</button>
                    </div>
                    <div class="relative">
                        <span class="payment-currency-symbol">$</span>
                        <input id="cash-usd" name="amount_received" type="number" min="0" max="999999.99" step="0.01"
                            inputmode="decimal" placeholder="0.00" class="payment-input pl-7 tabular-nums" data-cash-usd>
                    </div>
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between gap-1">
                        <label for="cash-khr" class="payment-label">រៀល (៛)</label>
                        <button type="button" data-exact="KHR" class="payment-exact-pill">Exact</button>
                    </div>
                    <div class="relative">
                        <span class="payment-currency-symbol">៛</span>
                        <input id="cash-khr" name="amount_received_khr" type="number" min="0" max="999999999" step="1"
                            inputmode="numeric" placeholder="0" class="payment-input pl-7 tabular-nums" data-cash-khr>
                    </div>
                </div>
            </div>

            <!-- Quick Denomination Buttons -->
            <div class="grid grid-cols-4 gap-1.5" aria-label="Quick cash amounts">
                @foreach ([
                    ['USD', 1, '$1'],
                    ['USD', 5, '$5'],
                    ['USD', 10, '$10'],
                    ['USD', 20, '$20'],
                    ['KHR', 5000, '៛5k'],
                    ['KHR', 10000, '៛10k'],
                    ['KHR', 20000, '៛20k'],
                    ['KHR', 50000, '៛50k'],
                ] as [$currency, $amount, $label])
                    <button type="button" data-cash-quick="{{ $currency }}" data-amount="{{ $amount }}"
                        class="payment-quick tabular-nums">{{ $label }}</button>
                @endforeach
            </div>

            <!-- Status-Driven Change Calculator -->
            <div data-cash-summary-box class="rounded-xl border border-[#e7d8cd] bg-[#faf6f2] p-3 transition-colors" aria-live="polite" aria-atomic="true">
                <div class="flex items-center justify-between gap-2 text-[11px] text-[#7c6457]">
                    <span>Cash received</span>
                    <span data-cash-equivalent class="font-bold tabular-nums text-[#231b17]">$0.00</span>
                </div>
                <div class="mt-2 flex items-center justify-between gap-2 border-t border-black/5 pt-2">
                    <div>
                        <label for="change-currency" class="block text-[11px] font-bold text-[#5c4438]">ប្រាក់អាប់ / Change</label>
                        <p data-change-amount class="text-xl font-extrabold leading-tight tracking-tight tabular-nums text-[#231b17]">៛0</p>
                    </div>
                    <select id="change-currency" name="change_currency"
                        class="rounded-lg border border-[#e2d1c4] bg-white px-2.5 py-1.5 text-[11px] font-bold text-[#4f3a2f] outline-none focus:border-[#b45309]"
                        data-change-currency>
                        <option value="KHR">KHR ៛</option>
                        <option value="USD">USD $</option>
                    </select>
                </div>
                <p data-cash-status class="mt-1.5 text-[11px] font-medium leading-relaxed text-[#7c6457]">Enter the customer's cash to continue.</p>
            </div>
        </fieldset>

        <!-- Digital / KHQR / Card Panel -->
        <fieldset data-digital-panel class="min-w-0 space-y-3" hidden disabled>
            <legend class="sr-only">Verify electronic payment</legend>
            <div data-khqr-panel>
                <div class="mb-2.5 flex items-center justify-between gap-2 rounded-xl border border-[#ece0d7] bg-[#fcfaf8] px-3 py-2">
                    <label for="payment-currency" class="payment-label">រូបិយប័ណ្ណ · Currency</label>
                    <select id="payment-currency" name="payment_currency" data-payment-currency
                        class="rounded-lg border border-[#e2d1c4] bg-white px-2.5 py-1 text-xs font-bold text-[#231b17] outline-none focus:border-[#d91f2a]">
                        <option value="KHR">KHR ៛ (រៀល)</option>
                        <option value="USD" @selected($bakongEnabled && config('payments.bakong.currency') === 'USD')>USD $ (ដុល្លារ)</option>
                    </select>
                </div>
                @if ($bakongEnabled)
                    @include('cashier.sidebar.payments.bakong')
                @else
                    @include('cashier.sidebar.payments.manual-khqr')
                @endif
            </div>

            <div data-card-panel hidden class="rounded-xl border border-[#ece0d7] bg-[#fcfaf8] p-3 text-xs leading-relaxed text-[#5c4438]">
                Collect <strong class="tabular-nums">${{ number_format($cartTotal, 2) }}</strong> on the card terminal, then enter its transaction reference.
            </div>

            <fieldset data-manual-payment class="min-w-0 space-y-2.5 rounded-2xl border border-[#ece0d7] bg-[#fcfaf8] p-3.5">
                <div>
                    <label for="payment-reference" class="payment-label">Transaction reference <span class="text-rose-600">*</span></label>
                    <input id="payment-reference" name="payment_reference" type="text" maxlength="100" autocomplete="off"
                        placeholder="From merchant transaction history" data-payment-reference class="payment-input mt-1 px-3" required>
                </div>
                <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50/70 p-2.5">
                    <input type="checkbox" name="payment_confirmed" value="1" data-payment-confirmed required class="mt-0.5 h-4 w-4 shrink-0 accent-emerald-700">
                    <span class="text-[11px] leading-relaxed text-emerald-900">
                        <strong class="block font-bold">បានទទួលប្រាក់ · Payment received</strong>
                        Verified amount &amp; reference in the shop's bank app.
                    </span>
                </label>
            </fieldset>
        </fieldset>
    </fieldset>

    <p data-place-order-feedback role="status" aria-live="polite" class="hidden rounded-xl px-3.5 py-2.5 text-xs font-semibold leading-relaxed"></p>

    <button type="submit" data-place-order
        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#b45309] py-3.5 text-sm font-bold text-white shadow-xs transition-colors hover:bg-[#964307] disabled:cursor-not-allowed disabled:opacity-45"
        @disabled($cartItems->isEmpty())>
        <x-icon name="check-circle" class="h-4 w-4" />
        <span data-place-order-label>Complete cash sale</span>
    </button>
</form>
