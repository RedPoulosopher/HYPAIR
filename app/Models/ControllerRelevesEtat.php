<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControllerRelevesEtat extends Model
{
    use HasFactory;

    protected $table = 'controller_releves_etat';

    protected $fillable = [
        'controller_id',
        'ouverture',
        'is_key_inside',
        'online',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'ouverture' => 'boolean',
        'is_key_inside' => 'boolean',
        'online' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function controller(): BelongsTo
    {
        return $this->belongsTo(ControllerAcces::class, 'controller_id');
    }
}
