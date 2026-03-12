<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inscription extends Model
{
        use HasFactory;
    protected $fillable = [
        'dateInscription',
        'statutInscription',
        'participant_id',
        'evenement_id'
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }
}