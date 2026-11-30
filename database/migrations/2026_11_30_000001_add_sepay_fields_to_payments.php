<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->string('payment_code', 10)->nullable()->unique();
            $table->dateTime('expires_at')->nullable();
            $table->uuid('sepay_transaction_id')->nullable()->unique();
            $table->index(['method', 'status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropUnique(['payment_code']);
            $table->dropUnique(['sepay_transaction_id']);
            $table->dropIndex(['method', 'status', 'expires_at']);
            $table->dropColumn(['payment_code', 'expires_at', 'sepay_transaction_id']);
        });
    }
};
