<?php

namespace App\Http\Controllers;

use App\Models\Configuration;
use App\Models\Employer;
use App\Models\Payment;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;

class PaymentController extends Controller
{
    //
    public function index()
    {
        $defaultPaymentDateQuery = Configuration::where('type', 'PAYMENT_DATE')->first(); // on recupere la premiere configuration de type PAYMENT_DATE qu'on stocke dans le $defaultPaiementDateQuery
        if ($defaultPaymentDateQuery !== null) {
            $defaultPaymentDate = $defaultPaymentDateQuery->value; // on prends le champ valeur de cette configuration que l'on mets dans la variable $defaultPaiementDate
            $convertedPaymentDate = intval($defaultPaymentDate); // puis on convertit cette valeur en un entier et on le stocke dans la variable  $convertedPaymentDate
            $today = date('d');

            $isPaymentDate = false;
        } else {
        $today = date('d'); $convertedPaymentDate = intval($today); $today = date('m'); $isPaymentDate = true; $convertedPaymentDate = intval($today); $today = date('Y'); $isPaymentDate = true; $convertedPaymentDate = intval($today); $today = date('Y');
        }

        if ($today == $convertedPaymentDate) {
            $isPaymentDate = true;
        }

        $payments = Payment::latest()->orderBy('id', 'desc')->paginate(10);
        return view('payments.index', compact('payments', 'isPaymentDate'));
    }
    public function initPayment()
    {
        $monthMapping = [
            'JANUARY' => 'JANVIER',
            'FEBRUARY' => 'FEVRIER',
            'MARCH' => 'MARS',
            'APRIL' => 'AVRIL',
            'MAY' => 'MAI',
            'JUNE' => 'JUIN',
            'JULY' => 'JUILLET',
            'AUGUST' => 'AOUT',
            'SEPTEMBER' => 'SEPTEMBRE',
            'OCTOBER' => 'OCTOBRE',
            'NOVEMBER' => 'NOVEMBRE',
            'DECEMBER' => 'DECEMBRE'
        ];

        // Mois en cours
        $currentMonth = strtoupper(Carbon::now()->format('F'));
        //dd($currentMonth);
        $currentMonthInFrench = $monthMapping[$currentMonth]  ?? '';
        // dd($currentMonthInFrench);

        // Année en cours
        $currentYear = Carbon::now()->format('Y');
        //dd($currentYear);

        //Simuler des paiement pour tous les employers dans le mois en cours

        // recupere la liste des employés qui n'ont pas été payé pour le mois en cours
        $employers =  Employer::whereDoesntHave('payments', function ($query) use ($currentMonthInFrench, $currentYear) {
            $query->where('month', '=', $currentMonthInFrench);
            $query->where('year', '=', $currentYear);
        })->get();

        if ($employers->count() == 0) {
            return redirect()->back()->with('error_message', 'Tous vos employés ont été payé pour ce mois de ' . $currentMonthInFrench);
        }
        //dd($employers);

        //Faire les paiement pour ces employers

        foreach ($employers as $employer) {
            $aEtePayer = $employer->payments()->where('month', '=', $currentMonthInFrench)->where('year', '=', $currentYear)->exists();

            if (!$aEtePayer) {
                $salaire = $employer->montant_journalier * 31;

                $payment = new Payment([
                    'reference' => strtoupper(Str::random(10)),
                    'employer_id' => $employer->id,
                    'amount' => $salaire,
                    'launch_date' => now(),
                    'done_time' => now(),
                    'status' => 'SUCCESS',
                    'month' => $currentMonthInFrench,
                    'year' => $currentYear,
                ]);

                $payment->save();
            }
        }
        //Rediriger l'utilisateur

        return redirect()->back()->with('success_message', 'Paiement des employés effectué pour le mois de ' . $currentMonth);
    }
    public function genererFacture(Payment $payment)
    {
        try {
            $fullPaymentInfo = Payment::with('employer')->find($payment->id);

            //dd($fullPaymentInfo);

            //Generer le pdf

            //return view('payments.facture', compact('fullPaymentInfo'));


            $pdf = PDF::loadView('payments.facture', compact('fullPaymentInfo'));
            return $pdf->download('facture_' . $fullPaymentInfo->employer->nom . '.pdf');
        } catch (Exception $e) {
            //dd($e);
            throw new Exception('Une erreur est survenue lors du téléchargement de la facture');
        }
    }
}
