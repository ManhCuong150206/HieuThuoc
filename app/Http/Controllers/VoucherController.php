<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VoucherController extends Controller
{
    public function __invoke(Request $request, CartService $cart, VoucherService $vouchers): JsonResponse
    {
        $data = $request->validate([
            'items' => ['sometimes', 'array'],
            'items.*' => ['required', 'integer', 'min:1', 'distinct'],
            'list_vouchers' => ['sometimes', 'boolean'],
            'voucher_code' => ['nullable', 'string', 'regex:'.Promotion::CODE_PATTERN],
        ], [
            'voucher_code.regex' => 'Mã chỉ gồm chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới (tối đa 32 ký tự).',
        ]);

        $ids = $data['items'] ?? $request->session()->get('checkout_item_ids', []);
        $items = $cart->itemsFor($request->user(), $ids);
        if ($items->count() !== count($ids) || ($items->isEmpty() && isset($data['voucher_code']))) {
            throw ValidationException::withMessages(['items' => 'Vui lòng kiểm tra lại các sản phẩm đã chọn trong giỏ hàng.']);
        }
        foreach ($items as $item) {
            $cart->ensureAvailable($item->product, $item->quantity);
        }

        $subtotal = $items->sum->subtotal();
        if ($data['list_vouchers'] ?? false) {
            return response()->json(['vouchers' => $vouchers->options($items->isEmpty() ? null : $subtotal)]);
        }

        $shippingFee = $items->isEmpty() ? 0 : OrderService::SHIPPING_FEE;

        return response()->json($vouchers->quote($data['voucher_code'] ?? null, $subtotal, $shippingFee));
    }
}
