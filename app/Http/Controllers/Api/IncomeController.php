<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\IncomeDaily;
use App\Models\IncomeReference;
use App\Models\IncomeGeneration;
use App\Models\IncomeSalary;
use App\Models\IncomeIB;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'client_id' => 'required|integer',
            'type' => 'required|string',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Income Types
        |--------------------------------------------------------------------------
        | Keep existing values for backward compatibility.
        */

        $incomeTypes = [
            'Daily Income' => IncomeDaily::class,
            'daily' => IncomeDaily::class,

            'References Income' => IncomeReference::class,
            'Reference Income' => IncomeReference::class,
            'reference' => IncomeReference::class,

            'Generation Income' => IncomeGeneration::class,
            'generation' => IncomeGeneration::class,

            'Salaries Income' => IncomeSalary::class,
            'Salary Income' => IncomeSalary::class,
            'salary' => IncomeSalary::class,

            'IB Income' => IncomeIB::class,
            'IBS Income' => IncomeIB::class,
            'ib' => IncomeIB::class,
        ];

        $type = $request->type;

        /*
        |--------------------------------------------------------------------------
        | ALL Income
        |--------------------------------------------------------------------------
        */

        if (in_array($type, ['All', 'ALL', 'all'], true)) {

            $models = [
                'Daily Income' => IncomeDaily::class,
                'References Income' => IncomeReference::class,
                'Generation Income' => IncomeGeneration::class,
                'Salary Income' => IncomeSalary::class,
                'IB Income' => IncomeIB::class,
            ];

            $allRows = collect();

            foreach ($models as $incomeName => $model) {

                $rows = $model::where('client_id', $request->client_id)
                    ->whereDate('created_at', '>=', $request->from_date)
                    ->whereDate('created_at', '<=', $request->to_date)
                    ->get([
                        'amount',
                        'created_at',
                    ]);

                foreach ($rows as $row) {

                    $allRows->push([
                        'type' => $incomeName,
                        'income_type' => $incomeName,
                        'amount' => $row->amount,
                        'created_at' => $row->created_at,
                    ]);

                }
            }

            $allRows = $allRows
                ->sortBy('created_at')
                ->values();

            return response()->json([
                'status' => true,
                'type' => 'All',
                'total' => $allRows->sum('amount'),
                'data' => $allRows,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Individual Income
        |--------------------------------------------------------------------------
        */

        if (!isset($incomeTypes[$type])) {

            return response()->json([
                'status' => false,
                'message' => 'Invalid Income Type',
            ], 400);
        }

        $model = $incomeTypes[$type];

        $rows = $model::where('client_id', $request->client_id)
            ->whereDate('created_at', '>=', $request->from_date)
            ->whereDate('created_at', '<=', $request->to_date)
            ->orderBy('created_at', 'asc')
            ->get([
                'amount',
                'created_at',
            ]);

        return response()->json([
            'status' => true,
            'type' => $type,
            'total' => $rows->sum('amount'),
            'data' => $rows,
        ]);
    }
}
