<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;
    
    public $search = '';
    public string $filterRole = '';

    // Properti baru untuk mengontrol modal
    public bool $confirmingDeletion = false;
    public ?int $itemToDeleteId = null;

    public function resetFilters()
    {
        $this->search = '';
        $this->filterRole = '';
        $this->resetPage();
    }
    // Fungsi BARU: untuk menampilkan modal konfirmasi
    public function confirmDelete($id)
    {
        if (Gate::denies('admin')) {
            return;
        }
        $this->itemToDeleteId = $id;
        $this->confirmingDeletion = true;
    }

    // Fungsi BARU: untuk menutup modal
    public function cancelDelete()
    {
        $this->confirmingDeletion = false;
        $this->itemToDeleteId = null;
    }

    // Fungsi delete() diubah menjadi deleteItem() dan menggunakan properti
    public function deleteItem()
    {
        if (Gate::denies('admin')) {
            return;
        }
        
        if ($this->itemToDeleteId == auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            $this->confirmingDeletion = false;
            return;
        }

        if ($this->itemToDeleteId) {
            User::findOrFail($this->itemToDeleteId)->delete();
            session()->flash('message', 'Pengguna berhasil dihapus.');
            return redirect()->route('users.list'); 
        }

        // Reset properti setelah selesai
        $this->confirmingDeletion = false;
        $this->itemToDeleteId = null;
    }

    public function render()
    {
        if (Gate::denies('admin')) {
            abort(403);
        }

        $users = User::query()
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterRole, function($query) {
                $query->where('role', $this->filterRole);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.users.user-list', [
            'users' => $users
        ])->layout('layouts.main');
    }
}
