<?php

namespace App\Providers;

use App\Models\HomepageSetting;
use App\Models\SocialLink;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $layoutSettings = null;
            $layoutSocials = collect();

            try {
                if (Schema::hasTable('homepage_settings')) {
                    $layoutSettings = HomepageSetting::instance();
                }

                if (Schema::hasTable('social_links')) {
                    $layoutSocials = SocialLink::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order', 'asc')
                        ->get();
                }
            } catch (\Throwable $throwable) {
                $layoutSettings = null;
                $layoutSocials = collect();
            }

            $view->with('layoutSettings', $layoutSettings)
                ->with('layoutSocials', $layoutSocials);
        });
    }
}
