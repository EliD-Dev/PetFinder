<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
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
            'type' => ['required', 'in:lost,found,sighting'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'event_date' => ['required', 'date', 'before_or_equal:today'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_public' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:5120'],
            'animal_id' => ['nullable', 'exists:animals,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Le type de signalement est obligatoire.',
            'type.in' => 'Le type de signalement n\'est pas valide.',
            'title.required' => 'Le titre est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'latitude.required' => 'Veuillez selectionner un emplacement sur la carte.',
            'longitude.required' => 'Veuillez selectionner un emplacement sur la carte.',
            'event_date.required' => 'La date de l\'evenement est obligatoire.',
            'event_date.before_or_equal' => 'La date ne peut pas etre dans le futur.',
            'photos.max' => 'Vous ne pouvez pas telecharger plus de 5 photos.',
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
            'type' => 'type',
            'title' => 'titre',
            'description' => 'description',
            'latitude' => 'emplacement',
            'longitude' => 'emplacement',
            'event_date' => 'date',
            'contact_name' => 'nom de contact',
            'contact_phone' => 'telephone',
            'contact_email' => 'email',
        ];
    }
}
