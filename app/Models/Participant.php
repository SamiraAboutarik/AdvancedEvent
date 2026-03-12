<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Participant extends Model
{
        use HasFactory;
    protected $fillable = [
        'nomPart',
        'prenomPart',
        'sexePart',
        'telPart',
        'emailPart'
    ];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }
}