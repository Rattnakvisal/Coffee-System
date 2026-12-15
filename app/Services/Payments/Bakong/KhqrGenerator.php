<?php

namespace App\Services\Payments\Bakong;

use App\Models\BakongPayment;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use KHQR\BakongKHQR;
use KHQR\Exceptions\KHQRException;
use KHQR\Helpers\KHQRData;
use KHQR\Models\IndividualInfo;
use KHQR\Models\MerchantInfo;

class KhqrGenerator
{
    public function create(array $cart, int $rate, string $currency, string $sessionHash): BakongPayment
    {
        $config = config('payments.bakong');
        $cents = (int) round($cart['total'] * 100);
        if ($cents < 1 || $cart['items']->isEmpty()) {
            throw ValidationException::withMessages(['payment' => 'KHQR requires a positive order total.']);
        }

        if (! $config['enabled'] || blank($config['token']) || ! in_array($currency, ['USD', 'KHR'], true)
            || ! preg_match('/^[^@\s]+@[^@\s]+$/', $config['account_id'])
            || filled($config['merchant_id']) !== filled($config['acquiring_bank'])) {
            throw ValidationException::withMessages(['payment' => 'Check the Bakong account, token and merchant configuration.']);
        }

        $payment = new BakongPayment([
            'session_hash' => $sessionHash,
            'environment' => $config['environment'],
            'account_id' => $config['account_id'],
            'cart' => $cart,
            'exchange_rate' => $rate,
            'currency' => $currency,
            'amount_minor' => $currency === 'KHR' ? intdiv($cents * $rate + 99, 100) : $cents,
            'expires_at' => now()->addMinutes(3)->startOfSecond(),
        ]);

        $fields = [
            'bakongAccountID' => $payment->account_id,
            'merchantName' => $config['merchant_name'],
            'merchantCity' => $config['merchant_city'],
            'currency' => $currency === 'KHR' ? KHQRData::CURRENCY_KHR : KHQRData::CURRENCY_USD,
            'amount' => $payment->amount(),
            'billNumber' => Str::upper(Str::random(18)),
            'expirationTimestamp' => (string) $payment->expires_at->getTimestampMs(),
        ];

        try {
            if (filled($config['merchant_id'])) {
                $fields['merchantID'] = $config['merchant_id'];
                $fields['acquiringBank'] = $config['acquiring_bank'];
                $result = BakongKHQR::generateMerchant(new MerchantInfo(...$fields));
            } else {
                $result = BakongKHQR::generateIndividual(new IndividualInfo(...$fields));
            }
        } catch (KHQRException) {
            throw ValidationException::withMessages(['payment' => 'Cannot generate KHQR. Check the Bakong account, name, city and amount.']);
        }

        $payment->qr = $result->data['qr'];
        $payment->md5 = $result->data['md5'];

        return $payment;
    }
}
