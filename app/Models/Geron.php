<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Geron extends Model
{
    protected $fillable = [
        'creation_societe_id',
        'nom',
        'prenom',
        'type_piece',
        'numero_piece',
        'file',
    ];

    public function creationSociete()
    {
        return $this->belongsTo(CreationSociete::class);
    }
}
