<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class UserDetail extends Component
{
    public User $user;

    public function mount(User $user)
    {
        // Pastikan hanya admin yang bisa mengakses halaman ini
        if (Gate::denies('admin')) {
            abort(403);
        }
        $this->user = $user;
    }

    public function render()
    {
        return view('livewire.users.user-detail')->layout('layouts.main');
    }
}
