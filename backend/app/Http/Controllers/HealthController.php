<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    public function index()
    {
        $status = [
            'application' => 'ok',
            'database' => 'ok',
            'redis' => 'ok'
        ];
        $code = 200;

        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $status['database'] = 'error';
            $code = 503;
        }

        try {
            Redis::connection()->ping();
        } catch (\Exception $e) {
            $status['redis'] = 'error';
            $code = 503;
        }

        return response()->json([
            'success' => $code === 200,
            'data' => $status
        ], $code);
    }
}
