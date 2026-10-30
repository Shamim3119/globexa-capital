<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Investment;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use App\Models\GlobalSettings;
use App\Models\IncomeReference;
use App\Models\IncomeDaily;
use App\Models\Refund;

class InvestmentController extends Controller
{
    /**
     * GET
     * List all accounts or single account
     */
    public function index(Request $request)
    {
        // Only authenticated client's investments
        $query = Investment::query()
            ->where('client_id', $request->user()->id);

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        $accounts = $query
            ->with([
                'commission_info:id,level,day,deposite_commission'
            ])
            ->addSelect([
                'total_income' => IncomeDaily::selectRaw('COALESCE(SUM(amount),0)')
                    ->whereColumn('income_dailies.client_id', 'investments.client_id')
                    ->whereColumn('income_dailies.invest_id', 'investments.id'),

                'refund_status' => Refund::select('status_id')
                    ->whereColumn('refunds.investment_id', 'investments.id')
                    ->limit(1),
            ])
            ->orderByDesc('id')
            ->get()
            ->map(function ($investment) {

                $investment->start_date =
                    $investment->package_started_at ?? $investment->created_at;

                return $investment;
            });

        return response()->json([
            'status' => true,
            'data' => $accounts
        ]);
    }

    /**
     * POST
     * Upgrade Investment Package
     */
    public function upgrade(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:investments,id',
            'investment_id' => 'required|exists:deposite_commissions,id',
        ]);

        DB::beginTransaction();

        try {

            $investment = Investment::where('id', $request->id)
                ->lockForUpdate()
                ->first();

            if (!$investment) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Investment not found.'
                ], 404);
            }

            // Verify investment ownership
            if ((int) $investment->client_id !== (int) $request->user()->id) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized investment access.'
                ], 403);
            }

            // Only upgrade allowed
            if ((int) $request->investment_id <= (int) $investment->investment_id) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Only upgrade allowed.'
                ], 422);
            }

            $investment->investment_id = (int) $request->investment_id;
            $investment->package_started_at = now();

            $investment->save();
            $investment->refresh();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Investment upgraded successfully.',
                'data' => $investment
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Investment upgrade failed.'
            ], 500);
        }
    }

    /**
     * POST
     * Insert or Update
     */
    public function save(Request $request)
    {
        $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'investment_id' => 'required|integer|exists:deposite_commissions,id',
            'amount'        => 'required|numeric|min:0.01',
        ]);

        // Security: Verify authenticated client
        if ((int) $request->client_id !== (int) $request->user()->id) {

            return response()->json([
                'status' => false,
                'message' => 'Unauthorized client access.'
            ], 403);
        }

        DB::beginTransaction();

        try {

            // Lock client balance to prevent simultaneous deductions
            $client = Client::where('id', $request->client_id)
                ->lockForUpdate()
                ->first();

            if (!$client) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Client not found.'
                ], 404);
            }

            // =====================================================
            // Global Settings
            // =====================================================

            $setting = GlobalSettings::first();

            if (!$setting) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Global settings not found.'
                ], 500);
            }

            // =====================================================
            // Minimum Activation Restriction
            // =====================================================

            if ($request->amount < $setting->min_activation) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Minimum activation amount is ' . $setting->min_activation . '.'
                ], 422);
            }

            // =====================================================
            // Update Investment
            // =====================================================

            if ($request->filled('id')) {

                $investment = Investment::find($request->id);

                if (!$investment) {

                    DB::rollBack();

                    return response()->json([
                        'status' => false,
                        'message' => 'Investment not found.'
                    ], 404);
                }

                // Verify investment belongs to authenticated client
                if ((int) $investment->client_id !== (int) $client->id) {

                    DB::rollBack();

                    return response()->json([
                        'status' => false,
                        'message' => 'Unauthorized investment access.'
                    ], 403);
                }

                // Package changes must use upgrade method
                if ((int) $investment->investment_id !== (int) $request->investment_id) {

                    DB::rollBack();

                    return response()->json([
                        'status' => false,
                        'message' => 'Please use the investment upgrade option to change packages.'
                    ], 422);
                }

                // Prevent changing investment amount without balance adjustment
                if (round((float) $investment->amount, 2) !== round((float) $request->amount, 2)) {

                    DB::rollBack();

                    return response()->json([
                        'status' => false,
                        'message' => 'Investment amount cannot be changed directly.'
                    ], 422);
                }

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Investment information is already up to date.',
                    'data' => $investment
                ]);
            }

            // =====================================================
            // Create Investment
            // =====================================================

            $beforeInvest = $client->deposit_balance;

            if ($beforeInvest < $request->amount) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Insufficient deposit balance.'
                ], 422);
            }

            $afterInvest = $beforeInvest - $request->amount;

            $investment = Investment::create([
                'client_id'          => $request->client_id,
                'investment_id'      => $request->investment_id,
                'amount'             => $request->amount,
                'before_invest'      => $beforeInvest,
                'after_invest'       => $afterInvest,
                'package_started_at' => now(),
            ]);

            $client->deposit_balance = $afterInvest;
            $client->investment_balance += $request->amount;
            $client->inactive = 0;
            $client->save();

            // =====================================================
            // Referral Commission
            // =====================================================

            if ($setting->ref_comm > 0 && $client->ref_id) {

                $refCommission = ($request->amount * $setting->ref_comm) / 100;

                $refClient = Client::where('id', $client->ref_id)
                    ->where('inactive', 0)
                    ->first();

                if ($refClient) {

                    // Update referral client balance
                    $refClient->income_balance += $refCommission;
                    $refClient->save();

                    // Insert income reference record
                    IncomeReference::create([
                        'client_id' => $client->ref_id,
                        'amount'    => $refCommission,
                        'invest_id' => $investment->id,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Investment created successfully.',
                'data' => $investment
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            report($e);

            return response()->json([
                'status' => false,
                'message' => 'Investment processing failed.'
            ], 500);
        }
    }
}