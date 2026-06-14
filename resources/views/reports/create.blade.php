<x-layouts.app title="Creer un signalement">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/reports.css') }}">
    @endpush

    <section class="section">
        <div class="container" style="max-width: 800px;">
            <div class="report-form">
                <div class="report-form-header">
                    <h1 class="report-form-title">Signaler un animal</h1>
                    <p class="report-form-description">Remplissez ce formulaire pour signaler un animal perdu ou trouve.
                    </p>
                </div>

                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Type Selection -->
                    <div class="report-type-selector">
                        <div class="report-type-option lost">
                            <input type="radio" name="type" id="type-lost" value="lost" {{ old('type', $type ?? 'lost') == 'lost' ? 'checked' : '' }} required>
                            <label for="type-lost">
                                <div class="report-type-option-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.35-4.35" />
                                    </svg>
                                </div>
                                <span class="report-type-option-title">J'ai perdu mon animal</span>
                                <span class="report-type-option-text">Mon animal a disparu et je le recherche</span>
                            </label>
                        </div>

                        <div class="report-type-option found">
                            <input type="radio" name="type" id="type-found" value="found" {{ old('type', $type ?? '') == 'found' ? 'checked' : '' }}>
                            <label for="type-found">
                                <div class="report-type-option-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                                <span class="report-type-option-title">J'ai trouve un animal</span>
                                <span class="report-type-option-text">J'ai trouve un animal et recherche son
                                    proprietaire</span>
                            </label>
                        </div>
                    </div>

                    <script>
                        // Set the selected type from URL parameter
                        const urlParams = new URLSearchParams(window.location.search);
                        const typeParam = urlParams.get('type');

                        if (typeParam === 'found') {
                            document.getElementById('type-found').checked = true;
                        } else {
                            document.getElementById('type-lost').checked = true;
                        }
                    </script>

                    @error('type')
                        <p class="form-error">{{ $message }}</p>
                    @enderror

                    <!-- Basic Info -->
                    <div class="form-group">
                        <label for="title" class="form-label">Titre du signalement *</label>
                        <input type="text" id="title" name="title" class="form-input" value="{{ old('title') }}"
                            placeholder="Ex: Chat gris perdu quartier Saint-Michel" required>
                        @error('title')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description *</label>
                        <textarea id="description" name="description" class="form-textarea"
                            placeholder="Decrivez l'animal en detail (race, couleur, signes distinctifs, comportement...)"
                            required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="event_date" class="form-label">Date de l'evenement *</label>
                        <input type="date" id="event_date" name="event_date" class="form-input"
                            value="{{ old('event_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                        @error('event_date')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location Map -->
                    <div class="map-selector">
                        <label class="form-label map-selector-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            Emplacement *
                        </label>
                        <p class="map-selector-help">Cliquez sur la carte pour indiquer l'emplacement</p>
                        <div id="location-map" class="map-selector-container" style="height: 300px;"></div>
                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                        @error('latitude')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photos -->
                    <div class="form-group">
                        <label class="form-label">Photos (facultatif, max 5)</label>
                        <div class="file-upload-area" id="photo-upload-area">
                            <input type="file" id="photos" name="photos[]" accept="image/*" multiple>
                            <svg class="file-upload-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                <circle cx="9" cy="9" r="2" />
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                            </svg>
                            <p class="file-upload-text"><strong>Cliquez pour sélectionner</strong> ou glissez-déposez
                            </p>
                            <p class="file-upload-hint">PNG, JPG jusqu'à 5 fichiers (max 2Mo chacun)</p>
                        </div>
                        <div id="photo-preview" class="image-preview-grid"></div>
                        @error('photos')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Info -->
                    <h3 class="mt-xl mb-md">Informations de contact</h3>

                    <div class="grid grid-2">
                        <div class="form-group">
                            <label for="contact_name" class="form-label">Nom</label>
                            <input type="text" id="contact_name" name="contact_name" class="form-input"
                                value="{{ old('contact_name', auth()->user()->name ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="contact_phone" class="form-label">Telephone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" class="form-input"
                                value="{{ old('contact_phone') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact_email" class="form-label">Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-input"
                            value="{{ old('contact_email', auth()->user()->email ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-checkbox">
                            <input type="checkbox" name="contact_public" value="1" {{ old('contact_public') ? 'checked' : '' }}>
                            <span>Afficher mes coordonnees publiquement</span>
                        </label>
                    </div>

                    <div class="flex gap-md mt-xl">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            Publier le signalement
                        </button>
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const map = L.map('location-map').setView([46.603354, 1.888334], 6);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                let marker = null;
                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');
                const mapContainer = document.getElementById('location-map');

                // If we have existing coordinates
                if (latInput.value && lngInput.value) {
                    marker = L.marker([latInput.value, lngInput.value]).addTo(map);
                    map.setView([latInput.value, lngInput.value], 14);
                    mapContainer.classList.add('has-location');
                }

                // Try to get user location
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function (position) {
                        if (!latInput.value) {
                            map.setView([position.coords.latitude, position.coords.longitude], 12);
                        }
                    });
                }

                // Click to add marker
                map.on('click', function (e) {
                    if (marker) {
                        map.removeLayer(marker);
                    }
                    marker = L.marker(e.latlng).addTo(map);
                    latInput.value = e.latlng.lat.toFixed(8);
                    lngInput.value = e.latlng.lng.toFixed(8);
                    mapContainer.classList.add('has-location');
                });
            });
        </script>
    @endpush
</x-layouts.app>