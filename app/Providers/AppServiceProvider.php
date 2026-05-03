<?php

namespace App\Providers;

use App\Models\CompanyInformation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        View::composer(['layouts.app', 'layouts.header', 'layouts.footer', 'about', 'contact'], function ($view): void {
            static $loaded = false;
            static $companyInformation = null;

            if (! $loaded) {
                try {
                    if (Schema::hasTable('company_information')) {
                        $companyInformation = CompanyInformation::query()
                            ->where('is_active', true)
                            ->latest()
                            ->first();
                    }
                } catch (Throwable) {
                    $companyInformation = null;
                }

                $loaded = true;
            }

            $view->with('companyInformation', $companyInformation);
        });
    }
}
