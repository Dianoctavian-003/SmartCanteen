<?php

namespace App\Providers;

use App\Support\Cart;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {

    }

    public function boot(): void
    {

        Blade::directive('rp', function ($expression) {
            return "<?php echo 'Rp ' . number_format((int) ($expression), 0, ',', '.'); ?>";
        });

        View::composer('*', function ($view) {
            $view->with('cartCount', Cart::count());
        });
    }
}
