<x-layouts.app :title="'Demande d\'adoption - ' . $animal->name">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/animals.css') }}">
        <style>
            .adoption-form-container {
                max-width: 800px;
                margin: 0 auto;
            }

            .adoption-animal-preview {
                display: flex;
                gap: 1.5rem;
                background: var(--color-bg-secondary);
                border-radius: var(--radius-lg);
                padding: 1.5rem;
                margin-bottom: 2rem;
            }

            .adoption-animal-preview img {
                width: 150px;
                height: 150px;
                object-fit: cover;
                border-radius: var(--radius-md);
            }

            .adoption-animal-info h2 {
                margin: 0 0 0.5rem;
                color: var(--color-text);
            }

            .adoption-animal-info p {
                margin: 0;
                color: var(--color-text-muted);
            }

            .adoption-form {
                background: var(--color-bg-secondary);
                border-radius: var(--radius-lg);
                padding: 2rem;
            }

            .adoption-form h3 {
                margin: 0 0 1.5rem;
                color: var(--color-text);
            }

            .form-section {
                margin-bottom: 2rem;
            }

            .form-section-title {
                font-size: 1.1rem;
                font-weight: 600;
                color: var(--color-text);
                margin-bottom: 1rem;
                padding-bottom: 0.5rem;
                border-bottom: 1px solid var(--color-border);
            }
        </style>
    @endpush

    <section class="section">
        <div class="container adoption-form-container">
            <a href="{{ route('animals.show', $animal) }}" class="back-link mb-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Retour à la fiche de {{ $animal->name }}
            </a>

            <!-- Animal Preview -->
            <div class="adoption-animal-preview">
                <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name }}">
                <div class="adoption-animal-info">
                    <h2>{{ $animal->name }}</h2>
                    <p>{{ $animal->species_label }} · {{ $animal->breed }}</p>
                    <p>{{ $animal->age_display }} · {{ $animal->gender_label }}</p>
                    @if($animal->shelter)
                        <p class="mt-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" style="vertical-align: middle;">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            </svg>
                            {{ $animal->shelter->name }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Adoption Form -->
            <div class="adoption-form">
                <h3>Formulaire de demande d'adoption</h3>

                @if(session('error'))
                    <div class="alert alert-danger mb-lg">{{ session('error') }}</div>
                @endif

                <form action="{{ route('adoptions.store', $animal) }}" method="POST">
                    @csrf

                    <!-- Personal Information -->
                    <div class="form-section">
                        <h4 class="form-section-title">Vos informations</h4>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="full_name" class="form-label">Nom complet *</label>
                                <input type="text" id="full_name" name="full_name" class="form-input"
                                    value="{{ old('full_name', auth()->user()->name) }}" required>
                                @error('full_name')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Téléphone *</label>
                                <input type="tel" id="phone" name="phone" class="form-input"
                                    value="{{ old('phone', auth()->user()->phone) }}" required>
                                @error('phone')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" class="form-input"
                                value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="address" class="form-label">Adresse complète *</label>
                            <textarea id="address" name="address" class="form-textarea" rows="2"
                                required>{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Living Situation -->
                    <div class="form-section">
                        <h4 class="form-section-title">Situation de logement</h4>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="housing_type" class="form-label">Type de logement *</label>
                                <select id="housing_type" name="housing_type" class="form-select" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="house" {{ old('housing_type') == 'house' ? 'selected' : '' }}>Maison
                                    </option>
                                    <option value="apartment" {{ old('housing_type') == 'apartment' ? 'selected' : '' }}>
                                        Appartement</option>
                                    <option value="farm" {{ old('housing_type') == 'farm' ? 'selected' : '' }}>Ferme /
                                        Propriété rurale</option>
                                    <option value="other" {{ old('housing_type') == 'other' ? 'selected' : '' }}>Autre
                                    </option>
                                </select>
                                @error('housing_type')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Avez-vous un jardin/extérieur ? *</label>
                                <div class="flex gap-md mt-sm">
                                    <label class="form-radio">
                                        <input type="radio" name="has_garden" value="1" {{ old('has_garden') == '1' ? 'checked' : '' }} required>
                                        <span>Oui</span>
                                    </label>
                                    <label class="form-radio">
                                        <input type="radio" name="has_garden" value="0" {{ old('has_garden') == '0' ? 'checked' : '' }}>
                                        <span>Non</span>
                                    </label>
                                </div>
                                @error('has_garden')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Êtes-vous propriétaire ou locataire ? *</label>
                            <div class="flex gap-md mt-sm">
                                <label class="form-radio">
                                    <input type="radio" name="is_owner" value="1" {{ old('is_owner') == '1' ? 'checked' : '' }} required>
                                    <span>Propriétaire</span>
                                </label>
                                <label class="form-radio">
                                    <input type="radio" name="is_owner" value="0" {{ old('is_owner') == '0' ? 'checked' : '' }}>
                                    <span>Locataire</span>
                                </label>
                            </div>
                            @error('is_owner')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Experience -->
                    <div class="form-section">
                        <h4 class="form-section-title">Expérience avec les animaux</h4>

                        <div class="form-group">
                            <label class="form-label">Avez-vous déjà eu des animaux ? *</label>
                            <div class="flex gap-md mt-sm">
                                <label class="form-radio">
                                    <input type="radio" name="has_experience" value="1" {{ old('has_experience') == '1' ? 'checked' : '' }} required>
                                    <span>Oui</span>
                                </label>
                                <label class="form-radio">
                                    <input type="radio" name="has_experience" value="0" {{ old('has_experience') == '0' ? 'checked' : '' }}>
                                    <span>Non</span>
                                </label>
                            </div>
                            @error('has_experience')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Avez-vous d'autres animaux actuellement ?</label>
                            <div class="flex gap-md mt-sm">
                                <label class="form-radio">
                                    <input type="radio" name="has_other_pets" value="1" {{ old('has_other_pets') == '1' ? 'checked' : '' }}>
                                    <span>Oui</span>
                                </label>
                                <label class="form-radio">
                                    <input type="radio" name="has_other_pets" value="0" {{ old('has_other_pets', '0') == '0' ? 'checked' : '' }}>
                                    <span>Non</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="other_pets_details" class="form-label">Si oui, lesquels ?</label>
                            <input type="text" id="other_pets_details" name="other_pets_details" class="form-input"
                                value="{{ old('other_pets_details') }}"
                                placeholder="Ex: 1 chat de 3 ans, 1 chien de 5 ans">
                        </div>
                    </div>

                    <!-- Motivation -->
                    <div class="form-section">
                        <h4 class="form-section-title">Votre motivation</h4>

                        <div class="form-group">
                            <label for="motivation" class="form-label">Pourquoi souhaitez-vous adopter
                                {{ $animal->name }} ? *</label>
                            <textarea id="motivation" name="motivation" class="form-textarea" rows="4"
                                placeholder="Expliquez-nous pourquoi vous souhaitez adopter cet animal et ce que vous pouvez lui offrir..."
                                required>{{ old('motivation') }}</textarea>
                            @error('motivation')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="additional_notes" class="form-label">Informations complémentaires</label>
                            <textarea id="additional_notes" name="additional_notes" class="form-textarea" rows="3"
                                placeholder="Toute autre information que vous souhaitez nous communiquer...">{{ old('additional_notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Agreement -->
                    <div class="form-group mb-xl">
                        <label class="form-checkbox">
                            <input type="checkbox" name="agrees_terms" value="1" {{ old('agrees_terms') ? 'checked' : '' }} required>
                            <span>Je m'engage à prendre soin de l'animal et à respecter ses besoins. Je comprends qu'une
                                visite à domicile peut être effectuée avant validation de l'adoption. *</span>
                        </label>
                        @error('agrees_terms')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-md">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                            </svg>
                            Envoyer ma demande
                        </button>
                        <a href="{{ route('animals.show', $animal) }}" class="btn btn-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>