<?php

namespace App\Livewire\Master;

use Livewire\Component;
use App\Models\Sport;
use App\Models\FightCategorie;
use App\Models\WeightCategorie;
use App\Models\HeightCategorie;

class FightMaster extends Component
{
    // Dropdown selections
    public $sport_id;
    public $fight_category_id;
    public $weight_category_id;
    public $weight_name;
    public $min_weight;
    public $max_weight;

    // Form fields
    public $fight_name;
    public $height_name;
    public $min_height;
    public $max_height;

    // Data collections
    public $sports = [];
    public $fightCategories = [];
    public $weightCategories = [];
    public $heightCategories = [];

    public function mount()
    {
        $this->sports = Sport::orderBy('name')->get();
    }

    /*
    |--------------------------------------------------------------------------
    | DEPENDENT DROPDOWNS
    |--------------------------------------------------------------------------
    */

    public function updatedSportId($value)
    {
        $this->fightCategories = FightCategorie::where('sport_id', $value)->orderBy('name')->get();
        $this->fight_category_id = null;
        $this->weightCategories = [];
        $this->heightCategories = [];
    }

    public function updatedFightCategoryId($value)
    {
        $this->weightCategories = WeightCategorie::where('fight_category_id', $value)->orderBy('name')->get();
        $this->weight_category_id = null;
        $this->heightCategories = [];
    }

    public function updatedWeightCategoryId($value)
    {
        $this->heightCategories = HeightCategorie::where('weight_category_id', $value)->orderBy('name')->get();
    }

    /*
    |--------------------------------------------------------------------------
    | STORE METHODS
    |--------------------------------------------------------------------------
    */

    public function saveFightCategory()
    {
        $this->validate([
            'sport_id' => 'required',
            'fight_name' => 'required'
        ]);

        FightCategorie::create([
            'sport_id' => $this->sport_id,
            'name' => $this->fight_name,
            'is_active' => 1,
        ]);

        $this->fight_name = null;
        $this->updatedSportId($this->sport_id);
        session()->flash('success', 'Fight Category Created Successfully');
    }

    public function saveWeightCategory()
    {
        $this->validate([
            'fight_category_id' => 'required',
            'weight_name' => 'required',
            'min_weight' => 'required|numeric',
            'max_weight' => 'required|numeric|gt:min_weight',
        ]);

        WeightCategorie::create([
            'sport_id' => FightCategorie::find($this->fight_category_id)->sport_id,
            'fight_category_id' => $this->fight_category_id,
            'name' => $this->weight_name,
            'min_weight' => $this->min_weight,
            'max_weight' => $this->max_weight,
            'is_active' => 1,
        ]);

        // Reset fields
        $this->weight_name = null;
        $this->min_weight = null;
        $this->max_weight = null;

        $this->updatedFightCategoryId($this->fight_category_id);

        session()->flash('success', 'Weight Category Created Successfully');
    }

    public function saveHeightCategory()
    {
        $this->validate([
            'weight_category_id' => 'required',
            'height_name' => 'required',
            'min_height' => 'required|numeric',
            'max_height' => 'required|numeric|gt:min_height',
        ]);

        $weight = WeightCategorie::find($this->weight_category_id);

        HeightCategorie::create([
            'sport_id' => $weight->sport_id,
            'weight_category_id' => $this->weight_category_id,
            'name' => $this->height_name,
            'min_height' => $this->min_height,
            'max_height' => $this->max_height,
            'is_active' => 1,
        ]);

        // Reset
        $this->height_name = null;
        $this->min_height = null;
        $this->max_height = null;

        $this->updatedWeightCategoryId($this->weight_category_id);

        session()->flash('success', 'Height Category Created Successfully');
    }

    public function render()
    {
        return view('livewire.master.fight-master');
    }
}