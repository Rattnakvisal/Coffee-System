<?php

use App\Models\BakongPayment;
use App\Models\CashierAttendance;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use KHQR\BakongKHQR;
use KHQR\Config\Constants;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'payments.khr_per_usd' => 4101,
        'payments.bakong' => [
            'enabled' => true, 'environment' => 'production', 'token' => 'test-token',
            'account_id' => 'test@bank', 'merchant_name' => 'Coffee', 'merchant_city' => 'Phnom Penh',
            'currency' => 'USD', 'merchant_id' => '', 'acquiring_bank' => '',
        ],
    ]);
    Http::preventStrayRequests();
    $this->pending = ['responseCode' => 1, 'errorCode' => 1, 'data' => null];
    $this->paid = ['responseCode' => 0, 'errorCode' => null, 'data' => [
        'hash' => str_repeat('a', 64), 'toAccountId' => 'test@bank', 'currency' => 'USD', 'amount' => '2.75',
    ]];
    $this->input = ['currency' => 'USD', 'total_cents' => 275, 'exchange_rate' => 4101];
    $this->url = route('cashier.bakong.store');
    $this->product = Product::query()->create([
        'name' => 'Coffee', 'slug' => 'coffee', 'price' => 2.75, 'price_small' => 2.75, 'is_active' => true,
    ]);
    CashierAttendance::query()->create([
        'cashier_id' => User::factory()->create()->id,
        'attended_on' => today(), 'checked_in_at' => now(),
    ]);
    $this->cart = ['cashier_cart' => [$this->product->id => 1]];
    $this->withSession($this->cart);
    $this->withCredentials()->withCookie(config('session.cookie'), session()->getId());
});

test('a dynamic Bakong QR settles the frozen order only once', function (string $currency, float|int $amount) {
    $this->input['currency'] = $currency;
    $this->paid['data']['currency'] = $currency;
    $this->paid['data']['amount'] = $amount;
    Http::fakeSequence()->push($this->pending)->push($this->pending)->push($this->paid);

    $start = $this->postJson($this->url, $this->input)->assertOk()
        ->assertJsonPath('status', 'pending')->assertJsonPath('amount', $amount)->assertDontSee('test-token');
    $payment = BakongPayment::sole();
    $qr = $start->json('qr');
    $check = $start->json('check_url');
    expect($payment->md5)->toBe(md5($qr))
        ->and($qr)->toStartWith('000201010212')
        ->and(BakongKHQR::decode($qr)->data['transactionAmount'])->toEqual($amount);
    Http::assertSent(fn ($request) => $request->url() === Constants::CHECK_TRANSACTION_MD5_URL
        && $request->hasHeader('Authorization', 'Bearer test-token') && $request->data() === ['md5' => $payment->md5]);

    $this->get(route('cashier.index'))->assertOk()->assertSee($check)->assertDontSee('test-token');
    $this->postJson($this->url, $this->input)->assertOk()->assertJsonPath('qr', $qr);
    $this->postJson(route('cashier.cart.add'), ['product_id' => $this->product->id, 'size' => 'small'])->assertUnprocessable();
    $this->postJson(route('cashier.order.place'), ['payment_method' => 'cash', 'amount_received' => 5, 'exchange_rate' => 4101])->assertUnprocessable();
    $this->postJson($check)->assertOk()->assertJsonPath('status', 'pending');
    $this->assertDatabaseCount('orders', 0);

    $this->product->update(['price_small' => 5]);
    $result = $this->postJson($check)->assertOk()->assertJsonPath('status', 'paid')
        ->assertSessionMissing('cashier_cart')->assertSessionMissing('bakong_payment_id');
    $this->postJson($check)->assertOk()->assertJsonPath('order_number', $result->json('order_number'));
    Http::assertSentCount(3);
    $order = Order::sole();
    expect($order->payment_details['verification'])->toBe('bakong')
        ->and($order->payment_details['reference'])->toBe($this->paid['data']['hash'])
        ->and($order->payment_details['paid_amount'])->toEqual($amount)
        ->and($order->payment_details['currency'])->toBe($currency)
        ->and($order->payment_status)->toBe('paid')
        ->and($order->payment_method)->toBe('qr');
    $this->assertDatabaseCount('inventory_transactions', 1);
    $this->assertDatabaseHas('inventory_transactions', ['amount' => 2.75, 'type' => 'money_in']);
    $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'line_total' => 2.75]);
})->with(['USD' => ['USD', 2.75], 'KHR rounded up' => ['KHR', 11278]]);

