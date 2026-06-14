<x-layouts.app :title="$report->title">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/reports.css') }}">
    @endpush

    <section class="report-detail">
        <div class="container">
            <!-- Header -->
            <div class="report-detail-header">
                <span class="badge badge-{{ $report->type === 'lost' ? 'danger' : 'success' }} badge-lg">
                    {{ $report->type_label }}
                </span>
                <h1 class="report-detail-title">{{ $report->title }}</h1>
                <div class="report-detail-meta">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        {{ $report->event_date->format('d/m/Y') }}
                    </span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        {{ $report->city ?? $report->location_address ?? 'Localisation non precisee' }}
                    </span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        {{ $report->views }} vues
                    </span>
                </div>
            </div>

            <div class="report-detail-content">
                <!-- Main Content -->
                <div class="report-detail-main">
                    @if($report->photos && count(array_filter($report->photos, fn($p) => is_string($p) && !empty($p))) > 0)
                        <div class="report-photos">
                            @foreach($report->photos as $photo)
                                @if(is_string($photo) && !empty($photo))
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Photo du signalement">
                                @endif
                            @endforeach
                        </div>
                    @elseif($report->animal && $report->animal->primary_photo_url)
                        <div class="report-photo-placeholder">
                            <img src="{{ $report->animal->primary_photo_url }}" alt="{{ $report->title }}">
                        </div>
                    @else
                        <div class="report-photo-placeholder">
                            <img src="https://placehold.co/600x400/e2e8f0/64748b?text={{ urlencode($report->type_label) }}"
                                alt="{{ $report->title }}">
                        </div>
                    @endif

                    <div class="report-detail-section">
                        <h3>Description</h3>
                        <p>{{ $report->description }}</p>
                    </div>

                    @if($report->animal)
                        <div class="report-detail-section">
                            <h3>Animal associe</h3>
                            <a href="{{ route('animals.show', $report->animal) }}" class="animal-link-card">
                                <img src="{{ $report->animal->primary_photo_url }}" alt="{{ $report->animal->name }}">
                                <div>
                                    <strong>{{ $report->animal->name ?? 'Sans nom' }}</strong>
                                    <span>{{ $report->animal->species_label }} - {{ $report->animal->breed }}</span>
                                </div>
                            </a>
                        </div>
                    @endif

                    <!-- Map -->
                    @if($report->latitude && $report->longitude)
                        <div class="report-detail-section">
                            <h3>Localisation</h3>
                            <div id="report-map" class="map-container"></div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="report-detail-sidebar">
                    <!-- Contact -->
                    @if($report->contact_public && ($report->contact_name || $report->contact_phone || $report->contact_email))
                        <div class="sidebar-card">
                            <h4 class="sidebar-card-title">Contact</h4>
                            @if($report->contact_name)
                                <p><strong>{{ $report->contact_name }}</strong></p>
                            @endif
                            @if($report->contact_phone)
                                <p>
                                    <a href="tel:{{ $report->contact_phone }}" class="contact-link">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.81.36 1.6.68 2.35a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.75.32 1.54.55 2.35.68A2 2 0 0 1 22 16.92z" />
                                        </svg>
                                        {{ $report->contact_phone }}
                                    </a>
                                </p>
                            @endif
                            @if($report->contact_email)
                                <p>
                                    <a href="mailto:{{ $report->contact_email }}" class="contact-link">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                            <polyline points="22,6 12,13 2,6" />
                                        </svg>
                                        {{ $report->contact_email }}
                                    </a>
                                </p>
                            @endif
                        </div>
                    @endif

                    <!-- Actions -->
                    @auth
                        @if($report->user_id === auth()->id())
                            <div class="sidebar-card">
                                <h4 class="sidebar-card-title">Actions</h4>
                                <div class="sidebar-actions">
                                    <a href="{{ route('reports.edit', $report) }}"
                                        class="btn btn-secondary btn-block">Modifier</a>
                                    @if($report->status !== 'resolved')
                                        <form action="{{ route('reports.resolve', $report) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-block">Marquer comme resolu</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endauth

                    <!-- Share -->
                    <div class="sidebar-card">
                        <h4 class="sidebar-card-title">Partager</h4>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                target="_blank" class="btn btn-secondary btn-sm">Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($report->title) }}"
                                target="_blank" class="btn btn-secondary btn-sm">Twitter</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Matches -->
            @if($matches->isNotEmpty())
                <div class="report-matches">
                    <h3>Correspondances potentielles</h3>
                    <p class="text-muted mb-lg">Ces signalements pourraient correspondre a votre recherche.</p>
                    <div class="reports-grid">
                        @foreach($matches as $match)
                            <article class="report-card report-card-{{ $match->type }}">
                                <div class="report-card-image">
                                    @if($match->photos && count($match->photos) > 0)
                                        <img src="{{ asset('storage/' . $match->photos[0]) }}" alt="{{ $match->title }}">
                                    @elseif($match->animal && $match->animal->primary_photo_url)
                                        <img src="{{ $match->animal->primary_photo_url }}" alt="{{ $match->title }}">
                                    @else
                                        <img src="https://placehold.co/400x300/e2e8f0/64748b?text={{ urlencode($match->type_label) }}"
                                            alt="{{ $match->title }}">
                                    @endif
                                    <span
                                        class="badge badge-{{ $match->type === 'lost' ? 'danger' : 'success' }} report-card-type">{{ $match->type_label }}</span>
                                </div>
                                <div class="report-card-body">
                                    <h3 class="report-card-title">
                                        <a href="{{ route('reports.show', $match) }}">{{ $match->title }}</a>
                                    </h3>
                                    <div class="report-card-location">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        {{ $match->city ?? 'Non precise' }}
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        <script>
            @if($report->latitude && $report->longitude)
                document.addEventListener('DOMContentLoaded', function () {
                    const map = L.map('report-map').setView([{{ $report->latitude }}, {{ $report->longitude }}], 14);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);

                    const icon = L.divIcon({
                        className: 'custom-marker',
                        html: '<div style="background: {{ $report->type === "lost" ? "#dc3545" : "#28a745" }}; width: 32px; height: 32px; border-radius: 50%; border: 4px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });

                    L.marker([{{ $report->latitude }}, {{ $report->longitude }}], { icon: icon }).addTo(map);
                });
            @endif
        </script>
    @endpush
</x-layouts.app>