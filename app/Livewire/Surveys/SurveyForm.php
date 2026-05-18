<?php

namespace App\Livewire\Surveys;

use Livewire\Component;
use App\Models\Survey;
use App\Models\Inventory;
use App\Models\MaintenanceSchedule; // <-- Tambahkan Model ini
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
    
    // Properti untuk Jadwal Pemeliharaan (Fitur Baru)
    public ?int $maintenanceScheduleId = null; 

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
            'newCondition' => 'nullable|string|in:Baik,Cukup Baik,Perlu Perbaikan,Rusak,Tidak Layak Pakai',
            'maintenanceScheduleId' => 'nullable|integer', // Validasi untuk dropdown jadwal
        ];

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

        // Set data dasar (hanya set reporter_id jika baru)
        if (!$this->surveyId) {
            $survey->reporter_id = Auth::id();
        }

        $survey->inventory_id = $this->inventoryId;
        $survey->report_type = $this->reportType;
        
        // --- LOGIKA BARU UNTUK JADWAL ---
        // Jika staf memilih jadwal, kita tambahkan info tersebut ke deskripsi
        // agar tercatat tanpa perlu mengubah struktur database tabel survey.
        $finalDescription = $this->description;
        if ($this->maintenanceScheduleId) {
            $schedule = MaintenanceSchedule::find($this->maintenanceScheduleId);
            if ($schedule) {
                // Tambahkan tag jadwal ke deskripsi jika belum ada
                $tag = "[Terkait Jadwal: " . $schedule->activity_name . "]";
                if (!str_contains($finalDescription, $tag)) {
                    $finalDescription = $tag . "\n" . $finalDescription;
                }
            }
        }
        $survey->description = $finalDescription;
        // --------------------------------

        $survey->priority = $this->priority;
        $survey->report_date = $this->reportDate;
        $survey->action_notes = $this->actionNotes;

        // --- PERBAIKAN LOGIKA STATUS ---
        if (!$this->surveyId) {
            // LOGIKA SAAT MEMBUAT BARU (CREATE)
            if (Auth::user()->role === 'admin') {
                $survey->status = 'Diterima'; // Admin buat langsung diterima
            } else {
                $survey->status = 'Baru'; // Staf buat status default Baru
            }
        } else {
            // LOGIKA SAAT UPDATE/EDIT
            // Kita harus menyimpan status yang dipilih di form (dropdown)
            // Ini yang sebelumnya menyebabkan status tidak berubah
            $survey->status = $this->status;
        }
        // -------------------------------
        
        if ($this->attachment) {
            $path = $this->attachment->store('attachments', 'public');
            $survey->attachment_path = $path;
        }

        $survey->save();

        // Update kondisi inventaris jika dipilih
        if ($this->newCondition && $this->inventoryId) {
            $inventory = Inventory::find($this->inventoryId);
            if ($inventory) {
                $inventory->condition = $this->newCondition;
                $inventory->save();
            }
        }
    
        session()->flash('message', 'Laporan survey berhasil disimpan.');
        return redirect()->route('surveys.list');
    }

    public function render()
    {
        // Ambil jadwal yang ditugaskan ke staf yang sedang login DAN statusnya aktif
        $assignedSchedules = [];
        if (Auth::check()) {
            $assignedSchedules = MaintenanceSchedule::where('person_in_charge_id', Auth::id())
                ->where('is_active', true)
                ->get();
        }

        return view('livewire.surveys.survey-form', [
            'inventories' => Inventory::orderBy('item_name')->get(),
            'assignedSchedules' => $assignedSchedules, // Kirim data jadwal ke view
        ])->layout('layouts.main');
    }
}