test('the browser cannot confirm Bakong or set its own amount', function () {
    $this->postJson(route('cashier.order.place'), [
        'payment_method' => 'qr', 'payment_confirmed' => true, 'payment_reference' => 'fake', 'exchange_rate' => 4101,
    ])->assertUnprocessable()->assertJsonValidationErrors('payment_method');
    $this->postJson($this->url, ['total_cents' => 1] + $this->input)->assertUnprocessable();
    $this->postJson($this->url, ['exchange_rate' => 1] + $this->input)->assertUnprocessable();
    $this->withSession(['cashier_cart' => []])->postJson($this->url, ['total_cents' => 0] + $this->input)->assertUnprocessable();
    Http::assertNothingSent();
    $this->assertDatabaseCount('orders', 0);
});

test('Bakong requires an exact receipt', function (array $changes) {
    $this->paid['data'] = $changes + $this->paid['data'];
    Http::fakeSequence()->push($this->pending)->push($this->paid);
    $check = $this->postJson($this->url, $this->input)->assertOk()->json('check_url');
    $this->postJson($check)->assertUnprocessable()->assertSessionHas('cashier_cart');
    $this->assertDatabaseCount('orders', 0);
    $this->assertDatabaseCount('inventory_transactions', 0);
})->with([
    'wrong receiver' => [['toAccountId' => 'other@bank']],
    'underpayment' => [['amount' => 2.74]],
    'fractional cent' => [['amount' => 2.751]],
    'wrong currency' => [['currency' => 'KHR']],
    'missing hash' => [['hash' => null]],
]);

test('another POS session cannot check a QR', function () {
    Http::fakeSequence()->push($this->pending);
    $check = $this->postJson($this->url, $this->input)->assertOk()->json('check_url');
    BakongPayment::sole()->update(['session_hash' => hash('sha256', 'another-session')]);
    $this->postJson($check)->assertNotFound();
    Http::assertSentCount(1);
});

test('unpaid QR expires or cancels only after a final bank check', function (bool $cancel) {
    Http::fakeSequence()->push($this->pending)->push($this->pending);
    $check = $this->postJson($this->url, $this->input)->assertOk()->json('check_url');
    if (! $cancel) {
        $this->travel(4)->minutes();
    }
    $this->postJson($check, ['cancel' => $cancel])->assertOk()
        ->assertJsonPath('status', $cancel ? 'cancelled' : 'expired')
        ->assertSessionHas('cashier_cart')->assertSessionMissing('bakong_payment_id');
    $this->assertDatabaseCount('orders', 0);
    Http::assertSentCount(2);
})->with([true, false]);

test('a transfer confirmed during cancellation is recorded and cannot pay twice', function () {
    Http::fakeSequence()->push($this->pending)->push($this->paid)->push($this->pending)->push($this->paid);
    $check = $this->postJson($this->url, $this->input)->assertOk()->json('check_url');
    $this->postJson($check, ['cancel' => true])->assertOk()->assertJsonPath('status', 'paid');
    $again = $this->withSession($this->cart)->postJson($this->url, $this->input)->assertOk()->json('check_url');
    $this->postJson($again)->assertUnprocessable();
    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('inventory_transactions', 1);
});

test('Bakong errors never become payment confirmations', function () {
    Http::fakeSequence()->push([], 401)->push($this->pending)->push([], 503)->push(['responseCode' => 1, 'errorCode' => 3]);
    $this->postJson($this->url, $this->input)->assertUnprocessable()->assertSessionMissing('bakong_payment_id');
    $check = $this->postJson($this->url, $this->input)->assertOk()->json('check_url');
    $this->postJson($check)->assertStatus(503);
    $this->postJson($check, ['cancel' => true])->assertStatus(503)->assertSessionHas('bakong_payment_id');
    $this->assertDatabaseCount('orders', 0);
});
