<?php

namespace App\Http\Requests\Checkout;

use App\Models\Promotion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlaceOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'max:150'],
            'recipient_phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 .()-]{8,18}[0-9]$/'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in(['COD', 'QR'])],
            'promotion_id' => ['nullable', 'integer', 'prohibits:voucher_code'],
            'voucher_code' => ['nullable', 'string', 'regex:'.Promotion::CODE_PATTERN],
            'checkout_token' => ['required', 'string', 'size:48'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.in' => 'Vui lòng chọn thanh toán tiền mặt hoặc chuyển khoản bằng mã QR.',
            'promotion_id.prohibits' => 'Mỗi đơn chỉ được dùng một ưu đãi toàn đơn.',
            'voucher_code.regex' => 'Mã chỉ gồm chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới (tối đa 32 ký tự).',
            'recipient_phone.regex' => 'Số điện thoại không hợp lệ.',
            'terms.accepted' => 'Vui lòng đồng ý với điều khoản mua hàng.',
        ];
    }
}
