<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WalletController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $last7 = Carbon::now()->subDays(7);
        $last30 = Carbon::now()->subDays(30);

        /**
         * ======================
         * VD COIN STATS
         * ======================
         */
        $vd = [
            'today' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->whereDate('created_at', $today)
                ->sum('amount'),

            'yesterday' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->whereDate('created_at', $yesterday)
                ->sum('amount'),

            'week' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->where('created_at', '>=', $last7)
                ->sum('amount'),

            'month' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->where('created_at', '>=', $last30)
                ->sum('amount'),

            'all' => DB::table('address_transactions')
                ->where('token', 'VD')
                ->sum('amount'),
        ];

        /**
         * ======================
         * USDT STATS
         * ======================
         */
        $usdt = [
            'today' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->whereDate('created_at', $today)
                ->sum('amount'),

            'yesterday' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->whereDate('created_at', $yesterday)
                ->sum('amount'),

            'week' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->where('created_at', '>=', $last7)
                ->sum('amount'),

            'month' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->where('created_at', '>=', $last30)
                ->sum('amount'),

            'all' => DB::table('address_transactions')
                ->where('token', 'USDT')
                ->sum('amount'),
        ];

        /**
         * ======================
         * ALL WALLETS (DISTINCT)
         * ======================
         */
        $wallets = DB::table('address_transactions')
            ->select('from_address')
            ->union(
                DB::table('address_transactions')->select('to_address')
            )
            ->distinct()
            ->limit(50)
            ->get();

        return view('wallet', compact('vd', 'usdt', 'wallets'));
    }
}
