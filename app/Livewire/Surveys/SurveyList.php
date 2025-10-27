<?php

namespace App\Livewire\Surveys;

use Livewire\Component;
use App\Models\Survey;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth; // <-- Pastikan use statement ini ada
use Illuminate\Support\Facades\Storage;

class SurveyList extends Component
{
    use WithPagination;

    public $filterStatus = '';
    public $filterPriority = '';
    public $search = '';

    // Properti baru untuk mengontrol modal
    public bool $confirmingDeletion = false;
    public ?int $itemToDeleteId = null;

    // Fungsi BARU: untuk menampilkan modal konfirmasi
    public function confirmDelete($id)
    {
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
        if ($this->itemToDeleteId) {
            $survey = Survey::findOrFail($this->itemToDeleteId);
            
            // Hapus lampiran jika ada
            if ($survey->attachment_path) {
                Storage::disk('public')->delete($survey->attachment_path);
            }
            
            $survey->delete();
            
            // Reset properti setelah selesai
            $this->confirmingDeletion = false;
            $this->itemToDeleteId = null;

            session()->flash('message', 'Laporan survey berhasil dihapus.');
            return redirect()->route('surveys.list');
        }
    }

    public function render()
{
    // 1. Memulai query dasar SATU KALI dan menyimpannya di variabel $query
    $query = Survey::with(['inventory', 'reporter']);

    // 2. INI BAGIAN PERBAIKANNYA: Tambahkan filter berdasarkan peran (role)
    // Cek jika pengguna yang login adalah 'staf'
    if (Auth::user()->role === 'staf') {
        // Jika ya, tambahkan kondisi where ke $query yang sudah ada
        $query->where('reporter_id', Auth::id());
    }

    // 3. Lanjutkan query dengan filter lainnya dari variabel $query
    $surveys = $query->when($this->search, fn($q) => $q->whereHas('inventory', fn($sq) => $sq->where('item_name', 'like', '%'.$this->search.'%')))
        ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
        ->when($this->filterPriority, fn($q) => $q->where('priority', $this->filterPriority))
        ->latest('report_date')
        ->paginate(10);

    return view('livewire.surveys.survey-list', [
        'surveys' => $surveys,
    ])->layout('layouts.main');
}
}
