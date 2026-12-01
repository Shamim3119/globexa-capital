<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Logout extends Component
{
    public function logout()
    {
        $user = Auth::user();

        // Mark admin offline before logout.
        if ($user && (int) $user->is_admin === 1) {
            $user->forceFill([
                'last_seen_at' => null,
            ])->save();
        }

        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/login');
    }

    public function render()
    {
        return view('livewire.auth.logout');
    }
}