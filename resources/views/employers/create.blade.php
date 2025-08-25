@extends('layouts.template')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Formulaire d'ajout d'un employé</h5>
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('employer.store') }}">
                            @csrf
                            @method('POST')
                            <div class="mb-3">
                                <label for="Email" class="form-label">Departement</label>
                                <select class="form-control" name="departement_id" id="departement_id">
                                    <option value=""></option>
                                    @foreach ($departements as $departement)
                                        <option value="{{ $departement->id }}">{{ $departement->name }}</option>
                                    @endforeach
                                </select>
                                @error('departement_id')
                                    <div class="text-danger">{{ $message }} </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" value="{{ old('nom') }}" class="form-control" name="nom"
                                    id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Entrer le nom">
                                @error('nom')
                                    <div class="text-danger">{{ $message }} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="prenom" class="form-label">Prenom</label>
                                <input type="text" value="{{ old('prenom') }}" class="form-control" name="prenom"
                                    id="exampleInputPassword1" placeholder="Entrer le prenom">
                                @error('prenom')
                                    <div class="text-danger">{{ $message }} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" value="{{ old('email') }}" class="form-control"
                                    id="exampleInputPassword1" placeholder="Entre votre Email" name="email">
                                @error('email')
                                    <div class="text-danger">{{ $message }} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="contact" class="form-label">Contact</label>
                                <input type="text" value="{{ old('contact') }}" class="form-control"
                                    id="exampleInputPassword1" placeholder="Entre votre Contact" name="contact">
                                @error('contact')
                                    <div class="text-danger">{{ $message }} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="montant_journalier" class="form-label">Montant Journalier</label>
                                <input type="number" value="{{ old('montant_journalier') }}" class="form-control"
                                    id="exampleInputPassword1" placeholder="Entrer le Montant journalier"
                                    name="montant_journalier">
                                @error('montant_journalier')
                                    <div class="text-danger">{{ $message }} </div>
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
