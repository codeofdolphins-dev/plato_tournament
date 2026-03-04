<?php

namespace App\Livewire\TournamentManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Tournament;

class Tournaments extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function changeRegistrationType($tournamentId, $value)
    {
        $tournament = Tournament::findOrFail($tournamentId);

        $tournament->update([
            'registration_type' => $value
        ]);
    }

    public function changeStatus($tournamentId, $value)
    {
        $tournament = Tournament::findOrFail($tournamentId);

        $tournament->update([
            'status' => $value
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    protected function query()
    {
        $query = Tournament::query();

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query;
    }

    public function render()
    {
        return view('livewire.tournament-management.index', [
            'tournaments' => $this->query()->paginate($this->perPage)
        ]);
    }
}