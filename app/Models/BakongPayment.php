<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BakongPayment extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'amount_minor' => 'integer',
            'exchange_rate' => 'integer',
            'cart' => 'array',
        ];
    }

    public function amount(): int|float
    {
        return $this->currency === 'KHR' ? $this->amount_minor : $this->amount_minor / 100;
    }
}
