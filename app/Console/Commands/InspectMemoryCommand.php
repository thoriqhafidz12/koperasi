<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InspectMemoryCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'app:inspect-memory
                            {--json : Output diagnostic report as JSON}
                            {--fix : Run safe runtime optimizations (optimize cache & trim large logs)}';

    /**
     * The console command description.
     */
    protected $description = 'Inspect PHP/Laravel memory & runtime configuration for low-RAM VPS Docker deployments';

    public function handle(): int
    {
        $checks = [];
        $issues = 0;
        $warnings = 0;

        $add = function (string $category, string $status, string $current, string $recommendation) use (&$checks, &$issues, &$warnings) {
            if ($status === 'CRITICAL') {
                $issues++;
            } elseif ($status === 'WARNING') {
                $warnings++;
            }
            $checks[] = [
                'category' => $category,
                'status' => $status,
                'current' => $current,
                'recommendation' => $recommendation,
            ];
        };

        // 1. Environment & Debug Mode
        $appEnv = (string) config('app.env');
        $appDebug = (bool) config('app.debug');
        $add(
            'APP_ENV',
            $appEnv === 'production' ? 'OK' : 'WARNING',
            $appEnv,
            $appEnv === 'production' ? 'Sudah optimal untuk VPS.' : 'Set APP_ENV=production di VPS.'
        );
        $add(
            'APP_DEBUG',
            $appDebug ? 'CRITICAL' : 'OK',
            $appDebug ? 'true' : 'false',
            $appDebug ? 'Set APP_DEBUG=false agar tidak menyimpan stack trace & context berat.' : 'Sudah nonaktif.'
        );

        // 2. PHP Memory & OPcache
        $memoryLimit = (string) ini_get('memory_limit');
        $opcacheLoaded = extension_loaded('Zend OPcache');
        $opcacheEnabled = (bool) ini_get('opcache.enable');
        $opcacheMem = (string) ini_get('opcache.memory_consumption');

        $add(
            'PHP memory_limit (CLI)',
            $memoryLimit === '-1' ? 'WARNING' : 'OK',
            $memoryLimit,
            $memoryLimit === '-1' ? 'Pastikan web server memakai PHP-FPM dengan memory_limit=128M (bukan artisan serve).' : 'Terbatasi dengan baik.'
        );
        $add(
            'Zend OPcache',
            ($opcacheLoaded && $opcacheEnabled) ? 'OK' : 'CRITICAL',
            $opcacheLoaded ? ('loaded, enable=' . ($opcacheEnabled ? '1' : '0') . ', mem=' . $opcacheMem . 'M') : 'not loaded',
            ($opcacheLoaded && $opcacheEnabled) ? 'OPcache aktif.' : 'Pasang & aktifkan opcache agar PHP tidak compile ulang vendor di tiap request.'
        );

        // 3. Laravel Bootstrap Caches
        $configCached = app()->configurationIsCached();
        $routesCached = app()->routesAreCached();
        $viewsCompiledCount = File::isDirectory(storage_path('framework/views'))
            ? count(File::files(storage_path('framework/views')))
            : 0;

        $add(
            'Config Cache',
            $configCached ? 'OK' : 'WARNING',
            $configCached ? 'cached' : 'not cached',
            $configCached ? 'Sudah ter-cache.' : 'Jalankan php artisan config:cache (atau php artisan optimize).'
        );
        $add(
            'Route Cache',
            $routesCached ? 'OK' : 'WARNING',
            $routesCached ? 'cached' : 'not cached',
            $routesCached ? 'Sudah ter-cache.' : 'Jalankan php artisan route:cache (atau php artisan optimize).'
        );

        // 4. Session, Cache & Queue Drivers
        $sessionDriver = (string) config('session.driver');
        $cacheDriver = (string) config('cache.default');
        $add(
            'Session / Cache Driver',
            ($sessionDriver === 'database' && $cacheDriver === 'database') ? 'WARNING' : 'OK',
            "session={$sessionDriver}, cache={$cacheDriver}",
            ($sessionDriver === 'database' && $cacheDriver === 'database')
                ? '4 project memakai MariaDB bersama; pertimbangkan SESSION_DRIVER=file atau Redis ringan untuk mengurangi beban DB.'
                : 'Driver efisien.'
        );

        // 5. Dev Dependencies in vendor/
        $hasDevDeps = File::isDirectory(base_path('vendor/phpunit'));
        $add(
            'Vendor Dev Packages',
            $hasDevDeps ? 'WARNING' : 'OK',
            $hasDevDeps ? 'installed (phpunit detected)' : 'production only',
            $hasDevDeps ? 'Di VPS jalankan: composer install --no-dev --optimize-autoloader --classmap-authoritative' : 'Sudah bersih dari require-dev.'
        );

        // 6. Log file size
        $logPath = storage_path('logs/laravel.log');
        $logSizeKb = File::exists($logPath) ? (int) round(File::size($logPath) / 1024) : 0;
        $add(
            'Laravel Log Size',
            $logSizeKb > 10240 ? 'WARNING' : 'OK',
            $logSizeKb . ' KB',
            $logSizeKb > 10240 ? 'Log > 10 MB; gunakan LOG_CHANNEL=daily / stderr dan LOG_LEVEL=warning.' : 'Ukuran log aman.'
        );

        // 7. Current Process RSS
        $memCurrentMb = round(memory_get_usage(true) / 1024 / 1024, 2);
        $memPeakMb = round(memory_get_peak_usage(true) / 1024 / 1024, 2);

        // Optional --fix safe optimizations
        $actions = [];
        if ($this->option('fix')) {
            if ($appEnv === 'production') {
                $this->callSilent('optimize');
                $actions[] = 'Executed php artisan optimize';
            } else {
                $actions[] = 'Skipped php artisan optimize because APP_ENV != production';
            }
            if ($logSizeKb > 10240 && File::exists($logPath)) {
                File::put($logPath, '');
                $actions[] = 'Truncated storage/logs/laravel.log (>10 MB)';
            }
        }

        if ($this->option('json')) {
            $this->line(json_encode([
                'sapi' => PHP_SAPI,
                'php_version' => PHP_VERSION,
                'process_memory_mb' => $memCurrentMb,
                'process_peak_memory_mb' => $memPeakMb,
                'compiled_views' => $viewsCompiledCount,
                'critical_issues' => $issues,
                'warnings' => $warnings,
                'actions_taken' => $actions,
                'checks' => $checks,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return $issues > 0 ? self::FAILURE : self::SUCCESS;
        }

        $this->info('VPS Docker Memory Introspection — ' . config('app.name'));
        $this->line("PHP " . PHP_VERSION . " (" . PHP_SAPI . ") | Current RSS: {$memCurrentMb} MB | Peak: {$memPeakMb} MB | Compiled views: {$viewsCompiledCount}");
        $this->newLine();

        $this->table(
            ['Check', 'Status', 'Current', 'Recommendation'],
            array_map(fn ($c) => [$c['category'], $c['status'], $c['current'], $c['recommendation']], $checks)
        );

        if (!empty($actions)) {
            $this->newLine();
            $this->info('Actions taken (--fix):');
            foreach ($actions as $act) {
                $this->line(" - {$act}");
            }
        }

        $this->newLine();
        $this->line("Summary: {$issues} critical, {$warnings} warnings.");

        return $issues > 0 ? self::FAILURE : self::SUCCESS;
    }
}
