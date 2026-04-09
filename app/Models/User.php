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
        "name",
        "email",
        "password",
        "status",
        "api_token",
    ];

    protected $hidden = [
        "password",
        "remember_token",
        "api_token",
    ];

    protected function casts(): array
    {
        return [
            "email_verified_at" => "datetime",
        ];
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function assignedIncidents()
    {
        return $this->hasMany(Incident::class, "assigned_to");
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getIsSuperAdminAttribute()
    {
        return $this->hasRole("super_admin");
    }

    public function getIsAdminAttribute()
    {
        return $this->hasRole("admin") || $this->hasRole("super_admin");
    }
}
