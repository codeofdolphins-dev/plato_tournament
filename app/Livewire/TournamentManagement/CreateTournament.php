<?php

namespace App\Livewire\TournamentManagement;

use Livewire\Component;
use App\Models\Tournament;

class CreateTournament extends Component
{
    public $name;
    public $sport_type;
    public $registration_type;
    public $status = 'draft';
    public $start_date;
    public $end_date;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'sport_type' => 'required|in:Kickboxing,Grappling,MMA',
            'registration_type' => 'required|in:athlete,team_head',
            'status' => 'required|in:draft,registration_open,locked,completed',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ];
    }

    public function save()
    {
        $this->validate();

        Tournament::create([
            'name' => $this->name,
            'sport_type' => $this->sport_type,
            'registration_type' => $this->registration_type,
            'status' => $this->status,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ]);

        session()->flash('success', 'Tournament created successfully.');

        return redirect()->route('tournaments.index');
    }

    public function render()
    {
        return view('livewire.tournament-management.create');
    }
}