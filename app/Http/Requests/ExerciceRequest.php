<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExerciceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom_exercice'  => 'required|string|max:255',
            'duree'         => 'nullable|integer|min:1',
            'date_debut'    => 'nullable|date',
            'date_fin'      => 'nullable|date|after_or_equal:date_debut',
            'type_exercice' => 'required|string|max:100',
            'objectifs'     => 'nullable|string',
            'notes'         => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nom_programme.required' => 'Le nom du programme est obligatoire.',
            'duree.integer'          => 'La durée doit être un nombre.',
            'type_exercice.required' => 'Le type d’exercice est obligatoire.',
            'objectifs'              => 'Les objectifs doivent être renseignés.',
        ];
    }
}
