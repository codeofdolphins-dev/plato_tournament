<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'user_code',
        'first_name',
        'middle_name',
        'last_name',
        'user_name',
        'status',

        'mobile_no',
        'email',
        'email_verified_at',
        'alt_ph',

        'dob',
        'country_id',
        'state_id',
        'city_id',
        'district',
        'pincode',

        'address',
        'password',
        'full_name',

        'license_no',
        'create_date',
        'created_by',
        'last_modified_by',
        'last_modified_date',
        'is_active',
        'last_login_at',
        'remember_token',

        'created_at',
        'updated_at',
        'team_id',
        'sex',
        'govt_id_type',
        'govt_id_no',
        'banned',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Full Name Accessor */
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    /** A user may have a customer profile */
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function team()
    {
        return $this->hasOne(Team::class, 'team_head_id');
    }
}
