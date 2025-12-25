<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;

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
        // Override Hash để lưu và kiểm tra mật khẩu text thường
        Hash::extend('plain', function ($app) {
            return new class {
                public function make($value, array $options = [])
                {
                    return $value; // Lưu text thường
                }

                public function check($value, $hashedValue, array $options = [])
                {
                    return $value === $hashedValue; // So sánh text thường
                }

                public function needsRehash($hashedValue, array $options = [])
                {
                    return false;
                }
            };
        });

        // Đặt driver mặc định là 'plain'
        config(['hashing.driver' => 'plain']);
    }
}