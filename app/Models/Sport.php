<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    public function fightCategories()
    {
        return $this->hasMany(FightCategorie::class);
    }
}
