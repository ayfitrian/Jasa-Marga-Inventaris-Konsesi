<?php

namespace App\Livewire\Inventories;

use Livewire\Component;
use App\Models\Inventory;
use App\Models\Category;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;

class InventoryForm extends Component
{
    use WithFileUploads;

    public ?int $inventoryId = null;
    public string $itemName = '';
    public string $inventoryCode = '';
    public ?int $categoryId = null;
    public string $specificLocation = '';
    public string $purchaseDate = '';
    public string $condition = '';
    public int $quantity = 1;
    public string $unit = 'unit';
    public ?string $description = '';
    public $photo;
    public ?string $existingPhotoPath = null;

    public function mount(Inventory $inventory)
    {
        // Pengecekan ini akan mengisi properti jika model $inventory ada (mode edit)
        if ($inventory->exists) {
            $this->inventoryId = $inventory->id;
            $this->itemName = $inventory->item_name;
            $this->inventoryCode = $inventory->inventory_code;
            $this->categoryId = $inventory->category_id;
            $this->specificLocation = $inventory->specific_location;
            $this->purchaseDate = $inventory->purchase_date;
            $this->condition = $inventory->condition;
            $this->quantity = $inventory->quantity;
            $this->unit = $inventory->unit;
            $this->description = $inventory->description;
            $this->existingPhotoPath = $inventory->photo_path;
        } else {
            // Jika tidak, ini adalah mode 'tambah barang baru'
            $this->purchaseDate = now()->format('Y-m-d');
        }
    }

    protected function rules()
    {
        return [
            'itemName' => 'required|string|max:255',
            'inventoryCode' => ['required', 'string', 'max:255', Rule::unique('inventories', 'inventory_code')->ignore($this->inventoryId)],
            'categoryId' => 'required|exists:categories,id',
            'specificLocation' => 'required|string|max:255',
            'purchaseDate' => 'required|date',
            'condition' => 'required|in:Baik,Cukup Baik,Perlu Perbaikan,Rusak,Tidak Layak Pakai',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
            'photo' => 'nullable|file',
        ];
    }

    public function save()
    {
        $validatedData = $this->validate();

        // Pengecekan ini akan mencari data lama untuk di-update jika ada $inventoryId
        $inventory = $this->inventoryId ? Inventory::findOrFail($this->inventoryId) : new Inventory();

        // Mengisi data dari form ke model
        $inventory->item_name = $this->itemName;
        $inventory->inventory_code = $this->inventoryCode;
        $inventory->category_id = $this->categoryId;
        $inventory->specific_location = $this->specificLocation;
        $inventory->purchase_date = $this->purchaseDate;
        $inventory->condition = $this->condition;
        $inventory->quantity = $this->quantity;
        $inventory->unit = $this->unit;
        $inventory->description = $this->description;
        
        if ($this->photo) {
            $inventory->photo_path = $this->photo->store('inventory-photos', 'public');
        }

        $inventory->save(); // Menyimpan data (baik baru maupun update)

        session()->flash('message', 'Data inventaris berhasil diperbarui.');
        return redirect()->route('inventories.list');

    }

    public function render()
    {
        return view('livewire.inventories.inventory-form', [
            'categories' => Category::all()
        ])->layout('layouts.main');
    }
}