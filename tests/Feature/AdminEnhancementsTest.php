<?php

use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\PosPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $adminRole = Role::query()->firstOrCreate(
        ['slug' => 'admin'],
        ['name' => 'Admin', 'is_active' => true],
    );

    $this->admin = User::factory()->create([
        'role_id' => $adminRole->id,
    ]);

    $this->actingAs($this->admin);
});

test('admin can view orders, inspect printable receipt, and void an order only once', function () {
    $product = Product::query()->create([
        'name' => 'Iced Latte',
        'slug' => 'iced-latte',
        'price' => 3.50,
        'price_small' => 3.50,
        'is_active' => true,
    ]);

    $order = Order::query()->create([
        'order_number' => 'ORD-TEST-0001',
        'subtotal' => 7.00,
        'discount' => 0.00,
        'total' => 7.00,
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'amount_received' => 10.00,
        'change_amount' => 3.00,
        'payment_details' => ['exchange_rate' => 4000, 'cash_usd' => 10.00, 'cash_khr' => 0],
        'status' => 'completed',
        'placed_at' => now(),
    ]);

    OrderItem::query()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => $product->name,
        'size' => 'small',
        'sugar' => 50,
        'qty' => 2,
        'unit_price' => 3.50,
        'line_total' => 7.00,
    ]);

    $this->get(route('admin.orders.index'))
        ->assertOk()
        ->assertSee('ORD-TEST-0001')
        ->assertSee('Iced Latte');

    $this->get(route('admin.orders.receipt', $order))
        ->assertOk()
        ->assertSee('ORD-TEST-0001')
        ->assertSee('Iced Latte')
        ->assertSee('$7.00');

    $this->post(route('admin.orders.void', $order), [
        'void_reason' => 'Customer changed order',
    ])->assertRedirect(route('admin.orders.index'));

    $order->refresh();
    expect($order->status)->toBe('voided')
        ->and($order->payment_status)->toBe('refunded')
        ->and($order->payment_details['void_reason'])->toBe('Customer changed order');

    expect(InventoryTransaction::query()
        ->where('type', InventoryTransaction::TYPE_MONEY_OUT)
        ->where('amount', 7.00)
        ->count())->toBe(1);

    // Second void attempt is blocked and does not create duplicate refund transaction.
    $this->post(route('admin.orders.void', $order), [
        'void_reason' => 'Duplicate void',
    ])->assertSessionHasErrors('order');

    expect(InventoryTransaction::query()
        ->where('type', InventoryTransaction::TYPE_MONEY_OUT)
        ->count())->toBe(1);
});

test('admin can update shop and POS settings and POS payment service uses them immediately', function () {
    $this->put(route('admin.settings.shop.update'), [
        'shop_name' => 'BrewLab Café',
        'khr_per_usd' => 4100,
        'khqr_merchant_name' => 'BrewLab Cafe',
        'card_enabled' => '1',
    ])->assertRedirect(route('admin.settings.index'));

    $service = app(PosPaymentService::class);
    expect($service->exchangeRate())->toBe(4100)
        ->and($service->cardEnabled())->toBeTrue()
        ->and($service->shopName())->toBe('BrewLab Café')
        ->and($service->khqrMerchantName())->toBe('BrewLab Cafe');
});

test('admin dashboard renders today sales drawer summary and top selling drinks', function () {
    $product = Product::query()->create([
        'name' => 'Matcha Latte',
        'slug' => 'matcha-latte',
        'price' => 3.00,
        'price_small' => 3.00,
        'is_active' => true,
    ]);

    $order = Order::query()->create([
        'order_number' => 'ORD-DASH-0001',
        'subtotal' => 6.00,
        'discount' => 0.00,
        'total' => 6.00,
        'payment_method' => 'qr',
        'payment_status' => 'paid',
        'amount_received' => 6.00,
        'change_amount' => 0.00,
        'payment_details' => ['currency' => 'USD', 'paid_amount' => 6.00, 'exchange_rate' => 4000],
        'status' => 'completed',
        'placed_at' => now(),
    ]);

    OrderItem::query()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => $product->name,
        'size' => 'small',
        'sugar' => 50,
        'qty' => 2,
        'unit_price' => 3.00,
        'line_total' => 6.00,
    ]);

    $this->get(route('admin.index'))
        ->assertOk()
        ->assertSee("Today's Sales", false)
        ->assertSee('Bakong KHQR')
        ->assertSee('Matcha Latte')
        ->assertSee('Open POS Terminal');
});
