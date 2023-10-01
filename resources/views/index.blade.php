<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Tuto 2022</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Style-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Script-->
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    </head>
<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Gestion des oeuvrees</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                    <tr>
                                        <th>Oeuvre</th>
                                        <th>Auteur</th>
                                        <th>Annee</th>
                                        <th>Categorie</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($oeuvres as $oeuvre)
                                    <tr>
                                        <td>{{ $oeuvre->nom }}</td>
                                        <td>
                                            @if($oeuvre->artiste)
                                                {{ $oeuvre->artiste->nom }} {{ $oeuvre->artiste->prenom }}
                                            @else
                                                N/A
                                            @endif
                                        </td>                                        
                                        <td>{{ $oeuvre->annee }}</td>
                                        <td>{{ $oeuvre->categorie->nomCategorie }}</td>
                                    <td class="d-flex">
                                        <button type="submit"  class="btn btn-info"  data-toggle="modal" data-target="#mymodal{{$oeuvre ->idOeuvres}}" style="height:40px;color:white;">Supprimer</button>&nbsp;&nbsp;&nbsp;
                                       
                                        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#updateModal1{{$oeuvre ->idOeuvres}} ">Modifier</button>
                                        <!--Modal pour supprimer-->
                                        <div class="modal" id="mymodal{{$oeuvre->idOeuvres}}">
                                            <div class="modal-dialog">
                                              <div class="modal-content">
                                                <!-- Contenu du modal -->
                                                <div class="modal-header">
                                                  <h5 class="modal-title">Suppression</h5>
                                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{url("/".$oeuvre->idOeuvres)}}" method="POST">
                                                        @method('DELETE')
                                                        @csrf
                                                        <p>Voulez-vous vraiment supprimer cet oeuvre?</p>
                                                        <input type="hidden" name="id" value="{{ $oeuvre->idOeuvres}} ">
                                                        <button type="submit" class="btn btn-primary" style="height:40px;background-color:rgba(186, 17, 17, 0.637); border:0px solid rgba(168, 13, 13, 0.637); color:white;">Oui</button>&nbsp;&nbsp;&nbsp;
                                                        <button type="button" class="close btn btn-primary" data-dismiss="modal">Non</button>
                                                        @if(session('successs'))
                                                        <script>
                                                            swal({
                                                                title: "Succès!",
                                                                text: "Oeuvre supprimée avec succès",
                                                                icon: "success",
                                                                button: "OK",
                                                                });
                                                        </script>
                                                    @endif
                                                    </form>
                                                 </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Formulaire de modification -->
                    
                                            <div class="modal" id="updateModal1{{$oeuvre ->idOeuvres}}" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="updateModalLabel">Modifier l'oeuvre</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                        <form action="{{ url("/".$oeuvre ->idOeuvres) }}" method="POST">
                                                            @method('POST')
                                                            @csrf
                                                            <input type="hidden" name="id" value="{{$oeuvre ->idOeuvres}} ">
                                                            <div class="form-group row">
                                                                <label class="col-lg-4 col-form-label" for="Nom">Nom <span class="text-danger">*</span>
                                                                </label>
                                                                <div class="col-lg-6">
                                                                    <input type="text" class="form-control" value="{{$oeuvre ->nom}}" id="Nom" name="nom" placeholder="Entrez le nom.." required>
                                                                </div>
                                                            </div>
                    
                                                            <div class="form-group row">
                                                                <label class="col-lg-4 col-form-label" for="Prenom">Description(s) <span class="text-danger">*</span>
                                                                </label>
                                                                <div class="col-lg-6">
                                                                    <input type="text" class="form-control" value="{{$oeuvre ->description}}" id="Prenom" name="description" required placeholder="Entrez le(s) prénom(s)..">
                                                                </div>
                                                            </div>
                    
                                                            <div class="form-group row">
                                                                <label class="col-lg-4 col-form-label" for="age">Annee<span class="text-danger">*</span>
                                                                </label>
                                                                <div class="col-lg-6">
                                                                    <input type="number" class="form-control" value="{{$oeuvre ->annee}}" id="age" name="annee" placeholder="Entrez l'annee">
                                                                </div>
                                                            </div>
                    
                                                            <div class="form-group row">
                                                                <label class="col-lg-4 col-form-label" for="sexe-prof">Auteur<span class="text-danger">*</span>
                                                                </label>
                                                                <div class="col-lg-6">
                                                                    <select class="form-control" id="sexe-prof" name="idArtiste" required>
                                                                        <option selected disabled>Choisir un Auteur</option>
                                                                        @foreach ($artistes as $artiste)
                                                                            <option value="{{ $artiste->idArtistes }}">{{ $artiste->prenom }} {{ $artiste->nom }}</option>
                                                                        @endforeach
                                                                        {{-- <option value="{{$oeuvre ->idArtiste}}">{{$oeuvre->artiste->nom}} {{$oeuvre->artiste->prenom}}</option> --}}
                                                                    </select>
                                                                </div>
                                                            </div>
                    
                                                            <div class="form-group row">
                                                                <label class="col-lg-4 col-form-label" for="sexe-prof">Categorie<span class="text-danger">*</span>
                                                                </label>
                                                                <div class="col-lg-6">
                                                                    <select class="form-control" id="sexe-prof" name="idCategorie" required>
                                                                        <option selected disabled>Choisir une categorie</option>
                                                                        @foreach ($categories as $categorie)
                                                                            <option value="{{ $categorie->idCategorie }}">{{ $categorie->nomCategorie }}</option>
                                                                        @endforeach
                                                                       
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <button type="submit" class="btn btn-primary" name="modifier">Modifier</button>
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                            @if(session('success'))
                                                            <script>
                                                                swal({
                                                                    title: "Succès!",
                                                                    text: "Oeuvre modifiée avec succès",
                                                                    icon: "success",
                                                                    button: "OK",
                                                                    });
                                                            </script>
                                                        @endif
                                                        </form>
                                                        </div>
                    
                                                        <div class="modal-footer">
                    
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    </td>
                                </tr>
                                 @endforeach  
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Oeuvre</th>
                                        <th>Auteur</th>
                                        <th>Annéé</th>
                                        <th>Categorie</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>