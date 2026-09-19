<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->alias('seotools', \Artesaos\SEOTools\SEOTools::class);
        $this->app->alias('seometa', \Artesaos\SEOTools\SEOMeta::class);
        $this->app->alias('opengraph', \Artesaos\SEOTools\OpenGraph::class);
        $this->app->alias('twittercard', \Artesaos\SEOTools\TwitterCard::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
