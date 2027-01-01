<?php

namespace App\Http\Requests;

use App\Models\Projet;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProjetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $projet = $this->route('projet');

        return $this->user() !== null
            && $projet instanceof Projet
            && $this->user()->can('update', $projet);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:200'],
            'resume' => ['required', 'string'],
            'equipe' => ['required', 'string'],
            'domaine_id' => ['required', 'integer', 'exists:domaines,id'],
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
            'titre.required' => 'Le titre est obligatoire.',
            'titre.string' => 'Le titre doit être une chaîne de caractères.',
            'titre.max' => 'Le titre ne doit pas dépasser 200 caractères.',
            'resume.required' => 'Le résumé est obligatoire.',
            'resume.string' => 'Le résumé doit être une chaîne de caractères.',
            'equipe.required' => "L'équipe est obligatoire.",
            'equipe.string' => "L'équipe doit être une chaîne de caractères.",
            'domaine_id.required' => 'Le domaine est obligatoire.',
            'domaine_id.integer' => 'Le domaine sélectionné est invalide.',
            'domaine_id.exists' => 'Le domaine sélectionné est invalide.',
        ];
    }
}
