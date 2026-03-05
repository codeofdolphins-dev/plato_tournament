<?php

namespace App\Livewire\Master;

use Livewire\Component;
use App\Models\Sport;
use App\Models\FightCategorie;
use App\Models\WeightCategorie;
use App\Models\HeightCategorie;
use App\Traits\WithSweetAlert;

class EditFightMaster extends Component
{
    use WithSweetAlert;
    public $fightId;

    public $sport_id;
    public $fight_category_id;
    public $weight_category_id;
    public $height_category_id;

    public $fight_name;

    public $weight_name;
    public $min_weight;
    public $max_weight;

    public $height_name;
    public $min_height;
    public $max_height;

    public $sports = [];
    public $fightCategories = [];
    public $weightCategories = [];
    public $heightCategories = [];

    public function mount($id)
    {
        $this->fightId = $id;

        $fight = FightCategorie::findOrFail($id);

        $this->sport_id = $fight->sport_id;
        $this->fight_category_id = $fight->id;
        $this->fight_name = $fight->name;

        $this->sports = Sport::orderBy('name')->get();

        $this->fightCategories = FightCategorie::where('sport_id',$this->sport_id)->get();

        $this->weightCategories = WeightCategorie::where('fight_category_id',$this->fight_category_id)->get();
    }


    public function updatedSportId($value)
    {
        $this->fightCategories = FightCategorie::where('sport_id',$value)->get();

        $this->fight_category_id = null;
        $this->weightCategories = [];
        $this->heightCategories = [];
    }

    public function updatedFightCategoryId($value)
    {
        $this->weightCategories = WeightCategorie::where('fight_category_id',$value)->get();

        $this->weight_category_id = null;
        $this->heightCategories = [];
    }

    public function updatedWeightCategoryId($value)
    {
        $weight = WeightCategorie::find($value);
        if ($weight) {
            $this->weight_name = $weight->name;
            $this->min_weight = $weight->min_weight;
            $this->max_weight = $weight->max_weight;
        }
        $this->heightCategories = HeightCategorie::where('weight_category_id',$value)->get();
    }

    public function updatedHeightCategoryId($value)
    {
        $height = HeightCategorie::find($value);

        if ($height) {
            $this->height_name = $height->name;
            $this->min_height = $height->min_height;
            $this->max_height = $height->max_height;
        }
    }


    public function updateFightCategory()
    {
        $this->validate([
            'sport_id'=>'required',
            'fight_name'=>'required'
        ]);

        $fight = FightCategorie::find($this->fight_category_id);
        $fight->update([
            'sport_id' => $this->sport_id,
            'name' => $this->fight_name
        ]);
        $this->fightCategories = FightCategorie::where('sport_id', $this->sport_id)->orderBy('name')->get();

        $this->toast('Success', 'Fight Category Updated Successfully!', 'success');
    }

    public function updateWeightCategory()
    {
        $this->validate([
            'weight_category_id'=>'required',
            'weight_name'=>'required',
            'min_weight'=>'required|numeric',
            'max_weight'=>'required|numeric|gt:min_weight'
        ]);

        WeightCategorie::find($this->weight_category_id)->update([
            'name'=>$this->weight_name,
            'min_weight'=>$this->min_weight,
            'max_weight'=>$this->max_weight
        ]);

        $this->updatedFightCategoryId($this->fight_category_id);
        $this->toast('Success', 'Weight Category Updated Successfully', 'success');
    }


    public function updateHeightCategory()
    {
        $this->validate([
            'height_category_id' => 'required',
            'height_name' => 'required',
            'min_height' => 'required|numeric',
            'max_height' => 'required|numeric|gt:min_height',
        ]);

        $height = HeightCategorie::find($this->height_category_id);

        if ($height) {
            $height->update([
                'name' => $this->height_name,
                'min_height' => $this->min_height,
                'max_height' => $this->max_height
            ]);
        }

        $this->updatedWeightCategoryId($this->weight_category_id);

        $this->toast('Success', 'Height Category Updated Successfully!', 'success');
    }

    public function render()
    {
        return view('livewire.master.fight-master-edit');
    }
}