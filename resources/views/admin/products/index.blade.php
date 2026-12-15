@extends('layouts.app')

@section('content')
    @php
        $categories = collect($categories ?? []);
        $pageItems = collect($products->items());
        $totalProductsCount = method_exists($products, 'total') ? (int) $products->total() : $pageItems->count();
        $activeOnPage = $pageItems->where('is_active', true)->count();
        $discountedOnPage = $pageItems->filter(fn($p) => (float) ($p->discount_percent ?? 0) > 0)->count();
    @endphp

    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'products',
                'showFloatingAdminMenuButton' => false,
            ])

            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-7 xl:col-span-10">
                @include('admin.partials.header')

                <!-- Page Header -->
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-[#fff1e6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            <x-icon name="coffee" class="h-3.5 w-3.5" />
                            <span>Menu Catalog</span>
                        </p>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">
                            Product Management
                        </h1>
                        <p class="mt-1 text-sm text-[#7c6457]">
                            គ្រប់គ្រងភេសជ្ជៈ តម្លៃតាមទំហំ និងការបញ្ចុះតម្លៃសម្រាប់ Cashier POS
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('admin.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="arrow-left" class="h-4 w-4 text-[#8a7265]" />
                            <span>Dashboard</span>
                        </a>
                        <button type="button"
                            class="js-open-add-product inline-flex items-center gap-2 rounded-xl bg-[#231b17] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            <x-icon name="plus" class="h-4 w-4" />
                            <span>Add Product</span>
                        </button>
                    </div>
                </div>

                <!-- Summary Strip -->
                <div class="mb-6 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                    <div class="flex items-center gap-3.5 rounded-2xl border border-[#e8dbd0] bg-white p-4 shadow-2xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff1e6] text-[#b45309]">
                            <x-icon name="package" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Total Products</p>
                            <p class="mt-0.5 text-xl font-extrabold tabular-nums text-[#231b17]">{{ number_format($totalProductsCount) }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 rounded-2xl border border-[#e8dbd0] bg-white p-4 shadow-2xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <x-icon name="check-circle" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">Active on Page</p>
                            <p class="mt-0.5 text-xl font-extrabold tabular-nums text-[#231b17]">{{ number_format($activeOnPage) }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 rounded-2xl border border-[#e8dbd0] bg-white p-4 shadow-2xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <x-icon name="badge-percent" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#8a7265]">With Discount</p>
                            <p class="mt-0.5 text-xl font-extrabold tabular-nums text-[#231b17]">{{ number_format($discountedOnPage) }}</p>
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                        <x-icon name="alert-circle" class="h-4 w-4 shrink-0 text-rose-600" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Add Product Template -->
                <template id="add-product-template">
                    <form id="swal-add-product-form" method="POST" action="{{ route('admin.products.store') }}"
                        enctype="multipart/form-data" class="space-y-4 text-left">
                        @csrf

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="swal-add-product-name"
                                    class="mb-1.5 block text-xs font-bold text-[#4a372d]">Product Name</label>
                                <input id="swal-add-product-name" name="name" type="text" value="{{ old('name') }}"
                                    required
                                    class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white"
                                    placeholder="Iced Cappuccino">
                            </div>

                            <div>
                                <label for="swal-add-product-category"
                                    class="mb-1.5 block text-xs font-bold text-[#4a372d]">Category</label>
                                <select id="swal-add-product-category" name="category_id" required
                                    class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white">
                                    <option value="">Select category</option>
                                    @foreach ($categories as $categoryOption)
                                        <option value="{{ $categoryOption->id }}" @selected((string) old('category_id') === (string) $categoryOption->id)>
                                            {{ $categoryOption->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Size Prices (USD)</label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div>
                                    <span class="mb-1 block text-[11px] font-semibold text-[#7c6457]">Small</span>
                                    <input id="swal-add-product-price-small" name="price_small" type="number"
                                        value="{{ old('price_small', old('price')) }}" min="0" step="0.01" required
                                        class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-sm font-semibold tabular-nums text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white"
                                        placeholder="0.00">
                                </div>
                                <div>
                                    <span class="mb-1 block text-[11px] font-semibold text-[#7c6457]">Medium</span>
                                    <input id="swal-add-product-price-medium" name="price_medium" type="number"
                                        value="{{ old('price_medium', old('price')) }}" min="0" step="0.01" required
                                        class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-sm font-semibold tabular-nums text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white"
                                        placeholder="0.00">
                                </div>
                                <div>
                                    <span class="mb-1 block text-[11px] font-semibold text-[#7c6457]">Large</span>
                                    <input id="swal-add-product-price-large" name="price_large" type="number"
                                        value="{{ old('price_large', old('price')) }}" min="0" step="0.01" required
                                        class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-sm font-semibold tabular-nums text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white"
                                        placeholder="0.00">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Size Availability</label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-bold text-[#4a372d]">
                                    <input type="hidden" name="is_small_active" value="0">
                                    <input type="checkbox" name="is_small_active" value="1"
                                        @checked(old('is_small_active', '1') === '1')
                                        class="h-4 w-4 rounded accent-[#b45309]">
                                    <span>Small</span>
                                </label>
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-bold text-[#4a372d]">
                                    <input type="hidden" name="is_medium_active" value="0">
                                    <input type="checkbox" name="is_medium_active" value="1"
                                        @checked(old('is_medium_active', '1') === '1')
                                        class="h-4 w-4 rounded accent-[#b45309]">
                                    <span>Medium</span>
                                </label>
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-bold text-[#4a372d]">
                                    <input type="hidden" name="is_large_active" value="0">
                                    <input type="checkbox" name="is_large_active" value="1"
                                        @checked(old('is_large_active', '1') === '1')
                                        class="h-4 w-4 rounded accent-[#b45309]">
                                    <span>Large</span>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="swal-add-product-discount"
                                    class="mb-1.5 block text-xs font-bold text-[#4a372d]">Discount (%)</label>
                                <input id="swal-add-product-discount" name="discount_percent" type="number"
                                    value="{{ old('discount_percent', '0') }}" min="0" max="100" step="0.01"
                                    class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm font-semibold tabular-nums text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white"
                                    placeholder="0">
                            </div>

                            <div>
                                <label for="swal-add-product-image"
                                    class="mb-1.5 block text-xs font-bold text-[#4a372d]">Product Image</label>
                                <input id="swal-add-product-image" name="image" type="file" accept="image/*"
                                    class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs text-[#4a372d] outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="swal-add-product-description"
                                class="mb-1.5 block text-xs font-bold text-[#4a372d]">Description</label>
                            <textarea id="swal-add-product-description" name="description" rows="3"
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm text-[#231b17] outline-none focus:border-[#b45309] focus:bg-white"
                                placeholder="Freshly brewed and customized for quick cashier orders.">{{ old('description') }}</textarea>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-[#4a372d]">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1') === '1')
                                class="h-4 w-4 rounded accent-[#b45309]">
                            <span>Active in Cashier POS</span>
                        </label>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#231b17] px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            Save Product
                        </button>
                    </form>
                </template>

                <!-- Products Table Card -->
                <section class="overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-2xs">
                    <!-- Table Toolbar -->
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#efe3da] px-5 py-4 sm:px-6">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#faf3ec] text-[#b45309]">
                                <x-icon name="coffee" class="h-4 w-4" />
                            </span>
                            <div>
                                <h2 class="text-sm font-extrabold text-[#231b17]">Products List</h2>
                                <p class="text-[11px] text-[#8a7265]">បញ្ជីភេសជ្ជៈទាំងអស់ក្នុងប្រព័ន្ធ</p>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('admin.products.index') }}" class="relative w-full max-w-sm">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[#9b8577]">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <input type="text" name="search" value="{{ $search }}"
                                placeholder="Search products..."
                                class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] py-2 pl-9 pr-24 text-xs font-medium text-[#231b17] placeholder:text-[#9c877a] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                            <div class="absolute right-1.5 top-1/2 flex -translate-y-1/2 items-center gap-1">
                                @if ($search !== '')
                                    <a href="{{ route('admin.products.index') }}" title="Clear search"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-[#8a7265] transition-colors hover:bg-[#f4ebe3] hover:text-[#231b17]">
                                        <x-icon name="x" class="h-3.5 w-3.5" />
                                    </a>
                                @endif
                                <button type="submit"
                                    class="rounded-lg bg-[#231b17] px-3 py-1.5 text-[11px] font-bold text-white transition-colors hover:bg-[#3a2d26]">
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Well-Spaced Table -->
                    <div class="coffee-table-scroll overflow-x-auto">
                        <table class="w-full min-w-[940px] text-left text-xs">
                            <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                <tr>
                                    <th class="px-5 py-3.5">Product</th>
                                    <th class="px-4 py-3.5">Category</th>
                                    <th class="px-4 py-3.5">Size Prices</th>
                                    <th class="px-4 py-3.5">Discount</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-4 py-3.5">Created</th>
                                    <th class="px-5 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f2e7df]">
                                @forelse ($products as $product)
                                    @php
                                        $createdByName = trim(
                                            (string) ($product->creator?->first_name ?? '') .
                                                ' ' .
                                                (string) ($product->creator?->last_name ?? ''),
                                        );
                                        $createdByName =
                                            $createdByName !== ''
                                                ? $createdByName
                                                : (string) ($product->creator?->name ?? 'System');
                                        $productImageUrl = $product->imageUrl();
                                        $smallPrice = (float) ($product->price_small ?? ($product->price ?? 0));
                                        $mediumPrice = (float) ($product->price_medium ?? ($product->price ?? 0));
                                        $largePrice = (float) ($product->price_large ?? ($product->price ?? 0));
                                        $smallActive = (bool) ($product->is_small_active ?? true);
                                        $mediumActive = (bool) ($product->is_medium_active ?? true);
                                        $largeActive = (bool) ($product->is_large_active ?? true);
                                        $discountPercent = max(0, min(100, (float) ($product->discount_percent ?? 0)));
                                    @endphp
                                    <tr class="align-middle transition-colors hover:bg-[#fcfaf8]">
                                        <!-- Product (Image + Name + Description) -->
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3.5">
                                                @if ($productImageUrl)
                                                    <img src="{{ $productImageUrl }}" alt="{{ $product->name }}"
                                                        class="h-12 w-12 shrink-0 rounded-xl border border-[#efe2d8] object-cover">
                                                @else
                                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#f5d7c3] bg-[#fff3ea] text-[#b45309]">
                                                        <x-icon name="coffee" class="h-5 w-5" />
                                                    </span>
                                                @endif
                                                <div class="min-w-0 max-w-[240px]">
                                                    <p class="truncate text-sm font-bold text-[#231b17]">{{ $product->name }}</p>
                                                    <p class="mt-0.5 truncate text-[11px] text-[#8a7265]">
                                                        {{ $product->description ?: 'No description' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f5ede6] px-2.5 py-1 text-[11px] font-bold text-[#5c4438]">
                                                <x-icon name="tag" class="h-3 w-3 text-[#b45309]" />
                                                <span>{{ $product->category?->name ?? 'Uncategorized' }}</span>
                                            </span>
                                        </td>

                                        <!-- Size Prices -->
                                        <td class="px-4 py-4">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                @foreach ([['S', $smallPrice, $smallActive], ['M', $mediumPrice, $mediumActive], ['L', $largePrice, $largeActive]] as [$sizeShort, $sizePrice, $sizeEnabled])
                                                    <span @class([
                                                        'inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[11px] font-bold tabular-nums',
                                                        'border border-[#f2d8c5] bg-[#fff4eb] text-[#8a4515]' => $sizeEnabled,
                                                        'border border-[#ece3dc] bg-[#f6f3f0] text-[#a5958a] line-through' => !$sizeEnabled,
                                                    ])>
                                                        <span>{{ $sizeShort }}</span>
                                                        <span>${{ number_format($sizePrice, 2) }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>

                                        <!-- Discount -->
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if ($discountPercent > 0)
                                                <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-extrabold tabular-nums text-amber-800">
                                                    <x-icon name="badge-percent" class="h-3.5 w-3.5 text-amber-700" />
                                                    <span>{{ rtrim(rtrim(number_format($discountPercent, 2), '0'), '.') }}% OFF</span>
                                                </span>
                                            @else
                                                <span class="text-xs font-medium text-[#b5a397]">—</span>
                                            @endif
                                        </td>

                                        <!-- Status -->
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if ($product->is_active)
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                                    <span>Active</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#e3d7ce] bg-[#f4efeb] px-2.5 py-1 text-[11px] font-bold text-[#7c6457]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#9b8577]"></span>
                                                    <span>Inactive</span>
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Created By & Date -->
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <p class="font-semibold text-[#231b17]">{{ $createdByName }}</p>
                                            <p class="mt-0.5 text-[11px] tabular-nums text-[#8a7265]">
                                                {{ optional($product->created_at)->format('M d, Y') }}
                                            </p>
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-5 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <button type="button"
                                                    class="js-edit-product-trigger inline-flex items-center gap-1.5 rounded-lg border border-[#e5d5c9] bg-white px-3 py-1.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]"
                                                    data-update-url="{{ route('admin.products.update', $product) }}"
                                                    data-name="{{ $product->name }}"
                                                    data-price-small="{{ $smallPrice }}"
                                                    data-price-medium="{{ $mediumPrice }}"
                                                    data-price-large="{{ $largePrice }}"
                                                    data-discount-percent="{{ $discountPercent }}"
                                                    data-category-id="{{ $product->category_id }}"
                                                    data-description="{{ $product->description }}"
                                                    data-small-active="{{ $smallActive ? '1' : '0' }}"
                                                    data-medium-active="{{ $mediumActive ? '1' : '0' }}"
                                                    data-large-active="{{ $largeActive ? '1' : '0' }}"
                                                    data-active="{{ $product->is_active ? '1' : '0' }}"
                                                    data-image-url="{{ $productImageUrl ?? '' }}">
                                                    <x-icon name="pencil" class="h-3.5 w-3.5 text-[#b45309]" />
                                                    <span>Edit</span>
                                                </button>
                                                <form method="POST"
                                                    action="{{ route('admin.products.destroy', $product) }}"
                                                    class="js-delete-product-form inline-flex">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-100">
                                                        <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-12 text-center">
                                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#fff3ea] text-[#b45309]">
                                                <x-icon name="coffee" class="h-6 w-6" />
                                            </div>
                                            <p class="mt-3 text-sm font-bold text-[#231b17]">No products found</p>
                                            <p class="mt-1 text-xs text-[#8a7265]">Click "Add Product" to create your first drink.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($products->hasPages())
                        <div class="border-t border-[#efe3da] px-5 py-4 sm:px-6">
                            {{ $products->links() }}
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertData = @json(session('alert'));
            const csrfToken = @json(csrf_token());
            const addProductTrigger = document.querySelector('.js-open-add-product');
            const addProductTemplate = document.getElementById('add-product-template');
            const categoryOptions = @json(
                $categories->map(fn($category) => [
                    'id' => (string) $category->id,
                    'name' => (string) $category->name,
                ])->values());

            const escapeAttr = function(val) {
                return String(val ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/"/g, '&quot;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            };

            if (addProductTrigger && addProductTemplate) {
                addProductTrigger.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Add Product',
                        html: addProductTemplate.innerHTML,
                        showConfirmButton: false,
                        showCloseButton: true,
                        width: 680,
                        didOpen: function() {
                            const form = document.getElementById('swal-add-product-form');
                            if (!form) return;

                            form.addEventListener('submit', function(event) {
                                const smallActive = form.querySelector('input[name="is_small_active"][type="checkbox"]')?.checked;
                                const mediumActive = form.querySelector('input[name="is_medium_active"][type="checkbox"]')?.checked;
                                const largeActive = form.querySelector('input[name="is_large_active"][type="checkbox"]')?.checked;

                                if (!smallActive && !mediumActive && !largeActive) {
                                    event.preventDefault();
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Size required',
                                        text: 'At least one size must be active.',
                                        confirmButtonColor: '#231b17',
                                    });
                                    return;
                                }

                                if (!form.reportValidity()) {
                                    event.preventDefault();
                                }
                            });
                        },
                    });
                });
            }

            if (alertData) {
                Swal.fire({
                    icon: alertData.icon ?? 'success',
                    title: alertData.title ?? 'Done',
                    text: alertData.text ?? '',
                    confirmButtonColor: '#231b17',
                });
            }

            document.querySelectorAll('.js-delete-product-form').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Delete this product?',
                        text: 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d91f2a',
                        cancelButtonColor: '#7c6457',
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            document.querySelectorAll('.js-edit-product-trigger').forEach(function(button) {
                button.addEventListener('click', function() {
                    const updateUrl = button.dataset.updateUrl;
                    const currentName = button.dataset.name ?? '';
                    const currentPriceSmall = button.dataset.priceSmall ?? '';
                    const currentPriceMedium = button.dataset.priceMedium ?? '';
                    const currentPriceLarge = button.dataset.priceLarge ?? '';
                    const currentDiscountPercent = button.dataset.discountPercent ?? '0';
                    const currentCategoryId = button.dataset.categoryId ?? '';
                    const currentDescription = button.dataset.description ?? '';
                    const currentSmallActive = button.dataset.smallActive !== '0';
                    const currentMediumActive = button.dataset.mediumActive !== '0';
                    const currentLargeActive = button.dataset.largeActive !== '0';
                    const currentActive = button.dataset.active === '1';
                    const currentImageUrl = button.dataset.imageUrl ?? '';

                    const categorySelectOptions = categoryOptions.map(function(category) {
                        const selected = category.id === currentCategoryId ? 'selected' : '';
                        return '<option value="' + escapeAttr(category.id) + '" ' + selected + '>' + escapeAttr(category.name) + '</option>';
                    }).join('');

                    Swal.fire({
                        title: 'Edit Product',
                        width: 680,
                        html: `
                            <div class="space-y-4 text-left">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Product Name</label>
                                        <input id="swal-product-name" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm text-[#231b17] outline-none" value="${escapeAttr(currentName)}">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Category</label>
                                        <select id="swal-product-category" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm text-[#231b17] outline-none">
                                            <option value="">Select category</option>
                                            ${categorySelectOptions}
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Size Prices (USD)</label>
                                    <div class="grid grid-cols-3 gap-2.5">
                                        <div>
                                            <span class="mb-1 block text-[11px] font-semibold text-[#7c6457]">Small</span>
                                            <input id="swal-product-price-small" type="number" min="0" step="0.01" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-sm font-semibold tabular-nums text-[#231b17] outline-none" value="${escapeAttr(currentPriceSmall)}">
                                        </div>
                                        <div>
                                            <span class="mb-1 block text-[11px] font-semibold text-[#7c6457]">Medium</span>
                                            <input id="swal-product-price-medium" type="number" min="0" step="0.01" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-sm font-semibold tabular-nums text-[#231b17] outline-none" value="${escapeAttr(currentPriceMedium)}">
                                        </div>
                                        <div>
                                            <span class="mb-1 block text-[11px] font-semibold text-[#7c6457]">Large</span>
                                            <input id="swal-product-price-large" type="number" min="0" step="0.01" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-sm font-semibold tabular-nums text-[#231b17] outline-none" value="${escapeAttr(currentPriceLarge)}">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Size Availability</label>
                                    <div class="grid grid-cols-3 gap-2.5">
                                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-bold text-[#4a372d]">
                                            <input id="swal-product-small-active" type="checkbox" class="h-4 w-4 accent-[#b45309]" ${currentSmallActive ? 'checked' : ''}>
                                            <span>Small</span>
                                        </label>
                                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-bold text-[#4a372d]">
                                            <input id="swal-product-medium-active" type="checkbox" class="h-4 w-4 accent-[#b45309]" ${currentMediumActive ? 'checked' : ''}>
                                            <span>Medium</span>
                                        </label>
                                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs font-bold text-[#4a372d]">
                                            <input id="swal-product-large-active" type="checkbox" class="h-4 w-4 accent-[#b45309]" ${currentLargeActive ? 'checked' : ''}>
                                            <span>Large</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Discount (%)</label>
                                        <input id="swal-product-discount" type="number" min="0" max="100" step="0.01" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm font-semibold tabular-nums text-[#231b17] outline-none" value="${escapeAttr(currentDiscountPercent)}">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">New Image (Optional)</label>
                                        <div class="flex items-center gap-2.5">
                                            ${currentImageUrl ? `<img src="${escapeAttr(currentImageUrl)}" alt="Current image" class="h-10 w-10 shrink-0 rounded-lg border border-[#e3d4c8] object-cover">` : ''}
                                            <input id="swal-product-image" type="file" accept="image/*" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3 py-2 text-xs text-[#4a372d] outline-none">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-bold text-[#4a372d]">Description</label>
                                    <textarea id="swal-product-description" rows="3" class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] px-3.5 py-2.5 text-sm text-[#231b17] outline-none">${escapeAttr(currentDescription)}</textarea>
                                </div>
                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-[#4a372d]">
                                    <input id="swal-product-active" type="checkbox" class="h-4 w-4 accent-[#b45309]" ${currentActive ? 'checked' : ''}>
                                    <span>Active in Cashier POS</span>
                                </label>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Update Product',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#231b17',
                        cancelButtonColor: '#7c6457',
                        preConfirm: function() {
                            const name = document.getElementById('swal-product-name').value.trim();
                            const priceSmall = document.getElementById('swal-product-price-small').value.trim();
                            const priceMedium = document.getElementById('swal-product-price-medium').value.trim();
                            const priceLarge = document.getElementById('swal-product-price-large').value.trim();
                            const discountPercentRaw = document.getElementById('swal-product-discount').value.trim();
                            const categoryId = document.getElementById('swal-product-category').value;
                            const description = document.getElementById('swal-product-description').value.trim();
                            const isSmallActive = document.getElementById('swal-product-small-active').checked;
                            const isMediumActive = document.getElementById('swal-product-medium-active').checked;
                            const isLargeActive = document.getElementById('swal-product-large-active').checked;
                            const isActive = document.getElementById('swal-product-active').checked;
                            const imageInput = document.getElementById('swal-product-image');
                            const imageFile = imageInput && imageInput.files && imageInput.files[0] ? imageInput.files[0] : null;

                            if (!name || !priceSmall || !priceMedium || !priceLarge || !categoryId) {
                                Swal.showValidationMessage('Name, size prices, and category are required.');
                                return false;
                            }

                            const numericPriceSmall = Number(priceSmall);
                            const numericPriceMedium = Number(priceMedium);
                            const numericPriceLarge = Number(priceLarge);
                            const hasInvalidPrice = [numericPriceSmall, numericPriceMedium, numericPriceLarge]
                                .some(function(priceValue) {
                                    return Number.isNaN(priceValue) || priceValue < 0;
                                });

                            if (hasInvalidPrice) {
                                Swal.showValidationMessage('All size prices must be valid non-negative numbers.');
                                return false;
                            }

                            if (!isSmallActive && !isMediumActive && !isLargeActive) {
                                Swal.showValidationMessage('At least one size must be active.');
                                return false;
                            }

                            const numericDiscountPercent = discountPercentRaw === '' ? 0 : Number(discountPercentRaw);
                            if (Number.isNaN(numericDiscountPercent) || numericDiscountPercent < 0 || numericDiscountPercent > 100) {
                                Swal.showValidationMessage('Discount must be between 0 and 100.');
                                return false;
                            }

                            if (imageFile && imageFile.size > 2 * 1024 * 1024) {
                                Swal.showValidationMessage('Image must be at most 2MB.');
                                return false;
                            }

                            return {
                                name: name,
                                price_small: numericPriceSmall.toFixed(2),
                                price_medium: numericPriceMedium.toFixed(2),
                                price_large: numericPriceLarge.toFixed(2),
                                discount_percent: numericDiscountPercent.toFixed(2),
                                category_id: categoryId,
                                description: description,
                                is_small_active: isSmallActive ? '1' : '0',
                                is_medium_active: isMediumActive ? '1' : '0',
                                is_large_active: isLargeActive ? '1' : '0',
                                is_active: isActive ? '1' : '0',
                                image: imageFile,
                            };
                        },
                    }).then(function(result) {
                        if (!result.isConfirmed || !result.value) {
                            return;
                        }

                        const formData = new FormData();
                        const fields = {
                            _token: csrfToken,
                            _method: 'PUT',
                            name: result.value.name,
                            price_small: result.value.price_small,
                            price_medium: result.value.price_medium,
                            price_large: result.value.price_large,
                            discount_percent: result.value.discount_percent,
                            category_id: result.value.category_id,
                            description: result.value.description,
                            is_small_active: result.value.is_small_active,
                            is_medium_active: result.value.is_medium_active,
                            is_large_active: result.value.is_large_active,
                            is_active: result.value.is_active,
                        };

                        Object.keys(fields).forEach(function(key) {
                            formData.append(key, fields[key] ?? '');
                        });

                        if (result.value.image) {
                            formData.append('image', result.value.image);
                        }

                        fetch(updateUrl, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        }).then(function(response) {
                            if (response.ok || response.redirected) {
                                window.location.reload();
                                return;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Update failed',
                                text: 'Please check your input and try again.',
                                confirmButtonColor: '#231b17',
                            });
                        }).catch(function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Network error',
                                text: 'Could not update product right now.',
                                confirmButtonColor: '#231b17',
                            });
                        });
                    });
                });
            });
        });
    </script>
@endsection
