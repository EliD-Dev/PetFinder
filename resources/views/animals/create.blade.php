<x-layouts.app title="Proposer un animal à l'adoption">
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
        </style>
    @endpush

    <section class="section">
        <div class="container animal-form-container">
            <a href="{{ route('animals.adoptable') }}" class="back-link mb-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Retour aux animaux
            </a>

            <div class="animal-form">
                <h1 class="mb-xl">Proposer un animal à l'adoption</h1>

                @if ($errors->any())
                    <div class="alert alert-danger mb-lg">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('animals.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Basic Info -->
                    <div class="form-section">
                        <h3 class="form-section-title">Informations de base</h3>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="name" class="form-label">Nom de l'animal *</label>
                                <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}"
                                    required>
                                @error('name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-group">
                                <label for="species" class="form-label">Espèce *</label>
                                <select id="species" name="species" class="form-select" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="dog" {{ old('species') == 'dog' ? 'selected' : '' }}>Chien</option>
                                    <option value="cat" {{ old('species') == 'cat' ? 'selected' : '' }}>Chat</option>
                                    <option value="bird" {{ old('species') == 'bird' ? 'selected' : '' }}>Oiseau</option>
                                    <option value="rabbit" {{ old('species') == 'rabbit' ? 'selected' : '' }}>Lapin
                                    </option>
                                    <option value="rodent" {{ old('species') == 'rodent' ? 'selected' : '' }}>Rongeur
                                    </option>
                                    <option value="other" {{ old('species') == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('species')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label for="breed" class="form-label">Race</label>
                                <input type="text" id="breed" name="breed" class="form-input"
                                    value="{{ old('breed') }}">
                            </div>

                            <div class="form-group">
                                <label for="gender" class="form-label">Genre *</label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Mâle</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Femelle
                                    </option>
                                    <option value="unknown" {{ old('gender') == 'unknown' ? 'selected' : '' }}>Inconnu
                                    </option>
                                </select>
                                @error('gender')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-3">
                            <div class="form-group">
                                <label for="age_years" class="form-label">Âge (années)</label>
                                <input type="number" id="age_years" name="age_years" class="form-input" min="0"
                                    value="{{ old('age_years', 0) }}">
                            </div>

                            <div class="form-group">
                                <label for="age_months" class="form-label">Âge (mois)</label>
                                <input type="number" id="age_months" name="age_months" class="form-input" min="0"
                                    max="11" value="{{ old('age_months', 0) }}">
                            </div>

                            <div class="form-group">
                                <label for="size" class="form-label">Taille</label>
                                <select id="size" name="size" class="form-select">
                                    <option value="">Sélectionnez...</option>
                                    <option value="small" {{ old('size') == 'small' ? 'selected' : '' }}>Petit</option>
                                    <option value="medium" {{ old('size') == 'medium' ? 'selected' : '' }}>Moyen</option>
                                    <option value="large" {{ old('size') == 'large' ? 'selected' : '' }}>Grand</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="color" class="form-label">Couleur / Motif</label>
                            <select id="color" name="color" class="form-select">
                                <option value="">Sélectionnez...</option>
                                <option value="Noir" {{ old('color') == 'Noir' ? 'selected' : '' }}>Noir</option>
                                <option value="Blanc" {{ old('color') == 'Blanc' ? 'selected' : '' }}>Blanc</option>
                                <option value="Gris" {{ old('color') == 'Gris' ? 'selected' : '' }}>Gris</option>
                                <option value="Marron" {{ old('color') == 'Marron' ? 'selected' : '' }}>Marron</option>
                                <option value="Roux" {{ old('color') == 'Roux' ? 'selected' : '' }}>Roux</option>
                                <option value="Beige" {{ old('color') == 'Beige' ? 'selected' : '' }}>Beige</option>
                                <option value="Crème" {{ old('color') == 'Crème' ? 'selected' : '' }}>Crème</option>
                                <option value="Tigré" {{ old('color') == 'Tigré' ? 'selected' : '' }}>Tigré</option>
                                <option value="Tacheté" {{ old('color') == 'Tacheté' ? 'selected' : '' }}>Tacheté</option>
                                <option value="Bicolore" {{ old('color') == 'Bicolore' ? 'selected' : '' }}>Bicolore
                                </option>
                                <option value="Tricolore" {{ old('color') == 'Tricolore' ? 'selected' : '' }}>Tricolore
                                </option>
                                <option value="Noir et blanc" {{ old('color') == 'Noir et blanc' ? 'selected' : '' }}>Noir
                                    et blanc</option>
                                <option value="Noir et feu" {{ old('color') == 'Noir et feu' ? 'selected' : '' }}>Noir et
                                    feu</option>
                                <option value="Bringé" {{ old('color') == 'Bringé' ? 'selected' : '' }}>Bringé</option>
                                <option value="Merle" {{ old('color') == 'Merle' ? 'selected' : '' }}>Merle</option>
                                <option value="Écaille de tortue" {{ old('color') == 'Écaille de tortue' ? 'selected' : '' }}>Écaille de tortue</option>
                                <option value="Autre" {{ old('color') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-section">
                        <h3 class="form-section-title">Description</h3>

                        <div class="form-group">
                            <label for="description" class="form-label">Description de l'animal *</label>
                            <textarea id="description" name="description" class="form-textarea" rows="4" required
                                placeholder="Décrivez le caractère, les habitudes, les besoins particuliers...">{{ old('description') }}</textarea>
                            @error('description')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-group">
                            <label for="distinctive_features" class="form-label">Signes distinctifs</label>
                            <textarea id="distinctive_features" name="distinctive_features" class="form-textarea"
                                rows="2"
                                placeholder="Taches, cicatrices, particularités...">{{ old('distinctive_features') }}</textarea>
                        </div>
                    </div>

                    <!-- Health -->
                    <div class="form-section">
                        <h3 class="form-section-title">Santé</h3>

                        <div class="flex gap-md" style="flex-wrap: wrap;">
                            <label class="form-checkbox">
                                <input type="checkbox" name="is_sterilized" value="1" {{ old('is_sterilized') ? 'checked' : '' }}>
                                <span class="checkbox-custom">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                <span>Stérilisé(e)</span>
                            </label>

                            <label class="form-checkbox">
                                <input type="checkbox" name="is_vaccinated" value="1" {{ old('is_vaccinated') ? 'checked' : '' }}>
                                <span class="checkbox-custom">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                <span>Vacciné(e)</span>
                            </label>

                            <label class="form-checkbox">
                                <input type="checkbox" name="is_microchipped" value="1" {{ old('is_microchipped') ? 'checked' : '' }}>
                                <span class="checkbox-custom">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                <span>Pucé(e)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Photos -->
                    <div class="form-section">
                        <h3 class="form-section-title">Photos</h3>

                        <div class="form-group">
                            <label class="form-label">Ajouter des photos</label>
                            <div class="file-upload-area" id="photo-upload-area">
                                <input type="file" id="photos" name="photos[]" accept="image/*" multiple>
                                <svg class="file-upload-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                    <circle cx="9" cy="9" r="2"/>
                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                </svg>
                                <p class="file-upload-text">
                                    <strong>Cliquez pour sélectionner</strong> ou glissez-déposez vos photos
                                </p>
                                <p class="file-upload-hint">PNG, JPG jusqu'à 5 fichiers (max 2Mo chacun)</p>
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
                                value="{{ old('location_description') }}" placeholder="Ex: Paris, Lyon...">
                        </div>
                    </div>

                    <input type="hidden" name="status" value="adoptable">

                    <div class="flex gap-md">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                            </svg>
                            Publier l'annonce
                        </button>
                        <a href="{{ route('animals.adoptable') }}" class="btn btn-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('photos');
            const uploadArea = document.getElementById('photo-upload-area');
            const previewContainer = document.getElementById('photo-preview');

            if (!fileInput || !uploadArea || !previewContainer) return;

            // Drag and drop events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
            });

            // Handle file selection
            fileInput.addEventListener('change', handleFiles);

            function handleFiles() {
                previewContainer.innerHTML = '';
                const files = fileInput.files;

                if (files.length === 0) return;

                Array.from(files).forEach((file, index) => {
                    if (!file.type.startsWith('image/')) return;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewItem = document.createElement('div');
                        previewItem.className = 'image-preview-item';
                        previewItem.innerHTML = `
                            <img src="${e.target.result}" alt="Preview ${index + 1}">
                            <span class="image-label">Photo ${index + 1}</span>
                        `;
                        previewContainer.appendChild(previewItem);
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>
    @endpush
</x-layouts.app>