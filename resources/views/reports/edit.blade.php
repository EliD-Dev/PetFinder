<x-layouts.app title="Modifier le signalement">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/reports.css') }}">
    @endpush

    <section class="section">
        <div class="container" style="max-width: 800px;">
            <div class="report-form">
                <div class="report-form-header">
                    <a href="{{ route('reports.show', $report) }}" class="back-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Retour au signalement
                    </a>
                    <h1 class="report-form-title">Modifier le signalement</h1>
                    <p class="report-form-description">Modifiez les informations de votre signalement.</p>
                </div>

                <form action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Type Selection -->
                    <div class="report-type-selector">
                        <div class="report-type-option lost">
                            <input type="radio" name="type" id="type-lost" value="lost" {{ old('type', $report->type) == 'lost' ? 'checked' : '' }} required>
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
                            <input type="radio" name="type" id="type-found" value="found" {{ old('type', $report->type) == 'found' ? 'checked' : '' }}>
                            <label for="type-found">
                                <div class="report-type-option-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                                <span class="report-type-option-title">J'ai trouvé un animal</span>
                                <span class="report-type-option-text">J'ai trouvé un animal et recherche son
                                    propriétaire</span>
                            </label>
                        </div>
                    </div>

                    @error('type')
                        <p class="form-error">{{ $message }}</p>
                    @enderror

                    <!-- Basic Info -->
                    <div class="form-group">
                        <label for="title" class="form-label">Titre du signalement *</label>
                        <input type="text" id="title" name="title" class="form-input"
                            value="{{ old('title', $report->title) }}"
                            placeholder="Ex: Chat gris perdu quartier Saint-Michel" required>
                        @error('title')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description *</label>
                        <textarea id="description" name="description" class="form-textarea"
                            placeholder="Décrivez l'animal en détail (race, couleur, signes distinctifs, comportement...)"
                            required>{{ old('description', $report->description) }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="event_date" class="form-label">Date de l'événement *</label>
                        <input type="date" id="event_date" name="event_date" class="form-input"
                            value="{{ old('event_date', $report->event_date?->format('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}" required>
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
                        <p class="map-selector-help">Cliquez sur la carte pour modifier l'emplacement</p>
                        <div id="location-map" class="map-selector-container has-location" style="height: 300px;"></div>
                        <input type="hidden" name="latitude" id="latitude"
                            value="{{ old('latitude', $report->latitude) }}">
                        <input type="hidden" name="longitude" id="longitude"
                            value="{{ old('longitude', $report->longitude) }}">
                        @error('latitude')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Photos -->
                    @php
                        $validPhotos = $report->photos ? array_values(array_filter($report->photos, fn($p) => is_string($p) && !empty($p))) : [];
                    @endphp
                    @if(count($validPhotos) > 0)
                        <div class="form-group" id="current-photos-container">
                            <label class="form-label">Photos actuelles <span class="text-muted">(cliquez sur × pour
                                    supprimer)</span></label>
                            <div class="image-preview-grid" id="current-photos-grid">
                                @foreach($validPhotos as $index => $photo)
                                    <div class="image-preview-item current-image" data-photo-index="{{ $index }}">
                                        <img src="{{ Storage::url($photo) }}" alt="Photo {{ $index + 1 }}">
                                        <button type="button" class="photo-delete-btn"
                                            data-delete-url="{{ route('reports.delete-photo', [$report, $index]) }}"
                                            title="Supprimer cette photo">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M18 6 6 18M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- New Photos -->
                    <div class="form-group">
                        <label class="form-label">{{ $report->photos ? 'Ajouter des photos' : 'Photos' }} (facultatif,
                            max 5)</label>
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
                            <p class="file-upload-hint">PNG, JPG jusqu'à 5 fichiers</p>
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
                                value="{{ old('contact_name', $report->contact_name) }}">
                        </div>

                        <div class="form-group">
                            <label for="contact_phone" class="form-label">Téléphone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" class="form-input"
                                value="{{ old('contact_phone', $report->contact_phone) }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact_email" class="form-label">Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-input"
                            value="{{ old('contact_email', $report->contact_email) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-checkbox">
                            <input type="checkbox" name="contact_public" value="1" {{ old('contact_public', $report->contact_public) ? 'checked' : '' }}>
                            <span class="checkbox-custom"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg></span>
                            <span>Afficher mes coordonnées publiquement</span>
                        </label>
                    </div>

                    <div class="flex gap-md mt-xl">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('reports.show', $report) }}" class="btn btn-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');

                const initialLat = parseFloat(latInput.value) || 46.603354;
                const initialLng = parseFloat(lngInput.value) || 1.888334;
                const initialZoom = latInput.value ? 14 : 6;

                const map = L.map('location-map').setView([initialLat, initialLng], initialZoom);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                let marker = null;
                const mapContainer = document.getElementById('location-map');

                // If we have existing coordinates
                if (latInput.value && lngInput.value) {
                    marker = L.marker([latInput.value, lngInput.value]).addTo(map);
                }

                // Click to add/move marker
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

            // AJAX Photo Deletion
            document.querySelectorAll('.photo-delete-btn[data-delete-url]').forEach(btn => {
                btn.addEventListener('click', async function (e) {
                    e.preventDefault();

                    if (!confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')) {
                        return;
                    }

                    const url = this.dataset.deleteUrl;
                    const photoItem = this.closest('.image-preview-item');
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

                    try {
                        // Disable button during request
                        this.disabled = true;
                        this.style.opacity = '0.5';

                        const response = await fetch(url, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Animate removal
                            photoItem.style.transition = 'all 0.3s ease';
                            photoItem.style.opacity = '0';
                            photoItem.style.transform = 'scale(0.8)';

                            setTimeout(() => {
                                photoItem.remove();

                                // Check if no more photos, hide container
                                const grid = document.getElementById('current-photos-grid');
                                if (grid && grid.children.length === 0) {
                                    document.getElementById('current-photos-container').remove();
                                }
                            }, 300);
                        } else {
                            alert('Erreur: ' + (data.message || 'Impossible de supprimer la photo.'));
                            this.disabled = false;
                            this.style.opacity = '';
                        }
                    } catch (error) {
                        console.error('Erreur:', error);
                        alert('Erreur de connexion. Veuillez réessayer.');
                        this.disabled = false;
                        this.style.opacity = '';
                    }
                });
            });
        </script>
    @endpush
</x-layouts.app>