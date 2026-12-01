<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Client;
use App\Models\DepositeCommission;
use App\Models\SalarySlot;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class ClientsCrud extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $updateMode = false;
    public $activeTab = 'clients';

    public $client_id;
    public $name;
    public $email;
    public $phone;
    public $address;
    public $inactive;
    public $photo;

    public $selectedClient = null;
    public $selectedSalarySlot = null;
    public $leftCount = 0;
    public $rightCount = 0;

    public $verification_status;
    public $verification_description = '';
    /*
    |--------------------------------------------------------------------------
    | Search / Filter
    |--------------------------------------------------------------------------
    */

    public $search = '';
    public $searchId = '';
    public $parentId = '';
    public $investmentCommission = ''; // '' = ALL

    public $createdFrom = '';
    public $createdTo = '';

    /*
    |--------------------------------------------------------------------------
    | Reset pagination when search/filter changes
    |--------------------------------------------------------------------------
    */



    /*
    |--------------------------------------------------------------------------
    | Verification
    |--------------------------------------------------------------------------
    */

    public $verificationClient = null;

    public $verificationFirstName = '';
    public $verificationLastName = '';
    public $verificationDob = '';
    public $verificationAddress = '';
    public $verificationPostCode = '';
    public $verificationCity = '';
    public $verificationDocType = '';
    public $verificationDocImg = [];
    public $verificationStatus = 0;

    /*
    |--------------------------------------------------------------------------
    | Client Access Control
    |--------------------------------------------------------------------------
    */

    public $accessClientId = null;
    public $accessClientName = '';

    public $can_deposit = true;
    public $can_withdraw = true;
    public $can_investment = true;
    public $can_p2p = true;
    public $can_transfer = true;
    public $can_account = true;


    /*
    |--------------------------------------------------------------------------
    | Client Income Control (per client, five independent categories)
    |--------------------------------------------------------------------------
    */
    public $incomeClientId = null;
    public $incomeClientName = '';

    public $can_reference_income = true;
    public $can_daily_income = true;
    public $can_generation_income = true;
    public $can_monthly_salary = true;
    public $can_ib_commission = true;


    /*
    |--------------------------------------------------------------------------
    | Client Password Management
    |--------------------------------------------------------------------------
    */

    public $passwordClientId = null;
    public $passwordClientName = '';

    public $newPassword = '';
    public $newPasswordConfirmation = '';
    /*
    |--------------------------------------------------------------------------
    | Open Client Access Control
    |--------------------------------------------------------------------------
    */

    public function showAccessControl($clientId)
    {
        $client = Client::findOrFail($clientId);

        $this->accessClientId = $client->id;
        $this->accessClientName = $client->name;

        $this->can_deposit = (bool) $client->can_deposit;
        $this->can_withdraw = (bool) $client->can_withdraw;
        $this->can_investment = (bool) $client->can_investment;
        $this->can_p2p = (bool) $client->can_p2p;
        $this->can_transfer = (bool) $client->can_transfer;
        $this->can_account = (bool) $client->can_account;

        $this->dispatch('open-client-access-modal');
    }


    /*
    |--------------------------------------------------------------------------
    | Update Client Access Control
    |--------------------------------------------------------------------------
    */

    public function updateAccessControl()
    {
        $this->validate([
            'accessClientId' => 'required|integer|exists:clients,id',

            'can_deposit' => 'required|boolean',
            'can_withdraw' => 'required|boolean',
            'can_investment' => 'required|boolean',
            'can_p2p' => 'required|boolean',
            'can_transfer' => 'required|boolean',
            'can_account' => 'required|boolean',
        ]);

        $client = Client::findOrFail($this->accessClientId);

        $client->forceFill([
            'can_deposit' => (bool) $this->can_deposit,
            'can_withdraw' => (bool) $this->can_withdraw,
            'can_investment' => (bool) $this->can_investment,
            'can_p2p' => (bool) $this->can_p2p,
            'can_transfer' => (bool) $this->can_transfer,
            'can_account' => (bool) $this->can_account,
        ])->save();

        $this->dispatch(
            'show-toast',
            message: 'Client Access Control Updated Successfully'
        );

        $this->dispatch('close-client-access-modal');
    }


    /*
    |--------------------------------------------------------------------------
    | Open Client Income Control Modal
    |--------------------------------------------------------------------------
    */
    public function showIncomeControl($clientId)
    {
        $client = Client::findOrFail($clientId);

        $this->incomeClientId = $client->id;
        $this->incomeClientName = $client->name;

        $this->can_reference_income = (bool) $client->can_reference_income;
        $this->can_daily_income = (bool) $client->can_daily_income;
        $this->can_generation_income = (bool) $client->can_generation_income;
        $this->can_monthly_salary = (bool) $client->can_monthly_salary;
        $this->can_ib_commission = (bool) $client->can_ib_commission;

        $this->resetValidation();
        $this->dispatch('open-client-income-modal');
    }

    /*
    |--------------------------------------------------------------------------
    | Save Client Income Control
    |--------------------------------------------------------------------------
    | These flags must also be checked by the income-crediting SQL/PHP code.
    |--------------------------------------------------------------------------
    */
    public function updateIncomeControl()
    {
        $this->validate([
            'incomeClientId' => 'required|integer|exists:clients,id',
            'can_reference_income' => 'required|boolean',
            'can_daily_income' => 'required|boolean',
            'can_generation_income' => 'required|boolean',
            'can_monthly_salary' => 'required|boolean',
            'can_ib_commission' => 'required|boolean',
        ]);

        $client = Client::findOrFail($this->incomeClientId);

        $client->forceFill([
            'can_reference_income' => (bool) $this->can_reference_income,
            'can_daily_income' => (bool) $this->can_daily_income,
            'can_generation_income' => (bool) $this->can_generation_income,
            'can_monthly_salary' => (bool) $this->can_monthly_salary,
            'can_ib_commission' => (bool) $this->can_ib_commission,
        ])->save();

        $this->dispatch(
            'show-toast',
            message: 'Client Income Control Updated Successfully'
        );

        $this->dispatch('close-client-income-modal');
    }

    public function showVerification($id)
    {
        $this->verificationClient = Client::findOrFail($id);

        $this->verificationFirstName =
            $this->verificationClient->first_name;

        $this->verificationLastName =
            $this->verificationClient->last_nanme;

        $this->verificationDob =
            $this->verificationClient->date_of_birth;

        $this->verificationAddress =
            $this->verificationClient->verification_address;

        $this->verificationPostCode =
            $this->verificationClient->post_code;

        $this->verificationCity =
            $this->verificationClient->city;

        $this->verificationDocType =
            $this->verificationClient->doc_type;

        $this->verificationDocImg = $this->decodeDocImages(
            $this->verificationClient->doc_img
        );

        $this->verificationStatus =
            in_array($this->verificationClient->verification_status, [0, 1])
                ? $this->verificationClient->verification_status
                : 0;

        $this->verification_description =
            $this->verificationClient->verification_description;
    }

    /*
    |--------------------------------------------------------------------------
    | Decode doc_img (JSON array or legacy single path) into a clean array
    |--------------------------------------------------------------------------
    */

    private function decodeDocImages($raw)
    {
        if (empty($raw)) {
            return [];
        }

        $decoded = json_decode($raw, true);

        // Already a valid JSON array of paths
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // Fallback: legacy data was a single plain path string
        return [$raw];
    }

    public function updateVerificationStatus()
    {
        if (!$this->verificationClient) {
            return;
        }

        // Already verified - cannot change again
        if ($this->verificationClient->verification_status == 1) {

            $this->dispatch(
                'show-toast',
                message: 'This client is already verified.'
            );

            return;
        }

        $this->validate([
            'verificationStatus' => 'required|in:0,1',
        ]);

        $this->verificationClient->update([
            'verification_status' => $this->verificationStatus,
            'verification_description' => $this->verification_description,
        ]);

        $this->verificationClient->refresh();

        $message = $this->verificationStatus == 1
            ? 'Client Verification Successful'
            : 'Client Verification Cancelled';

        $this->dispatch(
            'show-toast',
            message: $message
        );

        $this->dispatch('close-verification-modal');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSearchId()
    {
        $this->resetPage();
    }

    public function updatedParentId()
    {
        $this->resetPage();
    }

    public function updatedInvestmentCommission()
    {
        $this->resetPage();
    }

    public function updatedCreatedFrom()
    {
        $this->resetPage();
    }

    public function updatedCreatedTo()
    {
        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Clear Filters
    |--------------------------------------------------------------------------
    */

    public function clearFilters()
    {
        $this->reset([
            'search',
            'searchId',
            'parentId',
            'investmentCommission',
            'createdFrom',
            'createdTo',
        ]);

        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Leg Count
    |--------------------------------------------------------------------------
    */

    private function getLegCount($parentId, $site)
    {
        $result = DB::select("
            WITH RECURSIVE tree AS (
                SELECT id
                FROM clients
                WHERE ref_id = ? AND site = ?

                UNION ALL

                SELECT c.id
                FROM clients c
                INNER JOIN tree t ON c.ref_id = t.id
            )
            SELECT COUNT(*) AS total
            FROM tree
        ", [$parentId, $site]);

        return $result[0]->total ?? 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Client Details
    |--------------------------------------------------------------------------
    */

    public function showDetails($id)
    {
        $this->selectedClient = Client::with('parent')->findOrFail($id);

        $this->selectedSalarySlot = $this->selectedClient->rank_id
            ? SalarySlot::find($this->selectedClient->rank_id)
            : null;

        $this->leftCount = $this->getLegCount($id, 0);
        $this->rightCount = $this->getLegCount($id, 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        $query = Client::query()
            ->with('parent');

        /*
        |--------------------------------------------------------------------------
        | General Search
        |--------------------------------------------------------------------------
        */

        if ($this->search) {
            $search = trim($this->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Client ID
        |--------------------------------------------------------------------------
        */

        if ($this->searchId !== '') {
            $query->where('id', $this->searchId);
        }

        /*
        |--------------------------------------------------------------------------
        | Parent ID
        |--------------------------------------------------------------------------
        */

        if ($this->parentId !== '') {
            $query->where('ref_id', $this->parentId);
        }

        /*
        |--------------------------------------------------------------------------
        | Created From
        |--------------------------------------------------------------------------
        */

        if ($this->createdFrom) {
            $query->whereDate('created_at', '>=', $this->createdFrom);
        }

        /*
        |--------------------------------------------------------------------------
        | Created To
        |--------------------------------------------------------------------------
        */

        if ($this->createdTo) {
            $query->whereDate('created_at', '<=', $this->createdTo);
        }

        /*
        |--------------------------------------------------------------------------
        | Investment Commission Package (active investments only)
        |--------------------------------------------------------------------------
        */

        if ($this->investmentCommission !== '') {
            $selectedCommissionId = (int) $this->investmentCommission;

            $query->whereHas('investments', function ($investmentQuery) use ($selectedCommissionId) {
                $investmentQuery->where('investment_id', $selectedCommissionId)
                    ->where('inactive', 0);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Totals
        |--------------------------------------------------------------------------
        |
        | Calculate totals BEFORE pagination so totals represent
        | all records matching the current filters.
        |
        */

        $totalDeposit = (clone $query)->sum('deposit_balance');

        $totalInvestment = (clone $query)->sum('investment_balance');

        $totalIncome = (clone $query)->sum('income_balance');

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $clients = $query
            ->orderByDesc('verification_status')
            ->orderBy('id', 'asc')
            ->paginate(25);

        $investmentCommissions = DepositeCommission::query()
            ->orderBy('day')
            ->orderBy('deposite_commission')
            ->get(['id', 'day', 'deposite_commission']);

        return view('livewire.clients.clients-crud', [
            'clients' => $clients,
            'investmentCommissions' => $investmentCommissions,
            'totalDeposit' => $totalDeposit,
            'totalInvestment' => $totalInvestment,
            'totalIncome' => $totalIncome,
        ])->layout('layouts.app', [
            'title' => 'Clients',
            'sub_title' => 'Clients List'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store / Update
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email',
            'inactive' => 'required|boolean',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = null;

        if ($this->photo && is_object($this->photo)) {
            $photoPath = $this->photo->store('clients', 'public');
        }

        if ($this->client_id) {

            $client = Client::findOrFail($this->client_id);

            $data = [
                'name' => $this->name,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'inactive' => $this->inactive,
            ];

            if ($photoPath) {
                $data['photo'] = $photoPath;
            }

            $client->update($data);

            $message = 'Client Updated Successfully';

        } else {

            Client::create([
                'name' => $this->name,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'inactive' => $this->inactive,
                'photo' => $photoPath,
            ]);

            $message = 'Client Created Successfully';
        }

        $this->dispatch(
            'show-toast',
            message: $message
        );

        $this->resetInputFields();

        $this->updateMode = false;
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Form
    |--------------------------------------------------------------------------
    */

    private function resetInputFields()
    {
        $this->client_id = null;
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->address = '';
        $this->inactive = false;
        $this->photo = null;
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel
    |--------------------------------------------------------------------------
    */

    public function cancel()
    {
        $this->updateMode = false;

        $this->resetInputFields();
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $client = Client::findOrFail($id);

        $this->inactive = $client->inactive;
        $this->client_id = $client->id;
        $this->name = $client->name;
        $this->email = $client->email;
        $this->phone = $client->phone;
        $this->address = $client->address;

        /*
         * Don't assign old photo path to WithFileUploads.
         */
        $this->photo = null;

        $this->updateMode = true;
    }


    /*
    |--------------------------------------------------------------------------
    | Open Client Change Password Modal
    |--------------------------------------------------------------------------
    */

    public function showChangePassword($clientId)
    {
        Gate::authorize('manage-client-passwords');

        $client = Client::findOrFail($clientId);

        $this->passwordClientId = $client->id;
        $this->passwordClientName = $client->name;

        $this->newPassword = '';
        $this->newPasswordConfirmation = '';

        $this->resetValidation();

        $this->dispatch('open-client-password-modal');
    }


    /*
    |--------------------------------------------------------------------------
    | Update Client Password
    |--------------------------------------------------------------------------
    */

    public function updateClientPassword()
    {
        Gate::authorize('manage-client-passwords');

        $this->validate([
            'passwordClientId' => [
                'required',
                'integer',
                'exists:clients,id',
            ],

            'newPassword' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'same:newPasswordConfirmation',
            ],

            'newPasswordConfirmation' => [
                'required',
                'string',
            ],
        ], [
            'newPassword.required' =>
                'Please enter a new password.',

            'newPassword.min' =>
                'Password must contain at least 8 characters.',

            'newPassword.same' =>
                'Password confirmation does not match.',

            'newPasswordConfirmation.required' =>
                'Please confirm the new password.',
        ]);

        $client = Client::findOrFail($this->passwordClientId);

        DB::transaction(function () use ($client) {

            /*
            |--------------------------------------------------------------------------
            | Update Password - Same Algorithm as ResetPasswordController
            |--------------------------------------------------------------------------
            */

            $client->update([
                'password' => Hash::make($this->newPassword),
                'otp' => null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Revoke Existing Login Tokens
            |--------------------------------------------------------------------------
            */

            $client->tokens()->delete();
        });

        /*
        |--------------------------------------------------------------------------
        | Clear Form
        |--------------------------------------------------------------------------
        */

        $this->reset([
            'passwordClientId',
            'passwordClientName',
            'newPassword',
            'newPasswordConfirmation',
        ]);

        $this->resetValidation();

        /*
        |--------------------------------------------------------------------------
        | Close Modal
        |--------------------------------------------------------------------------
        */

        $this->dispatch('close-client-password-modal');

        /*
        |--------------------------------------------------------------------------
        | Success Message
        |--------------------------------------------------------------------------
        */

        $this->dispatch(
            'show-toast',
            message: 'Client Password Changed Successfully'
        );
    }
}