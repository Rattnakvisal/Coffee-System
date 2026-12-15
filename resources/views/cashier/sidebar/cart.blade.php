@php
    $cartItems = collect($cartItems ?? []);
    $cartSubtotal = (float) ($cartSubtotal ?? 0);
    $cartDiscount = (float) ($cartDiscount ?? 0);
    $cartTotal = (float) ($cartTotal ?? 0);
    $itemCount = $cartItems->sum('qty');
    $exchangeRate = app(\App\Services\PosPaymentService::class)->exchangeRate();
    $totalKhr = (int) ceil(round($cartTotal * 100) * $exchangeRate / 100);
@endphp

<aside data-cashier-cart
    data-cart-item-count="{{ $itemCount }}"
    data-cart-total="{{ number_format($cartTotal, 2, '.', '') }}"
    class="custom-scrollbar translate-x-full overflow-y-auto border-l border-[#e6d7cc] bg-white transition-transform duration-200 ease-out max-lg:fixed max-lg:inset-y-0 max-lg:right-0 max-lg:z-50 max-lg:w-[90vw] max-lg:max-w-[410px] max-lg:shadow-[-16px_0_48px_rgba(35,27,23,0.16)] lg:sticky lg:top-0 lg:col-span-3 lg:h-screen lg:max-h-screen lg:w-auto lg:max-w-none lg:translate-x-0 lg:self-start lg:shadow-none">

    <!-- Order Register Top Bar -->
    <div class="sticky top-0 z-10 flex items-center justify-between gap-2 border-b border-[#efe3da] bg-white/95 px-4 py-3.5 backdrop-blur-sm sm:px-5">
        <div class="flex min-w-0 items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#231b17] text-white">
                <x-icon name="shopping-bag" class="h-4 w-4" />
            </span>
            <div class="min-w-0">
                <h3 class="truncate text-sm font-extrabold tracking-tight text-[#231b17]">Current Order</h3>
                <p class="truncate text-[11px] font-medium text-[#8a7265]">ការកុម្ម៉ង់បច្ចុប្បន្ន</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span @class([
                'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold tabular-nums',
                'bg-[#fff1e6] text-[#b45309]' => $itemCount > 0,
                'bg-[#f3ece6] text-[#8a7265]' => $itemCount === 0,
            ])>
                {{ $itemCount }} {{ Str::plural('cup', $itemCount) }}
            </span>
            <button type="button" data-cashier-close
                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#e7d8cd] bg-white text-[#6f5547] transition hover:bg-[#faf5f0] lg:hidden">
                <span class="sr-only">Close cart</span>
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
    </div>

    <div class="space-y-4 p-4 sm:p-5">
        <!-- Digital Receipt Ticket Items -->
        @if ($cartItems->isNotEmpty())
            <div class="overflow-hidden rounded-2xl border border-[#ece0d7] bg-[#fcfaf8] divide-y divide-dashed divide-[#e7dad0]">
                @foreach ($cartItems as $item)
                    <div class="flex items-start gap-2.5 p-3 transition-colors hover:bg-white">
                        @if (!empty($item['image_url']))
                            <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}"
                                class="h-11 w-11 shrink-0 rounded-xl border border-[#efe2d8] object-cover">
                        @else
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#f5d7c3] bg-[#fff3ea] text-[#b45309]">
                                <x-icon name="coffee" class="h-5 w-5" />
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h4 class="truncate text-[13px] font-bold leading-snug text-[#231b17]">{{ $item['name'] }}</h4>
                                <span class="shrink-0 text-[13px] font-extrabold tabular-nums text-[#231b17]">
                                    ${{ number_format((float) $item['line_total'], 2) }}
                                </span>
                            </div>

                            <div class="mt-0.5 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[11px] text-[#7c6457]">
                                <span class="font-semibold text-[#5c4438]">{{ ucfirst($item['size']) }}</span>
                                <span class="text-[#cdb8aa]">·</span>
                                <span class="font-medium text-[#b45309]">Sugar {{ $item['sugar'] }}%</span>
                                <span class="text-[#cdb8aa]">·</span>
                                <span class="tabular-nums">${{ number_format((float) $item['unit_price'], 2) }}</span>
                                @if ((float) ($item['line_discount'] ?? 0) > 0)
                                    <span class="ml-auto text-[10px] tabular-nums text-[#a69285] line-through">
                                        ${{ number_format((float) ($item['line_base_total'] ?? 0), 2) }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-2 flex items-center justify-end">
                                <div class="inline-flex items-center rounded-lg border border-[#e5d6cb] bg-white p-0.5">
                                    <form method="POST" action="{{ route('cashier.cart.decrement', $item['item_key']) }}"
                                        class="js-cart-item-form">
                                        @csrf
                                        <button type="submit"
                                            @class([
                                                'flex h-6 w-6 items-center justify-center rounded-md text-xs font-bold transition-colors',
                                                'text-rose-600 hover:bg-rose-50' => (int) $item['qty'] === 1,
                                                'text-[#5c4438] hover:bg-[#f6ede6]' => (int) $item['qty'] > 1,
                                            ])
                                            aria-label="{{ (int) $item['qty'] === 1 ? 'Remove item' : 'Decrease quantity' }}">
                                            @if ((int) $item['qty'] === 1)
                                                <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                            @else
                                                −
                                            @endif
                                        </button>
                                    </form>
                                    <span class="min-w-7 text-center text-xs font-extrabold tabular-nums text-[#231b17]">{{ $item['qty'] }}</span>
                                    <form method="POST" action="{{ route('cashier.cart.increment', $item['item_key']) }}"
                                        class="js-cart-item-form">
                                        @csrf
                                        <button type="submit"
                                            class="flex h-6 w-6 items-center justify-center rounded-md bg-[#231b17] text-xs font-bold text-white transition-colors hover:bg-[#3d302a]"
                                            aria-label="Increase quantity">+</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-[#e4d4c8] bg-[#fcfaf8] px-4 py-8 text-center">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff3ea] text-[#b45309]">
                    <x-icon name="coffee" class="h-5 w-5" />
                </div>
                <p class="mt-2.5 text-sm font-bold text-[#231b17]">មិនទាន់មានការកុម្ម៉ង់</p>
                <p class="mt-0.5 text-[11px] text-[#8a7265]">ជ្រើសរើសភេសជ្ជៈពីម៉ឺនុយដើម្បីបន្ថែមចូលវិក្កយបត្រ។</p>
            </div>
        @endif

        <!-- High-Contrast Espresso Total Display -->
        <div class="rounded-2xl bg-[#231b17] p-4 text-white">
            <div class="space-y-1.5 text-xs">
                <div class="flex items-center justify-between text-[#cbbcb2]">
                    <span>Subtotal</span>
                    <span class="font-semibold tabular-nums text-white">${{ number_format($cartSubtotal, 2) }}</span>
                </div>
                @if ($cartDiscount > 0)
                    <div class="flex items-center justify-between text-emerald-300">
                        <span>Discount</span>
                        <span class="font-bold tabular-nums">-${{ number_format($cartDiscount, 2) }}</span>
                    </div>
                @endif
            </div>

            <div class="mt-3 flex items-end justify-between gap-2 border-t border-white/10 pt-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#cbbcb2]">Total Due</p>
                    <p class="text-[11px] font-medium text-[#9f8d82]">សរុបត្រូវបង់</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-extrabold leading-tight tracking-tight tabular-nums text-white">
                        ${{ number_format($cartTotal, 2) }}
                    </p>
                    <p class="mt-0.5 text-sm font-bold tabular-nums text-[#f5be8e]">
                        ៛{{ number_format($totalKhr) }}
                    </p>
                </div>
            </div>

            <div class="mt-2.5 flex items-center justify-between border-t border-white/10 pt-2 text-[10px] font-medium text-[#a8968b]">
                <span>Shop rate: $1 = ៛{{ number_format($exchangeRate) }}</span>
                <span>USD / KHR</span>
            </div>
        </div>

        @include('cashier.sidebar.payment')
    </div>
</aside>
