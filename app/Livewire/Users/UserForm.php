<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserForm extends Component
{
    public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public string $role = 'staf';

    public string $password = '';
    public string $password_confirmation = '';

    public function mount(User $user)
    {
        if (Gate::denies('admin')) {
            abort(403);
        }

        if ($user->exists) {
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role;
        }
    }

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'role' => 'required|in:admin,staf',
        ];

        // Password hanya wajib diisi saat membuat user baru
        if (!$this->userId) {
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        } else {
            $rules['password'] = ['nullable', 'confirmed', Password::defaults()];
        }

        return $rules;
    }

    public function save()
    {
        $validatedData = $this->validate();

        $user = $this->userId ? User::findOrFail($this->userId) : new User();

        $user->name = $this->name;
        $user->email = $this->email;
        $user->role = $this->role;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        session()->flash('message', 'Data pengguna berhasil disimpan.');
        return redirect()->route('users.list');
    }

    public function render()
    {
        return view('livewire.users.user-form')->layout('layouts.main');
    }
}