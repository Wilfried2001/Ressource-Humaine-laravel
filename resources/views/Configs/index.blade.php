@extends('layouts.template')

@section('content')
    @if (session('success_message'))
        <div class="alert alert-success">
            {{ session('success_message') }}
        </div>
    @endif

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Configurations</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Liste des configurations</h6>
            <a href="{{ route('configurations.create') }}" class="btn btn-success btn-icon-split">
                {{-- <span class="icon text-white-50">
                    <i class="fas fa-check"></i>
                </span> --}}
                <span class="text">Nouvelle Configuration</span>
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Valeur</th>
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

                        @forelse ($allConfigurations as $allConfiguration)
                            <tr>
                                <td>{{$allConfiguration->id}}</td>
                                <td>
                                     @if ($allConfiguration->type  == 'PAYMENT_DATE')
                                    Date mensuelle de paiement
                                @endif
                                @if ($allConfiguration->type  == 'APP_NAME')
                                    Nom de l'application
                                @endif
                                @if ($allConfiguration->type  == 'DEVELOPPER_NAME')
                                    Equipe de developpement
                                @endif
                                </td>
                               
                                <td>{{$allConfiguration->value}}
                                    @if ($allConfiguration->type == 'PAYMENT_DATE')
                                    de chaque mois
                                    @endif 
                                </td>

                                <td><a href="{{route('configurations.edit', $allConfiguration->id)}}"
                                        class="btn btn-warning btn-icon-split">
                                        {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                        <span class="text">Modifier</span>
                                    </a>
                                    <a href="{{route('configurations.delete', $allConfiguration->id)}}"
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
                                <td colspan="4">Aucune Configuration trouvée</td>
                            </tr>
                        @endforelse


                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <nav class="app-pagination">
        {{$allConfigurations->links()}}
    </nav>

@endsection