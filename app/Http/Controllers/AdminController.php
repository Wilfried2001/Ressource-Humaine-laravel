<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeAdminRequest;
use App\Http\Requests\submitDefineAccessRequest;
use App\Http\Requests\updateAdminRequest;
use App\Models\ResetCodePassword;
use App\Models\User;
use App\Notifications\SendEmailToAdminAfterRegistrationNotification;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

class AdminController extends Controller
{
    //
    public function index()
    {
        $admins = User::paginate(10);
        return view("admin.index", compact('admins'));
    }
    public function create()
    {
        return view('admin.create');
    }
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    // Enregistrer un admin en BD et envoyer un mail
    public function store(storeAdminRequest $request)
    {
        try {
            // Logique de creation de compte  
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make('default');
            $user->save();

            // Envoyer un mail pour que l'utilisateur puisse confirmer son compte

            // Envoyer un code par email pour verification
            if ($user) {
                try {
                    ResetCodePassword::where('email', $user->email)->delete();
                    $code = rand(1000, 4000);

                    $data = [
                        'code' => $code,
                        'email' => $user->email
                    ];

                    ResetCodePassword::create($data);

                    Notification::route('mail', $user->email)->notify(new SendEmailToAdminAfterRegistrationNotification($code, $user->email)); // envoie du mail qui contient le code($code) et le mail de l'utilisateur ($user->email)

                    //Rediriger l'utilisateur sur une Url
                    return redirect()->route('administrateur.index')->with('success_message', 'Administrateur ajouté');
                } catch (Exception $e) {
                    dd($e);
                    throw new Exception("Une erreur est survenue lors de l'envoi de l'email");
                }
            }
        } catch (Exception $e) {
            dd($e);
            throw new Exception('Une erreur est survenue lors de la creation de ce compte');
        }
    }
    public function update(updateAdminRequest $request, $id)
    {
        // logique de mise a jour de compte
        try {
        } catch (Exception $e) {
            // dd($e);
            throw new Exception('Une erreur est survenue lors de la mise a jour des information de cet administrateur');
        }
    }
    public function delete(User $user)
    {
        try {
            // Logique de suppression

            //dd(Auth::user()->id );

            // L'admin connecté ne puisse pas supprimer son compte
            $connectedAdmin = Auth::user()->id;
            if ($connectedAdmin != $user->id) {
                $user->delete();
                return redirect()->route('administrateur.index')->with('success_message', 'administrateur supprimé avec succes');
            } else{
                return redirect()->back()->with('error_message', 'Vous ne pouvez pas supprimer votre compte');
            }
            
        } catch (Exception $e) {
            // dd($e);
            throw new  Exception('Une erreur est survenue lors de la suppression de cet administrateur');
        }
    }
    public function defineAccess($email)
    {
        // dd($email);
        $checkUserExist = User::where('email', $email)->first(); //on verifie d'abord si l'utilisateur existe dans la BD
        if ($checkUserExist) { // si l'utilisateur existe on renvoi la vue de de validation du code
            return view('auth.validate-account', compact('email'));
        } else { // sinon on renvoi la vue 404
            // Rediriger sur une route 404
        }
    }
    public function submitDefineAccess(submitDefineAccessRequest $request)
    {
        //dd($request);
        try {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $user->password = Hash::make($request->password);
                $user->email_verified_at = Carbon::now();
                $user->update();

                // Si la maj c'est faite correctement

                if ($user) {
                    ResetCodePassword::where('email', $user->email)->delete();
                }

                return redirect()->route('login')->with('success_message', 'Vos Acces ont été correctement defini');
            } else {
                //404
            }
        } catch (Exception $e) {
            dd($e);
        }
    }
}
