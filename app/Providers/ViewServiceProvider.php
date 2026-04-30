<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Store;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('components.layout', function($view){
            $store_id = request()->route('id');

            if($store_id){
                $store = Store::find($store_id);

                $view->with([
                    'Name' => $store->name,
                    'store_phone' => $store->owner_phone,
                    'store_location' => $store->location
                ]);
            }
        });
    }
}
