@extends('layouts.template')

@section('content')

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Formulaire d'ajout d'une configuration</h5>
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{route('configurations.store')}}">
                            @csrf
                            @method('POST')
                            <div class="mb-3">
                                <label for="type" class="form-label">Type de la configuration</label>
                                <select class="form-control" name="type" id="type">
                                    '', '', '', ''
                                    <option value=""></option>
                                    <option value="PAYMENT_DATE">Date de paiement</option>
                                    <option value="APP_NAME">Nom de l'application</option>
                                    <option value="DEVELOPPER_NAME">Equipe de developpement</option>
                                    <option value="ANOTHER">Autres Options</option>
                                </select>
                                @error('type')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="value" class="form-label">Valeur</label>
                                <input type="text" class="form-control" name="value" id="value" aria-describedby="emailHelp"
                                    placeholder="Entrer la valeur" required value="{{old('value')}}">
                                @error('name')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection