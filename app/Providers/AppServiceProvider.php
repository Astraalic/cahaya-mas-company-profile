<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (
            app()->environment('production') ||
            str_contains((string) request()->getHost(), 'wasmer.app')
        ) {
            URL::forceScheme('https');
        }

        if (config('database.default') === 'sqlite' && !app()->runningInConsole()) {
            try {
                $dbPath = config('database.connections.sqlite.database');
                if ($dbPath && !file_exists($dbPath)) {
                    @touch($dbPath);
                }
                if (!Schema::hasTable('company_profiles')) {
                    Artisan::call('migrate', ['--force' => true]);
                    Artisan::call('db:seed', ['--force' => true]);
                }
            } catch (\Throwable $e) {
                // Abaikan jika gagal menulis ke SQLite
            }
        }
    }
}