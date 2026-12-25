<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ControllerAcces extends Model
{
    use HasFactory;

    protected $table = 'controller_acces';

    protected $fillable = [
        'name',
        'token',
    ];

    /**
     * Entités associées à ce contrôleur d'accès.
     */
    public function entites(): BelongsToMany
    {
        return $this->belongsToMany(
            Entite::class,
            'entite_acces',
            'controller_id',
            'entite_uid',
            'id',
            'uid'
        );
    }

    /**
     * Utilisateurs autorisés à utiliser ce contrôleur.
     */

    public function releves()
    {
        return $this->hasMany(Releve::class,'controller_id','uid');
    }

    public function demandesDistance()
    {
        return $this->hasMany(DemandeDistance::class,'controller_id','uid');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_acces',
            'controller_id',
            'user_uid',
            'id',
            'uid'
        )->withPivot('add_by_user')->withTimestamps();
    }

    public function relevesEtat(): HasMany
    {
        return $this->hasMany(ControllerRelevesEtat::class, 'controller_id');
    }

    public function dernierReleve(): HasOne
    {
        return $this->hasOne(Releve::class, 'controller_id')->whereNotNull('heure_sortie')
                    ->latestOfMany();
    }

    public function dernierEtat(): HasOne
    {
        return $this->hasOne(ControllerRelevesEtat::class, 'controller_id')->latestOfMany();
    }
}
