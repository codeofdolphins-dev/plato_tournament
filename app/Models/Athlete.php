<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Athlete extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'license_no','team_id','full_name',
        'dob','sex','govt_id_type',
        'govt_id_no','banned'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
