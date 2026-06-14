<x-layouts.app title="Accueil">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
    @endpush

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">
                        Retrouvez votre <span>compagnon</span> ou offrez une nouvelle vie
                    </h1>
                    <p class="hero-description">
                        PetFinder est la plateforme collaborative qui reunit les proprietaires d'animaux perdus,
                        les personnes ayant trouve des animaux et les refuges pour faciliter les retrouvailles
                        et les adoptions.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn btn-primary btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                            J'ai perdu mon animal
                        </a>
                        <a href="{{ route('reports.create', ['type' => 'found']) }}" class="btn btn-outline btn-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            J'ai trouve un animal
                        </a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&h=400&fit=crop"
                        alt="Chien heureux">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                        </svg>
                    </div>
                    <div class="stat-value">{{ number_format($stats['total_animals'] ?? 0) }}</div>
                    <div class="stat-label">Animaux enregistres</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                    </div>
                    <div class="stat-value">{{ number_format($stats['lost_animals'] ?? 0) }}</div>
                    <div class="stat-label">Animaux perdus</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <div class="stat-value">{{ number_format($stats['reunited_this_month'] ?? 0) }}</div>
                    <div class="stat-label">Retrouves ce mois</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9,22 9,12 15,12 15,22" />
                        </svg>
                    </div>
                    <div class="stat-value">{{ number_format($stats['adopted_this_month'] ?? 0) }}</div>
                    <div class="stat-label">Adoptes ce mois</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Adoptable Animals Section -->
    <section class="animals-section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Animaux a adopter</h2>
                    <p class="section-subtitle">Ces compagnons recherchent une famille aimante</p>
                </div>
                <a href="{{ route('animals.adoptable') }}" class="btn btn-outline">
                    Voir tous les animaux
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="animals-grid">
                @forelse($adoptableAnimals as $animal)
                    <article class="animal-card">
                        <div class="animal-card-image">
                            <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name ?? 'Animal' }}">
                            <span class="badge badge-success animal-card-badge">{{ $animal->status_label }}</span>
                        </div>
                        <div class="animal-card-body">
                            <h3 class="animal-card-name">{{ $animal->name ?? 'Sans nom' }}</h3>
                            <div class="animal-card-meta">
                                <span>{{ $animal->species_label }}</span>
                                <span>{{ $animal->gender_label }}</span>
                                <span>{{ $animal->age_display }}</span>
                            </div>
                            @if($animal->shelter)
                                <p class="animal-card-location">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    {{ $animal->shelter->city }}
                                </p>
                            @endif
                        </div>
                        <a href="{{ route('animals.show', $animal) }}" class="card-footer flex-between">
                            <span class="text-muted" style="font-size: var(--font-size-sm);">Voir le profil</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </article>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-state-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path
                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                            </svg>
                        </div>
                        <h3 class="empty-state-title">Aucun animal disponible</h3>
                        <p class="empty-state-text">Revenez bientot pour decouvrir de nouveaux compagnons a adopter.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="map-header">
                <h2 class="section-title">Carte des signalements</h2>
                <p class="section-subtitle">Localisez les animaux perdus et trouves pres de chez vous</p>
                <div class="map-filters">
                    <button class="map-filter-btn active" data-filter="all">Tous</button>
                    <button class="map-filter-btn" data-filter="lost">Perdus</button>
                    <button class="map-filter-btn" data-filter="found">Trouves</button>
                </div>
            </div>
            <div id="reports-map" class="map-container map-lg"></div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Ensemble, aidons les animaux</h2>
            <p class="cta-description">
                Que vous ayez perdu votre animal, trouve un compagnon egare ou souhaitiez adopter,
                PetFinder est la pour vous aider.
            </p>
            <div class="cta-buttons">
                <a href="{{ route('animals.adoptable') }}" class="btn btn-lg">
                    Adopter un animal
                </a>
                <a href="{{ route('reports.create') }}" class="btn btn-outline btn-lg">
                    Signaler un animal
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize map centered on France
                const map = L.map('reports-map').setView([46.603354, 1.888334], 6);

                // Add OpenStreetMap tiles
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                // Custom markers
                const lostIcon = L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background: #dc3545; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                const foundIcon = L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background: #28a745; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                // Add markers from data
                const reports = @json($reportsForMap ?? []);
                const markers = [];

                reports.forEach(report => {
                    const icon = report.type === 'lost' ? lostIcon : foundIcon;
                    const marker = L.marker([report.latitude, report.longitude], { icon: icon })
                        .bindPopup(`
                                    <strong>${report.title}</strong><br>
                                    <span style="color: ${report.type === 'lost' ? '#dc3545' : '#28a745'}">
                                        ${report.type === 'lost' ? 'Perdu' : 'Trouve'}
                                    </span><br>
                                    <small>${report.city || ''}</small><br>
                                    <a href="/signalements/${report.id}">Voir le detail</a>
                                `);
                    marker.reportType = report.type;
                    marker.addTo(map);
                    markers.push(marker);
                });

                // Filter buttons
                document.querySelectorAll('.map-filter-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('.map-filter-btn').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');

                        const filter = this.dataset.filter;
                        markers.forEach(marker => {
                            if (filter === 'all' || marker.reportType === filter) {
                                marker.addTo(map);
                            } else {
                                map.removeLayer(marker);
                            }
                        });
                    });
                });
            });
        </script>
    @endpush
</x-layouts.app>