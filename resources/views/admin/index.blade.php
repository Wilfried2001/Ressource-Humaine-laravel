@extends('layouts.template')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Administrateurs</h1>
@if (session('success_message'))
<div class="alert alert-success">
    {{ session('success_message') }}
</div>
@endif
@if (session('error_message'))
<div class="alert alert-danger">
    {{ session('error_message') }}
</div>
@endif
<p class="mb-4"></a></p>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Liste des administrateurs</h6>
        <a href="{{ route('administrateur.create') }}" class="btn btn-success btn-icon-split">
            {{-- <span class="icon text-white-50">
                    <i class="fas fa-check"></i>
                </span> --}}
            <span class="text">Ajouter un administrateur</span>
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom Complet</th>
                        <th>Adresse Email</th>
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

                    @forelse ($admins as $admin)
                    <tr>
                        <td>{{$admin->id}}</td>
                        <td>{{$admin->name}}</td>
                        <td>{{$admin->email}}</td>
                        <td>
                            <!-- <a href="{{route('administrateur.edit', $admin->id)}}"
                                        class="btn btn-warning btn-icon-split">
                                        {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                        <span class="text">Modifier</span>
                                    </a> -->
                            <a href="{{route('administrateur.delete', $admin->id)}}"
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
                        <td colspan="2">Aucun administrateur ajoute</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<nav class="app-pagination">
    {{$admins->links()}}
</nav>

@endsection