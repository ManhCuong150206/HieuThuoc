<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\MySqlConnection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceCheck('orders', 'chk_orders_payment_method', 'chk_orders_payment_method_qr',
            "payment_method IN ('COD', 'BANK_TRANSFER', 'E_WALLET', 'QR')");
        $this->replaceCheck('payments', 'chk_payments_status', 'chk_payments_status_qr',
            "status IN ('PENDING', 'SUCCESS', 'FAILED', 'EXPIRED')");
    }

    public function down(): void
    {
        if (DB::table('orders')->where('payment_method', 'QR')->exists()
            || DB::table('payments')->where('status', 'EXPIRED')->exists()) {
            throw new RuntimeException('Cannot roll back QR payment support while QR orders or expired payments exist.');
        }

        $this->replaceCheck('orders', 'chk_orders_payment_method_qr', 'chk_orders_payment_method',
            "payment_method IN ('COD', 'BANK_TRANSFER', 'E_WALLET')");
        $this->replaceCheck('payments', 'chk_payments_status_qr', 'chk_payments_status',
            "status IN ('PENDING', 'SUCCESS', 'FAILED')");
    }

    private function replaceCheck(string $table, string $previous, string $replacement, string $expression): void
    {
        $connection = DB::connection();
        if (! $connection instanceof MySqlConnection) {
            return;
        }

        // Fresh Laravel databases have neither of the checks from the imported dump.
        $exists = $connection->table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', $connection->getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $previous)
            ->where('CONSTRAINT_TYPE', 'CHECK')
            ->exists();
        if (! $exists) {
            return;
        }

        $drop = $connection->isMaria() ? 'DROP CONSTRAINT' : 'DROP CHECK';
        $connection->statement("ALTER TABLE `{$table}` {$drop} `{$previous}`, ADD CONSTRAINT `{$replacement}` CHECK ({$expression})");
    }
};
