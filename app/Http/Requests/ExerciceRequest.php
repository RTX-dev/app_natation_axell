<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExerciceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autorise tout le monde à utiliser la requête
    }

    public function rules(): array
    {
        return [
            'nom_programme' => 'required|string|max:255',
            'nom_athlete'   => 'required|string|max:255',
            'duree'         => 'nullable|integer|min:1',
            'date_debut'    => 'required|date',
            'date_fin'      => 'required|date|after_or_equal:date_debut',
            'type_exercice' => 'required|string|max:100',
            'objectifs'     => 'required|string',
            'notes'         => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nom_programme.required' => 'Le nom du programme est obligatoire.',
            'nom_athlete.required'   => 'Le nom de l’athlète est obligatoire.',
            'duree.integer'          => 'La durée doit être un nombre.',
            'date_debut.required'    => 'La date de début est obligatoire.',
            'date_fin.after_or_equal'=> 'La date de fin doit être après ou égale à la date de début.',
            'type_exercice.required' => 'Le type d’exercice est obligatoire.',
            'objectifs.required'     => 'Les objectifs doivent être renseignés.',
        ];
    }
}
