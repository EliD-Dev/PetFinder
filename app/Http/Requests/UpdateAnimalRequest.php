<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnimalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $animal = $this->route('animal');
        return $this->user()->can('update', $animal);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:100'],
            'species' => ['sometimes', 'string', 'in:dog,cat,bird,rabbit,rodent,reptile,other'],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['sometimes', 'string', 'in:male,female,unknown'],
            'age_years' => ['nullable', 'integer', 'min:0', 'max:30'],
            'age_months' => ['nullable', 'integer', 'min:0', 'max:11'],
            'color' => ['nullable', 'string', 'max:100'],
            'size' => ['sometimes', 'string', 'in:small,medium,large'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'distinctive_features' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'string', 'in:lost,found,adoptable,adopted,reunited'],
            'is_sterilized' => ['boolean'],
            'is_vaccinated' => ['boolean'],
            'is_microchipped' => ['boolean'],
            'microchip_number' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_description' => ['nullable', 'string', 'max:255'],
            'shelter_id' => ['nullable', 'exists:shelters,id'],
            // Photo uploads (optional on update)
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'primary_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'species' => 'espece',
            'breed' => 'race',
            'gender' => 'sexe',
            'age_years' => 'age (annees)',
            'age_months' => 'age (mois)',
            'color' => 'couleur',
            'size' => 'taille',
            'weight' => 'poids',
            'description' => 'description',
            'distinctive_features' => 'signes distinctifs',
            'status' => 'statut',
            'photos' => 'photos',
            'primary_photo' => 'photo principale',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'photos.*.max' => 'Chaque photo ne doit pas depasser 5 Mo.',
            'photos.*.mimes' => 'Les photos doivent etre au format JPEG, PNG ou WebP.',
            'primary_photo.max' => 'La photo principale ne doit pas depasser 5 Mo.',
        ];
    }
}
