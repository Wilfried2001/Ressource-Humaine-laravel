@extends('layouts.template')

@section('content')

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Formulaire de modification d'un departement</h5>
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{route('departement.update', $departement->id)}}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom Du departement</label>
                                <input type="text" class="form-control" name="name" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="Entrer le nom" required
                                    value="{{$departement->name}}">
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