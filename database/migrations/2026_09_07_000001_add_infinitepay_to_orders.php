<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->after('tracking_code');
            $table->decimal('paid_amount', 10, 2)->nullable()->after('paid_at');
            $table->unsignedTinyInteger('payment_installments')->nullable()->after('paid_amount');
            $table->string('infinitepay_slug')->nullable()->after('payment_installments');
            $table->string('infinitepay_checkout_url', 1024)->nullable()->after('infinitepay_slug');
            $table->string('infinitepay_transaction_nsu')->nullable()->after('infinitepay_checkout_url');
            $table->string('infinitepay_receipt_url', 1024)->nullable()->after('infinitepay_transaction_nsu');
            $table->string('infinitepay_capture_method')->nullable()->after('infinitepay_receipt_url');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'paid_at',
                'paid_amount',
                'payment_installments',
                'infinitepay_slug',
                'infinitepay_checkout_url',
                'infinitepay_transaction_nsu',
                'infinitepay_receipt_url',
                'infinitepay_capture_method',
            ]);
        });
    }
};
