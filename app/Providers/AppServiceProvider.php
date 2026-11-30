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
            (function_exists('request') && request() && str_contains((string) request()->getHost(), 'wasmer.app'))
        ) {
            URL::forceScheme('https');
        }

        if (app()->runningInConsole()) {
            return;
        }

        $publicStorage = public_path('storage');
        $targetStorage = storage_path('app/public');

        if (!is_dir($targetStorage)) {
            @mkdir($targetStorage, 0755, true);
        }

        if (!file_exists($publicStorage) && !is_link($publicStorage)) {
            @symlink($targetStorage, $publicStorage);
        }

        if (config('database.default') === 'sqlite') {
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
                // Abaikan jika SQLite sedang dikunci atau belum siap
            }
        }
    }
}