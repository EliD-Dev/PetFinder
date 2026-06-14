<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdoptionRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'motivation' => ['required', 'string', 'min:50', 'max:5000'],
            'living_situation' => ['nullable', 'string', 'max:2000'],
            'has_garden' => ['nullable', 'boolean'],
            'has_other_pets' => ['nullable', 'boolean'],
            'other_pets_description' => ['nullable', 'string', 'max:1000'],
            'has_children' => ['nullable', 'boolean'],
            'experience_with_animals' => ['nullable', 'string', 'max:2000'],
            'housing_type' => ['nullable', 'in:apartment,house,farm'],
            'landlord_agreement' => ['nullable', 'boolean'],
            'veterinarian_info' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'motivation.required' => 'Veuillez expliquer votre motivation pour adopter cet animal.',
            'motivation.min' => 'Votre motivation doit contenir au moins 50 caracteres.',
            'motivation.max' => 'Votre motivation ne doit pas depasser 5000 caracteres.',
            'housing_type.in' => 'Le type de logement selectionne n\'est pas valide.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'motivation' => 'motivation',
            'living_situation' => 'situation de logement',
            'has_garden' => 'jardin',
            'has_other_pets' => 'autres animaux',
            'has_children' => 'enfants',
            'experience_with_animals' => 'experience avec les animaux',
            'housing_type' => 'type de logement',
            'landlord_agreement' => 'accord du proprietaire',
            'veterinarian_info' => 'veterinaire',
        ];
    }
}
