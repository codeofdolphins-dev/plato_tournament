<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserCreate extends Component
{
    use WithSweetAlert;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 3;

    /** Profile */
    public $first_name;
    public $last_name;
    public $dob;
    public $role;

    /** Contact */
    public $email;
    public $mobile_no;
    public $alt_contact;
    public $address;
    public $city_id;
    public $state_id;
    public $country_id;
    public $pincode;

    /** Password */
    public $password;
    public $password_confirmation;

    /** Dropdown Data */
    public $countries = [];
    public $states = [];
    public $cities = [];
    public $roles = [];

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
        $this->roles = Role::orderBy('name')->get();
    }

    /* =========================================
       DEPENDENT DROPDOWN
    ==========================================*/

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

    /* =========================================
       STEP VALIDATION
    ==========================================*/

    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required|string',
                'last_name'  => 'required|string',
                'dob'        => 'required|date',
                'role'       => 'required'
            ],
            2 => [
                'email'      => 'required|email|unique:users,email',
                'mobile_no'  => 'required',
                'address'    => 'required',
                'country_id' => 'required',
                'state_id'   => 'required',
                'city_id'    => 'required',
                'pincode'    => 'required',
            ],
            3 => [
                'password' => 'required|min:8|confirmed',
                'password_confirmation' => 'required'
            ],
        };
    }

    public function nextStep()
    {
        $this->validate($this->stepRules());

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    /* =========================================
       SAVE USER
    ==========================================*/

    public function save()
    {
        $this->validate($this->stepRules());

        $user = User::create([
            'user_code' => 'USR-' . time(),
            'first_name'=> $this->first_name,
            'last_name' => $this->last_name,
            'dob'       => $this->dob,
            'email'     => $this->email,
            'mobile_no' => $this->mobile_no,
            'alt_ph'    => $this->alt_contact,
            'address'   => $this->address,
            'country_id'=> $this->country_id,
            'state_id'  => $this->state_id,
            'city_id'   => $this->city_id,
            'pincode'   => $this->pincode,
            'password'  => Hash::make($this->password),
            'created_by'=> Auth::user()->id,
            'full_name'=> $this->first_name.' '.$this->last_name,
            'user_name'=> $this->first_name.''.$this->last_name,
        ]);

        // Assign Role
        $user->assignRole($this->role);
        $role = DB::table('roles')->where('name',$this->role)->first();
        $user->role_id = $role->id;
        $user->save();

        $this->toast('Success', 'User created successfully!', 'success');

        $this->reset([
            'first_name','last_name','dob','role',
            'email','mobile_no','alt_contact','address',
            'country_id','state_id','city_id','pincode',
            'password','password_confirmation'
        ]);

        $this->states = [];
        $this->cities = [];
        $this->currentStep = 1;
    }

    public function render()
    {
        return view('livewire.user-management.user-create');
    }
}