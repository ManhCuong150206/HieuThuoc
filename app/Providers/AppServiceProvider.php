<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use App\Enums\AdminResource;
use App\Models\Category;
use App\Services\CartService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') !== 'local' || request()->server('HTTP_X_FORWARDED_PROTO') === 'https') {
            URL::forceScheme('https');
        }
        RateLimiter::for('health-chat', function (Request $request): Limit {
            $user = $request->user();
            $key = $user ? 'user:' . $user->getAuthIdentifier() : 'ip:' . $request->ip();

            return Limit::perMinute(5)->by($key)->response(
                fn(Request $request, array $headers): JsonResponse => response()->json([
                    'message' => 'Bạn đã gửi 5 câu hỏi trong một phút. Vui lòng đợi một chút rồi thử lại.',
                ], 429, $headers),
            );
        });

        View::composer('layouts.admin', fn(BladeView $view) => $view->with('adminResources', AdminResource::cases()));

        View::composer('partials.header', function (BladeView $view): void {
            $view->with('cartQuantity', app(CartService::class)->quantityFor(Auth::user()));
        });

        // The header menu and the footer list the same categories: query them once per request.
        View::composer(['partials.header', 'partials.footer'], function (BladeView $view): void {
            $attributes = request()->attributes;
            if (! $attributes->has('navigationCategories')) {
                $attributes->set('navigationCategories', Category::orderBy('id')->get());
            }
            $view->with('navigationCategories', $attributes->get('navigationCategories'));
        });
    }
}
