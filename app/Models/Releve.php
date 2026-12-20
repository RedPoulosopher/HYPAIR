<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Releve extends Model
{
    protected $table = 'controller_releves';
    protected $fillable = [
        'controller_id', 'local_id', 'user_uid', 'user_card', 'justificatif',
        'heure_scan', 'heure_sortie', 'heure_retour',
    ];

    protected $casts = [
        'heure_scan' => 'datetime',
        'heure_sortie' => 'datetime',
        'heure_retour' => 'datetime',
    ];

    public function controllerAcces()
    {
        return $this->belongsTo(ControllerAcces::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_uid');
    }
}
