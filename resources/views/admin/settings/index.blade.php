@extends('layouts.app')

@section('content')
    @php
        $initialTab =
            session('activeSettingsTab') ??
            ($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation')
                ? 'security'
                : ($errors->has('shop_name') || $errors->has('khr_per_usd') || $errors->has('khqr_merchant_name')
                    ? 'shop'
                    : 'profile'));
        $shopSettings = $shopSettings ?? [
            'shop_name' => config('app.name', 'BrewLab Café'),
            'khr_per_usd' => (int) config('payments.khr_per_usd', 4000),
            'khqr_merchant_name' => config('payments.khqr.merchant_name', 'BrewLab Café'),
            'card_enabled' => (bool) config('payments.card_enabled', false),
        ];
        $nameParts = preg_split('/\s+/', trim((string) ($member->name ?? '')), 2) ?: [];
        $profileFirstName = old('first_name', $member->first_name ?? ($nameParts[0] ?? ''));
        $profileLastName = old('last_name', $member->last_name ?? ($nameParts[1] ?? ''));
        $profileInitials = strtoupper(
            substr((string) $profileFirstName, 0, 1) . substr((string) $profileLastName, 0, 1),
        );
        $profileInitials =
            $profileInitials !== '' ? $profileInitials : strtoupper(substr((string) ($member->name ?? 'U'), 0, 2));
        $avatarUrl = $member->avatarUrl();
        $removeAvatarOld = old('remove_avatar', '0') === '1';
        $showAvatarImage = $avatarUrl && !$removeAvatarOld;
    @endphp

    <div class="min-h-screen w-full overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'settings',
                'showFloatingAdminMenuButton' => false,
            ])

            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-7 xl:col-span-10">
                @include('admin.partials.header')

                <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-[#fff1e6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            <x-icon name="settings" class="h-3.5 w-3.5" />
                            <span>Settings</span>
                        </p>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">Account &amp; Shop Settings</h1>
                        <p class="mt-1 text-sm text-[#7c6457]">គ្រប់គ្រងព័ត៌មានគណនី សុវត្ថិភាព និងការកំណត់ហាង POS។</p>
                    </div>

                    <a href="{{ route('admin.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                        <x-icon name="arrow-left" class="h-3.5 w-3.5 text-[#8a7265]" />
                        <span>Dashboard</span>
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                        Please check the form and try again.
                    </div>
                @endif

                <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <aside class="lg:col-span-3">
                        <nav class="rounded-2xl border border-[#e8dbd0] bg-white p-2 shadow-2xs">
                                <button type="button" data-settings-tab="profile" @class([
                                    'flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition',
                                    'bg-[#fff1e8] font-semibold text-[#c56d39] ring-1 ring-[#f6d7c2]' =>
                                        $initialTab === 'profile',
                                    'text-[#6f5a4f] hover:bg-[#f8ede6]' => $initialTab !== 'profile',
                                ])>
                                    <x-icon name="user" class="h-4 w-4 shrink-0" />
                                    <span>Profile Settings</span>
                                </button>

                                <button type="button" data-settings-tab="security" @class([
                                    'mt-1 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition',
                                    'bg-[#fff1e8] font-semibold text-[#c56d39] ring-1 ring-[#f6d7c2]' =>
                                        $initialTab === 'security',
                                    'text-[#6f5a4f] hover:bg-[#f8ede6]' => $initialTab !== 'security',
                                ])>
                                    <x-icon name="lock" class="h-4 w-4 shrink-0" />
                                    <span>Password</span>
                                </button>

                                <button type="button" data-settings-tab="shop" @class([
                                    'mt-1 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition',
                                    'bg-[#fff1e8] font-semibold text-[#c56d39] ring-1 ring-[#f6d7c2]' =>
                                        $initialTab === 'shop',
                                    'text-[#6f5a4f] hover:bg-[#f8ede6]' => $initialTab !== 'shop',
                                ])>
                                    <x-icon name="store" class="h-4 w-4 shrink-0" />
                                    <span>Shop &amp; POS</span>
                                </button>

                                <a href="{{ route('admin.attendance.index') }}"
                                    class="mt-1 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-[#6f5a4f] transition hover:bg-[#f8ede6]">
                                    <x-icon name="calendar-check" class="h-4 w-4 shrink-0" />
                                    <span>Attendance</span>
                                </a>
                            </nav>
                        </aside>

                        <div class="lg:col-span-9">
                            <section data-settings-panel="profile"
                                class="{{ $initialTab === 'profile' ? '' : 'hidden' }} rounded-2xl border border-[#eadfd7] bg-white p-5 sm:p-6">
                                <form method="POST" action="{{ route('admin.settings.profile.update') }}"
                                    enctype="multipart/form-data" class="space-y-5">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" id="remove_avatar" name="remove_avatar"
                                        value="{{ old('remove_avatar', '0') }}">

                                    <div class="flex flex-wrap items-center gap-4">
                                        <div class="relative">
                                            <img id="profile-avatar-image"
                                                src="{{ $avatarUrl ?: 'data:image/gif;base64,R0lGODlhAQABAAAAACw=' }}"
                                                alt="Profile avatar"
                                                class="{{ $showAvatarImage ? '' : 'hidden' }} h-20 w-20 rounded-full object-cover ring-1 ring-[#ecd9cc]">
                                            <span id="profile-avatar-fallback"
                                                class="{{ $showAvatarImage ? 'hidden' : 'inline-flex' }} h-20 w-20 items-center justify-center rounded-full bg-[#2f241f] text-xl font-bold text-white">
                                                {{ $profileInitials }}
                                            </span>
                                            <label for="avatar"
                                                class="absolute -bottom-1 -right-1 inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-full bg-[#b45309] text-white shadow">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                            </label>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">
                                            <label for="avatar"
                                                class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-[#231b17] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#3a2d26]">
                                                <x-icon name="image" class="h-4 w-4" />
                                                <span>Upload New</span>
                                            </label>
                                            <button type="button" id="remove-avatar-button"
                                                class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#eadfd7] bg-white px-4 py-2 text-sm font-semibold text-[#6f5a4f] transition-colors hover:bg-[#f8ede6]">
                                                <x-icon name="trash-2" class="h-4 w-4" />
                                                <span>Delete avatar</span>
                                            </button>
                                        </div>

                                        <input id="avatar" name="avatar" type="file" accept="image/*" class="hidden">
                                    </div>

                                    @error('avatar')
                                        <p class="-mt-3 text-sm text-red-500">{{ $message }}</p>
                                    @enderror

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="first_name"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">First Name</label>
                                            <input id="first_name" name="first_name" type="text"
                                                value="{{ $profileFirstName }}" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                                placeholder="First name">
                                            @error('first_name')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="last_name"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">Last Name</label>
                                            <input id="last_name" name="last_name" type="text"
                                                value="{{ $profileLastName }}" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                                placeholder="Last name">
                                            @error('last_name')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="email"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">Email</label>
                                            <input id="email" name="email" type="email"
                                                value="{{ old('email', $member->email) }}" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                                placeholder="example@gmail.com">
                                            @error('email')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="phone"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">Mobile
                                                Number</label>
                                            <input id="phone" name="phone" type="text"
                                                value="{{ old('phone', $member->phone) }}"
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                                placeholder="+15551234567">
                                            @error('phone')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="gender"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">Gender</label>
                                            <select id="gender" name="gender"
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20">
                                                <option value="">Select gender</option>
                                                <option value="male" @selected(old('gender', $member->gender) === 'male')>Male</option>
                                                <option value="female" @selected(old('gender', $member->gender) === 'female')>Female</option>
                                                <option value="other" @selected(old('gender', $member->gender) === 'other')>Other</option>
                                            </select>
                                            @error('gender')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#231b17] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#3a2d26]">
                                        <x-icon name="check" class="h-4 w-4" />
                                        <span>Save Profile</span>
                                    </button>
                                </form>
                            </section>

                            <section data-settings-panel="security"
                                class="{{ $initialTab === 'security' ? '' : 'hidden' }} rounded-2xl border border-[#eadfd7] bg-white p-5 sm:p-6">
                                <h2 class="text-xl font-bold text-[#2f241f]">Password</h2>
                                <p class="mt-1 text-sm text-slate-500">Change your password to keep your account secure.
                                </p>

                                <form method="POST" action="{{ route('admin.settings.password.update') }}"
                                    class="mt-6 space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <div>
                                        <label for="current_password"
                                            class="mb-1 block text-sm font-semibold text-[#5f4b40]">Current
                                            Password</label>
                                        <input id="current_password" name="current_password" type="password" required
                                            class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                            placeholder="Enter current password">
                                        @error('current_password')
                                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="password"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">New
                                                Password</label>
                                            <input id="password" name="password" type="password" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                                placeholder="Minimum 8 characters">
                                            @error('password')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="password_confirmation"
                                                class="mb-1 block text-sm font-semibold text-[#5f4b40]">Confirm
                                                Password</label>
                                            <input id="password_confirmation" name="password_confirmation"
                                                type="password" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#f4a06b] focus:ring-2 focus:ring-[#f4a06b]/20"
                                                placeholder="Re-enter new password">
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#231b17] px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-[#3a2d26]">
                                        <x-icon name="lock" class="h-4 w-4" />
                                        <span>Change Password</span>
                                    </button>
                                </form>
                            </section>

                            <section data-settings-panel="shop"
                                class="{{ $initialTab === 'shop' ? '' : 'hidden' }} rounded-2xl border border-[#eadfd7] bg-white p-5 sm:p-6">
                                <h2 class="text-xl font-bold text-[#2f241f]">Shop &amp; POS Settings</h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    កំណត់ឈ្មោះហាង អត្រាប្ដូរប្រាក់ប្រចាំថ្ងៃ និងវិធីទូទាត់សម្រាប់ POS ដោយមិនបាច់កែ .env។
                                </p>

                                <form method="POST" action="{{ route('admin.settings.shop.update') }}" class="mt-6 space-y-5">
                                    @csrf
                                    @method('PUT')

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="shop_name" class="mb-1 block text-sm font-semibold text-[#5f4b40]">
                                                Shop Name · ឈ្មោះហាង
                                            </label>
                                            <input id="shop_name" name="shop_name" type="text"
                                                value="{{ old('shop_name', $shopSettings['shop_name']) }}" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#b45309] focus:ring-2 focus:ring-[#b45309]/15">
                                            @error('shop_name')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="khr_per_usd" class="mb-1 block text-sm font-semibold text-[#5f4b40]">
                                                Exchange Rate (KHR per $1) · អត្រាប្ដូរប្រាក់
                                            </label>
                                            <div class="relative">
                                                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-[#8a7265]">៛</span>
                                                <input id="khr_per_usd" name="khr_per_usd" type="number" min="100" max="100000" step="1"
                                                    value="{{ old('khr_per_usd', $shopSettings['khr_per_usd']) }}" required
                                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white py-3 pl-8 pr-4 text-sm font-bold tabular-nums outline-none transition focus:border-[#b45309] focus:ring-2 focus:ring-[#b45309]/15">
                                            </div>
                                            <p class="mt-1 text-xs text-[#8a7265]">Applies immediately to Cashier POS totals and change calculation.</p>
                                            @error('khr_per_usd')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label for="khqr_merchant_name" class="mb-1 block text-sm font-semibold text-[#5f4b40]">
                                                KHQR Merchant Name
                                            </label>
                                            <input id="khqr_merchant_name" name="khqr_merchant_name" type="text"
                                                value="{{ old('khqr_merchant_name', $shopSettings['khqr_merchant_name']) }}" required
                                                class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#b45309] focus:ring-2 focus:ring-[#b45309]/15">
                                            @error('khqr_merchant_name')
                                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="flex items-end">
                                            <label class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-xl border border-[#ecd9cc] bg-[#fcfaf8] px-4 py-3">
                                                <div>
                                                    <span class="block text-sm font-semibold text-[#231b17]">Enable Card Terminal</span>
                                                    <span class="block text-xs text-[#7c6457]">Show Card option on POS checkout</span>
                                                </div>
                                                <input type="checkbox" name="card_enabled" value="1"
                                                    @checked(old('card_enabled', $shopSettings['card_enabled']))
                                                    class="h-4 w-4 rounded accent-[#b45309]">
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#231b17] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#3a2d26]">
                                        <x-icon name="check" class="h-4 w-4" />
                                        <span>Save Shop &amp; POS Settings</span>
                                    </button>
                                </form>
                            </section>
                        </div>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = Array.from(document.querySelectorAll('[data-settings-tab]'));
            const tabPanels = Array.from(document.querySelectorAll('[data-settings-panel]'));
            const initialTab = @json($initialTab);
            const alertData = @json(session('alert'));
            const avatarInput = document.getElementById('avatar');
            const removeAvatarInput = document.getElementById('remove_avatar');
            const removeAvatarButton = document.getElementById('remove-avatar-button');
            const avatarImage = document.getElementById('profile-avatar-image');
            const avatarFallback = document.getElementById('profile-avatar-fallback');

            const setTab = function(tabName) {
                tabButtons.forEach(function(button) {
                    const isActive = button.getAttribute('data-settings-tab') === tabName;
                    button.classList.toggle('bg-[#fff1e8]', isActive);
                    button.classList.toggle('font-semibold', isActive);
                    button.classList.toggle('text-[#c56d39]', isActive);
                    button.classList.toggle('ring-1', isActive);
                    button.classList.toggle('ring-[#f6d7c2]', isActive);
                    button.classList.toggle('text-[#6f5a4f]', !isActive);
                    button.classList.toggle('hover:bg-[#f8ede6]', !isActive);
                });

                tabPanels.forEach(function(panel) {
                    const isActive = panel.getAttribute('data-settings-panel') === tabName;
                    panel.classList.toggle('hidden', !isActive);
                });

                history.replaceState({
                    tab: tabName
                }, '', '#' + tabName);
            };

            tabButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    setTab(button.getAttribute('data-settings-tab'));
                });
            });

            const showAvatarFallback = function() {
                if (avatarImage) {
                    avatarImage.classList.add('hidden');
                    avatarImage.setAttribute('src', 'data:image/gif;base64,R0lGODlhAQABAAAAACw=');
                }
                if (avatarFallback) {
                    avatarFallback.classList.remove('hidden');
                    avatarFallback.classList.add('inline-flex');
                }
            };

            if (avatarInput) {
                avatarInput.addEventListener('change', function() {
                    if (!avatarInput.files || avatarInput.files.length === 0) {
                        return;
                    }

                    if (removeAvatarInput) {
                        removeAvatarInput.value = '0';
                    }

                    const file = avatarInput.files[0];
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        if (avatarImage && event.target && typeof event.target.result === 'string') {
                            avatarImage.setAttribute('src', event.target.result);
                            avatarImage.classList.remove('hidden');
                        }
                        if (avatarFallback) {
                            avatarFallback.classList.add('hidden');
                            avatarFallback.classList.remove('inline-flex');
                        }
                    };
                    reader.readAsDataURL(file);
                });
            }

            if (removeAvatarButton) {
                removeAvatarButton.addEventListener('click', function() {
                    if (removeAvatarInput) {
                        removeAvatarInput.value = '1';
                    }
                    if (avatarInput) {
                        avatarInput.value = '';
                    }
                    showAvatarFallback();
                });
            }

            const hashTab = ['#security', '#profile', '#shop'].includes(window.location.hash)
                ? window.location.hash.slice(1)
                : null;
            setTab(hashTab || initialTab);

            if (!alertData) {
                return;
            }

            Swal.fire({
                icon: alertData.icon ?? 'success',
                title: alertData.title ?? 'Done',
                text: alertData.text ?? '',
                confirmButtonColor: '#f4a06b',
            });
        });
    </script>
@endsection
