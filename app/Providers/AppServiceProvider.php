<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Super Admin passes every permission check.
        Gate::before(fn ($user) => $user->hasRole('Super Admin') ? true : null);

        View::composer(['components.site-header', 'components.site-footer'], function (ViewInstance $view): void {
            $view->with('navCategories', Category::query()->published()->ordered()->get(['id', 'name', 'slug']));
        });

        View::composer('components.site-footer', function (ViewInstance $view): void {
            $view->with('branches', Branch::query()->orderBy('sort_order')->get());
        });

        View::composer('components.quick-contact', function (ViewInstance $view): void {
            $view->with([
                'whatsapp' => preg_replace('/\D+/', '', (string) Setting::get('contact.whatsapp')),
                'phone' => preg_replace('/[^\d+]/', '', (string) Setting::get('contact.phone')),
            ]);
        });
    }
}
