@extends('layouts.template')

@section('content')

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Formulaire de modification d'un Administrateur</h5>
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{route('administrateur.update', $user->id)}}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom De L'administrateur</label>
                                <input type="text" class="form-control" name="name" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Entrer le nom" required
                                    value="{{$user->name}}">
                                @error('name')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email De L'administrateur</label>
                                <input type="text" class="form-control" name="email" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Entrer l'email" required
                                    value="{{$user->email}}">
                                @error('name')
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