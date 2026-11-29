<?php

namespace App\Http\Requests\Admin;

use App\Models\Promotion;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveResourceRequest extends FormRequest
{
    public const PRODUCT_UPDATE_RULES = [
        'category_id' => ['integer', 'exists:categories,id'],
        'price' => ['integer', 'min:0', 'max:1000000000'],
        'quantity' => ['integer', 'between:0,1000000'],
        'is_active' => ['boolean'],
    ];

    private const OFFER_RULES = [
        'name' => ['required', 'string', 'max:150'],
        'description' => ['nullable', 'string', 'max:500'],
        'starts_at' => ['required', 'date_format:Y-m-d'],
        'ends_at' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_at'],
        'is_active' => ['required', 'boolean'],
    ];

    protected function prepareForValidation(): void
    {
        if ($this->route('resource') === 'vouchers' && is_string($this->input('code'))) {
            $this->merge(['code' => strtoupper($this->input('code'))]);
        }
    }

    public function rules(): array
    {
        return match ($this->route('resource')) {
            'products' => [
                ...array_map(fn ($rules) => ['required', ...$rules], self::PRODUCT_UPDATE_RULES),
                'name' => ['required', 'string', 'max:200'],
                'brand' => ['nullable', 'string', 'max:100'], 'composition' => ['nullable', 'string', 'max:500'],
                'used_for' => ['nullable', 'string', 'max:500'], 'how_to_use' => ['nullable', 'string', 'max:500'],
                'contraindications' => ['nullable', 'string', 'max:500'], 'side_effects' => ['nullable', 'string', 'max:500'],
                'image_url' => ['nullable', 'url:http,https', 'max:500'],
                'image' => ['bail', 'nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
                'expiry_date' => ['nullable', 'date_format:Y-m-d'],
            ],
            'categories' => ['name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($this->route('record') === null ? null : (int) $this->route('record'))]],
            'promotions' => [
                ...self::OFFER_RULES,
                'discount_percent' => ['required', 'integer', 'between:0,100'],
                'code' => ['missing'],
                'discount_type' => ['missing'],
                'applies_to_all_products' => ['sometimes', 'required', 'boolean'],
                'product_ids' => [
                    Rule::excludeIf(! in_array($this->input('applies_to_all_products'), [false, 0, '0'], true)),
                    'required', 'string', 'max:200000', 'json',
                ],
            ],
            'vouchers' => [
                ...self::OFFER_RULES,
                'discount_type' => ['required', Rule::in([Promotion::TYPE_PERCENT, Promotion::TYPE_FREE_SHIPPING])],
                'code' => ['bail', 'required', 'string', 'regex:'.Promotion::CODE_PATTERN,
                    Rule::unique('promotions')->ignore($this->route('record') === null ? null : (int) $this->route('record'))],
                'discount_percent' => [Rule::excludeIf($this->input('discount_type') === Promotion::TYPE_FREE_SHIPPING), 'required', 'integer', 'between:1,100'],
                'minimum_subtotal' => ['nullable', 'integer', 'between:0,2000000000'],
                'usage_limit' => ['nullable', 'integer', 'between:1,2000000000'],
            ],
            'posts' => [
                'title' => ['required', 'string', 'max:200'], 'content' => ['required', 'string', 'max:500'],
                'cover_url' => ['nullable', 'string', 'max:500', Rule::when(
                    ! in_array($this->input('cover_url'), array_keys(config('health_articles')), true),
                    'url:http,https',
                )],
                'status' => ['required', Rule::in(['DRAFT', 'PUBLISHED'])],
                'published_at' => ['required_if:status,PUBLISHED', 'nullable', 'date_format:Y-m-d'],
            ],
        };
    }

    public function messages(): array
    {
        return [
            'image.uploaded' => 'Tải ảnh lên thất bại. Vui lòng chọn lại ảnh.',
            'image.image' => 'Tệp đã chọn phải là ảnh.',
            'image.mimes' => 'Chỉ hỗ trợ ảnh JPG, PNG hoặc WebP.',
            'image.max' => 'Ảnh sản phẩm không được vượt quá 5 MB.',
            'code.required' => 'Vui lòng nhập mã voucher.',
            'code.missing' => 'Vui lòng tạo mã trong mục Voucher.',
            'code.regex' => 'Mã chỉ gồm chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới (tối đa 32 ký tự).',
            'code.unique' => 'Mã này đã được sử dụng cho một voucher khác.',
            'discount_percent.between' => 'Phần trăm giảm phải từ :min đến :max.',
            'minimum_subtotal.between' => 'Đơn tối thiểu phải từ 0 đến 2.000.000.000đ.',
            'usage_limit.between' => 'Số lượt sử dụng tối đa phải từ 1 đến 2.000.000.000.',
        ];
    }

    public function forProductCreation(ValidationException $exception): ValidationException
    {
        return $exception->errorBag('productCreate')->redirectTo(route('admin.resources.index', [
            'resource' => 'products', 'q' => $this->query('q'), 'page' => $this->query('page'),
        ]));
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->route('resource') === 'products' && $this->isMethod('POST')) {
            throw $this->forProductCreation(new ValidationException($validator));
        }

        parent::failedValidation($validator);
    }
}
