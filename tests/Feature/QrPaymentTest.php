<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class QrPaymentTest extends TestCase
{
    private const TRANSACTIONS_URL = 'https://userapi.sepay.vn/v2/transactions';

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-11-30 10:30:45', 'UTC'));
        config([
            'services.sepay.token' => 'test-only-sepay-token',
            'services.sepay.account_number' => '0123456789',
            'services.sepay.bank_code' => 'VCB',
        ]);
        Http::preventStrayRequests();
        $this->actingAs(User::factory()->create()->account);
    }

    public function test_qr_checkout_stays_pending_until_a_matching_transfer_and_then_short_circuits(): void
    {
        $payment = $this->placeQrOrder();
        $order = $payment->order;
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{10}$/', $payment->payment_code);
        $this->assertSame('2026-11-30 10:45:45', $payment->expires_at->toDateTimeString());
        $this->assertSame('PENDING', $payment->status);
        $this->assertSame('PENDING', $order->status);
        $this->assertNull($payment->sepay_transaction_id);
        $this->assertNull($payment->paid_at);

        $this->get(route('checkout.success', $order))->assertRedirect(route('checkout.qr.show', $order));
        $this->get(route('checkout.qr.show', $order))->assertOk()
            ->assertSee($payment->payment_code)
            ->assertSee('https://vietqr.app/img?acc=0123456789&bank=VCB&amount='.$order->total_amount.'&des='.$payment->payment_code)
            ->assertDontSee('test-only-sepay-token');
        Http::assertNothingSent();

        $transfer = $this->transfer($payment, ['amount_in' => $payment->amount + 1]);
        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([$transfer]))]);
        $url = route('checkout.qr.status', $order);
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'SUCCESS')
            ->assertJsonPath('url', route('checkout.success', $order));

        $this->assertSame('CONFIRMED', $order->fresh()->status);
        $this->assertSame($transfer['id'], $payment->fresh()->sepay_transaction_id);
        $this->assertNotNull($payment->fresh()->paid_at);
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'SUCCESS');
        $this->get(route('checkout.qr.show', $order))->assertRedirect(route('checkout.success', $order));
        $this->get(route('checkout.success', $order))->assertOk()->assertSee('Thanh toán thành công!');
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === 'GET'
            && $request->hasHeader('Authorization', 'Bearer test-only-sepay-token')
            && $request['q'] === $payment->payment_code
            && $request['transfer_type'] === 'in'
            && $request['timestamp_format'] === 'iso8601'
            && $request['transaction_date_from'] === '2026-11-30 17:30:00');
    }

    public function test_transfer_recorded_at_the_start_of_the_order_minute_is_accepted(): void
    {
        $payment = $this->placeQrOrder();
        $transfer = $this->transfer($payment, ['transaction_date' => '2026-11-30T17:30:00+07:00']);
        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([$transfer]))]);

        $this->postJson(route('checkout.qr.status', $payment->order))->assertOk()->assertJsonPath('status', 'SUCCESS');
        $this->assertSame($transfer['id'], $payment->fresh()->sepay_transaction_id);
    }

    #[DataProvider('nonMatchingTransfers')]
    public function test_non_matching_transfers_leave_payment_pending(string $field, int|string $value): void
    {
        $payment = $this->placeQrOrder();
        $transfer = $this->transfer($payment, [$field => $value]);
        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([$transfer]))]);

        $url = route('checkout.qr.status', $payment->order);
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'PENDING');
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'PENDING');
        Http::assertSentCount(1);
        $this->assertNull($payment->fresh()->sepay_transaction_id);
        $this->assertSame('PENDING', $payment->order->fresh()->status);
    }

    public static function nonMatchingTransfers(): array
    {
        return [
            'insufficient amount' => ['amount_in', 25999],
            'wrong content despite matching search' => ['transaction_content', 'No matching payment code'],
            'different recipient account' => ['account_number', '9988776655'],
            'outgoing transfer' => ['transfer_type', 'out'],
            'transfer before order' => ['transaction_date', '2026-11-30T17:30:44+07:00'],
            'transfer in the previous minute' => ['transaction_date', '2026-11-30T17:29:00+07:00'],
            'transfer after expiry' => ['transaction_date', '2026-11-30T17:45:46+07:00'],
        ];
    }

    public function test_a_transfer_can_only_pay_for_one_order_even_if_it_contains_both_codes(): void
    {
        $first = $this->placeQrOrder();
        $second = $this->placeQrOrder();
        $transfer = $this->transfer($first, ['transaction_content' => $first->payment_code.' '.$second->payment_code]);
        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([$transfer]))]);

        $this->postJson(route('checkout.qr.status', $first->order))->assertJsonPath('status', 'SUCCESS');
        $this->postJson(route('checkout.qr.status', $second->order))->assertOk()->assertJsonPath('status', 'PENDING');
        $this->assertSame(1, Payment::where('sepay_transaction_id', $transfer['id'])->count());
        $this->assertSame('PENDING', $second->order->fresh()->status);
    }

    public function test_cursor_advances_only_after_the_last_page(): void
    {
        $payment = $this->placeQrOrder();
        $first = $this->transfer($payment, ['transaction_content' => 'First unrelated transfer']);
        $second = $this->transfer($payment, ['transaction_content' => 'Second unrelated transfer']);
        Http::fakeSequence(self::TRANSACTIONS_URL.'*')
            ->push($this->response([$first], true))
            ->push($this->response([$second]))
            ->push($this->response([$this->transfer($payment)]));
        $url = route('checkout.qr.status', $payment->order);

        $this->postJson($url)->assertJsonPath('status', 'PENDING');
        $this->travel(4)->seconds();
        $this->postJson($url)->assertJsonPath('status', 'PENDING');
        $this->travel(4)->seconds();
        $this->postJson($url)->assertJsonPath('status', 'SUCCESS');

        Http::assertSentInOrder([
            fn (Request $request) => (int) $request['page'] === 1 && ! isset($request['since_id']),
            fn (Request $request) => (int) $request['page'] === 2 && ! isset($request['since_id']),
            fn (Request $request) => (int) $request['page'] === 1 && $request['since_id'] === $second['id'],
        ]);
    }

    public function test_expiry_cancels_the_order_and_releases_stock_only_once(): void
    {
        $payment = $this->placeQrOrder();
        $product = $payment->order->items()->sole()->product;
        $this->assertSame(9, $product->quantity);

        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([]))]);
        $this->travel(15)->minutes();
        $url = route('checkout.qr.status', $payment->order);
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'PENDING')->assertJsonPath('remaining_ms', 0);
        $this->travel(2)->minutes();
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'EXPIRED');
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'EXPIRED');
        $this->get(route('checkout.qr.show', $payment->order))->assertOk()->assertSee('Mã QR đã hết hạn');
        $this->assertSame('CANCELLED', $payment->order->fresh()->status);
        $this->assertSame(10, $product->fresh()->quantity);
        Http::assertSentCount(2);
    }

    public function test_scheduler_expires_orders_even_without_a_poll(): void
    {
        $payment = $this->placeQrOrder();
        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([]))]);
        $this->travel(17)->minutes();

        $this->artisan('orders:expire-qr')->assertSuccessful();

        $this->assertSame('EXPIRED', $payment->fresh()->status);
        $this->assertSame('CANCELLED', $payment->order->fresh()->status);
        Http::assertSentCount(1);
    }

    public function test_scheduler_can_confirm_an_in_time_transfer_after_expiry_and_a_provider_error(): void
    {
        $payment = $this->placeQrOrder();
        $this->travel(14)->minutes();
        $transfer = $this->transfer($payment);
        Http::fakeSequence(self::TRANSACTIONS_URL.'*')
            ->pushStatus(503)
            ->push($this->response([$transfer]));

        $this->travel(3)->minutes();
        $this->artisan('orders:expire-qr')->assertSuccessful();
        $this->assertSame('PENDING', $payment->fresh()->status);
        $this->get(route('checkout.qr.show', $payment->order))->assertOk()
            ->assertSee('Đang đối soát chuyển khoản')
            ->assertDontSee('vietqr.app/img');

        $this->travel(4)->seconds();
        $this->artisan('orders:expire-qr')->assertSuccessful();
        $this->assertSame('SUCCESS', $payment->fresh()->status);
        $this->assertSame('CONFIRMED', $payment->order->fresh()->status);
        $this->assertSame($transfer['id'], $payment->fresh()->sepay_transaction_id);
    }

    public function test_sepay_timeout_and_server_error_leave_payment_pending_and_can_recover(): void
    {
        $payment = $this->placeQrOrder();
        Http::fakeSequence(self::TRANSACTIONS_URL.'*')
            ->pushFailedConnection('Connection timed out')
            ->pushStatus(503)
            ->push($this->response([$this->transfer($payment)]));
        $url = route('checkout.qr.status', $payment->order);

        $this->postJson($url)->assertOk()->assertJsonPath('status', 'PENDING');
        $this->travel(4)->seconds();
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'PENDING');
        $this->assertSame('PENDING', $payment->order->fresh()->status);
        $this->assertNull($payment->fresh()->sepay_transaction_id);
        $this->travel(4)->seconds();
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'SUCCESS');
    }

    public function test_rate_limit_retry_after_is_shared_between_orders(): void
    {
        $first = $this->placeQrOrder();
        $second = $this->placeQrOrder();
        Http::fakeSequence(self::TRANSACTIONS_URL.'*')
            ->pushStatus(429, ['Retry-After' => '10'])
            ->push($this->response([$this->transfer($second)]));
        $this->postJson(route('checkout.qr.status', $first->order))->assertOk()->assertJsonPath('status', 'PENDING');

        $this->travel(4)->seconds();
        $url = route('checkout.qr.status', $second->order);
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'PENDING');
        Http::assertSentCount(1);

        $this->travel(6)->seconds();
        $this->postJson($url)->assertOk()->assertJsonPath('status', 'SUCCESS');
        Http::assertSentCount(2);
    }

    public function test_outbound_requests_are_limited_across_payments(): void
    {
        $payments = [$this->placeQrOrder(), $this->placeQrOrder(), $this->placeQrOrder(), $this->placeQrOrder()];
        Http::fake([self::TRANSACTIONS_URL.'*' => Http::response($this->response([]))]);

        foreach ($payments as $payment) {
            $this->postJson(route('checkout.qr.status', $payment->order))->assertOk()->assertJsonPath('status', 'PENDING');
        }
        Http::assertSentCount(3);

        $this->travel(4)->seconds();
        $this->postJson(route('checkout.qr.status', $payments[3]->order))->assertOk()->assertJsonPath('status', 'PENDING');
        Http::assertSentCount(4);
    }

    public function test_qr_page_and_polls_are_private_and_admin_cannot_confirm_an_unpaid_order(): void
    {
        $payment = $this->placeQrOrder();
        $other = User::factory()->create();
        $this->actingAs($other->account)->get(route('checkout.qr.show', $payment->order))->assertNotFound();
        $this->postJson(route('checkout.qr.status', $payment->order))->assertNotFound();

        $admin = Account::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin)->putJson(route('admin.orders.update', $payment->order), ['status' => 'CONFIRMED'])
            ->assertUnprocessable()->assertJsonValidationErrors('order');
        Http::assertNothingSent();
    }

    private function placeQrOrder(): Payment
    {
        $product = Product::create([
            'category_id' => 1, 'name' => 'Sản phẩm thử QR', 'price' => 1000,
            'quantity' => 10, 'is_active' => true, 'brand' => 'An Tâm',
        ]);
        $this->post(route('cart.store', $product), ['quantity' => 1])->assertSessionHasNoErrors();
        $item = auth()->user()->profile->cartItems()->where('product_id', $product->id)->sole();
        $this->post(route('checkout.select'), ['items' => [$item->id]])->assertRedirect(route('checkout.index'));
        $this->get(route('checkout.index'))->assertOk()->assertSee('Quét VietQR');
        $response = $this->postJson(route('checkout.store'), [
            'recipient_name' => 'Người nhận thử', 'recipient_phone' => '0912345678',
            'shipping_address' => 'Địa chỉ kiểm thử', 'payment_method' => 'QR',
            'terms' => 1, 'checkout_token' => session('checkout_token'),
        ])->assertOk();
        $order = Order::latest('id')->firstOrFail();
        $response->assertJsonPath('url', route('checkout.qr.show', $order));

        return $order->payments()->sole();
    }

    private function transfer(Payment $payment, array $overrides = []): array
    {
        return array_replace([
            'id' => (string) Str::uuid(),
            'transaction_date' => now()->setTimezone('Asia/Ho_Chi_Minh')->toIso8601String(),
            'account_number' => '0123456789',
            'transfer_type' => 'in',
            'amount_in' => $payment->amount,
            'transaction_content' => 'Chuyen khoan '.$payment->payment_code.' qua VietQR',
        ], $overrides);
    }

    private function response(array $transfers, bool $hasMore = false): array
    {
        return ['status' => 'success', 'data' => $transfers, 'meta' => ['pagination' => ['has_more' => $hasMore]]];
    }
}
