@extends('layouts.template')

@section('content')
    @if (session('success_message'))
        <div class="alert alert-success">
            {{ session('success_message') }}
        </div>
    @endif
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Departements</h1>
    <p class="mb-4"></a></p>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste de departement</h6>
            <a href="{{ route('departement.create') }}" class="btn btn-success btn-icon-split">
                {{-- <span class="icon text-white-50">
                    <i class="fas fa-check"></i>
                </span> --}}
                <span class="text">Ajouter un Departement</span>
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    {{-- <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Prenom</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Salary</th>
                        </tr>
                    </tfoot> --}}
                    <tbody>

                        @forelse ($departements as $departement)
                            <tr>
                                <td>{{$departement->id}}</td>
                                <td>{{$departement->name}}</td>
                                <td><a href="{{route('departement.edit', $departement->id)}}"
                                        class="btn btn-warning btn-icon-split">
                                        {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                        <span class="text">Modifier</span>
                                    </a>
                                    <a href="{{route('departement.delete', $departement->id)}}"
                                        class="btn btn-danger btn-icon-split">
                                        {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                        <span class="text">Supprimer</span>
                                    </a>
                                </td>
                            </tr>
                        @empty

                            <tr>
                                <td colspan="2">Aucun departement ajoute</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <nav class="app-pagination">
        {{$departements->links()}}
    </nav>

@endsection