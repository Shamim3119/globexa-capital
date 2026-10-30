<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;  
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClientNetworkController extends Controller
{

    public function getNetworkInvestmentBalances(Request $request, $id): JsonResponse
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client not found'
            ], 404);
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $inactive = $request->input('inactive', -1);
        $filterClientId = $request->input('client_id');

        // Default calculation root
        $balanceClient = $client;

        if (!empty($filterClientId)) {

            $filterClient = Client::find($filterClientId);

            if (!$filterClient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Filter client not found'
                ], 404);
            }

            /*
            |--------------------------------------------------------------------------
            | Verify filter client belongs to $id's network
            |--------------------------------------------------------------------------
            */

            if (!$client->hasDescendant($filterClientId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected client does not belong to this client network'
                ], 403);
            }

            // Selected child becomes calculation root
            $balanceClient = $filterClient;
        }

        /*
        |--------------------------------------------------------------------------
        | Selected client's complete LEFT network
        |--------------------------------------------------------------------------
        */

        $leftInvestmentBalance = $balanceClient->getLegInvestmentBalance(
            0,
            $startDate,
            $endDate,
            $inactive,
            null
        );

        /*
        |--------------------------------------------------------------------------
        | Selected client's complete RIGHT network
        |--------------------------------------------------------------------------
        */

        $rightInvestmentBalance = $balanceClient->getLegInvestmentBalance(
            1,
            $startDate,
            $endDate,
            $inactive,
            null
        );

        return response()->json([
            'success' => true,

            'client_id' => $balanceClient->id,
            'client_name' => $balanceClient->name,

            'balance_client_id' => $balanceClient->id,
            'balance_client_name' => $balanceClient->name,

            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'inactive' => $inactive,
                'client_id' => $filterClientId,
            ],

            'left_investment_balance' => $leftInvestmentBalance,
            'right_investment_balance' => $rightInvestmentBalance,
        ]);
    }
}