@extends('layouts.app')

@section('content')
    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'users',
                'showFloatingAdminMenuButton' => false,
            ])
            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-7 xl:col-span-10">
                @include('admin.partials.header')

                <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-[#fff1e6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            <x-icon name="users" class="h-3.5 w-3.5" />
                            <span>Team &amp; Roles</span>
                        </p>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">User Management</h1>
                        <p class="mt-1 text-sm text-[#7c6457]">បង្កើត និងគ្រប់គ្រងគណនីបុគ្គលិក Admin និង Cashier។</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('admin.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="arrow-left" class="h-3.5 w-3.5 text-[#8a7265]" />
                            <span>Dashboard</span>
                        </a>
                        <button type="button"
                            class="js-open-add-user inline-flex items-center gap-1.5 rounded-xl bg-[#231b17] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            <x-icon name="user-plus" class="h-3.5 w-3.5" />
                            <span>Add Member</span>
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                        Please check the form and try again.
                    </div>
                @endif

                <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
                    <template id="add-user-template">
                        <form id="swal-add-user-form" method="POST" action="{{ route('admin.users.store') }}"
                            enctype="multipart/form-data" class="space-y-4 text-left">
                            @csrf

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="swal-add-user-first-name"
                                        class="mb-1 block text-sm font-semibold text-[#5f4b40]">First Name</label>
                                    <input id="swal-add-user-first-name" name="first_name" type="text"
                                        value="{{ old('first_name') }}" required
                                        class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                        placeholder="First name">
                                </div>
                                <div>
                                    <label for="swal-add-user-last-name"
                                        class="mb-1 block text-sm font-semibold text-[#5f4b40]">Last Name</label>
                                    <input id="swal-add-user-last-name" name="last_name" type="text"
                                        value="{{ old('last_name') }}" required
                                        class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                        placeholder="Last name">
                                </div>
                            </div>

                            <div>
                                <label for="swal-add-user-email"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Email</label>
                                <input id="swal-add-user-email" name="email" type="email"
                                    value="{{ old('email') }}" required
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="member@example.com">
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="swal-add-user-phone"
                                        class="mb-1 block text-sm font-semibold text-[#5f4b40]">Phone</label>
                                    <input id="swal-add-user-phone" name="phone" type="text"
                                        value="{{ old('phone') }}"
                                        class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                        placeholder="+1##########">
                                </div>
                                <div>
                                    <label for="swal-add-user-gender"
                                        class="mb-1 block text-sm font-semibold text-[#5f4b40]">Gender</label>
                                    <select id="swal-add-user-gender" name="gender"
                                        class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                        <option value="">Prefer not to say</option>
                                        <option value="male" @selected(old('gender') === 'male')>Male</option>
                                        <option value="female" @selected(old('gender') === 'female')>Female</option>
                                        <option value="other" @selected(old('gender') === 'other')>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="swal-add-user-role"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Role</label>
                                <select id="swal-add-user-role" name="role_id" required
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                    <option value="">Select role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                                            {{ str($role->name)->headline() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="swal-add-user-password"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Password</label>
                                <input id="swal-add-user-password" name="password" type="password" required
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="Minimum 8 characters">
                            </div>

                            <div>
                                <label for="swal-add-user-password-confirmation"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Confirm Password</label>
                                <input id="swal-add-user-password-confirmation" name="password_confirmation"
                                    type="password" required
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="Re-enter password">
                            </div>

                            <div>
                                <label for="swal-add-user-avatar"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Profile Photo</label>
                                <input id="swal-add-user-avatar" name="avatar" type="file" accept="image/*"
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                            </div>

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#2f241f] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#201813]">
                                Add Member
                            </button>
                        </form>
                    </template>

                    <section class="overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-2xs xl:col-span-3">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#f0e4db] px-5 py-4 sm:px-6">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                                    <x-icon name="users" class="h-4 w-4" />
                                </span>
                                <div>
                                    <h2 class="text-base font-extrabold text-[#231b17]">Team Members</h2>
                                    <p class="text-xs text-[#8a7265]">{{ number_format($users->total()) }} {{ Str::plural('member', $users->total()) }}</p>
                                </div>
                            </div>
                            <form id="user-search-form" method="GET" action="{{ route('admin.users.index') }}"
                                class="relative w-full max-w-sm">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#9b8274]">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                                <input id="user-search-input" type="text" name="search" value="{{ $search }}"
                                    autocomplete="off" placeholder="Search by name or email..."
                                    class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] py-2.5 pl-10 pr-36 text-xs font-medium text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                <div class="absolute right-1.5 top-1/2 flex -translate-y-1/2 items-center gap-1">
                                    @if ($search !== '')
                                        <a href="{{ route('admin.users.index') }}"
                                            class="inline-flex items-center gap-1 rounded-lg border border-[#e5d5c9] bg-white px-2.5 py-1.5 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]">
                                            <x-icon name="x" class="h-3 w-3" />
                                            <span>Clear</span>
                                        </a>
                                    @endif
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 rounded-lg bg-[#231b17] px-3 py-1.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                                        <x-icon name="search" class="h-3 w-3" />
                                        <span>Search</span>
                                    </button>
                                </div>
                                <div id="user-search-suggestions"
                                    class="absolute z-20 mt-2 hidden w-full overflow-hidden rounded-xl border border-[#ecd9cc] bg-white shadow-lg">
                                </div>
                            </form>
                        </div>

                        <div class="coffee-table-scroll overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-sm">
                                <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                    <tr>
                                        <th class="px-5 py-3.5">Profile</th>
                                        <th class="px-4 py-3.5">Email</th>
                                        <th class="px-4 py-3.5">Role</th>
                                        <th class="px-4 py-3.5">Created By</th>
                                        <th class="px-4 py-3.5">Joined</th>
                                        <th class="px-5 py-3.5 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#f2e7df]">
                                    @forelse ($users as $member)
                                        @php
                                            $memberDisplayName = trim((string) ($member->first_name ?? '') . ' ' . (string) ($member->last_name ?? ''));
                                            $memberDisplayName = $memberDisplayName !== '' ? $memberDisplayName : (string) $member->name;
                                            $memberFirstNameForForm = (string) ($member->first_name ?? '');
                                            $memberLastNameForForm = (string) ($member->last_name ?? '');
                                            if ($memberFirstNameForForm === '' && $memberLastNameForForm === '' && trim((string) $member->name) !== '') {
                                                $nameParts = preg_split('/\s+/', trim((string) $member->name), 2);
                                                $memberFirstNameForForm = (string) ($nameParts[0] ?? '');
                                                $memberLastNameForForm = (string) ($nameParts[1] ?? '');
                                            }
                                            $memberInitials = collect(explode(' ', $memberDisplayName))
                                                ->filter()
                                                ->map(fn(string $namePart): string => strtoupper(substr($namePart, 0, 1)))
                                                ->take(2)
                                                ->implode('');
                                            $memberAvatarUrl = $member->avatarUrl();
                                            $createdByName = trim(
                                                (string) ($member->creator?->first_name ?? '') .
                                                    ' ' .
                                                    (string) ($member->creator?->last_name ?? ''),
                                            );
                                            $createdByName =
                                                $createdByName !== ''
                                                    ? $createdByName
                                                    : (string) ($member->creator?->name ?? 'System');
                                            $isAdminRole = strtolower((string) ($member->role?->name ?? '')) === 'admin';
                                        @endphp
                                        <tr class="align-middle transition-colors hover:bg-[#fcfaf8]">
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    @if ($memberAvatarUrl)
                                                        <img src="{{ $memberAvatarUrl }}" alt="{{ $memberDisplayName }}"
                                                            class="h-10 w-10 shrink-0 rounded-xl object-cover ring-1 ring-[#eadfd7]">
                                                    @else
                                                        <span
                                                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#231b17] text-xs font-bold text-white">{{ $memberInitials }}</span>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <p class="truncate font-bold text-[#231b17]">{{ $memberDisplayName }}</p>
                                                        <p class="text-xs text-[#8a7265]">{{ $member->phone ?: 'No phone' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-xs text-[#5c4438]">{{ $member->email }}</td>
                                            <td class="px-4 py-4">
                                                <span @class([
                                                    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide',
                                                    'border border-[#f2d4be] bg-[#fff3e8] text-[#b45309]' => $isAdminRole,
                                                    'border border-sky-200 bg-sky-50 text-sky-700' => !$isAdminRole,
                                                ])>
                                                    @if ($isAdminRole)
                                                        <x-icon name="shield" class="h-3 w-3" />
                                                    @else
                                                        <x-icon name="user" class="h-3 w-3" />
                                                    @endif
                                                    <span>{{ str($member->role?->name ?? 'N/A')->headline() }}</span>
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-xs font-medium text-[#5c4438]">{{ $createdByName }}</td>
                                            <td class="px-4 py-4 text-xs tabular-nums text-[#8a7265]">
                                                {{ optional($member->created_at)->format('M d, Y') }}</td>
                                            <td class="px-5 py-4">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button type="button"
                                                        class="js-edit-trigger inline-flex items-center gap-1.5 rounded-lg border border-[#e5d5c9] bg-white px-3 py-1.5 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]"
                                                        data-update-url="{{ route('admin.users.update', $member) }}"
                                                        data-first-name="{{ $memberFirstNameForForm }}"
                                                        data-last-name="{{ $memberLastNameForForm }}"
                                                        data-email="{{ $member->email }}"
                                                        data-phone="{{ $member->phone }}"
                                                        data-gender="{{ $member->gender }}"
                                                        data-role-id="{{ $member->role_id }}"
                                                        data-avatar-url="{{ $memberAvatarUrl }}">
                                                        <x-icon name="pencil" class="h-3.5 w-3.5 text-[#8a7265]" />
                                                        <span>Edit</span>
                                                    </button>

                                                    @if (auth()->id() !== $member->id)
                                                        <form method="POST"
                                                            action="{{ route('admin.users.destroy', $member) }}"
                                                            class="js-delete-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-100">
                                                                <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                                                <span>Delete</span>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center gap-1 rounded-lg bg-[#faf7f4] px-3 py-1.5 text-xs font-bold text-[#8a7265]">
                                                            <x-icon name="check" class="h-3 w-3" />
                                                            <span>Current</span>
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-5 py-12 text-center text-sm text-[#8a7265]">No members found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($users->hasPages())
                            <div class="border-t border-[#f0e4db] px-5 py-4 sm:px-6">
                                {{ $users->links() }}
                            </div>
                        @endif
                    </section>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const escapeHtml = function(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            const alertData = @json(session('alert'));
            const roleOptions = @json(
                $roles->map(fn($role) => [
                            'id' => (string) $role->id,
                            'name' => (string) str($role->name)->headline(),
                        ])->values());
            const csrfToken = @json(csrf_token());
            const suggestionsUrl = @json(route('admin.users.suggestions'));
            const searchForm = document.getElementById('user-search-form');
            const searchInput = document.getElementById('user-search-input');
            const suggestionsBox = document.getElementById('user-search-suggestions');
            const addUserTrigger = document.querySelector('.js-open-add-user');
            const addUserTemplate = document.getElementById('add-user-template');

            if (addUserTrigger && addUserTemplate) {
                addUserTrigger.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Add member',
                        html: addUserTemplate.innerHTML,
                        showConfirmButton: false,
                        showCloseButton: true,
                        width: 680,
                        didOpen: function() {
                            const form = document.getElementById('swal-add-user-form');

                            if (!form) return;

                            form.addEventListener('submit', function(event) {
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
                    confirmButtonColor: '#f4a06b',
                });
            }

            document.querySelectorAll('.js-delete-form').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Delete this member?',
                        text: 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#64748b',
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            document.querySelectorAll('.js-edit-trigger').forEach(function(button) {
                button.addEventListener('click', function() {
                    const updateUrl = button.dataset.updateUrl;
                    const currentFirstName = button.dataset.firstName ?? '';
                    const currentLastName = button.dataset.lastName ?? '';
                    const currentEmail = button.dataset.email ?? '';
                    const currentPhone = button.dataset.phone ?? '';
                    const currentGender = button.dataset.gender ?? '';
                    const currentRoleId = button.dataset.roleId ?? '';
                    const currentAvatarUrl = button.dataset.avatarUrl ?? '';

                    const roleSelectOptions = roleOptions.map(function(role) {
                        const selected = role.id === currentRoleId ? 'selected' : '';
                        return '<option value="' + role.id + '" ' + selected + '>' + role
                            .name + '</option>';
                    }).join('');

                    const genderOptions = [{
                            value: '',
                            label: 'Prefer not to say'
                        },
                        {
                            value: 'male',
                            label: 'Male'
                        },
                        {
                            value: 'female',
                            label: 'Female'
                        },
                        {
                            value: 'other',
                            label: 'Other'
                        },
                    ].map(function(option) {
                        const selected = option.value === currentGender ? 'selected' : '';
                        return '<option value="' + option.value + '" ' + selected + '>' + option
                            .label + '</option>';
                    }).join('');

                    const avatarPreview = currentAvatarUrl ?
                        `
                            <img src="${escapeHtml(currentAvatarUrl)}" alt="Current profile photo" class="h-14 w-14 rounded-xl object-cover ring-1 ring-black/5">
                        ` :
                        `
                            <span class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-[#2f241f] text-sm font-bold text-white">
                                N/A
                            </span>
                        `;

                    Swal.fire({
                        title: 'Edit member',
                        html: `
                            <form id="swal-edit-user-form" method="POST" action="${escapeHtml(updateUrl)}" enctype="multipart/form-data" class="space-y-4 text-left">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <input type="hidden" name="_method" value="PUT">
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="swal-edit-user-first-name" class="mb-1 block text-sm font-semibold text-[#5f4b40]">First Name</label>
                                        <input id="swal-edit-user-first-name" name="first_name" type="text" required value="${escapeHtml(currentFirstName)}" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                    </div>
                                    <div>
                                        <label for="swal-edit-user-last-name" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Last Name</label>
                                        <input id="swal-edit-user-last-name" name="last_name" type="text" required value="${escapeHtml(currentLastName)}" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label for="swal-edit-user-email" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Email</label>
                                    <input id="swal-edit-user-email" name="email" type="email" required value="${escapeHtml(currentEmail)}" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                </div>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="swal-edit-user-phone" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Phone</label>
                                        <input id="swal-edit-user-phone" name="phone" type="text" value="${escapeHtml(currentPhone)}" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none" placeholder="+1##########">
                                    </div>
                                    <div>
                                        <label for="swal-edit-user-gender" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Gender</label>
                                        <select id="swal-edit-user-gender" name="gender" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                            ${genderOptions}
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label for="swal-edit-user-role" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Role</label>
                                    <select id="swal-edit-user-role" name="role_id" required class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                        ${roleSelectOptions}
                                    </select>
                                </div>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="swal-edit-user-password" class="mb-1 block text-sm font-semibold text-[#5f4b40]">New Password (Optional)</label>
                                        <input id="swal-edit-user-password" name="password" type="password" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none" placeholder="Leave blank to keep current password">
                                    </div>
                                    <div>
                                        <label for="swal-edit-user-password-confirmation" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Confirm Password</label>
                                        <input id="swal-edit-user-password-confirmation" name="password_confirmation" type="password" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none" placeholder="Re-enter password">
                                    </div>
                                </div>
                                <div class="rounded-xl border border-[#ecd9cc] bg-[#fffaf6] p-3">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#7b5e50]">Current Photo</p>
                                    ${avatarPreview}
                                    <div class="mt-3">
                                        <label for="swal-edit-user-avatar" class="mb-1 block text-sm font-semibold text-[#5f4b40]">Replace Photo</label>
                                        <input id="swal-edit-user-avatar" name="avatar" type="file" accept="image/*" class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none">
                                    </div>
                                    <label class="mt-3 inline-flex items-center gap-2 text-sm text-[#5f4b40]">
                                        <input type="checkbox" name="remove_avatar" value="1" class="rounded border-[#d8c4b8] text-[#2f241f] focus:ring-[#f4a06b]/40">
                                        Remove current photo
                                    </label>
                                </div>
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2f241f] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#201813]">
                                    Update Member
                                </button>
                            </form>
                        `,
                        showConfirmButton: false,
                        showCloseButton: true,
                        width: 700,
                        didOpen: function() {
                            const form = document.getElementById('swal-edit-user-form');
                            const password = document.getElementById('swal-edit-user-password');
                            const passwordConfirmation = document.getElementById(
                                'swal-edit-user-password-confirmation');

                            if (!form || !password || !passwordConfirmation) {
                                return;
                            }

                            const validatePassword = function() {
                                if (password.value !== passwordConfirmation.value) {
                                    passwordConfirmation.setCustomValidity(
                                        'Password confirmation does not match.'
                                    );
                                } else if (password.value && password.value.length < 8) {
                                    password.setCustomValidity(
                                        'Password must be at least 8 characters.'
                                    );
                                    passwordConfirmation.setCustomValidity('');
                                } else {
                                    password.setCustomValidity('');
                                    passwordConfirmation.setCustomValidity('');
                                }
                            };

                            password.addEventListener('input', validatePassword);
                            passwordConfirmation.addEventListener('input', validatePassword);

                            form.addEventListener('submit', function(event) {
                                validatePassword();

                                if (!form.reportValidity()) {
                                    event.preventDefault();
                                }
                            });
                        },
                    });
                });
            });

            if (searchForm && searchInput && suggestionsBox) {
                const hideSuggestions = function() {
                    suggestionsBox.classList.add('hidden');
                    suggestionsBox.innerHTML = '';
                };

                const fetchSuggestions = function(query) {
                    const url = new URL(suggestionsUrl, window.location.origin);
                    url.searchParams.set('q', query);

                    fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(function(response) {
                        if (!response.ok) {
                            throw new Error('Failed to fetch suggestions');
                        }

                        return response.json();
                    }).then(function(payload) {
                        const items = payload.data ?? [];

                        if (!items.length) {
                            hideSuggestions();
                            return;
                        }

                        suggestionsBox.innerHTML = items.map(function(item) {
                            const safeName = escapeHtml(item.name ?? '');
                            const safeEmail = escapeHtml(item.email ?? '');
                            const safePhone = escapeHtml(item.phone ?? '');
                            const encodedName = encodeURIComponent(item.name ?? '');

                            return `
                                <button type="button" class="js-suggestion-item block w-full border-b border-[#f5ebe3] px-4 py-2.5 text-left last:border-b-0 hover:bg-[#fff4ec]" data-name="${encodedName}">
                                    <p class="text-sm font-semibold text-[#2f241f]">${safeName}</p>
                                    <p class="text-xs text-slate-500">${safeEmail}${safePhone ? ' • ' + safePhone : ''}</p>
                                </button>
                            `;
                        }).join('');

                        suggestionsBox.classList.remove('hidden');

                        suggestionsBox.querySelectorAll('.js-suggestion-item').forEach(function(
                            itemButton) {
                            itemButton.addEventListener('click', function() {
                                searchInput.value = decodeURIComponent(itemButton
                                    .dataset.name ?? '');
                                hideSuggestions();
                                searchForm.submit();
                            });
                        });
                    }).catch(function() {
                        hideSuggestions();
                    });
                };

                let searchDebounceTimer = null;

                searchInput.addEventListener('input', function() {
                    const query = searchInput.value.trim();

                    if (searchDebounceTimer) {
                        clearTimeout(searchDebounceTimer);
                    }

                    if (query.length < 1) {
                        hideSuggestions();
                        return;
                    }

                    searchDebounceTimer = setTimeout(function() {
                        fetchSuggestions(query);
                    }, 220);
                });

                searchInput.addEventListener('focus', function() {
                    const query = searchInput.value.trim();

                    if (query.length > 0) {
                        fetchSuggestions(query);
                    }
                });

                document.addEventListener('click', function(event) {
                    if (!event.target.closest('#user-search-form')) {
                        hideSuggestions();
                    }
                });
            }
        });
    </script>
@endsection
