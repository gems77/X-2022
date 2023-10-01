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
      <div class="container p-4" >
        <div class="row">
            <form action="{{ route('createOeuvre') }}" method="POST" class="p-4" style="border:2px solid black">
                @csrf
                @method('POST')
            
                <div class="form-group row p-3">
                    <label for="nom" class="col-lg-4 col-form-label">Nom de l'œuvre <span class="text-danger">*</span></label>
                    <div class="col-lg-4">
                        <input type="text" class="form-control" id="nom" name="nom" required>
                    </div>
                </div>
            
                <div class="form-group row p-3">
                    <label for="description" class="col-lg-4 col-form-label">Description <span class="text-danger">*</span></label>
                    <div class="col-lg-4">
                        <textarea class="form-control" id="description" name="description" required></textarea>
                    </div>
                </div>
            
                <div class="form-group row p-3">
                    <label for="annee" class="col-lg-4 col-form-label">Année <span class="text-info">(Optionnel)</span></label>
                    <div class="col-lg-6">
                        <input type="number" class="form-control" id="annee" name="annee">
                    </div>
                </div>
            
                <div class="form-group row p-3">
                    <label for="idArtiste" class="col-lg-4 col-form-label">Auteur <span class="text-info">(Optionnel)</span></label>
                    <div class="col-lg-6">
                        <select class="form-control" id="idArtiste" name="idArtiste">
                            <option selected disabled>Choisir un Auteur</option>
                            @foreach ($artistes as $artiste)
                                <option value="{{ $artiste->idArtistes }}">{{ $artiste->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            
                <div class="form-group row p-3">
                    <label for="idCategorie" class="col-lg-4 col-form-label">Catégorie <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                        <select class="form-control" id="idCategorie" name="idCategorie" required>
                            <option selected disabled>Choisir une categorie</option>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->idCategorie }}">{{ $categorie->nomCategorie }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            
                <center>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </center>
            
                @if(session('success'))
                    <script>
                        swal({
                            title: "Succès!",
                            text: "Oeuvre ajoutée avec succès",
                            icon: "success",
                            button: "OK",
                        });
                    </script>
                @endif
            </form>
            
        </div>
      </div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>
</html>
