<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        $request = request();

        if ($request) {
            URL::forceRootUrl($request->getSchemeAndHttpHost());

            // Di balik Cloudflare Tunnel/proxy HTTPS, origin lokal memakai
            // http sehingga URL aset menjadi http di halaman https
            // (mixed content) dan CSS/JS gagal dimuat browser.
            if ($request->headers->get('x-forwarded-proto') === 'https'
                || str_ends_with($request->getHttpHost(), '.trycloudflare.com')) {
                URL::forceScheme('https');
            }
        }
    }
}
