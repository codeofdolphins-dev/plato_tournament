<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class BanList extends Model
{
    protected $fillable = [
        'athlete_id',
        'license_no',
        'govt_id_no',
        'full_name',
        'tournament_id',
        'reason',
        'ban_start_date',
        'ban_end_date',
        'is_active',
        'banned_by',
    ];

    protected $casts = [
        'ban_start_date' => 'date',
        'ban_end_date'   => 'date',
        'is_active'      => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function athlete()
    {
        return $this->belongsTo(User::class, 'athlete_id');
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function bannedBy()
    {
        return $this->belongsTo(User::class, 'banned_by');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCurrent(Builder $query)
    {
        return $query->where(function ($q) {
            $q->whereNull('ban_start_date')
              ->orWhere('ban_start_date', '<=', now());
        })
        ->where(function ($q) {
            $q->whereNull('ban_end_date')
              ->orWhere('ban_end_date', '>=', now());
        });
    }
}
