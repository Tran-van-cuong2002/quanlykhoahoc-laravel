<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // Thêm dòng này ở trên cùng

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Thêm dòng này vào trong hàm boot
        Paginator::useBootstrapFive(); 
    }
}