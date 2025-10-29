<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'prenom', 'nom', 'poste', 'service', 'date_embauche',
        'type_contrat', 'contact',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        // 'email_verified_at' => 'datetime',
        // 'password' => 'hashed',
        'date_embauche' => 'date',
    ];

    public function conges()
    {
        return $this->hasMany(Conges::class);
    }

    public function pointages()
    {
        return $this->hasMany(Pointages::class);
    }
}
