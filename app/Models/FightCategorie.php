<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FightCategorie extends Model
{
    protected $fillable = [
        'sport_id',
        'name',
        'is_active',
    ];
    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function weightCategories()
    {
        return $this->hasMany(WeightCategorie::class);
    }

    public function heightCategories()
    {
        return $this->hasMany(HeightCategorie::class);
    }
}
