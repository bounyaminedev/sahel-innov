<?php

namespace App\Http\Requests;

use App\Models\Projet;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMentorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $projet = $this->route('projet');

        return $this->user() !== null
            && $projet instanceof Projet
            && $this->user()->can('attribuerMentor', $projet);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mentor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_MENTOR),
            ],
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
            'mentor_id.required' => 'Le mentor est obligatoire.',
            'mentor_id.integer' => 'Le mentor sélectionné est invalide.',
            'mentor_id.exists' => 'Le mentor sélectionné est invalide.',
        ];
    }
}
