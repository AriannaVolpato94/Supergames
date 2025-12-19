<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
 
    public function register(): void
    {
    
        Paginator::useBootstrap();
    }

    public function boot(): void
    {
       
        if (Schema::hasTable('categories')) {
            $categories = Category::orderBy('name')->get();
            View::share('categories', $categories);
        }

        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::registerView(function () {
            return view('auth.register');
        });
    }
}
