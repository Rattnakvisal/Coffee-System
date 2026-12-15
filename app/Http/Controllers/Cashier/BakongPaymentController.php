<?php

namespace App\Http\Controllers\Cashier;

use App\Models\BakongPayment;
use App\Services\Payments\Bakong\BakongClient;
use App\Services\Payments\Bakong\KhqrGenerator;
use App\Services\PosPaymentService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BakongPaymentController extends BaseCashierController
{
    public function store(Request $request, KhqrGenerator $generator, BakongClient $client, PosPaymentService $payments): JsonResponse|RedirectResponse
    {
        abort_unless(config('payments.bakong.enabled'), 404);
        if ($guard = $this->ensureAttendanceChecked($request)) {
            return $guard;
        }

        if ($id = $request->session()->get('bakong_payment_id')) {
            return $this->respond($request, $this->ownedPayment($request, $id));
        }

        $rate = $payments->exchangeRate();
        $cart = $this->buildCartState($request);
        $input = $request->validate([
            'currency' => ['required', Rule::in(['USD', 'KHR'])],
            'exchange_rate' => ['required', 'integer', Rule::in([$rate])],
            'total_cents' => ['required', 'integer', Rule::in([(int) round($cart['total'] * 100)])],
        ], ['*.in' => 'The order or rate changed. Refresh before generating KHQR.']);

        $payment = $generator->create($cart, $rate, $input['currency'], hash('sha256', $request->session()->getId()));

        // Do not display a payable code when the server cannot verify it.
        abort_if($client->transactionHash($payment) !== null, 409, 'Generate another KHQR.');
        $payment->save();
        $request->session()->put('bakong_payment_id', $payment->id);

        return $this->respond($request, $payment);
    }

    public function check(Request $request, string $payment, BakongClient $client): JsonResponse
    {
        $attempt = $this->ownedPayment($request, $payment);
        if ($attempt->status !== 'pending') {
            return $this->respond($request, $attempt);
        }

        abort_unless($request->session()->get('bakong_payment_id') === $attempt->id, 409);
        $hash = $client->transactionHash($attempt);
        $cancel = $request->boolean('cancel');
        if (! $hash && ! $cancel && $attempt->expires_at->isFuture()) {
            return $this->respond($request, $attempt);
        }

        try {
            $attempt = DB::transaction(function () use ($request, $payment, $hash, $cancel) {
                $locked = BakongPayment::query()->lockForUpdate()->findOrFail($payment);
                if ($locked->status !== 'pending') {
                    return $locked;
                }

                // A confirmed transfer wins even if it arrived during cancellation.
                if ($hash !== null) {
                    $this->complete($request, $locked, $hash);
                } else {
                    $locked->status = $cancel ? 'cancelled' : 'expired';
                }

                $locked->save();

                return $locked;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['payment' => 'Duplicate payment or order. Check order history before continuing.']);
        }

        return $this->respond($request, $attempt);
    }

    private function ownedPayment(Request $request, string $id): BakongPayment
    {
        return BakongPayment::query()
            ->where('session_hash', hash('sha256', $request->session()->getId()))
            ->findOrFail($id);
    }

    private function complete(Request $request, BakongPayment $payment, string $hash): void
    {
        $cart = $payment->cart;
        $cart['items'] = collect($cart['items']);
        $payment->status = 'paid';
        $payment->transaction_hash = $hash;
        $payment->order_number = $this->generateOrderNumber();
        $this->recordSale($request, $cart, $payment->order_number, 'qr', $cart['total'], 0, [
            'base_currency' => 'USD',
            'exchange_rate' => $payment->exchange_rate,
            'currency' => $payment->currency,
            'paid_amount' => $payment->amount(),
            'verification' => 'bakong',
            'reference' => $hash,
            'bakong_payment_id' => $payment->id,
            'confirmed_at' => now()->toIso8601String(),
            'change_given' => 0,
        ]);
    }

    private function respond(Request $request, BakongPayment $payment): JsonResponse
    {
        $data = ['status' => $payment->status, 'order_number' => $payment->order_number];
        if ($payment->status === 'pending') {
            $data += [
                'check_url' => route('cashier.bakong.check', $payment, false),
                'currency' => $payment->currency,
                'amount' => $payment->amount(),
                'qr' => $payment->expires_at->isFuture() ? $payment->qr : null,
                'seconds_left' => max(0, $payment->expires_at->timestamp - now()->timestamp),
            ];
        } else {
            if ($request->session()->get('bakong_payment_id') === $payment->id) {
                $request->session()->forget('bakong_payment_id');
                if ($payment->status === 'paid') {
                    $request->session()->forget(self::CART_SESSION_KEY);
                }
            }
            $data['cart_html'] = $this->renderCartHtml($this->buildCartState($request));
        }

        return $this->successJsonResponse('KHQR status updated.', $data)->header('Cache-Control', 'no-store');
    }
}
