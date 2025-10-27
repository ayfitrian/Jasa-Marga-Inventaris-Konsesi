<?php

namespace App\Livewire\Help;

use Livewire\Component;

class GuidePage extends Component
{
    public function render()
    {
        return view('livewire.help.guide-page')
        ->layout('layouts.main');;
    }
}
