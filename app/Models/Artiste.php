<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artiste extends Model
{
    use HasFactory;
    protected $primaryKey = 'idArtistes';
    protected $table = "artistes";
    protected $fillable =[
        "nom",
        "prenom",
        "telephone"
    ];
}
