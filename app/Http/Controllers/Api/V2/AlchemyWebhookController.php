<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\AddressTransactionAlertMail;
use Exception;

class AlchemyWebhookController extends Controller
{
    /**
     * Get active alert emails from DB
     */
    private function getAlertEmails(): array
    {
        return DB::table('alert_emails')
            ->where('is_active', 1)
            ->pluck('email')
            ->toArray();
    }

    // 🎯 MONITORED ADDRESSES (LOWERCASE)
    private array $trackedAddresses = [
        '0x38557a3118f75148e7b082e3fd6623e946199f65',
        '0xcf59b13b9ee670d50a4446ddf4dd96b3d24390bf',
        '0x9e041e9c69a531bca187f4c836d5e6ca67d1ce69',
        '0xa409c3bd9c1e422f163e0a941e50c74e8f81aec3',
        '0x9809035a25dd5379d83cab05a11fcd806608b6c5',
        '0xa9a589ac14c4cbc253b720a5ac18dd703bbb1e71',
    ];

    public function receive(Request $request)
    {
        //Log::info('ALCHEMY WEBHOOK HIT', [
          //  'ip' => $request->ip(),
          //  'time' => now()->toDateTimeString(),
          //  'content_length' => $request->header('Content-Length'),
      //  ]);

        try {
            $rawBody = $request->getContent();
            
            Log::info('ALCHEMY PAYLOAD RECEIVED DONE');


           // Log::info('ALCHEMY RAW PAYLOAD RECEIVED', [
              //  'payload_preview' => substr($rawBody, 0, 500),
          //  ]);

            $payload = json_decode($rawBody, true);

            if (!$payload || empty($payload['event']['activity'])) {
                return response()->json(['error' => 'Invalid payload'], 400);
            }

            $chain = $this->detectChain($payload);
            $activities = $payload['event']['activity'];

            foreach ($activities as $activity) {

                $from = strtolower($activity['fromAddress'] ?? '');
                $to   = strtolower($activity['toAddress'] ?? '');

                // 🔍 SEND / RECEIVE DETECTION
                $direction = 'UNKNOWN';
                if (in_array($to, $this->trackedAddresses)) {
                    $direction = 'RECEIVED';
                } elseif (in_array($from, $this->trackedAddresses)) {
                    $direction = 'SENT';
                }

                $data = [
                    'direction' => $direction,
                    'chain' => $chain,
                    'token' => $activity['asset'] ?? 'UNKNOWN',
                    'from_address' => $from,
                    'to_address' => $to,
                    'amount' => $activity['value'] ?? 0,
                    'tx_hash' => $activity['hash'] ?? '',
                    'block_number' => hexdec($activity['blockNum'] ?? '0x0'),
                    'contract_address' => $activity['rawContract']['address'] ?? null,
                    'raw_payload' => json_encode($activity),
                    'time' => now()->toDateTimeString(),
                    'tx_url' => $this->txExplorerUrl($chain, $activity['hash'] ?? ''),
                ];

                // 🛑 DUPLICATE CHECK
                $exists = DB::table('address_transactions')
                    ->where('tx_hash', $data['tx_hash'])
                    ->where('token', $data['token'])
                    ->where('to_address', $data['to_address'])
                    ->exists();

                if ($exists) {
                    Log::info('DUPLICATE TRANSACTION SKIPPED', $data);
                    continue;
                }

                // 🟢 INSERT INTO DB
                DB::table('address_transactions')->insert([
                    'direction' => $data['direction'],
                    'chain' => $data['chain'],
                    'token' => $data['token'],
                    'from_address' => $data['from_address'],
                    'to_address' => $data['to_address'],
                    'amount' => $data['amount'],
                    'tx_hash' => $data['tx_hash'],
                    'block_number' => $data['block_number'],
                    'contract_address' => $data['contract_address'],
                    'raw_payload' => $data['raw_payload'],
                    'created_at' => now(),
                ]);

                /**
                 * 📧 EMAIL ALERT
                 * ❌ Skip BNB zero / gas transactions
                 */
                if (!($data['token'] === 'BNB' && (float)$data['amount'] == 0)) {

                    $emails = $this->getAlertEmails();

                    foreach ($emails as $email) {
                        Mail::to($email)->send(new AddressTransactionAlertMail($data));
                    }

                   // Log::info('EMAIL SENT', [
                    //    'tx_hash' => $data['tx_hash'],
                     //   'direction' => $data['direction'],
                   //     'emails' => $emails,
                 //   ]);

                } else {
                    Log::info('BNB GAS TRANSACTION EMAIL SKIPPED', [
                        'tx_hash' => $data['tx_hash'],
                        'amount' => $data['amount'],
                    ]);
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (Exception $e) {
            Log::error('ALCHEMY WEBHOOK ERROR', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json(['error' => 'Server error'], 500);
        }
    }

    private function detectChain(array $payload): string
    {
        return match ($payload['event']['network'] ?? '') {
            'ETH_MAINNET' => 'eth',
            'BSC_MAINNET', 'BNB_MAINNET' => 'bsc',
            'POLYGON_MAINNET', 'MATIC_MAINNET' => 'polygon',
            default => 'unknown',
        };
    }

    private function txExplorerUrl(string $chain, string $hash): string
    {
        return match ($chain) {
            'eth' => "https://etherscan.io/tx/{$hash}",
            'bsc' => "https://bscscan.com/tx/{$hash}",
            'polygon' => "https://polygonscan.com/tx/{$hash}",
            default => '#',
        };
    }
}
