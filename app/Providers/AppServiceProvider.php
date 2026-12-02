<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // @localtime($carbon) — converts to the authenticated user's timezone
        Blade::directive('localtime', function ($expression) {
            return "<?php echo e(auth()->check() && auth()->user()->timezone
                ? {$expression}->setTimezone(auth()->user()->timezone)->format('D, d M Y \\a\\t h:i A T')
                : {$expression}->format('D, d M Y \\a\\t h:i A')); ?>";
        });
    }
}
