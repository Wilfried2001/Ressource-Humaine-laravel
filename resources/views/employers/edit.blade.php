@extends('layouts.template')

@section('content')

<div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Formulaire de modification d'un employé</h5>
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{route('employer.update', $employer->id)}}" >
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="Email" class="form-label">Departement</label>
                                <select class="form-control" name="departement_id" id="departement_id" required>
                                    <option value=""></option>
                                    @foreach ($departements as $departement )
                                        <option value="{{$departement->id}}" {{ $employer->departement_id === $departement->id ? 'selected' : '' }} >{{$departement->name}}</option>
                                    @endforeach
                                </select>
                                @error('departement_id')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" value="{{$employer->nom}}" class="form-control" name="nom" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Entrer le nom" required >
                                @error('nom')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="prenom"  class="form-label">Prenom</label>
                                <input type="text"value="{{$employer->prenom}}" class="form-control" name="prenom" id="exampleInputPassword1" placeholder="Entrer le prenom" required >
                                @error('prenom')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" value="{{$employer->email}}" class="form-control" id="exampleInputPassword1" placeholder="Entre votre Email" name="email" required >
                                @error('email')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="contact" class="form-label">Contact</label>
                                <input type="text" value="{{$employer->contact}}" class="form-control" id="exampleInputPassword1" placeholder="Entre votre Contact" name="contact" required >
                                @error('contact')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="montant_journalier" class="form-label">Montant Journalier</label>
                                <input type="number"value="{{$employer->montant_journalier}}" class="form-control" id="exampleInputPassword1" placeholder="Entre le Montant journalier" name="montant_journalier" required >
                                 @error('montant_journalier')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                             
                
                            <button type="submit" class="btn btn-primary">Mettre a jour</button>
                        </form>
                    </div>
                </div>             
            </div>
        </div>
    </div>
@endsection