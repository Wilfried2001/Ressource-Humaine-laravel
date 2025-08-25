@extends('layouts.template')

@section('content')

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Formulaire de modification d'une configuration</h5>
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{route('configurations.update', $configuration->id)}}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label type="text" class="form-control" name="type" id="exampleInputEmail1"
                                    aria-describedby="emailHelp">{{$configuration->type}}</label>
                                @error('type')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="value" class="form-label">Valeur</label>
                                <input type="text" class="form-control" name="value" id="value" aria-describedby="emailHelp"
                                    placeholder="Entrer la valeur" required value="{{$configuration->value}}">
                                @error('name')
                                    <div class="text-danger">{{$message}} </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Mettre a jour </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection