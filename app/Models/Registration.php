<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Registration extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'tournament_id',
        'team_id', // new
        'athlete_status', // new
        'sport_id', // new
        'athlete_id',
        'fight_category',
        'weight_category',
        'height_category',
        'tshirt_size',
        'meal_preference',
        'status',
        'submitted_by',
        'submitted_at',
        'approved_by',
        'approved_at',

        'tshirt_size',
        'extra_tshirt_qty',
        'extra_tshirt_size',
        'athlete_meal_preference',
        'extra_meal_veg_qty',
        'extra_meal_nonveg_qty',
        'meal_preference',
        'extra_meal_qty',
        'mobile_no',
        'whatsapp_no',
        'email',
        'emergency_contact',
        'emergency_person_name',
        'emergency_relationship'
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function athlete()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function sport()
    {
        return $this->belongsTo(Sport::class, 'sport_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function fight_category_name()
    {
        return $this->belongsTo(FightCategorie::class, 'fight_category');
    }

    public function height_category_name()
    {
        return $this->belongsTo(HeightCategorie::class, 'height_category');
    }

    public function weight_category_name()
    {
        return $this->belongsTo(WeightCategorie::class, 'weight_category');
    }

}
