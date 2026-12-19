<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Online, redirects always go to https
        URL::forceHttps($this->app->isProduction());

        // @versioned('assets/css/base.css') → /assets/css/base.css?v=1766140000
        // The number is the date of the file: browsers can keep the file for a
        // long time, and still download it again as soon as it changes.
        Blade::directive('versioned', fn (string $path) => "<?php echo '/'.{$path}.'?v='.filemtime(public_path({$path})); ?>");
    }
}
