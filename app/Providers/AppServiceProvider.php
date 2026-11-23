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
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('services') && !\Illuminate\Support\Facades\Schema::hasColumn('services', 'subtitle')) {
                \Illuminate\Support\Facades\Schema::table('services', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->string('subtitle')->nullable()->after('title');
                });
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('projects')) {
                \Illuminate\Support\Facades\Schema::table('projects', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('projects', 'client')) {
                        $table->string('client')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('projects', 'location')) {
                        $table->string('location')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('projects', 'surface')) {
                        $table->string('surface')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('projects', 'year')) {
                        $table->string('year')->nullable();
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('projects', 'duration')) {
                        $table->string('duration')->nullable();
                    }
                });
            }
        } catch (\Throwable $e) {
            // Évite de bloquer si les migrations ou la table ne sont pas accessibles
        }
    }
}
