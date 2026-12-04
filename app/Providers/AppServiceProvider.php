<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\View\Composers\SiteComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        View::composer(['components.layouts.public', 'components.layouts.admin', 'admin.auth.login', 'public.*'], SiteComposer::class);
        View::composer('components.layouts.admin', fn ($view) => $view->with(
            'unreadMessagesCount',
            ContactMessage::query()->unread()->count(),
        ));

        RateLimiter::for('login', fn (Request $request): Limit => Limit::perMinute(5)->by(
            Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip()),
        ));

        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinute(3)->by($request->ip()));
    }
}
