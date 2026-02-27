<?php

namespace App\Providers;

use App\Http\Services\ProductService;
use App\Http\Services\ProductServiceInterface;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();
        // xử lý dữ liệu khi dùng chung view
        view()->composer('fontend.*', function ($view) {
            $view->with('run_news', 'Hot news');
        });
    }
}
