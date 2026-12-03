<?php

namespace App\Providers;

use App\Models\DoctorMedicineNote;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.pharmacy', function ($view) {
            $view->with('receivedNoteCount', DoctorMedicineNote::where('status', 'Received')->count());
        });
    }
}
