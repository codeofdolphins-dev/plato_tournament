<?php

namespace App\Livewire\AthleteManagement;

use Livewire\Component;
use App\Models\Tournament;
use App\Models\Registration;
use Livewire\WithPagination;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Auth;

class RegistrationList extends Component
{
    use WithPagination, WithSweetAlert;

    public $tournaments;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->tournaments = Tournament::orderBy('start_date', 'desc')->get();
    }

    public function render()
    {
        $user = Auth::user();

        $query = Registration::with(['athlete','team','tournament','fight_category_name'])->where('status', 'hold');

        if ($user->hasRole('Admin')) {

            $registrations = $query
                ->orderBy('created_at','desc')
                ->paginate(10);

        }

        elseif ($user->hasRole('Team Head')) {

            $registrations = $query
                ->where('team_id', $user->team_id)
                ->orderBy('created_at','desc')
                ->paginate(10);
        }

        else {

            $registrations = collect(); // empty

        }

        return view('livewire.athletes-management.registration_list', [
            'registrations' => $registrations
        ]);
    }
}