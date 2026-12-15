<?php

namespace App\Services\Payments\Bakong;

use App\Models\BakongPayment;
use Composer\CaBundle\CaBundle;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use KHQR\Config\Constants;

class BakongClient
{
    /** Return null only when NBC explicitly reports no transaction. */
    public function transactionHash(BakongPayment $payment): ?string
    {
        $config = config('payments.bakong');
        if (! $config['enabled'] || blank($config['token']) || $payment->account_id !== $config['account_id']
            || $payment->environment !== $config['environment']) {
            throw ValidationException::withMessages(['payment' => 'Bakong configuration changed. Check the merchant account before continuing.']);
        }

        $url = match ($payment->environment) {
            'production' => Constants::CHECK_TRANSACTION_MD5_URL,
            'sit', 'sandbox' => Constants::SIT_CHECK_TRANSACTION_MD5_URL,
            default => throw ValidationException::withMessages(['payment' => 'Invalid Bakong environment.']),
        };

        try {
            $response = Http::acceptJson()->withToken($config['token'])
                ->withOptions(['verify' => CaBundle::getSystemCaRootBundlePath()])
                ->withoutRedirecting()->connectTimeout(3)->timeout(7)
                ->post($url, ['md5' => $payment->md5]);
        } catch (ConnectionException) {
            abort(503, 'Bakong is unreachable. Check connectivity and retry verification.');
        }

        if (in_array($response->status(), [401, 403], true)) {
            throw ValidationException::withMessages(['payment' => 'Bakong rejected the API token. Check the server configuration.']);
        }
        abort_unless($response->ok(), 503, 'Bakong is unavailable. Retry verification.');

        $body = $response->json();
        if (($body['responseCode'] ?? null) === 1 && ($body['errorCode'] ?? null) === 1 && ! isset($body['data'])) {
            return null;
        }

        $data = $body['data'] ?? null;
        if (($body['responseCode'] ?? null) !== 0 || isset($body['errorCode']) || ! is_array($data)) {
            abort(503, 'Bakong did not confirm the payment. Retry verification.');
        }

        $hash = $data['hash'] ?? null;
        if (! is_string($hash) || ! preg_match('/^[a-fA-F0-9]{64}$/D', $hash)
            || ($data['toAccountId'] ?? null) !== $payment->account_id
            || ($data['currency'] ?? null) !== $payment->currency
            || ! $this->amountMatches($data['amount'] ?? null, $payment)) {
            throw ValidationException::withMessages(['payment' => 'Payment mismatch. Check the merchant bank history before proceeding.']);
        }

        return strtolower($hash);
    }

    private function amountMatches(mixed $amount, BakongPayment $payment): bool
    {
        if (! is_numeric($amount) || ! preg_match('/^(\d{1,13})(?:\.(\d{1,2}))?$/D', (string) $amount, $parts)) {
            return false;
        }

        $hundredths = (int) $parts[1] * 100 + (int) str_pad($parts[2] ?? '', 2, '0');
        $expected = $payment->amount_minor * ($payment->currency === 'KHR' ? 100 : 1);

        return $hundredths === $expected;
    }
}
