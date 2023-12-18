<?php

namespace App\Providers;

use App\Models\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Database\CacheConnection;
use Illuminate\Database\Connection;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(Connection::class, CacheConnection::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Connection::resolverFor('mysql', function ($connection, $database, $prefix, $config) {
            return new CacheConnection($connection, $database, $prefix, $config);
        });
    }
}
