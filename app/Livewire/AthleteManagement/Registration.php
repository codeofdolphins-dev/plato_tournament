<?php

namespace App\Livewire\AthleteManagement;

use Livewire\Component;
use App\Models\Tournament;
use Livewire\WithPagination;
use App\Traits\WithSweetAlert;

class Registration extends Component
{
    use WithPagination, WithSweetAlert;
    public $tournaments;

    public function mount()
    {
        $this->tournaments = Tournament::orderBy('start_date', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.athletes-management.registraion_index');
    }
}