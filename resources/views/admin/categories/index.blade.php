@extends('layouts.app')

@section('content')
    <div class="w-full min-h-screen overflow-hidden bg-[#f8f5f1] lg:overflow-visible">
        <div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            @include('admin.sidebar.sidebar', [
                'activeAdminMenu' => 'categories',
                'showFloatingAdminMenuButton' => false,
            ])
            <main class="bg-[#f8f5f1] p-4 sm:p-6 lg:col-span-9 lg:p-7 xl:col-span-10">
                @include('admin.partials.header')

                <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-[#fff1e6] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#b45309]">
                            <x-icon name="layers" class="h-3.5 w-3.5" />
                            <span>Menu Groups</span>
                        </p>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-[#231b17] sm:text-3xl">Category Management</h1>
                        <p class="mt-1 text-sm text-[#7c6457]">បង្កើត និងគ្រប់គ្រងប្រភេទភេសជ្ជៈក្នុងហាង។</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('admin.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-[#e5d5c9] bg-white px-4 py-2.5 text-xs font-bold text-[#4f3a2f] transition-colors hover:bg-[#faf5f0]">
                            <x-icon name="arrow-left" class="h-3.5 w-3.5 text-[#8a7265]" />
                            <span>Dashboard</span>
                        </a>
                        <button type="button"
                            class="js-open-add-category inline-flex items-center gap-1.5 rounded-xl bg-[#231b17] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#3a2d26]">
                            <x-icon name="plus" class="h-3.5 w-3.5" />
                            <span>Add Category</span>
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                        Please check the form and try again.
                    </div>
                @endif

                <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
                    <template id="add-category-template">
                        <form id="swal-add-category-form" method="POST" action="{{ route('admin.categories.store') }}"
                            class="space-y-4 text-left">
                            @csrf

                            <div>
                                <label for="swal-add-category-name"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Category Name</label>
                                <input id="swal-add-category-name" name="name" type="text" value="{{ old('name') }}"
                                    required
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="Coffee">
                            </div>

                            <div>
                                <label for="swal-add-category-description"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Description</label>
                                <textarea id="swal-add-category-description" name="description" rows="4"
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="Category description...">{{ old('description') }}</textarea>
                            </div>

                            <input type="hidden" name="is_active" value="0">

                            <label class="inline-flex items-center gap-2 text-sm text-[#5f4b40]">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1') === '1')
                                    class="h-4 w-4 rounded border-[#d8c3b4] text-[#f4a06b]">
                                Active
                            </label>

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#2f241f] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#201813]">
                                Add Category
                            </button>
                        </form>
                    </template>

                    <template id="edit-category-template">
                        <form id="swal-edit-category-form" method="POST" class="space-y-4 text-left">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="swal-edit-category-name"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Category Name</label>
                                <input id="swal-edit-category-name" name="name" type="text" required
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="Coffee">
                            </div>

                            <div>
                                <label for="swal-edit-category-description"
                                    class="mb-1 block text-sm font-semibold text-[#5f4b40]">Description</label>
                                <textarea id="swal-edit-category-description" name="description" rows="4"
                                    class="w-full rounded-xl border border-[#ecd9cc] bg-white px-4 py-3 text-sm outline-none"
                                    placeholder="Category description..."></textarea>
                            </div>

                            <input type="hidden" name="is_active" value="0">

                            <label class="inline-flex items-center gap-2 text-sm text-[#5f4b40]">
                                <input id="swal-edit-category-active" type="checkbox" name="is_active" value="1"
                                    class="h-4 w-4 rounded border-[#d8c3b4] text-[#f4a06b]">
                                Active
                            </label>

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#2f241f] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#201813]">
                                Update Category
                            </button>
                        </form>
                    </template>

                    <section class="overflow-hidden rounded-2xl border border-[#e8dbd0] bg-white shadow-2xs xl:col-span-3">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#f0e4db] px-5 py-4 sm:px-6">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#fff3e8] text-[#b45309]">
                                    <x-icon name="layers" class="h-4 w-4" />
                                </span>
                                <div>
                                    <h2 class="text-base font-extrabold text-[#231b17]">Categories</h2>
                                    <p class="text-xs text-[#8a7265]">{{ number_format($categories->total()) }} {{ Str::plural('category', $categories->total()) }}</p>
                                </div>
                            </div>
                            <form method="GET" action="{{ route('admin.categories.index') }}"
                                class="relative w-full max-w-sm">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#9b8274]">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                                <input type="text" name="search" value="{{ $search }}"
                                    placeholder="Search categories..."
                                    class="w-full rounded-xl border border-[#e3d4c8] bg-[#fcfaf8] py-2.5 pl-10 pr-28 text-xs font-medium text-[#231b17] outline-none transition-colors focus:border-[#b45309] focus:bg-white">
                                <div class="absolute right-1.5 top-1/2 flex -translate-y-1/2 items-center gap-1">
                                    @if ($search !== '')
                                        <a href="{{ route('admin.categories.index') }}"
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
                            </form>
                        </div>

                        <div class="coffee-table-scroll overflow-x-auto">
                            <table class="w-full min-w-[700px] text-left text-sm">
                                <thead class="border-b border-[#efe3da] bg-[#faf7f4] text-[11px] font-bold uppercase tracking-wider text-[#7c6457]">
                                    <tr>
                                        <th class="px-5 py-3.5">Category</th>
                                        <th class="px-4 py-3.5">Products</th>
                                        <th class="px-4 py-3.5">Status</th>
                                        <th class="px-4 py-3.5">Created By</th>
                                        <th class="px-4 py-3.5">Created</th>
                                        <th class="px-5 py-3.5 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#f2e7df]">
                                    @forelse ($categories as $category)
                                        @php
                                            $createdByName = trim(
                                                (string) ($category->creator?->first_name ?? '') .
                                                    ' ' .
                                                    (string) ($category->creator?->last_name ?? ''),
                                            );
                                            $createdByName =
                                                $createdByName !== ''
                                                    ? $createdByName
                                                    : (string) ($category->creator?->name ?? 'System');
                                        @endphp
                                        <tr class="align-middle transition-colors hover:bg-[#fcfaf8]">
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#fff3e8] text-[#b45309]">
                                                        <x-icon name="tag" class="h-4 w-4" />
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-[#231b17]">{{ $category->name }}</p>
                                                        <p class="mt-0.5 max-w-[260px] truncate text-xs text-[#8a7265]">
                                                            {{ $category->description ?: 'No description' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#faf7f4] px-2.5 py-1 text-xs font-bold tabular-nums text-[#5c4438]">
                                                    <x-icon name="package" class="h-3.5 w-3.5 text-[#8a7265]" />
                                                    <span>{{ $category->products_count }}</span>
                                                </span>
                                            </td>
                                            <td class="px-4 py-4">
                                                @if ($category->is_active)
                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                                        <span>Active</span>
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                        <span>Inactive</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-xs font-medium text-[#5c4438]">{{ $createdByName }}</td>
                                            <td class="px-4 py-4 text-xs tabular-nums text-[#8a7265]">
                                                {{ optional($category->created_at)->format('M d, Y') }}</td>
                                            <td class="px-5 py-4 text-right">
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    <button type="button"
                                                        class="js-edit-category-trigger inline-flex items-center gap-1.5 rounded-lg border border-[#e5d5c9] bg-white px-3 py-1.5 text-xs font-bold text-[#5c4438] transition-colors hover:bg-[#faf5f0]"
                                                        data-update-url="{{ route('admin.categories.update', $category) }}"
                                                        data-name="{{ $category->name }}"
                                                        data-description="{{ $category->description }}"
                                                        data-active="{{ $category->is_active ? '1' : '0' }}">
                                                        <x-icon name="pencil" class="h-3.5 w-3.5 text-[#8a7265]" />
                                                        <span>Edit</span>
                                                    </button>
                                                    <form method="POST"
                                                        action="{{ route('admin.categories.destroy', $category) }}"
                                                        class="js-delete-category-form inline-block">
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
                                            <td colspan="6" class="px-5 py-12 text-center text-sm text-[#8a7265]">No categories
                                                found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($categories->hasPages())
                            <div class="border-t border-[#f0e4db] px-5 py-4 sm:px-6">
                                {{ $categories->links() }}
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
            const alertData = @json(session('alert'));
            const addCategoryTrigger = document.querySelector('.js-open-add-category');
            const addCategoryTemplate = document.getElementById('add-category-template');
            const editCategoryTemplate = document.getElementById('edit-category-template');

            if (addCategoryTrigger && addCategoryTemplate) {
                addCategoryTrigger.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Add category',
                        html: addCategoryTemplate.innerHTML,
                        showConfirmButton: false,
                        showCloseButton: true,
                        width: 680,
                        didOpen: function() {
                            const form = document.getElementById('swal-add-category-form');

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

            document.querySelectorAll('.js-delete-category-form').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Delete this category?',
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

            document.querySelectorAll('.js-edit-category-trigger').forEach(function(button) {
                button.addEventListener('click', function() {
                    const updateUrl = button.dataset.updateUrl;
                    const currentName = button.dataset.name ?? '';
                    const currentDescription = button.dataset.description ?? '';
                    const currentActive = button.dataset.active === '1';

                    if (!editCategoryTemplate) {
                        return;
                    }

                    Swal.fire({
                        title: 'Edit category',
                        html: editCategoryTemplate.innerHTML,
                        showConfirmButton: false,
                        showCloseButton: true,
                        width: 680,
                        didOpen: function() {
                            const form = document.getElementById(
                                'swal-edit-category-form');
                            const nameInput = document.getElementById(
                                'swal-edit-category-name');
                            const descriptionInput = document.getElementById(
                                'swal-edit-category-description');
                            const activeInput = document.getElementById(
                                'swal-edit-category-active');

                            if (!form || !nameInput || !descriptionInput || !
                                activeInput) {
                                return;
                            }

                            form.action = updateUrl;
                            nameInput.value = currentName;
                            descriptionInput.value = currentDescription;
                            activeInput.checked = currentActive;

                            form.addEventListener('submit', function(event) {
                                if (!form.reportValidity()) {
                                    event.preventDefault();
                                }
                            });
                        },
                    });
                });
            });
        });
    </script>
@endsection
