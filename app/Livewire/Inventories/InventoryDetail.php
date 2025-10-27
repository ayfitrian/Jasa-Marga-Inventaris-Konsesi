<?php

namespace App\Livewire\Inventories;

use Livewire\Component;
use App\Models\Inventory;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryDetail extends Component
{
    public Inventory $inventory;

    public function mount(Inventory $inventory)
    {
        // Memuat relasi kategori agar bisa diakses di PDF
        $this->inventory = $inventory->load('category');
    }

    public function downloadPdf()
    {
        $data = ['inventory' => $this->inventory];
        $pdf = Pdf::loadView('pdf.inventory-detail', $data);
        $fileName = 'detail-' . str_replace('/', '-', $this->inventory->inventory_code) . '.pdf';

        // Menggunakan ->download() yang lebih direct
        return $pdf->download($fileName);
    }

    public function render()
    {
        return view('livewire.inventories.inventory-detail')->layout('layouts.main');
    }
}