<?php

use App\Http\Controllers\Cashier\AttendanceController as CashierAttendanceController;
use App\Http\Controllers\Cashier\BakongPaymentController;
use App\Http\Controllers\Cashier\HistoryController as CashierHistoryController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\Cashier\WorkspaceController as CashierWorkspaceController;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

$activeRoles = function (): Collection {
    if (! Schema::hasTable('roles')) {
        return new Collection;
    }

    return Role::query()->active()->orderBy('name')->get();
};

Route::get('/', [CashierWorkspaceController::class, 'index'])->block(15)->name('welcome');

Route::get('/login', function () use ($activeRoles) {
    $roles = $activeRoles()->whereIn('slug', ['admin'])->values();
    $defaultRole = $roles->firstWhere('slug', 'admin');

    abort_unless($defaultRole, 404, 'No active roles found.');

    return redirect()->route('login.form', ['role' => $defaultRole->slug]);
})->name('login');

Route::get('/login/{role}', function (string $role) use ($activeRoles) {
    abort_unless($role === 'admin', 404);
    $selectedRole = $activeRoles()->whereIn('slug', ['admin'])->firstWhere('slug', 'admin');

    abort_unless($selectedRole, 404);

    return view('auth.login', [
        'selectedRole' => $selectedRole,
        'roles' => collect([$selectedRole]),
    ]);
})->name('login.form');

Route::post('/login/{role}', function (Request $request, string $role) use ($activeRoles) {
    abort_unless($role === 'admin', 404);
    $selectedRole = $activeRoles()->whereIn('slug', ['admin'])->firstWhere('slug', 'admin');

    abort_unless($selectedRole, 404);

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (! Auth::attempt($credentials, $request->boolean('remember'))) {
        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->onlyInput('email');
    }

    $request->session()->regenerate();

    $user = $request->user()->load('role');

    if (! $user->hasRole($selectedRole->slug)) {
        $actualRoleName = strtolower((string) ($user->role?->name ?? 'this role'));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()
            ->withErrors([
                'email' => 'This account is not allowed to sign in as '.$actualRoleName.'.',
            ])
            ->onlyInput('email');
    }

    $dashboardRoute = match ($selectedRole->slug) {
        'admin' => 'admin.index',
        default => 'welcome',
    };

    return redirect()->intended(route($dashboardRoute));
})->name('login.submit');

Route::match(['GET', 'POST'], '/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::prefix('cashier')
    ->name('cashier.')
    ->group(function (): void {
        Route::get('/', [CashierWorkspaceController::class, 'index'])->block(15)->name('index');
        Route::get('/attendance', [CashierAttendanceController::class, 'attendance'])->name('attendance');
        Route::get('/history', [CashierHistoryController::class, 'history'])->name('history');
        Route::post('/attendance/check', [CashierAttendanceController::class, 'checkAttendance'])->name('attendance.check');
        Route::post('/dashboard', [CashierWorkspaceController::class, 'goToDashboard'])->name('dashboard.go');
        Route::post('/payments/bakong', [BakongPaymentController::class, 'store'])
            ->block(15)->middleware('throttle:12,1,bakong-create')->name('bakong.store');
        Route::post('/payments/bakong/{payment}/check', [BakongPaymentController::class, 'check'])
            ->whereUuid('payment')->block(15)->middleware('throttle:60,1,bakong-check')->name('bakong.check');

        Route::post('/cart/add', [CashierOrderController::class, 'addToCart'])->block(15)->name('cart.add');
        Route::post('/cart/{itemKey}/increment', [CashierOrderController::class, 'incrementCartItem'])->block(15)->name('cart.increment');
        Route::post('/cart/{itemKey}/decrement', [CashierOrderController::class, 'decrementCartItem'])->block(15)->name('cart.decrement');
        Route::post('/order/place', [CashierOrderController::class, 'placeOrder'])->block(15)->name('order.place');
    });

require __DIR__.'/admin.php';
