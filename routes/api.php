<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\AlchemyWebhookController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

 // Alchemy Webhook Route
// Alchemy webhook (exposed at https://razcryptogateway.com/api/v2/webhooks/alchemy)
Route::post('v2/webhooks/alchemy', [AlchemyWebhookController::class, 'receive'])
    ->name('api.v2.webhooks.alchemy');
    //closed
