<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeDistance extends Model
{
    protected $table = 'controller_demandes_distance';
    protected $fillable = ['controller_id', 'user_uid', 'justificatif', 'traitee_at'];
    protected $casts = ['traitee_at' => 'datetime'];

    public function badgeuse()
    {
        return $this->belongsTo(ControllerAcces::class);
    }
}
