<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdresseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'numero_de_rue' => 'required|alpha_num',
            'nom_de_voie' => 'required',
            'regex:/^[\pL\s\-0-9]+$/u|max:39',
            'code_postal' => 'required|alpha_num',
            'commune' => 'required|alpha_num',
            'complement_adresse' => 'nullable|alpha_num',
        ];
    }
}
