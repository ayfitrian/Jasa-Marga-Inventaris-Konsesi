<?php

namespace App\Livewire\Surveys;

use Livewire\Component;
use App\Models\Survey;
use App\Models\Inventory;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class SurveyForm extends Component
{
    use WithFileUploads;

    public ?int $surveyId = null;
    public ?int $inventoryId = null;
    public string $reportDate = '';
    public string $reportType = 'Perbaikan';
    public string $description = '';
    public string $priority = 'Sedang';
    public $attachment;
    public ?string $existingAttachmentPath = null;
    public ?string $newCondition = null; 
    
    // Properti khusus untuk Admin
    public string $status = 'Baru';
    public ?string $actionNotes = '';

    public function mount(Survey $survey)
    {
        if ($survey->exists) {
            $this->surveyId = $survey->id;
            $this->inventoryId = $survey->inventory_id;
            $this->reportType = $survey->report_type;
            $this->description = $survey->description;
            $this->priority = $survey->priority;
            $this->status = $survey->status;
            $this->actionNotes = $survey->action_notes;
            $this->existingAttachmentPath = $survey->attachment_path;
            $this->reportDate = $survey->report_date;
        } else {
            $this->reportDate = now()->format('Y-m-d');
        }
    }

    protected function rules()
    {
        $rules = [
            'inventoryId' => 'required|exists:inventories,id',
            'reportDate' => 'required|date',
            'reportType' => 'required|in:Perbaikan,Penggantian,Perlu Cek,Saran',
            'description' => 'required|string|min:10',
            'priority' => 'required|in:Mendesak,Sedang,Rendah',
            'attachment' => 'nullable|file|',
            'newCondition' => 'nullable|string|in:Baik,Cukup Baik,Perlu Perbaikan,Rusak,Tidak Layak Pakai', // <-- TAMBAHKAN INI
        ];

        // Hanya tambahkan aturan validasi ini jika pengguna adalah admin
        if (Auth::user()->role === 'admin') {
            $rules['status'] = 'required|in:Baru,Diterima,Dalam Proses,Ditangguhkan,Selesai';
            $rules['actionNotes'] = 'nullable|string';
        }

        return $rules;
    }

    public function save()
    {
        $this->validate();
        
        $survey = $this->surveyId ? Survey::findOrFail($this->surveyId) : new Survey();

        $survey->reporter_id = Auth::id();

        $survey->inventory_id = $this->inventoryId;
        $survey->report_type = $this->reportType;
        $survey->description = $this->description;
        $survey->priority = $this->priority;
        $survey->report_date = $this->reportDate;
        
        $survey->action_notes = $this->actionNotes;

        if (Auth::user()->role === 'admin' && !$this->surveyId) {
            $survey->status = 'Diterima';
        } elseif (!$this->surveyId) {
            $survey->status = 'Baru';
        }
        
        if ($this->attachment) {
            $path = $this->attachment->store('attachments', 'public');
            $survey->attachment_path = $path;
        }
        $survey->save();

        if ($this->newCondition && $this->inventoryId) {
            // Cari barang inventaris yang sesuai
            $inventory = Inventory::find($this->inventoryId);
            if ($inventory) {
                // Update kolom 'condition' pada barang tersebut
                $inventory->condition = $this->newCondition;
                // Simpan perubahan pada inventaris
                $inventory->save();
            }
        }
    
        session()->flash('message', 'Laporan survey berhasil disimpan.');
        return redirect()->route('surveys.list');
    }

    public function render()
    {
        return view('livewire.surveys.survey-form', [
            'inventories' => Inventory::orderBy('item_name')->get()
        ])->layout('layouts.main');
    }
}