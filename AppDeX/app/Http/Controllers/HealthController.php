<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    /**
     * Basic health check
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'API is healthy',
            'data' => [
                'status' => 'healthy',
                'timestamp' => now()->toISOString(),
                'version' => '1.0.0',
                'environment' => app()->environment(),
            ]
        ], 200);
    }

    /**
     * Database health check
     *
     * @return JsonResponse
     */
    public function database(): JsonResponse
    {
        try {
            // Test database connection
            DB::connection()->getPdo();
            
            // Test a simple query
            $result = DB::select('SELECT 1 as test');
            
            // Check if we can access main tables
            $tables = ['users', 'admins', 'tenants', 'rooms', 'invoices', 'payments'];
            $tableStatus = [];
            
            foreach ($tables as $table) {
                try {
                    $count = DB::table($table)->count();
                    $tableStatus[$table] = [
                        'status' => 'accessible',
                        'record_count' => $count
                    ];
                } catch (\Exception $e) {
                    $tableStatus[$table] = [
                        'status' => 'error',
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Database is healthy',
                'data' => [
                    'status' => 'healthy',
                    'connection' => 'active',
                    'timestamp' => now()->toISOString(),
                    'tables' => $tableStatus
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database health check failed',
                'data' => [
                    'status' => 'unhealthy',
                    'error' => $e->getMessage(),
                    'timestamp' => now()->toISOString(),
                ]
            ], 503);
        }
    }

    /**
     * Cache health check
     *
     * @return JsonResponse
     */
    public function cache(): JsonResponse
    {
        try {
            $testKey = 'health_check_' . time();
            $testValue = 'test_value_' . rand(1000, 9999);
            
            // Test cache write
            Cache::put($testKey, $testValue, 60);
            
            // Test cache read
            $retrievedValue = Cache::get($testKey);
            
            // Clean up
            Cache::forget($testKey);
            
            if ($retrievedValue === $testValue) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cache is healthy',
                    'data' => [
                        'status' => 'healthy',
                        'driver' => config('cache.default'),
                        'timestamp' => now()->toISOString(),
                    ]
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Cache read/write test failed',
                    'data' => [
                        'status' => 'unhealthy',
                        'timestamp' => now()->toISOString(),
                    ]
                ], 503);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cache health check failed',
                'data' => [
                    'status' => 'unhealthy',
                    'error' => $e->getMessage(),
                    'timestamp' => now()->toISOString(),
                ]
            ], 503);
        }
    }

    /**
     * Comprehensive system health check
     *
     * @return JsonResponse
     */
    public function system(): JsonResponse
    {
        $checks = [];
        $overallStatus = 'healthy';

        // Database check
        try {
            DB::connection()->getPdo();
            $checks['database'] = ['status' => 'healthy', 'message' => 'Database connection active'];
        } catch (\Exception $e) {
            $checks['database'] = ['status' => 'unhealthy', 'message' => $e->getMessage()];
            $overallStatus = 'unhealthy';
        }

        // Cache check
        try {
            $testKey = 'system_health_' . time();
            Cache::put($testKey, 'test', 10);
            $result = Cache::get($testKey);
            Cache::forget($testKey);
            
            if ($result === 'test') {
                $checks['cache'] = ['status' => 'healthy', 'message' => 'Cache system working'];
            } else {
                $checks['cache'] = ['status' => 'unhealthy', 'message' => 'Cache read/write failed'];
                $overallStatus = 'unhealthy';
            }
        } catch (\Exception $e) {
            $checks['cache'] = ['status' => 'unhealthy', 'message' => $e->getMessage()];
            $overallStatus = 'unhealthy';
        }

        // Storage check
        try {
            $testFile = storage_path('app/health_check.txt');
            file_put_contents($testFile, 'test');
            $content = file_get_contents($testFile);
            unlink($testFile);
            
            if ($content === 'test') {
                $checks['storage'] = ['status' => 'healthy', 'message' => 'Storage system working'];
            } else {
                $checks['storage'] = ['status' => 'unhealthy', 'message' => 'Storage read/write failed'];
                $overallStatus = 'unhealthy';
            }
        } catch (\Exception $e) {
            $checks['storage'] = ['status' => 'unhealthy', 'message' => $e->getMessage()];
            $overallStatus = 'unhealthy';
        }

        // Memory usage
        $memoryUsage = memory_get_usage(true);
        $memoryPeak = memory_get_peak_usage(true);
        $memoryLimit = ini_get('memory_limit');
        
        $checks['memory'] = [
            'status' => 'healthy',
            'message' => 'Memory usage normal',
            'details' => [
                'current_usage' => $this->formatBytes($memoryUsage),
                'peak_usage' => $this->formatBytes($memoryPeak),
                'limit' => $memoryLimit,
            ]
        ];

        $statusCode = $overallStatus === 'healthy' ? 200 : 503;

        return response()->json([
            'success' => $overallStatus === 'healthy',
            'message' => $overallStatus === 'healthy' ? 'System is healthy' : 'System has issues',
            'data' => [
                'overall_status' => $overallStatus,
                'timestamp' => now()->toISOString(),
                'checks' => $checks,
                'system_info' => [
                    'php_version' => PHP_VERSION,
                    'laravel_version' => app()->version(),
                    'environment' => app()->environment(),
                    'timezone' => config('app.timezone'),
                ]
            ]
        ], $statusCode);
    }

    /**
     * Format bytes to human readable format
     *
     * @param int $bytes
     * @return string
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
