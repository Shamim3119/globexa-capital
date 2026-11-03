<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ClientAnnouncementsCrud extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $announcementId = null;
    public $message = '';
    public $is_active = false;

    public $updateMode = false;

    public $activeMessage = null;

    public function mount()
    {
        Gate::authorize('manage-client-passwords');

        $this->loadActiveMessage();
    }

    public function loadActiveMessage()
    {
        $this->activeMessage = DB::table('client_announcements')
            ->where('is_active', 1)
            ->orderByDesc('id')
            ->first();
    }

    public function resetInputFields()
    {
        $this->announcementId = null;
        $this->message = '';
        $this->is_active = false;
        $this->updateMode = false;

        $this->resetValidation();
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function edit($id)
    {
        Gate::authorize('manage-client-passwords');

        $announcement = DB::table('client_announcements')
            ->where('id', $id)
            ->first();

        if (!$announcement) {
            abort(404);
        }

        $this->announcementId = $announcement->id;
        $this->message = $announcement->message;
        $this->is_active = (bool) $announcement->is_active;
        $this->updateMode = true;

        $this->resetValidation();
    }

    public function store()
    {
        Gate::authorize('manage-client-passwords');

        $this->validate([
            'message' => 'required|string|min:3|max:5000',
            'is_active' => 'required|boolean',
        ]);

        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Serialize writes using a common lock row
            |--------------------------------------------------------------------------
            |
            | This prevents two administrators from activating
            | different announcements simultaneously.
            |
            */

            DB::table('users')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            /*
            |--------------------------------------------------------------------------
            | If activating, deactivate previous active announcement
            |--------------------------------------------------------------------------
            */

            if ($this->is_active) {
                DB::table('client_announcements')
                    ->where('is_active', 1)
                    ->update([
                        'is_active' => 0,
                        'updated_at' => now(),
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Update
            |--------------------------------------------------------------------------
            */

            if ($this->announcementId) {

                $exists = DB::table('client_announcements')
                    ->where('id', $this->announcementId)
                    ->exists();

                if (!$exists) {
                    throw ValidationException::withMessages([
                        'message' => 'Announcement not found.',
                    ]);
                }

                DB::table('client_announcements')
                    ->where('id', $this->announcementId)
                    ->update([
                        'message' => trim($this->message),
                        'is_active' => $this->is_active ? 1 : 0,
                        'updated_at' => now(),
                    ]);

            } else {

                /*
                |--------------------------------------------------------------------------
                | Insert
                |--------------------------------------------------------------------------
                */

                DB::table('client_announcements')
                    ->insert([
                        'message' => trim($this->message),
                        'is_active' => $this->is_active ? 1 : 0,
                        'created_by' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        });

        $this->resetInputFields();

        $this->loadActiveMessage();

        $this->resetPage();

        session()->flash(
            'success',
            'Announcement saved successfully.'
        );
    }

    public function activate($id)
    {
        Gate::authorize('manage-client-passwords');

        DB::transaction(function () use ($id) {

            DB::table('users')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            $exists = DB::table('client_announcements')
                ->where('id', $id)
                ->exists();

            if (!$exists) {
                abort(404);
            }

            /*
            |--------------------------------------------------------------------------
            | Deactivate all
            |--------------------------------------------------------------------------
            */

            DB::table('client_announcements')
                ->where('is_active', 1)
                ->update([
                    'is_active' => 0,
                    'updated_at' => now(),
                ]);

            /*
            |--------------------------------------------------------------------------
            | Activate selected
            |--------------------------------------------------------------------------
            */

            DB::table('client_announcements')
                ->where('id', $id)
                ->update([
                    'is_active' => 1,
                    'updated_at' => now(),
                ]);
        });

        $this->loadActiveMessage();

        session()->flash(
            'success',
            'Announcement activated successfully.'
        );
    }

    public function deactivate($id)
    {
        Gate::authorize('manage-client-passwords');

        DB::table('client_announcements')
            ->where('id', $id)
            ->update([
                'is_active' => 0,
                'updated_at' => now(),
            ]);

        $this->loadActiveMessage();

        session()->flash(
            'success',
            'Announcement deactivated successfully.'
        );
    }

    public function delete($id)
    {
        Gate::authorize('manage-client-passwords');

        DB::table('client_announcements')
            ->where('id', $id)
            ->delete();

        if ($this->announcementId == $id) {
            $this->resetInputFields();
        }

        $this->loadActiveMessage();

        session()->flash(
            'success',
            'Announcement deleted successfully.'
        );
    }

    public function render()
    {
        Gate::authorize('manage-client-passwords');

        $announcements = DB::table('client_announcements')
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'livewire.settings.client-announcements-crud',
            [
                'announcements' => $announcements,
            ]
        )->layout('layouts.app', [
            'title' => 'Client Announcements',
            'sub_title' => 'Manage Client Announcements',
        ]);
    }
}