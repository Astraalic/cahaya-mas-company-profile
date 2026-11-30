<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if (
            app()->environment('production') ||
            str_contains((string) request()->getHost(), 'wasmer.app')
        ) {
            URL::forceScheme('https');
        }

        $publicStorage = public_path('storage');
        $targetStorage = storage_path('app/public');

        if (!file_exists($targetStorage)) {
            @mkdir($targetStorage, 0755, true);
        }

        if (!file_exists($publicStorage) && !is_link($publicStorage)) {
            @symlink($targetStorage, $publicStorage);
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
                // Abaikan jika SQLite belum siap ditulis pada saat tertentu
            }
        }
    }
}