<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $threshold = 10;
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('products')) {
                    $lowStock = \App\Models\Product::where('quantity', '<', $threshold)->get();
                } else {
                    $lowStock = collect([]);
                }
            } catch (\Exception $e) {
                $lowStock = collect([]);
            }
            $view->with('globalLowStockProducts', $lowStock);
        });
    }
}
