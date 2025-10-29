<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pointages extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'heure_arrivee',
        'heure_depart',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }
      public function employe()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    
}
