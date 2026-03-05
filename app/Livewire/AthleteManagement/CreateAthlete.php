<?php

namespace App\Livewire\AthleteManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\BanList;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Sport;
use App\Models\FightCategorie;
use App\Models\WeightCategorie;
use App\Models\HeightCategorie;
use Illuminate\Support\Facades\Hash;

class CreateAthlete extends Component
{
    use WithFileUploads;

    public $currentStep = 1;

    public $tournament_id;
    public $team_id;

    // Step 1
    public $athlete_status = 'new';
    public $search_old;

    // Step 2 - Athlete Details
    public $full_name;
    public $dob;
    public $sex;
    public $city;
    public $govt_id_type;
    public $govt_id_no;

    // Step 3 - Fight
    public $fight_category_id;
    public $weight_category_id;
    public $height_category_id;

    public $sport_id;

    // Dropdown Data
    public $sports = [];
    public $fightCategories = [];
    public $weightCategories = [];
    public $heightCategories = [];

    // Step 4 - Extras
    public $tshirt_size;
    public $extra_tshirt_qty = 0;
    public $meal_pref;
    public $extra_meal_qty = 0;
    public $extra_tshirt_size;
    public $athlete_meal_pref;
    public $extra_meal_veg_qty = 0;
    public $extra_meal_nonveg_qty = 0;

    // Step 5 - Contact
    public $mobile_no;
    public $whatsapp_no;
    public $email;
    public $emergency_contact;
    public $emergency_relation;

    // Step 6 - Emergency Details
    public $emergency_contact_no;
    public $emergency_person_name;
    public $emergency_relationship;
    public $mediclaim_card;

    // Step 7 - Documents
    public $athlete_photo;
    public $aadhaar_front;
    public $aadhaar_back;
    public $fitness_certificate;
    public $signature;
    public $birth_certificate;
    public $passport_pages;
    public $voter_card;

    public $athlete_signature;
    public $parent_signature;

    // Minor check
    public $is_minor = false;

    // Step 8
    public $agree = false;

    public $oldAthleteId = null;
    

