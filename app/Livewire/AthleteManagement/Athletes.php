<?php

namespace App\Livewire\AthleteManagement;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Athlete;
use Illuminate\Support\Facades\DB;
use App\Traits\WithSweetAlert;

class Athletes extends Component
{
    use WithPagination, WithSweetAlert;

    protected $paginationTheme = 'bootstrap';

    // UI State
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filterStatus = 'all'; // all / Y / N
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

    protected $listeners = ['refreshAthletes' => '$refresh'];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterNew() { $this->resetPage(); }

    protected function query()
    {
        $query = Athlete::query();

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhere('mobile_no', 'like', "%{$this->search}%");
            });
        }

        // Status Filter
        if (in_array($this->filterStatus, ['Y', 'N'])) {
            $query->where('status', $this->filterStatus);
        }

        // New Filter
        if ($this->filterNew) {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        // Sorting (Whitelist)
        $allowedSort = ['first_name', 'email', 'created_at', 'status'];

        if (!in_array($this->sortField, $allowedSort)) {
            $this->sortField = 'created_at';
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query;
    }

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

    public function toggleStatus($id)
    {
        $athlete = Athlete::find($id);
        if (!$athlete) return;

        $athlete->update([
            'status' => $athlete->status === 'Y' ? 'N' : 'Y'
        ]);

        $this->toast('Success', 'Athlete status updated', 'success');
    }


    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function delete()
    {
        if (!$this->confirmingDeleteId) return;

        DB::transaction(function () {
            Athlete::find($this->confirmingDeleteId)?->delete();
        });

        $this->confirmingDeleteId = null;
        $this->toast('Success', 'Athlete deleted successfully', 'success');

        $this->resetBulkSelection();
        $this->dispatch('refreshAthletes');
    }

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
            $this->toast('Error', 'No athletes selected', 'error');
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
            Athlete::whereIn('id', $this->selected)->delete();
            $this->toast('Success', 'Selected athletes deleted', 'success');
        }

        if ($this->bulkAction === 'set_active') {
            Athlete::whereIn('id', $this->selected)->update(['status' => 'Y']);
            $this->toast('Success', 'Selected athletes activated', 'success');
        }

        if ($this->bulkAction === 'set_inactive') {
            Athlete::whereIn('id', $this->selected)->update(['status' => 'N']);
            $this->toast('Success', 'Selected athletes deactivated', 'success');
        }

        $this->resetBulkSelection();
        $this->dispatch('refreshAthletes');
    }

    public function resetBulkSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
        $this->bulkAction = null;
        $this->confirmingBulkDelete = false;
    }


    public function render()
    {
        return view('livewire.athletes-management.index', [
            'athletes' => $this->query()->paginate($this->perPage),
        ]);
    }

    public function show($id)
    {
        return redirect()->route('athletes.show', $id);
    }
}