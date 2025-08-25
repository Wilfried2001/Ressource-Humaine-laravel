@extends('layouts.template')

@section('content')
@if (session('success_message'))
<div class="alert alert-success">
    {{ session('success_message') }}
</div>
@endif

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Employers</h1>
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Liste d'employe</h6>
        <a href="{{ route('employer.create') }}" class="btn btn-success btn-icon-split">
            {{-- <span class="icon text-white-50">
                    <i class="fas fa-check"></i>
                </span> --}}
            <span class="text">Ajouter un Employe</span>
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Departement</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Salary</th>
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

                    @forelse ($employers as $employer)
                    <tr>
                        <td>{{$employer->id}}</td>
                        <td>{{$employer->departement->name}}</td> <!-- $employer a une relation qui s'appelle departement et departement a un champ qui s'appelle name -->
                        <td>{{$employer->nom}}</td>
                        <td>{{$employer->prenom}}</td>
                        <td>{{$employer->email}}</td>
                        <td>{{$employer->contact}}</td>
                        <td>{{$employer->montant_journalier * 31 }}</td>
                        <td><a href="{{route('employer.edit', $employer->id)}}"
                                class="btn btn-warning btn-icon-split">
                                {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                <span class="text">Modifier</span>
                            </a>
                            <a href="{{route('employer.delete', $employer->id)}}"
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
                        <td colspan="8">Aucun employe ajoute</td>
                    </tr>
                    @endforelse


                </tbody>
            </table>
        </div>
    </div>
</div>
<nav class="app-pagination">
    {{$employers->links()}}
</nav>

@endsection
