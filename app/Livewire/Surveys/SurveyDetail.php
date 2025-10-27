<?php

namespace App\Livewire\Surveys;

use Livewire\Component;
use App\Models\Survey;

class SurveyDetail extends Component
{
    public Survey $survey;

    public function mount(Survey $survey)
    {
        // Memuat relasi agar data inventaris dan pelapor tersedia
        $this->survey = $survey->load(['inventory.category', 'reporter']);
    }

    public function render()
    {
        return view('livewire.surveys.survey-detail')->layout('layouts.main');
    }
}