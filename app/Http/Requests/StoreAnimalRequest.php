<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnimalRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'max:255'],
            'species' => ['required', 'in:dog,cat,bird,rabbit,rodent,reptile,other'],
            'breed' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female,unknown'],
            'age_category' => ['nullable', 'string', 'max:50'],
            'age_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'age_months' => ['nullable', 'integer', 'min:0', 'max:11'],
            'color' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'in:small,medium,large'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'description' => ['nullable', 'string', 'max:5000'],
            'distinctive_features' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:lost,found,adoptable'],
            'is_sterilized' => ['nullable', 'boolean'],
            'is_vaccinated' => ['nullable', 'boolean'],
            'is_microchipped' => ['nullable', 'boolean'],
            'microchip_number' => ['nullable', 'string', 'max:50'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'max:5120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_description' => ['nullable', 'string', 'max:500'],
            'shelter_id' => ['nullable', 'exists:shelters,id'],
            'lost_at' => ['nullable', 'date', 'before_or_equal:today'],
            'found_at' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'species.required' => 'L\'espece est obligatoire.',
            'species.in' => 'L\'espece selectionnee n\'est pas valide.',
            'gender.required' => 'Le genre est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'photos.max' => 'Vous ne pouvez pas telecharger plus de 10 photos.',
            'photos.*.image' => 'Chaque fichier doit etre une image.',
            'photos.*.max' => 'Chaque image ne doit pas depasser 5 Mo.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'species' => 'espece',
            'breed' => 'race',
            'gender' => 'genre',
            'age_years' => 'age (annees)',
            'age_months' => 'age (mois)',
            'color' => 'couleur',
            'size' => 'taille',
            'weight' => 'poids',
            'description' => 'description',
            'status' => 'statut',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
        ];
    }
}
