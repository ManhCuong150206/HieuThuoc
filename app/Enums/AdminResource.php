<?php

namespace App\Enums;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

enum AdminResource: string
{
    case Products = 'products';
    case Categories = 'categories';
    case Promotions = 'promotions';
    case Vouchers = 'vouchers';
    case Posts = 'posts';

    public function label(): string
    {
        return match ($this) {
            self::Products => 'Sản phẩm & tồn kho',
            self::Categories => 'Danh mục',
            self::Promotions => 'Khuyến mãi',
            self::Vouchers => 'Voucher',
            self::Posts => 'Bài viết',
        };
    }

    /** @return class-string<Model> */
    public function model(): string
    {
        return match ($this) {
            self::Products => Product::class,
            self::Categories => Category::class,
            self::Promotions, self::Vouchers => Promotion::class,
            self::Posts => Post::class,
        };
    }

    public function query(?string $search = null): Builder
    {
        $model = $this->model();
        $column = $this === self::Posts ? 'title' : 'name';
        $query = $model::query();
        match ($this) {
            self::Promotions => $query->whereNull('code'),
            self::Vouchers => $query->whereNotNull('code'),
            default => null,
        };

        return $query->when($search !== null, fn (Builder $query) => $query->where(function (Builder $query) use ($column, $search): void {
            $query->where($column, 'like', '%'.$search.'%');
            if ($this === self::Vouchers) {
                $query->orWhere('code', 'like', '%'.$search.'%');
            }
        }));
    }
}
