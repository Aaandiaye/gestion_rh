<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Pointage;
use App\Models\Conge;

class Employe extends Model
{
    protected $fillable = [
        'prenom',
        'nom',
        'poste',
        'service',
        'date_embauche',
        'type_contrat',
        'contact',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pointages()
    {
        return $this->hasMany(Pointages::class, 'user_id');
    }

    public function conges()
    {
        return $this->hasMany(Conges::class, 'user_id');
    }  
}
