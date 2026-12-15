@extends('layouts.app')

@section('content')
    <main class="relative flex min-h-screen w-full flex-col items-center justify-center bg-[#f6f1eb] px-4 py-10 sm:px-6"
        style="background-image: radial-gradient(circle at 50% 0%, rgba(224, 122, 60, 0.09), transparent 46%);">

        <div class="w-full max-w-[420px]">
            <!-- Main Sign In Card -->
            <section class="overflow-hidden rounded-[26px] border border-[#e8dbd0] bg-white shadow-[0_22px_50px_-28px_rgba(35,27,23,0.22)]">
                <!-- Subtle Top Espresso Accent Bar -->
                <div class="h-1.5 w-full bg-gradient-to-r from-[#231b17] via-[#b45309] to-[#e07a3c]"></div>

                <div class="p-7 sm:p-9">
                    <!-- Brand & Title -->
                    <div class="text-center">
                        <x-brand-logo full :size="116" class="mx-auto" />

                        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#231b17]">Admin Sign In</h1>
                        <p class="mt-1 text-xs font-medium text-[#7c6457]">
                            ចូលប្រើប្រាស់ផ្ទាំងគ្រប់គ្រងហាងកាហ្វេ
                        </p>
                    </div>

                    <!-- Status Info Message -->
                    @if (session('status'))
                        <div role="status" class="mt-5 flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50/90 px-3.5 py-3 text-xs font-semibold text-amber-900">
                            <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" />
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3 text-xs font-semibold text-rose-800">
                            <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-rose-600" />
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- Sign In Form -->
                    <form id="admin-signin-form" method="POST" action="{{ route('login.submit', ['role' => 'admin']) }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="signin-email" class="mb-1.5 block text-xs font-bold text-[#4a372d]">
                                Email address · អ៊ីមែល
                            </label>
                            <input id="signin-email" name="email" type="email" value="{{ old('email') }}"
                                required autocomplete="email" @if (!old('email')) autofocus @endif
                                placeholder="admin@coffee.test"
                                @class([
                                    'w-full rounded-xl border bg-[#fcfaf8] px-3.5 py-3 text-sm font-medium text-[#231b17] placeholder:text-[#b29f93] outline-none transition-colors focus:bg-white focus:ring-4',
                                    'border-rose-300 focus:border-rose-500 focus:ring-rose-500/10' => $errors->has('email'),
                                    'border-[#e3d4c8] focus:border-[#b45309] focus:ring-[#b45309]/10' => !$errors->has('email'),
                                ])>
                        </div>

                        <div>
                            <label for="signin-password" class="mb-1.5 block text-xs font-bold text-[#4a372d]">
                                Password · ពាក្យសម្ងាត់
                            </label>
                            <div class="relative">
                                <input id="signin-password" name="password" type="password"
                                    required autocomplete="current-password"
                                    placeholder="••••••••"
                                    @class([
                                        'w-full rounded-xl border bg-[#fcfaf8] py-3 pl-3.5 pr-16 text-sm font-medium text-[#231b17] placeholder:text-[#b29f93] outline-none transition-colors focus:bg-white focus:ring-4',
                                        'border-rose-300 focus:border-rose-500 focus:ring-rose-500/10' => $errors->has('password'),
                                        'border-[#e3d4c8] focus:border-[#b45309] focus:ring-[#b45309]/10' => !$errors->has('password'),
                                    ])>
                                <button type="button" data-password="signin-password" aria-pressed="false"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-[#7c6457] transition-colors hover:bg-[#f3eae2] hover:text-[#231b17]">
                                    Show
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-[#644e42]">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                    class="h-4 w-4 rounded border-[#d8c6b8] accent-[#b45309]">
                                <span>Keep me signed in</span>
                            </label>
                        </div>

                        <button type="submit" data-signin-submit
                            class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#231b17] px-4 py-3.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#3a2d26] disabled:cursor-not-allowed disabled:opacity-60">
                            <span data-signin-label>Sign In</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </form>
                </div>

                <!-- Quiet Footer -->
                <div class="border-t border-[#f0e4db] bg-[#faf7f4] px-7 py-3.5 text-center text-[11px] font-medium text-[#8a7265]">
                    Accounts are managed by the shop administrator.
                </div>
            </section>

            <!-- Quick Return to POS -->
            <div class="mt-5 text-center">
                <a href="{{ route('cashier.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-bold text-[#6f5547] transition-colors hover:bg-white/80 hover:text-[#231b17]">
                    <span>← Back to Cashier POS</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('admin-signin-form');
            if (!form) return;

            form.querySelectorAll('[data-password]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.password);
                    if (!input) return;
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    button.textContent = show ? 'Hide' : 'Show';
                    button.setAttribute('aria-pressed', show ? 'true' : 'false');
                });
            });

            form.addEventListener('submit', () => {
                const submitBtn = form.querySelector('[data-signin-submit]');
                const label = form.querySelector('[data-signin-label]');
                if (submitBtn) submitBtn.disabled = true;
                if (label) label.textContent = 'Signing in…';
            });
        });
    </script>
@endsection
