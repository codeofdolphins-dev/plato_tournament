<?php

namespace App\Livewire\TeamManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Traits\WithSweetAlert;
use App\Models\Country;
use App\Models\State;
use App\Models\City;

class CreateTeam extends Component
{
    use WithFileUploads, WithSweetAlert;

    public $name;
    public $city_id;
    public $state_id;
    public $country_id;
    public $district;
    public $team_head_id;
    public $photo;
    public $signature;
    public $is_active = true;

    
    public $countries = [];
    public $states = [];
    public $cities = [];

    public $teamHeads = [];

    public function mount()
    {
        $this->teamHeads = User::whereHas('roles', function ($q) {
            $q->where('name', 'Team Head');
        })->orderBy('full_name')->get();
        $this->countries = Country::orderBy('name')->get();
    }

    public function updated($property)
    {
        if ($property === 'country_id') {

            $this->states = State::where('country_id', $this->country_id)
                ->orderBy('name')
                ->get();

            $this->state_id = null;
            $this->city_id = null;
            $this->cities = [];
        }

        if ($property === 'state_id') {

            $this->cities = City::where('state_id', $this->state_id)
                ->orderBy('name')
                ->get();

            $this->city_id = null;
        }
    }

    protected function rules()
    {
        return [
            'name'          => 'required|string|max:255',
            'country_id'       => 'required|string|max:255',
            'state_id'         => 'nullable|string|max:255',
            'city_id'          => 'required|string|max:255',
            'district'      => 'nullable|string|max:255',
            'team_head_id'  => 'required|exists:users,id',
            'photo'         => 'nullable|image|max:2048',
            'signature'     => 'nullable|image|max:1024',
            'is_active'     => 'boolean',
        ];
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {

            $team = Team::create([
                'name'         => $this->name,
                'country_id'      => $this->country_id,
                'state_id'        => $this->state_id,
                'city_id'         => $this->city_id,
                'district'     => $this->district,
                'team_head_id' => $this->team_head_id,
                'photo'        => null,
                'signature'    => null,
                'is_active'    => $this->is_active,
            ]);

            if ($this->photo) {
                $team->addMedia($this->photo->getRealPath())
                    ->usingName('photo')
                    ->toMediaCollection('photos');
            }

            if ($this->signature) {
                $team->addMedia($this->signature->getRealPath())
                    ->usingName('signature')
                    ->toMediaCollection('signatures');
            }

            $user = User::find($this->team_head_id);
            $user->team_id = $team->id;
            $user->save();
        });

        $this->toast('Success', 'Team created successfully', 'success');

        return redirect()->route('teams');
    }

    public function render()
    {
        return view('livewire.teams-management.create');
    }
}