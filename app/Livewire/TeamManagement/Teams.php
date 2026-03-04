<?php

namespace App\Livewire\TeamManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Team;
use Illuminate\Support\Facades\DB;
use App\Traits\WithSweetAlert;

class Teams extends Component
{
    use WithPagination, WithSweetAlert;

    protected $paginationTheme = 'bootstrap';

    // UI State
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filterStatus = 'all'; // all / active / inactive
    public $filterNew = false; // last 30 days

    // Bulk
    public $selected = [];
    public $selectAll = false;
    public $bulkAction = null;

    // Confirmations
    public $confirmingDeleteId = null;
    public $confirmingBulkDelete = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'filterStatus' => ['except' => 'all'],
        'perPage' => ['except' => 10],
    ];

    protected $listeners = ['refreshTeams' => '$refresh'];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterNew() { $this->resetPage(); }

    /*
    |--------------------------------------------------------------------------
    | QUERY BUILDER
    |--------------------------------------------------------------------------
    */

    protected function query()
    {
        $query = Team::with('teamHead');

        // 🔍 Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('city', 'like', "%{$this->search}%")
                  ->orWhere('district', 'like', "%{$this->search}%")
                  ->orWhereHas('teamHead', function ($sub) {
                      $sub->where('name', 'like', "%{$this->search}%");
                  });
            });
        }

        // ✅ Status Filter
        if ($this->filterStatus === 'active') {
            $query->where('is_active', 1);
        }

        if ($this->filterStatus === 'inactive') {
            $query->where('is_active', 0);
        }

        // 🆕 New Filter (Last 30 Days)
        if ($this->filterNew) {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        // 🔃 Sorting (Whitelist)
        $allowedSort = ['name', 'city', 'district', 'created_at'];

        if (!in_array($this->sortField, $allowedSort)) {
            $this->sortField = 'created_at';
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | SORT
    |--------------------------------------------------------------------------
    */

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE ACTIVE / INACTIVE
    |--------------------------------------------------------------------------
    */

    public function toggleStatus($id)
    {
        $team = Team::find($id);
        if (!$team) return;

        $team->update([
            'is_active' => !$team->is_active
        ]);

        $this->toast('Success', 'Team status updated', 'success');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE SINGLE
    |--------------------------------------------------------------------------
    */

    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function delete()
    {
        if (!$this->confirmingDeleteId) return;

        DB::transaction(function () {
            Team::find($this->confirmingDeleteId)?->delete();
        });

        $this->confirmingDeleteId = null;

        $this->toast('Success', 'Team deleted successfully', 'success');

        $this->resetBulkSelection();
        $this->dispatch('refreshTeams');
    }

    /*
    |--------------------------------------------------------------------------
    | BULK SELECT
    |--------------------------------------------------------------------------
    */

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selected = $this->query()
                ->pluck('id')
                ->map(fn($id) => (string)$id)
                ->toArray();
        } else {
            $this->selected = [];
        }
    }

    public function confirmBulkAction($action)
    {
        if (empty($this->selected)) {
            $this->toast('Error', 'No Teams selected', 'error');
            return;
        }

        $this->bulkAction = $action;

        if ($action === 'delete') {
            $this->confirmingBulkDelete = true;
            $this->dispatch('open-bulk-delete-modal');
        } else {
            $this->performBulkAction();
        }
    }

    public function performBulkAction()
    {
        if ($this->bulkAction === 'delete') {
            Team::whereIn('id', $this->selected)->delete();
            $this->toast('Success', 'Selected Teams deleted', 'success');
        }

        if ($this->bulkAction === 'set_active') {
            Team::whereIn('id', $this->selected)->update(['is_active' => 1]);
            $this->toast('Success', 'Selected Teams activated', 'success');
        }

        if ($this->bulkAction === 'set_inactive') {
            Team::whereIn('id', $this->selected)->update(['is_active' => 0]);
            $this->toast('Success', 'Selected Teams deactivated', 'success');
        }

        $this->resetBulkSelection();
        $this->dispatch('refreshTeams');
    }

    public function resetBulkSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
        $this->bulkAction = null;
        $this->confirmingBulkDelete = false;
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('livewire.teams-management.index', [
            'teams' => $this->query()->paginate($this->perPage),
        ]);
    }

    public function show($id)
    {
        return redirect()->route('teams.show', $id);
    }
}