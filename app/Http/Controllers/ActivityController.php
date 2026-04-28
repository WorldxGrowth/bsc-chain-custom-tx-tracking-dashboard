<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityController extends Controller
{
    private array $wallets = [
        '0xa409c3bd9c1e422f163e0a941e50c74e8f81aec3',
        '0x38557a3118f75148e7b082e3fd6623e946199f65',
        '0xcf59b13b9ee670d50a4446ddf4dd96b3d24390bf',
        '0x9e041e9c69a531bca187f4c836d5e6ca67d1ce69',
        '0x9809035a25dd5379d83cab05a11fcd806608b6c5',
        '0xa9a589ac14c4cbc253b720a5ac18dd703bbb1e71',
    ];

    public function index(Request $request)
    {
        $query = DB::table('address_transactions');

        // Wallet filter
        if ($request->wallet) {
            $query->where(function ($q) use ($request) {
                $q->where('from_address', $request->wallet)
                  ->orWhere('to_address', $request->wallet);
            });
        }

        // Direction
        if ($request->direction) {
            $query->where('direction', $request->direction);
        }

        // Token
        if ($request->token) {
            $query->where('token', $request->token);
        }

        // Date range
        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Amount range
        if ($request->min_amount !== null) {
            $query->where('amount', '>=', $request->min_amount);
        }
        if ($request->max_amount !== null) {
            $query->where('amount', '<=', $request->max_amount);
        }

        // Global search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('tx_hash', 'like', "%{$request->search}%")
                  ->orWhere('from_address', 'like', "%{$request->search}%")
                  ->orWhere('to_address', 'like', "%{$request->search}%");
            });
        }

        $transactions = $query
            ->orderBy('id', 'DESC')
            ->paginate(20)
            ->withQueryString();

        return view('activity.index', [
            'transactions' => $transactions,
            'wallets' => $this->wallets
        ]);
    }

    public function export(Request $request)
    {
        $rows = DB::table('address_transactions')
            ->orderBy('id', 'DESC')
            ->get();

        return new StreamedResponse(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Chain','Type','Token','From','To','Amount','Tx Hash','Date']);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->chain,
                    $r->direction,
                    $r->token,
                    $r->from_address,
                    $r->to_address,
                    $r->amount,
                    $r->tx_hash,
                    $r->created_at
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=transactions.csv',
        ]);
    }
}
