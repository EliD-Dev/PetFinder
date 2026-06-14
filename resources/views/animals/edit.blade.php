<x-layouts.app :title="'Modifier ' . $animal->name">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/animals.css') }}">
        <style>
            .animal-form-container {
                max-width: 800px;
                margin: 0 auto;
            }

            .animal-form {
                background: var(--color-bg-secondary);
                border-radius: var(--radius-lg);
                padding: 2rem;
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

            .photo-preview {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
                margin-top: 1rem;
            }

            .photo-preview img {
                width: 100px;
                height: 100px;
                object-fit: cover;
                border-radius: var(--radius-md);
            }

            .current-photos {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
                margin-bottom: 1rem;
            }

            .current-photo {
                position: relative;
            }

            .current-photo img {
                width: 100px;
                height: 100px;
                object-fit: cover;
                border-radius: var(--radius-md);
            }
        </style>
    @endpush

    <section class="section">
        <div class="container animal-form-container">
            <a href="{{ route('animals.show', $animal) }}" class="back-link mb-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Retour à la fiche
            </a>

            <div class="animal-form">
                <h1 class="mb-xl">Modifier {{ $animal->name }}</h1>

                @if ($errors->any())
                    <div class="alert alert-danger mb-lg">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Basic Info -->
                    <div class="form-section">
                        <h3 class="form-section-title">Informations de base</h3>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="name" class="form-label">Nom de l'animal *</label>
                                <input type="text" id="name" name="name" class="form-input"
                                    value="{{ old('name', $animal->name) }}" required>
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-group">
                                <label for="species" class="form-label">Espèce *</label>
                                <select id="species" name="species" class="form-select" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="dog" {{ old('species', $animal->species) == 'dog' ? 'selected' : '' }}>
                                        Chien</option>
                                    <option value="cat" {{ old('species', $animal->species) == 'cat' ? 'selected' : '' }}>
                                        Chat</option>
                                    <option value="bird" {{ old('species', $animal->species) == 'bird' ? 'selected' : '' }}>Oiseau</option>
                                    <option value="rabbit" {{ old('species', $animal->species) == 'rabbit' ? 'selected' : '' }}>Lapin</option>
                                    <option value="rodent" {{ old('species', $animal->species) == 'rodent' ? 'selected' : '' }}>Rongeur</option>
                                    <option value="other" {{ old('species', $animal->species) == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('species')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="breed" class="form-label">Race</label>
                                <input type="text" id="breed" name="breed" class="form-input"
                                    value="{{ old('breed', $animal->breed) }}">
                            </div>

                            <div class="form-group">
                                <label for="gender" class="form-label">Genre *</label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="male" {{ old('gender', $animal->gender) == 'male' ? 'selected' : '' }}>
                                        Mâle</option>
                                    <option value="female" {{ old('gender', $animal->gender) == 'female' ? 'selected' : '' }}>Femelle</option>
                                    <option value="unknown" {{ old('gender', $animal->gender) == 'unknown' ? 'selected' : '' }}>Inconnu</option>
                                </select>
                                @error('gender')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-3">
                            <div class="form-group">
                                <label for="age_years" class="form-label">Âge (années)</label>
                                <input type="number" id="age_years" name="age_years" class="form-input" min="0"
                                    value="{{ old('age_years', $animal->age_years ?? 0) }}">
                            </div>

                            <div class="form-group">
                                <label for="age_months" class="form-label">Âge (mois)</label>
                                <input type="number" id="age_months" name="age_months" class="form-input" min="0"
                                    max="11" value="{{ old('age_months', $animal->age_months ?? 0) }}">
                            </div>

                            <div class="form-group">
                                <label for="size" class="form-label">Taille</label>
                                <select id="size" name="size" class="form-select">
                                    <option value="">Sélectionnez...</option>
                                    <option value="small" {{ old('size', $animal->size) == 'small' ? 'selected' : '' }}>
                                        Petit</option>
                                    <option value="medium" {{ old('size', $animal->size) == 'medium' ? 'selected' : '' }}>
                                        Moyen</option>
                                    <option value="large" {{ old('size', $animal->size) == 'large' ? 'selected' : '' }}>
                                        Grand</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="color" class="form-label">Couleur / Motif</label>
                            <select id="color" name="color" class="form-select">
                                <option value="">Sélectionnez...</option>
                                @foreach(['Noir', 'Blanc', 'Gris', 'Marron', 'Roux', 'Beige', 'Crème', 'Tigré', 'Tacheté', 'Bicolore', 'Tricolore', 'Noir et blanc', 'Noir et feu', 'Bringé', 'Merle', 'Écaille de tortue', 'Autre'] as $color)
                                    <option value="{{ $color }}" {{ old('color', $animal->color) == $color ? 'selected' : '' }}>{{ $color }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="form-section">
                        <h3 class="form-section-title">Statut</h3>

                        <div class="form-group">
                            <label for="status" class="form-label">Statut de l'animal *</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="adoptable" {{ old('status', $animal->status) == 'adoptable' ? 'selected' : '' }}>À adopter</option>
                                <option value="adopted" {{ old('status', $animal->status) == 'adopted' ? 'selected' : '' }}>Adopté</option>
                                <option value="lost" {{ old('status', $animal->status) == 'lost' ? 'selected' : '' }}>
                                    Perdu</option>
                                <option value="found" {{ old('status', $animal->status) == 'found' ? 'selected' : '' }}>
                                    Trouvé</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-section">
                        <h3 class="form-section-title">Description</h3>

                        <div class="form-group">
                            <label for="description" class="form-label">Description de l'animal *</label>
                            <textarea id="description" name="description" class="form-textarea" rows="4" required
                                placeholder="Décrivez le caractère, les habitudes, les besoins particuliers...">{{ old('description', $animal->description) }}</textarea>
                            @error('description')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-group">
                            <label for="distinctive_features" class="form-label">Signes distinctifs</label>
                            <textarea id="distinctive_features" name="distinctive_features" class="form-textarea"
                                rows="2"
                                placeholder="Taches, cicatrices, particularités...">{{ old('distinctive_features', $animal->distinctive_features) }}</textarea>
                        </div>
                    </div>

                    <!-- Health -->
                    <div class="form-section">
                        <h3 class="form-section-title">Santé</h3>

                        <div class="flex gap-md" style="flex-wrap: wrap;">
                            <label class="form-checkbox">
                                <input type="checkbox" name="is_sterilized" value="1" {{ old('is_sterilized', $animal->is_sterilized) ? 'checked' : '' }}>
                                <span class="checkbox-custom"><svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg></span>
                                <span>Stérilisé(e)</span>
                            </label>

                            <label class="form-checkbox">
                                <input type="checkbox" name="is_vaccinated" value="1" {{ old('is_vaccinated', $animal->is_vaccinated) ? 'checked' : '' }}>
                                <span class="checkbox-custom"><svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg></span>
                                <span>Vacciné(e)</span>
                            </label>

                            <label class="form-checkbox">
                                <input type="checkbox" name="is_microchipped" value="1" {{ old('is_microchipped', $animal->is_microchipped) ? 'checked' : '' }}>
                                <span class="checkbox-custom"><svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg></span>
                                <span>Pucé(e)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Photos -->
                    <div class="form-section">
                        <h3 class="form-section-title">Photos</h3>

                        @if($animal->photos && count($animal->photos) > 0)
                            <p class="form-label">Photos actuelles :</p>
                            <div class="image-preview-grid mb-lg">
                                @foreach($animal->photos as $index => $photo)
                                    <div class="image-preview-item current-image">
                                        <img src="{{ asset('storage/' . $photo) }}" alt="Photo {{ $index + 1 }}">
                                        <span class="image-label">Actuelle</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="form-group">
                            <label class="form-label">Remplacer les photos</label>
                            <div class="file-upload-area" id="photo-upload-area">
                                <input type="file" id="photos" name="photos[]" accept="image/*" multiple>
                                <svg class="file-upload-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                    <circle cx="9" cy="9" r="2" />
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                </svg>
                                <p class="file-upload-text"><strong>Cliquez pour sélectionner</strong> ou
                                    glissez-déposez</p>
                                <p class="file-upload-hint">Laissez vide pour conserver les photos actuelles</p>
                            </div>
                            <div id="photo-preview" class="image-preview-grid"></div>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="form-section">
                        <h3 class="form-section-title">Localisation</h3>

                        <div class="form-group">
                            <label for="location_description" class="form-label">Ville / Région</label>
                            <input type="text" id="location_description" name="location_description" class="form-input"
                                value="{{ old('location_description', $animal->location_description) }}"
                                placeholder="Ex: Paris, Lyon...">
                        </div>
                    </div>

                    <div class="flex gap-md">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                            </svg>
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('animals.show', $animal) }}" class="btn btn-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>