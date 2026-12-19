<?php

namespace App\Providers;

use App\Services\Cart;
use App\Support\Money;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // @rupiah($angka) => "Rp. 15.000"
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo e(\\App\\Support\\Money::rupiah({$expression})); ?>";
        });

        // Pagination memakai view sendiri (tanpa Tailwind)
        Paginator::defaultView('pagination.custom');

        // Jumlah barang di faktur untuk badge navbar
        // (juga untuk catalog.index karena variabel layout tidak terlihat di section view anak)
        View::composer(['layouts.app', 'catalog.index'], function ($view) {
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
