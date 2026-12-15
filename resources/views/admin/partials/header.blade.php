@php
    $headerCurrentUser = $currentUser ?? auth()->user();
    $headerDisplayName =
        $displayName ??
        trim((string) ($headerCurrentUser->first_name ?? '') . ' ' . (string) ($headerCurrentUser->last_name ?? ''));
    $headerDisplayName = $headerDisplayName !== '' ? $headerDisplayName : (string) ($headerCurrentUser->name ?? 'Admin');
    $headerInitials = $initials ??
        collect(explode(' ', $headerDisplayName))
            ->filter()
            ->map(fn(string $namePart): string => strtoupper(substr($namePart, 0, 1)))
            ->take(2)
            ->implode('');
    $headerAvatarUrl = $avatarUrl ?? $headerCurrentUser?->avatarUrl();
    $headerSearchQuery = $searchQuery ?? $adminHeaderSearchQuery ?? '';
    $headerSearchSuggestions = collect($searchSuggestions ?? $adminHeaderSearchSuggestions ?? []);
    $headerNotifications = collect($dashboardNotifications ?? $adminHeaderNotifications ?? []);
    $headerNotificationCount = (int) ($notificationCount ?? $adminHeaderNotificationCount ?? $headerNotifications->count());
@endphp

<div class="mb-5 flex items-center gap-2 sm:mb-6 sm:gap-3">
    <button type="button" data-admin-sidebar-open aria-label="Open sidebar"
        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#e6d7cc] bg-white text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0] sm:w-auto sm:gap-2 sm:px-3.5 lg:hidden">
        <x-icon name="menu" class="h-4 w-4 text-[#b45309]" />
        <span class="hidden sm:inline">Menu</span>
    </button>

    <form action="{{ route('admin.search') }}" method="GET" data-dashboard-search-form class="relative min-w-0 flex-1">
        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9b8577]">
            <x-icon name="search" class="h-4 w-4" />
        </span>
        <input id="dashboard-search-input" type="text" name="q" value="{{ $headerSearchQuery }}" autocomplete="off"
            placeholder="ស្វែងរក orders, products, categories, users, settings..."
            class="h-11 w-full rounded-xl border border-[#e6d7cc] bg-white py-2.5 pl-10 pr-3 text-[13px] font-medium text-[#231b17] placeholder:text-[#9c877a] outline-none transition-colors focus:border-[#b45309] focus:ring-4 focus:ring-[#b45309]/10 sm:pl-11 sm:pr-4 sm:text-sm">

        <div id="dashboard-search-dropdown"
            class="absolute left-0 right-0 top-[calc(100%+0.45rem)] z-40 hidden overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-xl">
            <div id="dashboard-search-option-list" role="listbox" class="max-h-72 overflow-y-auto p-1.5">
                @foreach ($headerSearchSuggestions as $suggestion)
                    <button type="button" data-search-option data-value="{{ $suggestion['value'] }}" aria-selected="false"
                        data-search-text="{{ strtolower($suggestion['label'] . ' ' . $suggestion['type'] . ' ' . ($suggestion['meta'] ?? '')) }}"
                        class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left transition-colors hover:bg-[#fff4eb]">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-bold text-[#231b17]">
                                {{ $suggestion['label'] }}
                            </span>
                            @if (!empty($suggestion['meta']))
                                <span class="block truncate text-xs text-[#8a7265]">
                                    {{ $suggestion['meta'] }}
                                </span>
                            @endif
                        </span>
                        <span class="rounded-full border border-[#f1ddce] bg-[#fff7f1] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#b45309]">
                            {{ $suggestion['type'] }}
                        </span>
                    </button>
                @endforeach
            </div>
            <p id="dashboard-search-empty" class="hidden border-t border-[#f0e4db] px-4 py-3 text-xs text-[#8a7265]">
                No matching items
            </p>
        </div>
    </form>

    <div class="flex shrink-0 items-center justify-end gap-2">
        <div class="relative" data-admin-notification data-fetch-url="{{ route('admin.notifications.index') }}"
            data-mark-read-url="{{ route('admin.notifications.read') }}"
            data-remove-item-url="{{ route('admin.notifications.remove.item') }}"
            data-remove-url="{{ route('admin.notifications.remove') }}">
            <button type="button" data-admin-notification-button
                class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-[#e6d7cc] bg-white text-[#5c4438] transition-colors hover:border-[#d5bba8] hover:text-[#b45309]"
                aria-label="Open notifications" aria-expanded="false">
                <x-icon name="bell" class="h-4.5 w-4.5" :strokeWidth="1.9" />
                <span data-admin-notification-dot
                    class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#d91f2a] px-1 text-[10px] font-bold tabular-nums text-white {{ $headerNotificationCount > 0 ? '' : 'hidden' }}">
                    <span data-admin-notification-count class="relative">{{ number_format($headerNotificationCount) }}</span>
                </span>
            </button>

            <div data-admin-notification-panel
                class="absolute right-0 top-[calc(100%+0.55rem)] z-40 hidden w-[320px] overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-xl sm:w-[360px]">
                <div class="flex items-center justify-between border-b border-[#f0e4db] px-4 py-3">
                    <div>
                        <p class="text-sm font-extrabold text-[#231b17]">Notifications</p>
                        <p class="text-[11px] text-[#8a7265]">Latest 5 items</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" data-admin-notification-mark
                            class="rounded-lg border border-[#f1ddce] bg-[#fff7f1] px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-[#b45309] transition-colors hover:bg-[#ffeede]">
                            Mark
                        </button>
                        <button type="button" data-admin-notification-remove
                            class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-rose-700 transition-colors hover:bg-rose-100">
                            Clear
                        </button>
                        <span data-admin-notification-header-count
                            class="rounded-full bg-[#fff1e6] px-2 py-0.5 text-[11px] font-bold tabular-nums text-[#b45309]">
                            {{ number_format($headerNotificationCount) }}
                        </span>
                    </div>
                </div>
                <div data-admin-notification-list class="max-h-80 overflow-y-auto p-2">
                    @foreach ($headerNotifications as $notification)
                        <div data-admin-notification-item data-admin-notification-id="{{ (int) ($notification['id'] ?? 0) }}"
                            data-admin-notification-source="{{ (string) ($notification['source'] ?? '') }}"
                            class="mb-2 rounded-xl border border-[#f0e4db] bg-[#fcfaf8] p-3 last:mb-0">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                                    {{ $notification['title'] }}
                                </p>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] tabular-nums text-[#8a7265]">{{ $notification['time'] }}</span>
                                    @if (!empty($notification['source']) && !empty($notification['id']))
                                        <button type="button" data-admin-notification-item-remove
                                            data-source="{{ (string) $notification['source'] }}"
                                            data-id="{{ (int) $notification['id'] }}"
                                            class="inline-flex h-5 w-5 items-center justify-center rounded-md border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100"
                                            aria-label="Remove notification item">
                                            <x-icon name="x" class="h-3 w-3" />
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-[#4f3a2f]">{{ $notification['message'] }}</p>
                        </div>
                    @endforeach
                    <div data-admin-notification-empty
                        class="rounded-xl border border-dashed border-[#e5d5c9] px-4 py-5 text-center {{ $headerNotificationCount > 0 ? 'hidden' : '' }}">
                        <p class="text-xs font-semibold text-[#8a7265]">No new notifications.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative" data-admin-profile>
            <button type="button" data-admin-profile-button
                class="inline-flex h-11 items-center gap-2 rounded-xl border border-[#e6d7cc] bg-white px-2 pr-2.5 text-[#231b17] transition-colors hover:border-[#d5bba8] hover:bg-[#faf6f2] sm:px-2.5"
                aria-label="Open profile menu" aria-expanded="false">
                <span class="flex h-7 w-7 items-center justify-center overflow-hidden rounded-full bg-[#231b17] text-[11px] font-bold text-white">
                    @if ($headerAvatarUrl)
                        <img src="{{ $headerAvatarUrl }}" alt="Profile avatar" class="h-full w-full object-cover">
                    @else
                        {{ $headerInitials !== '' ? $headerInitials : 'A' }}
                    @endif
                </span>
                <span class="hidden text-xs font-bold sm:inline">{{ $headerDisplayName }}</span>
                <x-icon name="chevron-down" class="h-3.5 w-3.5 text-[#8a7265]" />
            </button>

            <div data-admin-profile-panel
                class="absolute right-0 top-[calc(100%+0.55rem)] z-40 hidden w-[260px] overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-xl">
                <div class="border-b border-[#f0e4db] px-4 py-3">
                    <p class="truncate text-sm font-bold text-[#231b17]">{{ $headerDisplayName }}</p>
                    <p class="truncate text-xs text-[#8a7265]">{{ $headerCurrentUser->email ?? '-' }}</p>
                </div>
                <div class="p-1.5 space-y-0.5">
                    <a href="{{ route('admin.orders.index') }}"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                        <x-icon name="receipt" class="h-4 w-4 text-[#b45309]" />
                        <span>Orders &amp; Refunds</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                        <x-icon name="settings" class="h-4 w-4 text-[#b45309]" />
                        <span>Settings</span>
                    </a>
                    <a href="{{ route('admin.attendance.index') }}"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                        <x-icon name="calendar-check" class="h-4 w-4 text-[#b45309]" />
                        <span>Attendance</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1 border-t border-[#f0e4db]">
                        @csrf
                        <button type="submit"
                            class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-50">
                            <x-icon name="log-out" class="h-4 w-4" />
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
