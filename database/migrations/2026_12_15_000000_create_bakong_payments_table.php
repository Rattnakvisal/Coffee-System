<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bakong_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('session_hash', 64)->index();
            $table->string('environment', 16);
            $table->string('account_id');
            $table->char('currency', 3);
            $table->unsignedBigInteger('amount_minor');
            $table->unsignedInteger('exchange_rate');
            $table->json('cart');
            $table->text('qr');
            $table->char('md5', 32)->unique();
            $table->timestamp('expires_at');
            $table->string('status', 16)->default('pending');
            $table->string('transaction_hash', 128)->nullable()->unique();
            $table->string('order_number')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bakong_payments');
    }
};
