<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryController extends Controller
{
    public function downloadPDF(Inventory $inventory)
    {
        $inventory->load('category');
        $data = ['inventory' => $inventory];
        $pdf = Pdf::loadView('pdf.inventory-detail', $data);
        $fileName = 'detail-' . str_replace('/', '-', $inventory->inventory_code) . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * FUNGSI BARU: Untuk mengekspor data inventaris ke CSV.
     */
    public function exportCsv(Request $request)
    {
        $fileName = 'data-inventaris-' . date('Y-m-d') . '.csv';

        // Mengambil data inventaris dengan filter dari URL
        $inventories = Inventory::with('category')
            ->when($request->input('search'), function ($query, $search) {
                $query->where('item_name', 'like', '%' . $search . '%')
                      ->orWhere('inventory_code', 'like', '%' . $search . '%');
            })
            ->when($request->input('filterCategory'), function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->when($request->input('filterCondition'), function ($query, $condition) {
                $query->where('condition', $condition);
            })
            ->get();

        return response()->streamDownload(function () use ($inventories) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Kode Inventaris', 'Nama Barang', 'Kategori', 'Lokasi Spesifik', 
                'Tanggal Perolehan', 'Kondisi', 'Jumlah', 'Satuan', 'Deskripsi'
            ]);

            foreach ($inventories as $item) {
                fputcsv($file, [
                    $item->inventory_code,
                    $item->item_name,
                    $item->category->name ?? 'N/A',
                    $item->specific_location,
                    $item->purchase_date,
                    $item->condition,
                    $item->quantity,
                    $item->unit,
                    $item->description
                ]);
            }
            fclose($file);
        }, $fileName);
    }
}
