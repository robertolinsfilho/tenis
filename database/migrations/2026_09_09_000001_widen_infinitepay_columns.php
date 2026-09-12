<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE orders MODIFY infinitepay_slug TEXT NULL');
        DB::statement('ALTER TABLE orders MODIFY infinitepay_checkout_url TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE orders MODIFY infinitepay_slug VARCHAR(255) NULL');
        DB::statement('ALTER TABLE orders MODIFY infinitepay_checkout_url VARCHAR(1024) NULL');
    }
};
