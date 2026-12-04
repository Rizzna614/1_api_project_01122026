<?php

namespace App\Providers;

use App\Models\Books;
use App\Models\Comments;
use App\Policies\BookPolicy;
use App\Policies\CommentPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Books::class, BookPolicy::class);
        Gate::policy(Comments::class, CommentPolicy::class);
    }
}
