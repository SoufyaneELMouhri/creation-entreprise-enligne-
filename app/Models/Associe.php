<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Associe extends Model
{
    use HasFactory;

    protected $fillable = [
        'creation_societe_id',
        'nom',
        'prenom',
        'type_piece',
        'numero_piece',
        'file',
        'type',
    ];

    public function creationSociete()
    {
        return $this->belongsTo(CreationSociete::class);
    }
}
