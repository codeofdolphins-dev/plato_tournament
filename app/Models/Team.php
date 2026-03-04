<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Team extends Model implements HasMedia
{
     use InteractsWithMedia;
    protected $fillable = [
        'name','country_id','state_id','city_id','district',
        'team_head_id','photo','signature','is_active'
    ];

    public function teamHead()
    {
        return $this->belongsTo(User::class, 'team_head_id');
    }

    public function athletes()
    {
        return $this->hasMany(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class,'country_id', 'id');
    }

    public function state()
    {
        return $this->belongsTo(State::class,'state_id', 'id');
    }

    public function city()
    {
        return $this->belongsTo(City::class,'city_id', 'id');
    }
}
