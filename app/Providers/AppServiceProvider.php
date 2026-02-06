<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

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
        View::composer(['menu', 'main.menu'], function ($view) {
            // $connected = false;
            // try {
            //     if (Http::timeout(3)->get('https://www.google.com')->successful()) {
            //         $connected = true;
            //     }
            // } catch (\Exception $e) {
            //     $connected = false;
            // }
            $connected = true; // Force Google Captcha as requested

            if ($connected) {
                $view->with('captcha_type', 'google');
            } else {
                $num1 = rand(1, 10);
                $num2 = rand(1, 10);
                session(['math_captcha_sum' => $num1 + $num2]);
                $view->with('captcha_type', 'math')
                     ->with('num1', $num1)
                     ->with('num2', $num2);
            }
            
            $setting = DB::table('setting')->first();
            $view->with('setting', $setting);
        });
    }
}
