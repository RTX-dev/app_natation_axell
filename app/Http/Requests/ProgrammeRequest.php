<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class ProgrammeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'titre' => 'required|string|max:255',
            'date_debut'    => 'required|date',
            'date_fin'      => 'required|date|after_or_equal:date_debut',
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le nom du programme est obligatoire.',
            'date_debut.required'    => 'La date de début est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être après ou égale à la date de début.',
        ];
    }
}
