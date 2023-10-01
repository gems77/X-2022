<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oeuvre extends Model
{
    use HasFactory;
    protected $primaryKey = 'idOeuvres';
    protected $table = "oeuvres";
    protected $fillable =[
        "nom",
        "description",
        "annee",
        "idArtiste",
        "idCategorie"
    ];

    public function artiste()
    {
        return $this->belongsTo(Artiste::class, 'idArtiste',"idArtistes"); 
    }
    // public function artiste()
    // {
    //     return $this->belongsTo('App\Models\Artiste', 'idArtistes');
    // }
    
    public function categorie()
    {
        return $this->belongsTo(Categorie::class,'idCategorie','idCategorie'); 
    }
}
