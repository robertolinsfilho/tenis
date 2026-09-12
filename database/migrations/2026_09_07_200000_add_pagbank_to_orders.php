<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tax_id', 14)->nullable()->after('phone');
            $table->string('pagbank_order_id')->nullable()->after('infinitepay_capture_method');
            $table->string('pagbank_charge_id')->nullable()->after('pagbank_order_id');
            $table->text('pagbank_qr_text')->nullable()->after('pagbank_charge_id');
            $table->string('pagbank_qr_image_url', 1024)->nullable()->after('pagbank_qr_text');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'tax_id',
                'pagbank_order_id',
                'pagbank_charge_id',
                'pagbank_qr_text',
                'pagbank_qr_image_url',
            ]);
        });
    }
};
