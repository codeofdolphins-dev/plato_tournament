<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeightCategorie extends Model
{
    protected $fillable = [
        'sport_id',
        'fight_category_id',
        'name',
        'min_weight',
        'max_weight',
        'is_active'
    ];
    public function fightCategory()
    {
        return $this->belongsTo(FightCategorie::class);
    }

    public function heightCategories()
    {
        return $this->hasMany(HeightCategorie::class);
    }
}
