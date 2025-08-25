<?php

namespace App\Http\Controllers;

use App\Models\Configuration;
use App\Models\Departement;
use App\Models\Employer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function dashboard(){
        $totalDepartements = Departement::all()->count();
        $totalEmployes = Employer::all()->count();
        $totalAdmins = User::all()->count();

        $defaultPaymentDate = null; // on initialise le defaultPaiement a null
        $paymentNotification = ""; // on initialise le paymentNotification en une chaine vide

        $currentDate = Carbon::now()->day; // on crée une variable $currentDate qui contient la date du jour en nombre
        

        // $appName = Configuration::where('type', 'APP_NAME')->first();
        //dd($currentDate);
        $defaultPaymentDateQuery = Configuration::where('type', 'PAYMENT_DATE' )->first(); // on recupere la premiere configuration de type PAYMENT_DATE qu'on stocke dans le $defaultPaiementDateQuery
        //dd($defaultPaymentDateQuery);
        if($defaultPaymentDateQuery){ // si la configuration de type PAYMENT_DATE existe 
            $defaultPaymentDate = $defaultPaymentDateQuery->value; // on prends le champ valeur de cette configuration que l'on mets dans la variable $defaultPaiementDate
            $convertedPaymentDate = intval($defaultPaymentDate); // puis on convertit cette valeur en un entier et on le stocke dans la variable  $convertedPaymentDate
            //dd($defaultPaymentDate);
            if($currentDate < $convertedPaymentDate){ // ici on compare la date du jour et la date de paiement de la Bd
                $paymentNotification = "Le paiement doit avoir lieu le" .$defaultPaymentDate." de ce mois";  // si la date du jour est inferieur a la date de paiement on fais ceci 
            }else{ // sinon 
                $nextMonth = Carbon::now()->addMonth(); // on stocke le mois suivant dans la variable $nextMonth
                $nextMonthName = $nextMonth->format('F'); // sa stock le mois sur le format F dans la variable $nextMonthName
                //dd($nextMonth);
                $paymentNotification = "Le paiement doit avoir lieu le ". $defaultPaymentDate. " du mois de ". $nextMonthName; // puis sa affiche la notification avec le $nextMonthName 
            }
        }
        
        return view('app.dashboard', compact('totalDepartements', 'totalEmployes','totalAdmins', 'paymentNotification')); // compact permet d'envoyé la variable a notre vue
    }
}