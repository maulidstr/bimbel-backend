<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function paketTryoutCreated()
    {
        return $this->hasMany(PaketTryout::class, 'created_by');
    }

    public function paketSoalCreated()
    {
        return $this->hasMany(PaketSoal::class, 'dibuat_oleh');
    }

    public function feedbackGiven()
    {
        return $this->hasMany(Feedback::class, 'admin_id');
    }
}