    public function mount()
    {
        $this->tournament_id = Tournament::where('status', 'registration_open')->first()?->id;
        $this->sports = Sport::where('is_active', 1)->orderBy('name')->get();
        $this->fightCategories = collect();
        $this->weightCategories = collect();
        $this->heightCategories = collect();
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION RULES PER STEP
    |--------------------------------------------------------------------------
    */

    protected function rules()
    {
        switch ($this->currentStep) {

            case 1:
                return [
                    'athlete_status' => 'required',
                    'team_id' => 'required',
                ];

            case 2:
                return [
                    'full_name' => 'required',
                    'dob' => 'required|date',
                    'sex' => 'required',
                ];

            case 3:
                return [
                    'sport_id' => 'required',
                    'fight_category_id' => 'required',
                    'weight_category_id' => 'required',
                    'height_category_id' => 'required',
                ];
            case 4:
                return [
                    'tshirt_size' => 'required',
                    'athlete_meal_pref' => 'required',
                    'extra_tshirt_qty' => 'nullable|numeric|min:0',
                    'extra_meal_veg_qty' => 'nullable|numeric|min:0',
                    'extra_meal_nonveg_qty' => 'nullable|numeric|min:0',
                ];

            case 5:
                return [
                    'mobile_no' => 'required',
                    'email' => 'required|email',
                    'emergency_contact' => 'required',
                ];

            case 6:
                return [
                    'emergency_contact_no' => 'required',
                    'emergency_person_name' => 'required',
                    'emergency_relationship' => 'required',
                    'mediclaim_card' => 'nullable|image|max:2048',
                ];

            case 7:
                $rules = [
                    'athlete_photo' => 'required|image|max:2048',
                    'govt_id_no' => 'required',
                    'fitness_certificate' => 'required|image|max:4096',
                ];
                if ($this->athlete_status == 'new') {

                    $rules['athlete_signature'] = 'required|image|max:2048';
                    if (
                        !$this->aadhaar_front &&
                        !$this->birth_certificate &&
                        !$this->passport_pages &&
                        !$this->voter_card
                    ) {
                        $this->addError('aadhaar_front', 'Upload Aadhaar or any one valid ID proof.');
                    }
                }

                if ($this->is_minor) {
                    $rules['parent_signature'] = 'required|image|max:2048';
                }
                return $rules;

            case 8:
                return [
                    'agree' => 'accepted',
                ];
        }

        return [];
    }

    public function updatedSearchOld()
    {
        $athlete = User::where('full_name', $this->search_old)
            ->orWhere('govt_id_no', $this->search_old)
            ->first();

        if ($athlete) {
            $this->oldAthleteId = $athlete->id;
            $this->full_name = $athlete->full_name;
            $this->dob = $athlete->dob;
            $this->sex = $athlete->sex;
            $this->govt_id_no = $athlete->govt_id_no;
        }
    }

    public function updatedSportId($value)
    {
        $this->fightCategories = FightCategorie::where('sport_id', $value)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        // Reset lower dropdowns
        $this->fight_category_id = null;
        $this->weight_category_id = null;
        $this->height_category_id = null;

        $this->weightCategories = [];
        $this->heightCategories = [];
    }

    public function updatedFightCategoryId($value)
    {
        $this->weightCategories = WeightCategorie::where('fight_category_id', $value)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $this->weight_category_id = null;
        $this->height_category_id = null;

        $this->heightCategories = [];
    }

    public function updatedWeightCategoryId($value)
    {
        $this->heightCategories = HeightCategorie::where('weight_category_id', $value)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $this->height_category_id = null;
    }

    public function nextStep()
    {
        $this->validate();
        $this->currentStep++;
    }

    public function previousStep()
    {
        $this->currentStep--;
    }

    public function save()
    {
        $this->validate();

        if (BanList::where('govt_id_no', $this->govt_id_no)->exists()) {
            $this->addError('full_name', 'This Athlete is banned for current tournament.');
            return;
        }

        DB::transaction(function () {

            if ($this->athlete_status == 'old' && $this->oldAthleteId) {
                $athlete = User::find($this->oldAthleteId);
            } else {
                $names = explode(' ', $this->full_name);
                $first_name = $names[0];
                $last_name = count($names) > 1 ? implode(' ', array_slice($names, 1)) : '';

                $athlete = User::create([
                    'full_name' => $this->full_name,
                    'first_name' => $first_name,
                    'last_name' =>  $last_name,
                    'dob' => $this->dob,
                    'sex' => $this->sex,
                    'city_id' => $this->city,
                    'govt_id_type' => $this->govt_id_type,
                    'govt_id_no' => $this->govt_id_no,
                    'user_code' => 'USER-' . now()->format('Ymd-His') . '-' . rand(100,999),
                    'mobile_no' => $this->mobile_no,
                    'email' => $this->email,
                    'password' => Hash::make(12345678),
                    'team_id' => $this->team_id,
                ]);

                $athlete->assignRole('Athlete');
                $role = DB::table('roles')->where('name','Athlete')->first();
                $athlete->role_id = $role->id;
                $athlete->save();
            }

            if (Registration::where('tournament_id', $this->tournament_id)
                ->where('athlete_id', $athlete->id)
                ->exists()) {

                throw new \Exception('Athlete already registered in this tournament.');
            }

            $registration = Registration::create([
                'tournament_id' => $this->tournament_id,
                'team_id' => $this->team_id,
                'athlete_id' => $athlete->id,
                'fight_category' => $this->fight_category_id,
                'weight_category' => $this->weight_category_id,
                'height_category' => $this->height_category_id,
                'sport_id' => $this->sport_id,
                'tshirt_size' => $this->tshirt_size,
                'extra_tshirt_qty' => $this->extra_tshirt_qty,
                'extra_tshirt_size' => $this->extra_tshirt_size,
                'athlete_meal_preference' => $this->athlete_meal_pref,
                'extra_meal_veg_qty' => $this->extra_meal_veg_qty,
                'extra_meal_nonveg_qty' => $this->extra_meal_nonveg_qty,
                'meal_preference' => $this->meal_pref,
                'extra_meal_qty' => $this->extra_meal_qty,
                'mobile_no' => $this->mobile_no,
                'whatsapp_no' => $this->whatsapp_no,
                'email' => $this->email,
                'emergency_contact' => $this->emergency_contact,
                'status' => 'hold', // waiting for Team Head Approval
                'submitted_by' => Auth::id(),
                'tshirt_size' => $this->tshirt_size,
                'emergency_person_name' => $this->emergency_person_name,
                'emergency_relationship' => $this->emergency_relationship,

            ]);

            if ($this->mediclaim_card) {
                $registration->addMedia($this->mediclaim_card->getRealPath())
                    ->usingName('mediclaim_card')
                    ->toMediaCollection('mediclaim_card');
            }


            if ($this->athlete_photo) {
                $registration->addMedia($this->athlete_photo->getRealPath())
                    ->usingName('athlete_photo')
                    ->toMediaCollection('athlete_photo');
            }

            if ($this->aadhaar_front) {
                $registration->addMedia($this->aadhaar_front->getRealPath())
                    ->usingName('aadhaar_front')
                    ->toMediaCollection('aadhaar_front');
            }

            if ($this->aadhaar_back) {
                $registration->addMedia($this->aadhaar_back->getRealPath())
                    ->usingName('aadhaar_back')
                    ->toMediaCollection('aadhaar_back');
            }

            if ($this->fitness_certificate) {
                $registration->addMedia($this->fitness_certificate->getRealPath())
                    ->usingName('fitness_certificate')
                    ->toMediaCollection('fitness_certificate');
            }

            if ($this->signature) {
                $registration->addMedia($this->signature->getRealPath())
                    ->usingName('signature')
                    ->toMediaCollection('signature');
            }

            if ($this->birth_certificate) {
                $registration->addMedia($this->birth_certificate->getRealPath())
                    ->usingName('birth_certificate')
                    ->toMediaCollection('birth_certificate');
            }

            if ($this->passport_pages) {
                $registration->addMedia($this->passport_pages->getRealPath())
                    ->usingName('passport_pages')
                    ->toMediaCollection('passport_pages');
            }

            if ($this->voter_card) {
                $registration->addMedia($this->voter_card->getRealPath())
                    ->usingName('voter_card')
                    ->toMediaCollection('voter_card');
            }

            if ($this->athlete_signature) {
                $registration->addMedia($this->athlete_signature->getRealPath())
                    ->usingName('athlete_signature')
                    ->toMediaCollection('athlete_signature');
            }

            if ($this->parent_signature) {
                $registration->addMedia($this->parent_signature->getRealPath())
                    ->usingName('parent_signature')
                    ->toMediaCollection('parent_signature');
            }
        });

        session()->flash('success', 'Athlete Registration Submitted Successfully.');

        return redirect()->route('admin.registrations');
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('livewire.athletes-management.create', [
            'teams' => Team::where('is_active', 1)->get(),
            'tournaments' => Tournament::where('status', 'registration_open')->get(),
        ]);
    }
}