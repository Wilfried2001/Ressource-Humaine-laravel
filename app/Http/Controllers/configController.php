<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeConfigRequest;
use App\Http\Requests\updateConfigRequest;
use App\Models\Configuration;
use Exception;
use Illuminate\Http\Request;

class configController extends Controller
{
    public function index(){
        $allConfigurations = Configuration::latest()->paginate(10);
        return view('Configs.index', compact('allConfigurations'));
    }
    public function create(){
        return view('Configs.create');
    }
    public function store(storeConfigRequest $request){
        try{
            $configurations = new Configuration();
            
            $configurations->type = $request->type;
            $configurations->value = $request->value;

            $configurations->save();

            return redirect()->route('configurations')->with('success_message', 'Configuration ajouté');
            
        }catch(Exception $e){
            dd($e);
            throw new Exception("Erreur lors de l'enregistrement de la configuration");
        }
    }
    public function edit($id){
        $configuration = Configuration::findOrFail($id);
        return view('Configs.edit', compact('configuration'));
    }
    public function update( updateConfigRequest $request, $id){
        try{
            $configuration = Configuration::findOrFail($id);

            $configuration->value = $request->value;
            
            $configuration->update();

            return redirect()->route('configurations')->with('success_message', 'configuration modifié avec succes');
            
        }catch(Exception $e){
            dd($e);
        }
        
    }
      public function delete($id)
    {
        try {
            $configuration = Configuration::findOrFail($id);

            $configuration->delete();

            return redirect()->route('configurations')->with('success_message', 'configurations supprimé avec succes');
        } catch (Exception $e) {
            dd($e);
        }
    }
}