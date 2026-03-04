<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeightCategorie extends Model
{
    protected $fillable = [
        'sport_id',
        'weight_category_id',
        'name',
        'min_height',
        'max_height',
        'is_active',
    ];
    public function weightCategory()
    {
        return $this->belongsTo(WeightCategorie::class);
    }
}
