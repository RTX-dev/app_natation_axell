<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdresseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_rue' => 'required|string|max:10|regex:/^[0-9]+[\s\-]?[a-zA-Z]*$/',
            'nom_voie' => 'required|regex:/^[\pL\s\-0-9]+$/u|max:39',
            'code_postal' => 'required|regex:/^\d{5}$/',
            'commune' => 'required|regex:/^[\pL\s\-]+$/u',
            'complement_adresse' => 'nullable|max:255',
        ];
    }
}
