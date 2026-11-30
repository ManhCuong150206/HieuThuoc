<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VoucherTest extends TestCase
{
    public function test_admin_manages_freeship_codes_over_ajax(): void
    {
        $this->actingAs(Account::factory()->create(['role' => 'ADMIN']));
        $create = route('admin.resources.store', 'vouchers');
        $data = [
            'name' => 'Giao hàng miễn phí',
            'discount_type' => 'free_shipping',
            'code' => 'freeship',
            'usage_limit' => 5,
            'minimum_subtotal' => 100000,
            'starts_at' => today()->toDateString(),
            'ends_at' => today()->toDateString(),
            'is_active' => 0,
        ];
        $this->postJson($create, $data)->assertCreated()->assertJsonStructure(['html', 'url']);
        $voucher = Promotion::where('code', 'FREESHIP')->sole();
        $this->assertSame(5, $voucher->usage_limit);
        $this->assertSame(0, $voucher->discount_percent);
        $this->assertTrue($voucher->applies_to_all_products);
        $this->assertFalse($voucher->is_active);
        $this->postJson($create, $data)->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->postJson($create, array_replace($data, ['code' => null]))
            ->assertUnprocessable()->assertJsonValidationErrors('code');

        $record = ['resource' => 'vouchers', 'record' => $voucher->id, 'q' => 'FREESHIP'];
        $this->getJson(route('admin.resources.edit', $record))->assertOk()->assertJsonStructure(['html', 'url']);
        $this->putJson(route('admin.resources.update', $record), array_replace($data, ['is_active' => 1]))
            ->assertOk()->assertJsonStructure(['html', 'url']);
        $this->assertTrue($voucher->fresh()->is_active);
        $this->deleteJson(route('admin.resources.destroy', $record))->assertOk()->assertJsonStructure(['html', 'url']);
        $this->assertFalse($voucher->fresh()->is_active);
    }

    public function test_product_promotions_and_vouchers_have_separate_admin_forms_and_records(): void
    {
        $this->actingAs(Account::factory()->create(['role' => 'ADMIN']));
        $product = $this->product();
        $voucher = $this->voucher(['name' => 'Voucher FREESHIP']);
        $data = [
            'name' => 'Giảm giá sản phẩm', 'discount_percent' => 20, 'is_active' => 1,
            'starts_at' => today()->toDateString(), 'ends_at' => today()->toDateString(),
            'applies_to_all_products' => 0, 'product_ids' => json_encode([$product->id]),
        ];

        $this->get(route('admin.resources.index', 'promotions'))->assertOk()
            ->assertSee('data-promotion-products', false)->assertDontSee('name="code"', false)->assertDontSee($voucher->name);
        $this->get(route('admin.resources.index', 'vouchers'))->assertOk()
            ->assertSee('name="code"', false)->assertDontSee('data-promotion-products', false)->assertSee($voucher->name);
        $this->postJson(route('admin.resources.store', 'promotions'), $data + ['code' => 'UNWANTED'])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->postJson(route('admin.resources.store', 'promotions'), $data)->assertCreated();
        $offer = Promotion::whereNull('code')->sole();
        $this->assertSame([$product->id], $offer->products()->pluck('products.id')->all());

        $wrongOffer = ['resource' => 'promotions', 'record' => $voucher->id];
        $wrongVoucher = ['resource' => 'vouchers', 'record' => $offer->id];
        foreach ([$wrongOffer, $wrongVoucher] as $record) {
            $this->getJson(route('admin.resources.edit', $record))->assertNotFound();
            $this->deleteJson(route('admin.resources.destroy', $record))->assertNotFound();
        }
        $this->putJson(route('admin.resources.update', $wrongOffer), $data)->assertNotFound();

        $vouchers = $this->getJson(route('admin.resources.index', ['resource' => 'vouchers', 'q' => 'FREESHIP']))->assertOk();
        $this->assertStringContainsString($voucher->name, $vouchers->json('html'));
        $this->assertStringNotContainsString($offer->name, $vouchers->json('html'));
        $this->get(route('home'))->assertOk()->assertSee('Flash Sale')->assertSee('40.000đ');
        $this->get(route('sale.index'))->assertOk()->assertSee($product->name)->assertSee('40.000đ');
    }

    public function test_first_five_successful_orders_with_freeship_use_the_quota(): void
    {
        Mail::fake();
        $voucher = $this->voucher(['usage_limit' => 5]);
        $product = $this->product();

        for ($orderNumber = 1; $orderNumber <= 5; $orderNumber++) {
            [$item, $data] = $this->checkout($product, 'FrEeShIp');
            $this->get(route('checkout.index'))->assertOk()
                ->assertSee('data-checkout-shipping>Miễn phí</dd>', false)
                ->assertSee('data-total>50.000đ</dd>', false);
            $this->postJson(route('checkout.voucher'), ['items' => [$item], 'voucher_code' => 'freeship'])
                ->assertOk()->assertJsonPath('shipping_fee', 0)->assertJsonPath('shipping_discount', 25000);
            $this->assertSame($orderNumber - 1, $voucher->fresh()->uses_count);
            $this->postJson(route('checkout.store'), $data)->assertOk()->assertJsonStructure(['url']);
            $this->postJson(route('checkout.store'), $data)->assertOk();
            $this->assertSame($orderNumber, $voucher->fresh()->uses_count);
        }

        [$item, $data] = $this->checkout($product, 'FREESHIP');
        $this->postJson(route('checkout.voucher'), ['items' => [$item], 'voucher_code' => 'FREESHIP'])
            ->assertUnprocessable()->assertJsonValidationErrors('voucher_code');
        $this->postJson(route('checkout.store'), $data)->assertUnprocessable()->assertJsonValidationErrors('voucher_code');
        $this->assertDatabaseCount('orders', 5);
        $this->assertDatabaseHas('cart_items', ['id' => $item]);
        $this->assertSame(5, Order::where([
            'voucher_code' => 'FREESHIP', 'promotion_id' => $voucher->id, 'subtotal' => 50000,
            'shipping_fee' => 0, 'discount_amount' => 0, 'total_amount' => 50000,
        ])->count());
        $this->postJson(route('checkout.store'), array_replace($data, ['voucher_code' => null]))
            ->assertOk();
        $this->assertDatabaseHas('orders', ['voucher_code' => null, 'shipping_fee' => 25000, 'total_amount' => 75000]);
        $this->assertSame(5, $voucher->fresh()->uses_count);
    }

    public function test_percent_voucher_checks_selected_items_and_stays_out_of_public_promotions(): void
    {
        Mail::fake();
        $voucher = $this->voucher([
            'name' => 'Mã riêng giảm 10%', 'code' => 'ANTAM10', 'discount_type' => 'percent',
            'discount_percent' => 10, 'minimum_subtotal' => 75000, 'usage_limit' => 1,
        ]);
        $product = $this->product();
        [$item, $data] = $this->checkout($product, 'ANTAM10');
        $other = User::factory()->create();
        $otherItem = $other->cartItems()->create(['product_id' => $product->id, 'quantity' => 2]);
        $this->postJson(route('checkout.voucher'), ['items' => [$otherItem->id], 'voucher_code' => 'ANTAM10'])
            ->assertUnprocessable()->assertJsonValidationErrors('items');
        $this->postJson(route('checkout.voucher'), ['voucher_code' => 'ANTAM10'])
            ->assertUnprocessable()->assertJsonValidationErrors('voucher_code');
        $this->postJson(route('checkout.voucher'), ['voucher_code' => null])
            ->assertOk()->assertJsonPath('code', null)->assertJsonPath('subtotal', 50000);

        $this->putJson(route('cart.update', $item), ['quantity' => 2])->assertOk();
        $this->get(route('checkout.index'))->assertOk();
        $data['checkout_token'] = session('checkout_token');
        $this->postJson(route('checkout.voucher'), ['voucher_code' => 'antam10'])
            ->assertOk()->assertJsonPath('subtotal', 100000)->assertJsonPath('discount_amount', 10000);
        $this->postJson(route('checkout.store'), array_replace($data, ['voucher_code' => null, 'promotion_id' => $voucher->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('promotion_id');
        $this->postJson(route('checkout.store'), $data + ['promotion_id' => $voucher->id])
            ->assertUnprocessable()->assertJsonValidationErrors('promotion_id');
        $voucher->update(['is_active' => false]);
        $this->postJson(route('checkout.store'), $data)->assertUnprocessable()->assertJsonValidationErrors('voucher_code');
        $this->assertSame(0, $voucher->fresh()->uses_count);
        $voucher->update(['is_active' => true]);
        $this->postJson(route('checkout.store'), $data)->assertOk();
        $this->assertDatabaseHas('orders', [
            'voucher_code' => 'ANTAM10', 'discount_amount' => 10000, 'shipping_fee' => 25000, 'total_amount' => 115000,
        ]);
    }

    public function test_customer_voucher_list_only_shows_current_codes_that_match_the_selection(): void
    {
        $url = route('checkout.voucher');
        $this->postJson($url, ['list_vouchers' => true])->assertUnauthorized();
        [$item] = $this->checkout($this->product(), 'FREESHIP');
        $this->postJson($url, ['list_vouchers' => true])->assertOk()->assertExactJson(['vouchers' => []]);

        $freeShipping = $this->voucher([]);
        $this->voucher(['code' => 'MINIMUM', 'minimum_subtotal' => 100000]);
        $this->voucher(['code' => 'DISABLED', 'is_active' => false]);
        $this->voucher(['code' => 'EXPIRED', 'starts_at' => today()->subWeek(), 'ends_at' => today()->subDay()]);
        $this->voucher(['code' => 'FUTURE', 'starts_at' => today()->addDay(), 'ends_at' => today()->addWeek()]);
        $this->voucher(['code' => 'EXHAUSTED', 'usage_limit' => 1])->increment('uses_count');
        $this->voucher(['code' => null, 'discount_type' => 'percent', 'discount_percent' => 10]);

        $this->postJson($url, ['list_vouchers' => true, 'items' => []])->assertOk()
            ->assertJsonCount(2, 'vouchers');
        $this->postJson($url, ['list_vouchers' => true, 'items' => [$item]])->assertOk()
            ->assertJsonCount(1, 'vouchers')
            ->assertJsonPath('vouchers.0.code', 'FREESHIP')
            ->assertJsonPath('vouchers.0.label', 'Miễn phí giao hàng');
        $this->postJson($url, ['voucher_code' => 'FREESHIP'])->assertOk()->assertJsonPath('shipping_fee', 0);
        $this->assertSame(0, $freeShipping->fresh()->uses_count);

        $freeShipping->update(['is_active' => false]);
        $this->postJson($url, ['list_vouchers' => true])->assertOk()->assertExactJson(['vouchers' => []]);
        $this->putJson(route('cart.update', $item), ['quantity' => 2])->assertOk();
        $this->postJson($url, ['list_vouchers' => true])->assertOk()
            ->assertJsonCount(1, 'vouchers')->assertJsonPath('vouchers.0.code', 'MINIMUM');
    }

    private function checkout(Product $product, string $code): array
    {
        $user = User::factory()->create(['address' => 'Địa chỉ kiểm thử']);
        $this->actingAs($user->account);
        $this->postJson(route('cart.store', $product), ['quantity' => 1, 'buy_now' => 1])
            ->assertOk()->assertJsonPath('url', route('checkout.index'));
        $item = $user->cartItems()->sole()->id;
        $this->postJson(route('checkout.select'), ['items' => [$item], 'voucher_code' => $code])
            ->assertOk()->assertJsonPath('url', route('checkout.index'));
        $this->get(route('checkout.index'))->assertOk()->assertSee('value="'.$code.'"', false);

        return [$item, [
            'recipient_name' => 'Người nhận', 'recipient_phone' => '0912345678',
            'shipping_address' => 'Địa chỉ kiểm thử', 'payment_method' => 'COD',
            'terms' => 1, 'checkout_token' => session('checkout_token'), 'voucher_code' => $code,
        ]];
    }

    private function voucher(array $overrides): Promotion
    {
        return Promotion::create(array_replace([
            'name' => 'Voucher kiểm thử', 'code' => 'FREESHIP', 'discount_type' => 'free_shipping',
            'discount_percent' => 0, 'starts_at' => today(), 'ends_at' => today(), 'is_active' => true,
        ], $overrides));
    }

    private function product(): Product
    {
        return Product::create([
            'name' => 'Sản phẩm kiểm thử', 'category_id' => 1, 'price' => 50000, 'quantity' => 10, 'is_active' => true,
        ]);
    }
}
