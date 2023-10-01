<?php

namespace App\Http\Controllers;
use App\Models\Oeuvre;
use App\Models\Artiste;
use App\Models\Categorie;
use Illuminate\Http\Request;

class museeController extends Controller
{
    //
    public function store(Request $request){
        //  dd($request->all());
        $valide = $request->validate([
            'nom' => 'required|string',
            'description' => 'required|string',
            'annee' => 'nullable|date',
            'idArtiste' => 'nullable|integer',
            'idCategorie' => 'required|integer',
        ]);
        if($valide){
            $oeuvre = new Oeuvre();
            $oeuvre->nom=$request->nom;
            $oeuvre->description=$request->description;
            $oeuvre->annee=$request->annee;
            $oeuvre->idArtiste=$request->idArtiste;
            $oeuvre->idCategorie=$request->idCategorie;

            $categories = Categorie::all();
            $artistes = Artiste::all();

            $oeuvre->save();
            return view("create", compact('artistes', 'categories'))->with("success", "Oeuvre enregistrée avec succès");
            // return view("create" , compact('artistes','categories'))->with("success", "Oeuvre enregistrée avec succès");
        }

    }
    // public function aff(){
    //     return view('create');
    // }
    public function Read(Request $request){
        
        $oeuvres = Oeuvre::with('artiste', 'categorie')->get();
        $categories = Categorie::all();
        $artistes = Artiste::all();
            // dd($oeuvres);
          
        return view('index', compact('oeuvres','categories','artistes'));
    }
    public function index(Request $request){
        $categories = Categorie::all();
        $artistes = Artiste::all();

        return view('create', compact('categories','artistes'));
    }
    public function update(Request $request,String $idOeuvres)
    {
        $request->validate([
            'nom' => 'required|string',
            'description' => 'required|string',
            'annee' => 'nullable|date',
            'idArtiste' => 'nullable|integer',
            'idCategorie' => 'required|integer',
        ]);
    
        $oeuvre = Oeuvre::findOrFail($idOeuvres);
    
        $oeuvre->nom = $request->input('nom');
        $oeuvre->description = $request->input('description');
        $oeuvre->annee = $request->input('annee');
        $oeuvre->idArtiste = $request->input('idArtiste');
        $oeuvre->idCategorie = $request->input('idCategorie');
    
        $oeuvre->save();
    
        return redirect("/")->with('success', 'L\'œuvre a été mise à jour avec succès.');
    }
    
    public function Delete(Request $request, String $idOeuvres)
    {
        $oeuvre = Oeuvre::find($idOeuvres);
    
        if($oeuvre){
            $oeuvre->delete();
            return redirect("/")->with('successs', 'L\'oeuvre a été supprimée avec succès.');
        } else {
            return redirect("index")->with('error', 'L\'oeuvre n\'a pas pu être trouvée ou supprimée.');
        }
    }
    
}
