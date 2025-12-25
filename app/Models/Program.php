<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'resolution', 
        'init_date', 
        'finish_date', 
        'designated_amount', 
        'realized_amount', 
        'status', 
        'trl_id', 
        'crl_id', 
        'ocde_id', 
        'principal_researcher', 
        'user_id' // Agregado para seguridad
    ];

    /**
     * Relación: El programa pertenece a un usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trl(): BelongsTo
    {
        return $this->belongsTo(Trl::class);
    }

    public function crl(): BelongsTo
    {
        return $this->belongsTo(Crl::class);
    }

    public function ocde(): BelongsTo
    {
        return $this->belongsTo(Ocde::class);
    }

    public function ods(): BelongsToMany
    {
        return $this->belongsToMany(Ods::class, 'program_ods');
    }
}