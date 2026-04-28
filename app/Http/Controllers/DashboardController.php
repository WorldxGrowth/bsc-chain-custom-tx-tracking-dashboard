<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $last7 = Carbon::now()->subDays(7);
        $last30 = Carbon::now()->subDays(30);

        /**
         * ======================
         * VD COIN STATS (PRIMARY)
         * ======================
         */
        $vd = [
            'today_sent' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->where('direction', 'SENT')
                ->whereDate('created_at', $today)
                ->sum('amount'),

            'today_received' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->where('direction', 'RECEIVED')
                ->whereDate('created_at', $today)
                ->sum('amount'),

            'week_sent' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->where('direction', 'SENT')
                ->where('created_at', '>=', $last7)
                ->sum('amount'),

            'month_sent' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->where('direction', 'SENT')
                ->where('created_at', '>=', $last30)
                ->sum('amount'),
        ];

        /**
         * ======================
         * USDT STATS (SECONDARY)
         * ======================
         */
        $usdt = [
            'today_sent' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->where('direction', 'SENT')
                ->whereDate('created_at', $today)
                ->sum('amount'),

            'today_received' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->where('direction', 'RECEIVED')
                ->whereDate('created_at', $today)
                ->sum('amount'),
        ];

        /**
         * ======================
         * PIE CHART DATA
         * ======================
         */
        $pie = [
            'vd_sent' => DB::table('address_transactions')->where('token','VD')->where('direction','SENT')->sum('amount'),
            'vd_received' => DB::table('address_transactions')->where('token','VD')->where('direction','RECEIVED')->sum('amount'),

            'usdt_sent' => DB::table('address_transactions')->where('token','USDT')->where('direction','SENT')->sum('amount'),
            'usdt_received' => DB::table('address_transactions')->where('token','USDT')->where('direction','RECEIVED')->sum('amount'),
        ];

        /**
         * ======================
         * LINE CHART (ALL TOKENS)
         * ======================
         */
        $chartData = DB::table('address_transactions')
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->where('created_at', '>=', $last7)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        /**
         * ======================
         * RECENT TRANSACTIONS
         * ======================
         */
        $activities = DB::table('address_transactions')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        return view('dashboard', compact(
            'vd',
            'usdt',
            'pie',
            'chartData',
            'activities'
        ));
    }
}
