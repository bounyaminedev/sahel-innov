<?php

namespace App\Http\Requests;

use App\Models\Projet;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommentaireRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $projet = $this->route('projet');

        return $this->user() !== null
            && $projet instanceof Projet
            && $this->user()->can('commenter', $projet);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'contenu' => ['required', 'string', 'regex:/\S/'],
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
            'contenu.required' => 'Le commentaire est obligatoire.',
            'contenu.string' => 'Le commentaire doit être une chaîne de caractères.',
            'contenu.regex' => 'Le commentaire ne peut pas être vide.',
        ];
    }
}
