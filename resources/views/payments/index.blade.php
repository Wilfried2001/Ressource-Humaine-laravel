@extends('layouts.template')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Paiement</h1>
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
        <h6 class="m-0 font-weight-bold text-primary">Liste des Paiements</h6>

        @if ($isPaymentDate)
        <a href="{{ route('payment.init') }}" class="btn btn-success btn-icon-split">
            {{-- <span class="icon text-white-50">
                    <i class="fas fa-check"></i>
                </span> --}}
            <span class="text">Lancer les paiements</span>
        </a>
        @endif

    </div>
    @if (!$isPaymentDate)

    <div class="alert alert-warning">
        Vous ne pouvez pas effectué de paiement maintenant veuillez patienter la date de paiement
    </div>
    @endif

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Employé</th>
                        <th>Montant Payé</th>
                        <th>Date de transaction</th>
                        <th>Mois</th>
                        <th>Année</th>
                        <th>Status</th>
                        <th></th>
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

                    @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->reference }}</td>
                        <td>{{ $payment->employer->nom }}
                            {{ $payment->employer->prenom }}
                        </td>
                        <td>{{ $payment->amount }}</td>
                        <td> {{ date('d-m-Y', strtotime($payment->done_time)) }} </td>
                        <td>{{ $payment->month }}</td>
                        <td>{{ $payment->year }}</td>
                        <td> <button class="btn-success btn-sm">
                                {{ $payment->status }}
                            </button> </td>
                        <!-- <td><a 
                                class="btn btn-warning btn-icon-split">
                                {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                <span class="text">Modifier</span>
                            </a>
                            <a 
                                class="btn btn-danger btn-icon-split">
                                {{-- <span class="icon text-white-50">
                                            <i class="fas fa-check"></i>
                                        </span> --}}
                                <span class="text">Supprimer</span>
                            </a> -->
                        </td>
                        <td>
                            <a href="{{ route('payment.download', $payment->id) }}">
                                <i class="fa fa-download"></i>
                            </a>
                        </td>
                    </tr>
                    @empty

                    <tr>
                        <td colspan="8" class="text-center">Aucun paiement effectué</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<nav class="app-pagination">
    {{$payments->links()}}
</nav>

@endsection