<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\WithFileUploads;

class UpdateProfile extends Component
{
    use WithFileUploads;

    // Properti untuk data profil
    public string $name = '';
    public ?string $npp = '';
    public ?string $kantor = '';
    public string $email = '';
    public ?string $phone_number = '';
    public ?string $birth_place = '';
    public ?string $birth_date = '';
    public ?string $gender = '';
    public ?string $address = '';
    
    // Properti untuk foto profil
    public $photo;
    
    // Properti untuk password
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->npp = $user->npp;
        $this->kantor = $user->kantor;
        $this->email = $user->email;
        $this->phone_number = $user->phone_number;
        $this->birth_place = $user->birth_place;
        $this->birth_date = $user->birth_date;
        $this->gender = $user->gender;
        $this->address = $user->address;
    }

    public function updateProfileInformation()
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'npp' => ['nullable', 'string', 'max:255', 'unique:users,npp,' . $user->id],
            'kantor' => ['nullable', 'string', 'in:JMTO,JMTM,JMRB,RO2'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'address' => ['nullable', 'string'],
            'photo' => ['nullable', 'file',],
        ]);
            
        if ($this->photo) {
            $validated['profile_photo_path'] = $this->photo->store('profile-photos', 'public');
        }

        $user->update($validated);

        session()->flash('status', 'Profil berhasil diperbarui.');
        return redirect()->route('profile.show');
    }

    public function updatePassword()
    {
        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);
        
        $this->reset('current_password', 'password', 'password_confirmation');
        
        session()->flash('status', 'Password berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.profile.update-profile')->layout('layouts.main');
    }
}
