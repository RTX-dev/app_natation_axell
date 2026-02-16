<?php

namespace App\Http\Controllers;
use App\Http\Requests\AdresseRequest;
use App\Models\Adresse;
use Illuminate\Support\Facades\Log;

class AdresseController extends Controller
{
    public function formAjoutAdresse()
    {
        return view('ajout-adresse');
    }

    public function ajoutAdresse(AdresseRequest $request)
    {
        try {
            Adresse::create($request->validated());

            return redirect()->route('adresses.create')
                ->with('success', 'Adresse ajoutée avec succès !');

        } catch(\Exception $exception) {
            Log::error($exception->getMessage());

            return redirect()->route('adresses.create')
                ->with('error', 'Erreur lors de l\'ajout de l\'adresse !')
                ->withInput();
        }
    }
}