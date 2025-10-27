<?php

namespace App\Livewire\Inventories;

use Livewire\Component;
use App\Models\Inventory;
use App\Models\Category;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class InventoryList extends Component
{
    use WithPagination;

    public $search = '';
    public $filterCategory = '';
    public $filterCondition = '';
    public $sortColumn = 'created_at';
    public $sortDirection = 'desc';

    // Properti PENTING yang ditambahkan untuk mengontrol modal
    public bool $confirmingDeletion = false;
    public ?int $itemToDeleteId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCategory' => ['except' => ''],
        'filterCondition' => ['except' => ''],
    ];

    public function resetFilters()
    {
        $this->search = '';
        $this->filterCategory = '';
        $this->filterCondition = '';
        // Mengosongkan query string di URL juga
        $this->resetPage(); 
    }

    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    // Fungsi untuk menampilkan modal konfirmasi
    public function confirmDelete($id)
    {
        $this->itemToDeleteId = $id;
        $this->confirmingDeletion = true;
    }

    // Fungsi untuk membatalkan dan menutup modal
    public function cancelDelete()
    {
        $this->confirmingDeletion = false;
        $this->itemToDeleteId = null;
    }

    // Fungsi untuk mengeksekusi penghapusan
    public function deleteItem()
    {
        if ($this->itemToDeleteId) {
            $inventory = Inventory::findOrFail($this->itemToDeleteId);
            
            if ($inventory->photo_path) {
                Storage::disk('public')->delete($inventory->photo_path);
            }
            
            $inventory->delete();
            
            $this->confirmingDeletion = false;
            $this->itemToDeleteId = null;

            session()->flash('message', 'Barang inventaris berhasil dihapus.');
            return redirect()->route('inventories.list');
        }
    }

    public function render()
    {
        $inventories = Inventory::with('category')
            ->when($this->search, fn($q) => $q->where('item_name', 'like', '%'.$this->search.'%')->orWhere('inventory_code', 'like', '%'.$this->search.'%'))
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->when($this->filterCondition, fn($q) => $q->where('condition', $this->filterCondition))
            ->orderBy($this->sortColumn, $this->sortDirection)
            ->paginate(10);

        return view('livewire.inventories.inventory-list', [
            'inventories' => $inventories,
            'categories' => Category::all()
        ])->layout('layouts.main');
    }
}
