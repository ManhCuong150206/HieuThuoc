<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table): void {
            $table->string('code', 32)->nullable()->unique();
            $table->string('discount_type', 16)->default('percent');
            $table->unsignedInteger('minimum_subtotal')->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('uses_count')->default(0);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->string('voucher_code', 32)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn('voucher_code');
        });

        Schema::table('promotions', function (Blueprint $table): void {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'discount_type', 'minimum_subtotal', 'usage_limit', 'uses_count']);
        });
    }
};
