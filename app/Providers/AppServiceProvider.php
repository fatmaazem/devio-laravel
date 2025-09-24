<?php

namespace App\Providers;
//use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
use App\Models\User;
use App\Models\Post;
\App\Models\Post::factory()->count(10)->create();
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
//Gate::define('create_post', function (User $user) {
           // return $user->type === 'writer';
        //});
//Gate::define('admin_control', function (User $user) {
          //  return $user->type === 'admin';
       // });

       //Gate::authorize('update_post',function(User $user,Post $post){
//return $user->id== $post->user->id;
       //});
        Paginator::useBootstrapFive();
       // View::share('hello', 'hello_value');
    }
}
