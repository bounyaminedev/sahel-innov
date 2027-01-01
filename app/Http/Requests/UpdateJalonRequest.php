<?php

namespace App\Http\Requests;

use App\Models\Projet;
use Illuminate\Foundation\Http\FormRequest;

class UpdateJalonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $projet = $this->route('projet');

        return $this->user() !== null
            && $projet instanceof Projet
            && $this->user()->can('gererJalons', $projet);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:200', 'regex:/\S/'],
            'echeance' => ['nullable', 'date'],
        ];
    }

    /**
     * Messages de validation en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre du jalon est obligatoire.',
            'titre.string' => 'Le titre du jalon doit être une chaîne de caractères.',
            'titre.max' => 'Le titre du jalon ne doit pas dépasser 200 caractères.',
            'titre.regex' => 'Le titre du jalon ne peut pas être vide.',
            'echeance.date' => "L'échéance doit être une date valide.",
        ];
    }
}
