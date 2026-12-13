<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class NotificationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Menambahkan direktif Blade untuk notifikasi
        Blade::directive('notification', function () {
            return "<?php echo view('components.notification')->render(); ?>";
        });

        // Menambahkan alias untuk helper jika diperlukan
        $this->app->bind('notification', function () {
            return new \App\Helpers\NotificationHelper();
        });
    }
}
