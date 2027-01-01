<?php

namespace App\Http\Requests;

use App\Models\Projet;
use Illuminate\Foundation\Http\FormRequest;

class RejectProjetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $projet = $this->route('projet');

        return $this->user() !== null
            && $projet instanceof Projet
            && $this->user()->can('examiner', $projet);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'motif_rejet' => ['required', 'string', 'regex:/\S/'],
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
            'motif_rejet.required' => 'Le motif de rejet est obligatoire.',
            'motif_rejet.string' => 'Le motif de rejet doit être une chaîne de caractères.',
            'motif_rejet.regex' => 'Le motif de rejet ne peut pas être vide.',
        ];
    }
}
