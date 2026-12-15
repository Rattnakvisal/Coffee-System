@extends('layouts.app')

@section('content')
    @php
        $products = collect($products ?? []);
        $categories = collect($categories ?? []);
        $searchSuggestions = collect($searchSuggestions ?? []);
        $search = (string) ($search ?? '');
        $category = (string) ($category ?? '');
        $todayAttendance = $todayAttendance ?? null;
        $canWork = $todayAttendance !== null;
        $cartItemCount = collect($cartItems ?? [])->sum('qty');
        $cartTotalAmount = (float) ($cartTotal ?? 0);
        $exchangeRate = app(\App\Services\PosPaymentService::class)->exchangeRate();
        $sugarPresets = [0, 25, 50, 75, 100];
    @endphp

    <div class="w-full min-h-screen overflow-hidden lg:overflow-visible bg-[#f8f5f1]">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            <!-- Mobile Overlay -->
            <div data-cashier-overlay class="fixed inset-0 z-40 hidden bg-[#1f1713]/50 backdrop-blur-xs lg:hidden"></div>

            <!-- Left Navigation Sidebar -->
            @include('cashier.sidebar.sidebar', ['activeCashierMenu' => 'home'])

            <!-- Main POS Workspace -->
            <main class="custom-scrollbar bg-[#f8f5f1] p-4 sm:p-5 lg:col-span-6 lg:p-6 xl:col-span-7">

                <!-- Mobile Navigation Bar -->
                <div class="sticky top-3 z-30 mb-4 flex items-center justify-between gap-2.5 rounded-2xl border border-[#e7d8cd] bg-white/95 p-2.5 shadow-sm backdrop-blur-md lg:hidden">
                    <button type="button" data-cashier-open-menu
                        class="inline-flex items-center gap-2 rounded-xl border border-[#ebdcd2] bg-[#fbf5f0] px-3.5 py-2 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#f4e9e0]">
                        <x-icon name="menu" class="h-4 w-4 text-[#b45309]" />
                        <span>Menu</span>
                    </button>
                    <div class="flex items-center gap-1.5 text-xs font-bold text-[#2c221e]">
                        <span @class([
                            'h-2 w-2 rounded-full',
                            'bg-emerald-500' => $canWork,
                            'bg-amber-500' => !$canWork,
                        ])></span>
                        <span>{{ $canWork ? 'Shift Active' : 'Locked' }}</span>
                    </div>
                    <button type="button" data-cashier-open-cart
                        class="inline-flex items-center gap-2 rounded-xl bg-[#b45309] px-3.5 py-2 text-xs font-bold text-white transition-colors hover:bg-[#964307]">
                        <x-icon name="shopping-bag" class="h-4 w-4" />
                        <span>Order</span>
                        <span data-mobile-cart-badge @class([
                            'inline-flex min-w-5 items-center justify-center rounded-full bg-white/25 px-1.5 py-0.5 text-[11px] font-extrabold tabular-nums',
                            'hidden' => $cartItemCount === 0,
                        ])>{{ $cartItemCount }}</span>
                        <span data-mobile-cart-total @class([
                            'hidden sm:inline text-[11px] font-extrabold tabular-nums text-white/95',
                            'hidden' => $cartItemCount === 0,
                        ])>· ${{ number_format($cartTotalAmount, 2) }}</span>
                    </button>
                </div>

                <!-- Alert Messages -->
                @if (session('status'))
                    <div class="mb-4 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 shadow-2xs">
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-emerald-600" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->has('attendance'))
                    <div class="mb-4 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800 shadow-2xs">
                        <x-icon name="alert-circle" class="h-5 w-5 shrink-0 text-rose-600" />
                        <span>{{ $errors->first('attendance') }}</span>
                    </div>
                @endif

                @unless ($canWork)
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-300/80 bg-amber-50 p-4 text-xs text-amber-950 shadow-2xs">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                                <x-icon name="lock" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-sm font-extrabold text-amber-950">POS Terminal Locked · ត្រូវចុះវត្តមានសិន</p>
                                <p class="mt-0.5 text-xs text-amber-800">Check in your cashier shift first to start taking orders.</p>
                            </div>
                        </div>
                        <a href="{{ route('cashier.attendance') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-amber-700 px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-amber-800 active:scale-95">
                            <x-icon name="calendar-check" class="h-4 w-4" />
                            <span>Check-in Now</span>
                        </a>
                    </div>
                @endunless

                <!-- Sticky POS Toolbar: Header + Search + Categories -->
                <div class="sticky top-0 z-20 -mx-4 bg-[#f8f5f1]/95 px-4 pb-3 pt-1 backdrop-blur-md sm:-mx-5 sm:px-5 lg:-mx-6 lg:px-6">
                    <!-- Title & Shift Status Strip -->
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <h1 class="text-xl font-black tracking-tight text-[#2c221e] sm:text-2xl">POS Menu</h1>
                            <span data-visible-product-count
                                class="inline-flex items-center rounded-full bg-[#efe5dc] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#6d5243]">
                                {{ $products->count() }} {{ Str::plural('item', $products->count()) }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            @if ($canWork)
                                <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-800">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span>Shift Active</span>
                                    @if ($todayAttendance->checked_in_at)
                                        <span class="text-emerald-600">· {{ $todayAttendance->checked_in_at->format('h:i A') }}</span>
                                    @endif
                                </span>
                            @endif
                            <a href="{{ route('cashier.index') }}" title="Refresh menu"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-[#e7d8cd] bg-white px-3 py-1.5 text-xs font-bold text-[#665044] shadow-2xs transition hover:bg-[#fbf4ee] hover:text-[#2c221e]">
                                <x-icon name="refresh-cw" class="h-3.5 w-3.5" />
                                <span class="hidden sm:inline">Refresh</span>
                            </a>
                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative">
                        <form method="GET" action="{{ route('cashier.index') }}" class="relative w-full"
                            data-cashier-search-form data-cashier-search-suggestions='@json($searchSuggestions->values()->all())'>
                            @if ($category !== '')
                                <input type="hidden" name="category" value="{{ $category }}">
                            @endif
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9b8274]">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <input type="text" name="search" value="{{ $search }}"
                                placeholder="ស្វែងរកភេសជ្ជៈ · Search drinks, tea, pastry... (Press /)"
                                autocomplete="off" data-cashier-search-input
                                class="w-full rounded-2xl border border-[#e5d5c9] bg-white py-3 pl-10 pr-24 text-sm font-medium text-[#2c221e] placeholder:text-[#9f897c] shadow-2xs outline-none transition focus:border-[#b45309] focus:ring-4 focus:ring-[#b45309]/10">
                            <div class="absolute right-2 top-1/2 flex -translate-y-1/2 items-center gap-1">
                                <button type="button" data-cashier-search-clear
                                    @class([
                                        'inline-flex h-8 w-8 items-center justify-center rounded-xl text-[#8a7265] transition hover:bg-[#f6ece4] hover:text-[#2c221e]',
                                        'hidden' => $search === '',
                                    ])
                                    aria-label="Clear search">
                                    <x-icon name="x" class="h-4 w-4" />
                                </button>
                                <button type="submit"
                                    class="rounded-xl bg-[#2c221e] px-3.5 py-2 text-xs font-bold text-white transition hover:bg-[#43332c]">
                                    Find
                                </button>
                            </div>
                            <div data-cashier-search-dropdown class="coffee-search-dropdown hidden">
                                <ul data-cashier-search-results role="listbox" class="max-h-72 overflow-y-auto py-1.5"></ul>
                                <p data-cashier-search-empty
                                    class="hidden px-4 py-3 text-xs font-semibold uppercase tracking-[0.08em] text-[#9f7a63]">
                                    No matching menu found
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- Category Filter Bar -->
                    <div class="mt-3 flex items-center gap-2 overflow-x-auto pb-1 custom-scrollbar" role="tablist" aria-label="Menu categories">
                        <a href="{{ route('cashier.index', array_filter(['search' => $search])) }}"
                            @class([
                                'shrink-0 rounded-xl px-4 py-2 text-xs font-bold transition-all',
                                'bg-[#2c221e] text-white shadow-sm' => $category === '',
                                'border border-[#e6d7cc] bg-white text-[#5e473c] hover:border-[#d3b9a8] hover:bg-[#fffaf6]' => $category !== '',
                            ])>
                            All Menu
                        </a>
                        @foreach ($categories as $categoryOption)
                            <a href="{{ route('cashier.index', array_filter(['search' => $search, 'category' => $categoryOption->slug])) }}"
                                @class([
                                    'shrink-0 rounded-xl px-4 py-2 text-xs font-bold transition-all',
                                    'bg-[#2c221e] text-white shadow-sm' => $category === $categoryOption->slug,
                                    'border border-[#e6d7cc] bg-white text-[#5e473c] hover:border-[#d3b9a8] hover:bg-[#fffaf6]' => $category !== $categoryOption->slug,
                                ])>
                                {{ $categoryOption->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Product Grid -->
                <div data-cashier-product-grid @class([
                    'mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 min-[1680px]:grid-cols-3',
                    'pointer-events-none opacity-60 select-none' => !$canWork,
                ])>
                    @forelse ($products as $item)
                        @php
                            $discountPercent = $item->normalizedDiscountPercent();
                            $smallBasePrice = $item->sizeBasePrice('small');
                            $mediumBasePrice = $item->sizeBasePrice('medium');
                            $largeBasePrice = $item->sizeBasePrice('large');
                            $smallPrice = $item->sizePrice('small');
                            $mediumPrice = $item->sizePrice('medium');
                            $largePrice = $item->sizePrice('large');
                            $allSizeOptions = collect([
                                [
                                    'key' => 'small',
                                    'short' => 'S',
                                    'label' => 'Small',
                                    'price' => $smallPrice,
                                    'is_active' => $item->isSizeActive('small'),
                                ],
                                [
                                    'key' => 'medium',
                                    'short' => 'M',
                                    'label' => 'Medium',
                                    'price' => $mediumPrice,
                                    'is_active' => $item->isSizeActive('medium'),
                                ],
                                [
                                    'key' => 'large',
                                    'short' => 'L',
                                    'label' => 'Large',
                                    'price' => $largePrice,
                                    'is_active' => $item->isSizeActive('large'),
                                ],
                            ]);
                            $activeSizeOptions = $allSizeOptions
                                ->filter(fn(array $size): bool => (bool) $size['is_active'])
                                ->values();
                            $activeSizeKeys = $activeSizeOptions->pluck('key')->values()->all();
                            $hasActiveSizes = $activeSizeOptions->isNotEmpty();
                            $defaultSizeKey = (string) ($activeSizeOptions->first()['key'] ?? 'small');
                            $defaultSizeLabel = (string) ($activeSizeOptions->first()['label'] ?? 'Unavailable');
                            $defaultBasePrice = $hasActiveSizes ? $item->sizeBasePrice($defaultSizeKey) : 0;
                            $defaultPrice = $hasActiveSizes ? $item->sizePrice($defaultSizeKey) : 0;
                            $defaultKhrPrice = (int) ceil(round($defaultPrice * 100) * $exchangeRate / 100);
                            $productImageUrl = $item->imageUrl();
                        @endphp

                        <article data-cashier-product-card
                            data-search-text="{{ str($item->name . ' ' . ($item->category?->name ?? '') . ' ' . ($item->description ?? ''))->lower()->squish() }}"
                            class="pos-product-card flex flex-col justify-between rounded-[22px] border border-[#e9dbd0] bg-white p-4 shadow-2xs transition">

                            <!-- Product Header -->
                            <div class="flex items-start gap-3.5">
                                @if ($productImageUrl)
                                    <img src="{{ $productImageUrl }}" alt="{{ $item->name }}"
                                        class="h-20 w-20 shrink-0 rounded-2xl border border-[#efe2d8] object-cover">
                                @else
                                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-[#f5d7c3] bg-gradient-to-br from-[#fff3ea] to-[#fbebe1] text-[#b45309]">
                                        <x-icon name="coffee" class="h-8 w-8" />
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="line-clamp-2 text-[15px] font-extrabold leading-snug text-[#2c221e]">
                                            {{ $item->name }}
                                        </h3>
                                        <div class="shrink-0 text-right">
                                            @if ($discountPercent > 0 && $hasActiveSizes)
                                                <p class="js-size-base-price-label text-[11px] font-semibold tabular-nums text-[#a69285] line-through">
                                                    ${{ number_format($defaultBasePrice, 2) }}
                                                </p>
                                            @endif
                                            <p class="js-size-price-label text-base font-black tabular-nums text-[#b45309]">
                                                {{ $hasActiveSizes ? '$' . number_format($defaultPrice, 2) : 'Unavailable' }}
                                            </p>
                                            @if ($hasActiveSizes)
                                                <p class="js-size-khr-label text-[10px] font-bold tabular-nums text-[#8a7265]">
                                                    ៛{{ number_format($defaultKhrPrice) }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex rounded-md bg-[#f5ede6] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#73594b]">
                                            {{ $item->category?->name ?? 'Menu' }}
                                        </span>
                                        @if ($discountPercent > 0)
                                            <span class="inline-flex rounded-md border border-emerald-200 bg-emerald-50 px-1.5 py-0.5 text-[10px] font-extrabold text-emerald-700">
                                                -{{ rtrim(rtrim(number_format($discountPercent, 2), '0'), '.') }}%
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Quick POS Controls Form -->
                            <form method="POST" action="{{ route('cashier.cart.add') }}"
                                class="js-product-cart-form mt-3.5 space-y-3"
                                data-exchange-rate="{{ $exchangeRate }}"
                                data-base-price-small="{{ number_format($smallBasePrice, 2, '.', '') }}"
                                data-base-price-medium="{{ number_format($mediumBasePrice, 2, '.', '') }}"
                                data-base-price-large="{{ number_format($largeBasePrice, 2, '.', '') }}"
                                data-price-small="{{ number_format($smallPrice, 2, '.', '') }}"
                                data-price-medium="{{ number_format($mediumPrice, 2, '.', '') }}"
                                data-price-large="{{ number_format($largePrice, 2, '.', '') }}"
                                data-active-sizes='@json($activeSizeKeys)'>
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                <input type="hidden" name="qty" value="1" class="js-product-qty-input">
                                <input type="hidden" name="size" value="{{ $defaultSizeKey }}" class="js-size-input">
                                <input type="hidden" name="sugar" value="50" class="js-sugar-input">

                                <!-- Size Selector with inline prices -->
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                                        <span class="font-bold uppercase tracking-wider text-[#80675a]">Size / ទំហំ</span>
                                        <span class="js-size-label font-bold text-[#b45309]">{{ $defaultSizeLabel }}</span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-1.5">
                                        @foreach ($allSizeOptions as $sizeOption)
                                            @php
                                                $sizeKey = (string) ($sizeOption['key'] ?? 'small');
                                                $sizeIsActive = (bool) ($sizeOption['is_active'] ?? false);
                                                $isDefaultSize = $sizeKey === $defaultSizeKey && $sizeIsActive;
                                            @endphp
                                            <button type="button" data-size="{{ $sizeKey }}"
                                                @class([
                                                    'js-size-option coffee-size-chip flex flex-col items-center justify-center py-1.5 px-1.5 text-center transition',
                                                    'is-active' => $isDefaultSize,
                                                    'is-disabled' => !$sizeIsActive,
                                                ])
                                                aria-pressed="{{ $isDefaultSize ? 'true' : 'false' }}"
                                                @disabled(!$sizeIsActive)>
                                                <span class="text-[11px] font-extrabold leading-tight">{{ $sizeOption['label'] }}</span>
                                                <span class="mt-0.5 text-[10px] font-bold tabular-nums opacity-85">
                                                    {{ $sizeIsActive ? '$' . number_format($sizeOption['price'], 2) : '—' }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                    @if (!$hasActiveSizes)
                                        <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-rose-500">
                                            No active cup sizes
                                        </p>
                                    @endif
                                </div>

                                <!-- Sugar Quick-Tap Presets -->
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between text-[11px]">
                                        <span class="font-bold uppercase tracking-wider text-[#80675a]">Sugar / កម្រិតស្ករ</span>
                                        <span class="font-bold text-[#b45309]"><span class="js-sugar-label">50</span>%</span>
                                    </div>
                                    <div class="grid grid-cols-5 gap-1">
                                        @foreach ($sugarPresets as $preset)
                                            <button type="button" data-sugar-preset="{{ $preset }}"
                                                @class([
                                                    'js-sugar-option pos-sugar-chip py-1.5 text-[11px] font-bold tabular-nums transition',
                                                    'is-active' => $preset === 50,
                                                ])
                                                aria-pressed="{{ $preset === 50 ? 'true' : 'false' }}">
                                                {{ $preset }}%
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Qty Stepper + Live Priced Add CTA -->
                                <div class="flex items-center gap-2 pt-1">
                                    <div class="flex items-center rounded-xl border border-[#e7d8cd] bg-[#faf6f2] p-0.5">
                                        <button type="button"
                                            class="js-product-qty-decrease flex h-9 w-9 items-center justify-center rounded-lg bg-white text-sm font-bold text-[#5c4438] transition-colors hover:bg-[#f4e9e0]"
                                            aria-label="Decrease quantity">−</button>
                                        <span class="js-product-qty-label min-w-7 text-center text-sm font-extrabold tabular-nums text-[#231b17]">1</span>
                                        <button type="button"
                                            class="js-product-qty-increase flex h-9 w-9 items-center justify-center rounded-lg bg-[#231b17] text-sm font-bold text-white transition-colors hover:bg-[#3d302a]"
                                            aria-label="Increase quantity">+</button>
                                    </div>

                                    <button type="submit" @disabled(!$hasActiveSizes || !$canWork)
                                        class="js-add-to-cart-btn inline-flex h-10 flex-1 items-center justify-center gap-1.5 rounded-xl bg-[#b45309] px-3.5 text-xs font-bold text-white transition-colors hover:bg-[#964307] disabled:cursor-not-allowed disabled:opacity-45">
                                        <x-icon name="plus" class="h-4 w-4 shrink-0" />
                                        <span data-add-btn-label class="truncate tabular-nums">
                                            {{ $hasActiveSizes ? 'Add · $' . number_format($defaultPrice, 2) : 'Unavailable' }}
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </article>
                    @empty
                        <div class="col-span-full rounded-3xl border border-dashed border-[#e5d5c9] bg-white px-6 py-14 text-center shadow-2xs">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff3ea] text-[#b45309]">
                                <x-icon name="coffee" class="h-7 w-7" />
                            </div>
                            <h4 class="mt-4 text-base font-bold text-[#2c221e]">No coffee products found</h4>
                            <p class="mt-1 text-xs text-[#8a7265]">Add products from the Admin Dashboard → Products to see them here.</p>
                        </div>
                    @endforelse

                    <div data-cashier-search-no-results
                        class="col-span-full hidden rounded-3xl border border-dashed border-[#e5d5c9] bg-white px-6 py-14 text-center shadow-2xs">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff3ea] text-[#b45309]">
                            <x-icon name="search" class="h-7 w-7" />
                        </div>
                        <h4 class="mt-4 text-base font-bold text-[#2c221e]">No matching drinks found</h4>
                        <p class="mt-1 text-xs text-[#8a7265]">Try another keyword or clear your search filter.</p>
                    </div>
                </div>
            </main>

            <!-- Right Cart Sidebar -->
            @include('cashier.sidebar.cart', ['activeCashierMenu' => 'cart'])
        </div>
    </div>

    <!-- Order Processing Overlay -->
    <div id="coffee-add-loading"
        class="fixed inset-0 z-[80] hidden items-center justify-center bg-[#1f1713]/45 backdrop-blur-xs">
        <div class="coffee-loader-card rounded-3xl border border-[#ebdcd2]/70 bg-white/95 px-8 py-7 text-center shadow-2xl shadow-[#6a432b]/25">
            <div class="coffee-loader mx-auto">
                <div class="coffee-loader-steam">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="coffee-loader-cup"></div>
            </div>
            <p class="mt-4 text-sm font-bold tracking-wide text-[#5c4438]">Saving your order...</p>
        </div>
    </div>
@endsection
