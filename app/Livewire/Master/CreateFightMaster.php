<?php

namespace App\Livewire\Master;

use Livewire\Component;
use App\Models\Sport;
use App\Models\FightCategorie;
use App\Models\WeightCategorie;
use App\Models\HeightCategorie;
use App\Traits\WithSweetAlert;

class CreateFightMaster extends Component
{
    
    use WithSweetAlert;
    public $sports = [];
    public $fightCategories = [];
    public $weightCategories = [];
    public $heightCategories = [];

    public $sport_id;

    public $fight_category_id;
    public $weight_category_id;
    public $height_category_id;

    public $fight_name;
    public $weight_name;
    public $height_name;

    public $min_weight;
    public $max_weight;

    public $min_height;
    public $max_height;

    public $isNewFight = false;
    public $isNewWeight = false;
    public $isNewHeight = false;

    public function mount()
    {
        $this->sports = Sport::orderBy('name')->get();
    }

    /*
    |--------------------------------------------------------------------------
    | SPORT CHANGE
    |--------------------------------------------------------------------------
    */

    public function updatedSportId()
    {
        $this->fightCategories =
            FightCategorie::where('sport_id',$this->sport_id)->get();

        $this->fight_category_id = null;
        $this->weightCategories = [];
        $this->heightCategories = [];

        $this->isNewFight = false;
        $this->isNewWeight = false;
        $this->isNewHeight = false;
    }

    /*
    |--------------------------------------------------------------------------
    | FIGHT CHANGE
    |--------------------------------------------------------------------------
    */

    public function updatedFightCategoryId($value)
    {
        if($value == 'new')
        {
            $this->isNewFight = true;
            $this->isNewWeight = true;
            $this->isNewHeight = true;

            $this->weightCategories = [];
            $this->heightCategories = [];
        }
        else
        {
            $this->isNewFight = false;

            $this->weightCategories =
                WeightCategorie::where('fight_category_id',$value)->get();

            $this->isNewWeight = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | WEIGHT CHANGE
    |--------------------------------------------------------------------------
    */

    public function updatedWeightCategoryId($value)
    {
        if($value == 'new')
        {
            $this->isNewWeight = true;
            $this->isNewHeight = true;

            $this->heightCategories = [];
        }
        else
        {
            $this->isNewWeight = false;

            $this->heightCategories =
                HeightCategorie::where('weight_category_id',$value)->get();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STORE DATA
    |--------------------------------------------------------------------------
    */

    public function saveData()
    {
        /* CREATE FIGHT */

        if($this->isNewFight)
        {
            $fight = FightCategorie::create([
                'sport_id' => $this->sport_id,
                'name' => $this->fight_name,
                'is_active'=>1
            ]);

            $this->fight_category_id = $fight->id;
        }

        /* CREATE WEIGHT */

        if($this->isNewWeight)
        {
            $weight = WeightCategorie::create([
                'sport_id'=>$this->sport_id,
                'fight_category_id'=>$this->fight_category_id,
                'name'=>$this->weight_name,
                'min_weight'=>$this->min_weight,
                'max_weight'=>$this->max_weight,
                'is_active'=>1
            ]);

            $this->weight_category_id = $weight->id;
        }

        /* CREATE HEIGHT */

        if($this->isNewHeight)
        {
            HeightCategorie::create([
                'sport_id'=>$this->sport_id,
                'weight_category_id'=>$this->weight_category_id,
                'name'=>$this->height_name,
                'min_height'=>$this->min_height,
                'max_height'=>$this->max_height,
                'is_active'=>1
            ]);
        }

         $this->toast('Success', 'Fight Master Created Successfully!', 'success');

        $this->reset([
            'fight_name',
            'weight_name',
            'height_name',
            'min_weight',
            'max_weight',
            'min_height',
            'max_height'
        ]);
    }

    public function render()
    {
        return view('livewire.master.fight-master-create');
    }
}