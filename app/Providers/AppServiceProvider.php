<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\User;
use App\Policies\AdminPolicy;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        Gate::define('access-admin', [AdminPolicy::class, 'access']);

        RateLimiter::for('public-submission', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('status-lookup', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });

        View::composer('*', function ($view) {
            $settings = Setting::allCached();
            $view->with('siteSettings', [
                'platform_name' => $settings['platform_name'] ?? 'LombokHype',
                'creator_name' => $settings['creator_name'] ?? 'walidthohir@gamil.com',
                'creator_url' => $settings['creator_url'] ?? 'mailto:walidthohir@gamil.com',
                'creator_bio' => $settings['creator_bio'] ?? 'Platform publikasi & pendaftaran event komunitas gratis untuk warga Lombok dan sekitarnya.',
                'contact_whatsapp' => $settings['contact_whatsapp'] ?? '081234567890',
                'contact_email' => $settings['contact_email'] ?? 'walidthohir@gamil.com',
            ]);
        });
    }
}
