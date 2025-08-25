<?php

namespace App\Http\Controllers;

use App\Http\Requests\saveEmployerRequest;
use App\Http\Requests\UpdateEmployerRequest;
use App\Models\Departement;
use App\Models\Employer;
use Exception;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
    public function index()
    {
        $employers = Employer::with('departement')->paginate(10);
        return view('employers.index', compact('employers'));
    }
    public function create()
    {
        $departements = Departement::all();
        return view('employers.create', compact('departements'));
    }
    public function edit(Employer $employer)
    {
        //dd($employer);
        $departements = Departement::all();
        return view('employers.edit', compact('employer', 'departements'));
    }
    //  public function edit($id)
    // {
    //     $employer = Employer::findOrFail($id);
    //     $departements = Departement::all();
    //     return view('employers.edit', compact('employer', 'departements'));
    // }
    public function store(saveEmployerRequest $request)
    {
        try {
            $query = Employer::create($request->all());
            if ($query) {
                return redirect()->route('employer.index')->with('success_message', 'Employer ajouté');
            }
        } catch (Exception $e) {
            dd($e);
        }
    }
    public function update(UpdateEmployerRequest $request, $id)
    {
        // Enregistrer un nouveau departement
        try {
            $employer =  Employer::findOrFail($id);

            $employer->nom = $request->nom; // le nouveau nom de l'employe provient de se qui provient du formulaire
            $employer->prenom = $request->prenom;
            $employer->email = $request->email;
            $employer->contact = $request->nom;
            $employer->departement_id = $request->departement_id;
            $employer->montant_journalier = $request->montant_journalier;
            $employer->update();

            return redirect()->route('employer.index')->with('success_message', 'Employé mis a jour');
        } catch (Exception $e) {
            dd($e);
        }
    }
    public function delete($id)
    {
        // Supprimer un employé
        try {
            $employer =  Employer::findOrFail($id);

            $employer->delete();

            return redirect()->route('employer.index')->with('success_message', 'Employé supprimé avec success');
        } catch (Exception $e) {
            dd($e);
        }
    }
}