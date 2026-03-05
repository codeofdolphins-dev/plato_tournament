<?php

namespace App\Livewire\Master;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\FightCategorie;

class FightMaster extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    public $filterStatus = 'all';

    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public $selected = [];
    public $selectAll = false;

    public $deleteId;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField == $field) {
            $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    public function toggleStatus($id)
    {
        $fight = FightCategorie::find($id);

        $fight->update([
            'is_active' => !$fight->is_active
        ]);
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;

        $this->dispatch('showDeleteModal');
    }

    public function delete()
    {
        FightCategorie::find($this->deleteId)->delete();

        session()->flash('success', 'Fight Category Deleted');
    }

    public function confirmBulkAction($action)
    {
        if ($action == 'delete') {
            FightCategorie::whereIn('id', $this->selected)->delete();
        }

        if ($action == 'set_active') {
            FightCategorie::whereIn('id', $this->selected)->update([
                'is_active' => 1
            ]);
        }

        if ($action == 'set_inactive') {
            FightCategorie::whereIn('id', $this->selected)->update([
                'is_active' => 0
            ]);
        }

        $this->selected = [];
        $this->selectAll = false;
    }

    public function render()
    {
        $fights = FightCategorie::with('sport')

            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })

            ->when($this->filterStatus != 'all', function ($query) {

                if ($this->filterStatus == 'active') {
                    $query->where('is_active', 1);
                }

                if ($this->filterStatus == 'inactive') {
                    $query->where('is_active', 0);
                }
            })

            ->orderBy($this->sortField, $this->sortDirection)

            ->paginate($this->perPage);

        return view('livewire.master.fight-master', [
            'fights' => $fights
        ]);
    }
}