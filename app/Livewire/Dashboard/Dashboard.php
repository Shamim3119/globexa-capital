<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;

use App\Models\Client;
use App\Models\Investment;
use App\Models\Deposit;
use App\Models\Withdraw;
use App\Models\Refund;
use App\Models\Transfer;
use App\Models\P2P;

use App\Models\IncomeDaily;
use App\Models\IncomeReference;
use App\Models\IncomeGeneration;
use App\Models\IncomeSalary;
use App\Models\IncomeIB;

class Dashboard extends Component
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Filters
    |--------------------------------------------------------------------------
    */

    public $fromDate = '';
    public $toDate = '';

    /*
    |--------------------------------------------------------------------------
    | Get Model Table Name
    |--------------------------------------------------------------------------
    */

    private function tableName(string $modelClass): ?string
    {
        if (!class_exists($modelClass)) {
            return null;
        }

        $model = new $modelClass;

        if (!$model instanceof Model) {
            return null;
        }

        $table = $model->getTable();

        return Schema::hasTable($table) ? $table : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Check Database Column
    |--------------------------------------------------------------------------
    */

    private function hasColumn(string $table, string $column): bool
    {
        return Schema::hasColumn($table, $column);
    }

    /*
    |--------------------------------------------------------------------------
    | Apply Dashboard Date Filters
    |--------------------------------------------------------------------------
    */

    private function applyDates($query, string $table)
    {
        if (!$this->hasColumn($table, 'created_at')) {
            return $query;
        }

        if ($this->fromDate) {
            $query->whereDate(
                'created_at',
                '>=',
                $this->fromDate
            );
        }

        if ($this->toDate) {
            $query->whereDate(
                'created_at',
                '<=',
                $this->toDate
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Financial Summary
    |--------------------------------------------------------------------------
    */

    private function summary(
        string $modelClass,
        string $amountColumn = 'amount'
    ): array {
        $table = $this->tableName($modelClass);

        if (!$table) {
            return [
                'count' => 0,
                'amount' => 0,
            ];
        }

        $query = DB::table($table);

        $this->applyDates($query, $table);

        $count = (clone $query)->count();

        $amount = 0;

        if ($this->hasColumn($table, $amountColumn)) {
            $amount = (clone $query)->sum($amountColumn);
        }

        return [
            'count' => $count,
            'amount' => (float) $amount,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Today's Financial Summary
    |--------------------------------------------------------------------------
    */

    private function todaySummary(
        string $modelClass,
        string $amountColumn = 'amount'
    ): array {
        $table = $this->tableName($modelClass);

        if (
            !$table ||
            !$this->hasColumn($table, 'created_at')
        ) {
            return [
                'count' => 0,
                'amount' => 0,
            ];
        }

        $query = DB::table($table)
            ->whereDate('created_at', today());

        return [
            'count' => (clone $query)->count(),

            'amount' => $this->hasColumn($table, $amountColumn)
                ? (float) (clone $query)->sum($amountColumn)
                : 0,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Clear Dashboard Filters
    |--------------------------------------------------------------------------
    */

    public function clearFilters()
    {
        $this->reset([
            'fromDate',
            'toDate',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Resolve Client ID Column
    |--------------------------------------------------------------------------
    |
    | deposits.deposit_by   = Client ID
    | withdraws.withdraw_by = Client ID
    | transfers.client_id   = Client ID
    | p2ps.from_id          = Sender Client ID
    | p2ps.to_id            = Receiver Client ID
    |
    */

    private function clientColumn(string $type): string
    {
        return match ($type) {
            'Deposit'  => 'deposit_by',
            'Withdraw' => 'withdraw_by',
            'P2P'      => 'from_id',
            default    => 'client_id',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Recent Financial Transactions
    |--------------------------------------------------------------------------
    */

    private function recentTransactions()
    {
        $recentTransactions = collect();

        $transactionModels = [
            'Deposit'  => Deposit::class,
            'Withdraw' => Withdraw::class,
            'Refund'   => Refund::class,
            'Transfer' => Transfer::class,
            'P2P'      => P2P::class,
        ];

        foreach ($transactionModels as $type => $modelClass) {

            $table = $this->tableName($modelClass);

            if (
                !$table ||
                !$this->hasColumn($table, 'created_at')
            ) {
                continue;
            }

            /*
            | Apply date filters
            */

            $query = DB::table($table);

            $this->applyDates($query, $table);

            /*
            | Required columns
            */

            $columns = ['created_at'];

            if ($this->hasColumn($table, 'id')) {
                $columns[] = 'id';
            }

            /*
            | Resolve correct client column
            */

            $clientColumn = $this->clientColumn($type);

            if ($this->hasColumn($table, $clientColumn)) {
                $columns[] = $clientColumn;
            }

            /*
            | P2P Receiver ID
            */

            if (
                $type === 'P2P' &&
                $this->hasColumn($table, 'to_id')
            ) {
                $columns[] = 'to_id';
            }

            /*
            | Transaction amount
            */

            if ($this->hasColumn($table, 'amount')) {
                $columns[] = 'amount';
            }

            /*
            | Get recent records
            */

            $records = $query
                ->orderByDesc('created_at')
                ->limit(10)
                ->get($columns);

            /*
            | Prepare transaction data
            */

            foreach ($records as $record) {

                $recentTransactions->push([
                    'type' => $type,

                    'id' => $record->id ?? null,

                    'client_id' => $record->{$clientColumn} ?? null,

                    'receiver_id' => $type === 'P2P'
                        ? ($record->to_id ?? null)
                        : null,

                    'amount' => (float) ($record->amount ?? 0),

                    'created_at' => $record->created_at,
                ]);
            }
        }

        return $recentTransactions
            ->sortByDesc('created_at')
            ->take(10)
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Render Dashboard
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        /*
        |--------------------------------------------------------------------------
        | Main Financial Summaries
        |--------------------------------------------------------------------------
        */

        $clients = $this->summary(Client::class);

        $investments = $this->summary(Investment::class);

        $deposits = $this->summary(Deposit::class);

        $withdrawals = $this->summary(Withdraw::class);

        $refunds = $this->summary(Refund::class);

        $transfers = $this->summary(Transfer::class);

        $p2ps = $this->summary(P2P::class);

        /*
        |--------------------------------------------------------------------------
        | Income Summaries
        |--------------------------------------------------------------------------
        */

        $dailyIncome = $this->summary(IncomeDaily::class);

        $referenceIncome = $this->summary(IncomeReference::class);

        $generationIncome = $this->summary(IncomeGeneration::class);

        $salaryIncome = $this->summary(IncomeSalary::class);

        $ibIncome = $this->summary(IncomeIB::class);

        /*
        |--------------------------------------------------------------------------
        | Total Generated Income
        |--------------------------------------------------------------------------
        */

        $totalGeneratedIncome =
            $dailyIncome['amount']
            + $referenceIncome['amount']
            + $generationIncome['amount']
            + $salaryIncome['amount']
            + $ibIncome['amount'];

        /*
        |--------------------------------------------------------------------------
        | Today's Activity
        |--------------------------------------------------------------------------
        */

        $todayClients = $this->todaySummary(Client::class);

        $todayDeposits = $this->todaySummary(Deposit::class);

        $todayWithdrawals = $this->todaySummary(Withdraw::class);

        $todayInvestments = $this->todaySummary(Investment::class);

        /*
        |--------------------------------------------------------------------------
        | Recent Financial Activity
        |--------------------------------------------------------------------------
        */

        $recentTransactions = $this->recentTransactions();

        /*
        |--------------------------------------------------------------------------
        | Return Dashboard View
        |--------------------------------------------------------------------------
        */

        return view(
            'livewire.dashboard.dashboard',
            compact(
                'clients',
                'investments',
                'deposits',
                'withdrawals',
                'refunds',
                'transfers',
                'p2ps',
                'dailyIncome',
                'referenceIncome',
                'generationIncome',
                'salaryIncome',
                'ibIncome',
                'totalGeneratedIncome',
                'todayClients',
                'todayDeposits',
                'todayWithdrawals',
                'todayInvestments',
                'recentTransactions'
            )
        )->layout('layouts.app', [
            'title' => 'Dashboard',
            'sub_title' => 'Financial Overview',
        ]);
    }
}