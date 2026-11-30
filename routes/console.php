<?php

use App\Models\Payment;
use App\Services\QrPaymentService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:expire-qr', function (QrPaymentService $payments) {
    Payment::where('method', 'QR')->where('status', 'PENDING')->where('expires_at', '<=', now())
        ->eachById(fn (Payment $payment) => $payments->expireIfDue($payment));
})->purpose('Expire unpaid QR orders and release reserved stock');

Schedule::command('orders:expire-qr')->everyMinute()->withoutOverlapping(5);
