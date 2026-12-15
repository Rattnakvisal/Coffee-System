@php
    $activeAdminMenu = $activeAdminMenu ?? 'dashboard';
    $showFloatingAdminMenuButton = $showFloatingAdminMenuButton ?? true;

    $menuGroups = [
        [
            'label' => 'Main',
            'items' => [
                [
                    'key' => 'dashboard',
                    'label' => 'Dashboard',
                    'route' => route('admin.index'),
                    'icon' => 'layout-dashboard',
                ],
                [
                    'key' => 'orders',
                    'label' => 'Orders',
                    'route' => route('admin.orders.index'),
                    'icon' => 'receipt',
                ],
                [
                    'key' => 'reports',
                    'label' => 'Reports',
                    'route' => route('admin.reports'),
                    'icon' => 'bar-chart-3',
                ],
                [
                    'key' => 'inventory',
                    'label' => 'Inventory',
                    'route' => route('admin.inventory.index'),
                    'icon' => 'wallet',
                ],
            ],
        ],
        [
            'label' => 'Management',
            'items' => [
                [
                    'key' => 'products',
                    'label' => 'Products',
                    'route' => route('admin.products.index'),
                    'icon' => 'coffee',
                ],
                [
                    'key' => 'categories',
                    'label' => 'Categories',
                    'route' => route('admin.categories.index'),
                    'icon' => 'layers',
                ],
                [
                    'key' => 'users',
                    'label' => 'Users',
                    'route' => route('admin.users.index'),
                    'icon' => 'users',
                ],
            ],
        ],
        [
            'label' => 'System',
            'items' => [
                [
                    'key' => 'attendance',
                    'label' => 'Attendance',
                    'route' => route('admin.attendance.index'),
                    'icon' => 'calendar-check',
                ],
                [
                    'key' => 'settings',
                    'label' => 'Settings',
                    'route' => route('admin.settings.index'),
                    'icon' => 'settings',
                ],
            ],
        ],
    ];
@endphp

@if ($showFloatingAdminMenuButton)
    <button type="button" data-admin-sidebar-open aria-label="Open sidebar"
        class="fixed left-4 top-4 z-40 inline-flex items-center gap-2 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] shadow-md lg:hidden">
        <x-icon name="menu" class="h-4 w-4 text-[#b45309]" />
        <span>Menu</span>
    </button>
@endif

<div data-admin-sidebar-overlay
    class="fixed inset-0 z-40 hidden bg-[#1a120e]/60 opacity-0 backdrop-blur-[2px] transition-opacity duration-200 lg:hidden">
</div>

<aside data-admin-sidebar
    class="fixed inset-y-0 left-0 z-50 flex w-[86vw] max-w-82.5 -translate-x-full flex-col overflow-hidden bg-linear-to-b from-[#2f241f] via-[#2a211d] to-[#241c18] text-white shadow-2xl transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:z-20 lg:col-span-3 lg:h-screen lg:w-auto lg:max-w-none lg:translate-x-0 xl:col-span-2">
    <div class="flex h-full min-h-0 flex-col">
        <div class="border-b border-white/10 px-5 pb-4 pt-5">
            <div class="flex items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#fff6e9]">
                        <x-brand-logo :size="38" />
                    </span>

                    <div class="min-w-0">
                        <p class="truncate text-base font-extrabold tracking-tight">BrewLab Café</p>
                        <p class="text-[11px] font-medium text-white/60">Admin Workspace</p>
                    </div>
                </div>

                <button type="button" data-admin-sidebar-close aria-label="Close sidebar"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 text-white/70 transition-colors hover:text-white lg:hidden">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        </div>

        <div data-admin-sidebar-scroll
            class="admin-sidebar-scroll flex-1 min-h-0 overflow-y-auto overflow-x-hidden px-3.5 py-4">
            @foreach ($menuGroups as $group)
                <div class="{{ !$loop->first ? 'mt-5' : '' }}">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-white/40">
                        {{ $group['label'] }}
                    </p>

                    <nav class="mt-2 space-y-1">
                        @foreach ($group['items'] as $item)
                            @php($isActive = $activeAdminMenu === $item['key'])

                            <a href="{{ $item['route'] }}" data-admin-menu-link data-admin-sidebar-close @class([
                                'group relative flex items-center gap-3 overflow-hidden rounded-xl px-3 py-2.5 text-sm transition-colors',
                                'bg-white/10 font-bold text-white' => $isActive,
                                'font-medium text-white/75 hover:bg-white/5 hover:text-white' => !$isActive,
                            ])>
                                @if ($isActive)
                                    <span class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-[#f4a06b]"></span>
                                @endif

                                <span @class([
                                    'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border transition-colors',
                                    'border-[#f4a06b]/45 bg-[#f4a06b]/15 text-[#f4a06b]' => $isActive,
                                    'border-white/10 text-white/70 group-hover:text-white' => !$isActive,
                                ])>
                                    <x-icon :name="$item['icon']" class="h-4 w-4" :strokeWidth="1.9" />
                                </span>

                                <span class="flex-1 truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            @endforeach
        </div>

        <div class="space-y-2 border-t border-white/10 p-3.5">
            <a href="{{ route('cashier.index') }}"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#b45309] px-3.5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#964307]">
                <x-icon name="store" class="h-4 w-4" />
                <span>Open POS Terminal</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-3.5 py-2 text-xs font-semibold text-white/80 transition-colors hover:bg-white/10 hover:text-white">
                    <x-icon name="log-out" class="h-3.5 w-3.5" />
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </div>
</aside>
@vite('resources/js/app.js')
