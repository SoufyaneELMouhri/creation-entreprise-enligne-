<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreationSociete extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'activite_principale',
        'activites',
        'societe1',
        'societe2',
        'societe3',
        'total_parents',
        'description',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function associes()
    {
        return $this->hasMany(Associe::class);
    }
}
