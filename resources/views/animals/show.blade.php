<x-layouts.app :title="$animal->name ?? 'Detail animal'">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/animals.css') }}">
    @endpush

    <section class="animal-detail">
        <div class="container">
            <div class="animal-detail-grid">
                <!-- Gallery -->
                <div class="animal-gallery">
                    <div class="animal-gallery-main">
                        <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name ?? 'Animal' }}"
                            id="main-image">
                    </div>
                    @if($animal->photos && count($animal->photos) > 1)
                        <div class="animal-gallery-thumbs">
                            @foreach($animal->photos as $index => $photo)
                                <div class="animal-gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                                    onclick="changeImage('{{ asset('storage/' . $photo) }}', this)">
                                    <img src="{{ asset('storage/' . $photo) }}" alt="Photo {{ $index + 1 }}">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="animal-info">
                    <div class="animal-info-header">
                        <h1 class="animal-name">{{ $animal->name ?? 'Sans nom' }}</h1>
                        <div class="animal-badges">
                            <span class="badge badge-{{ $animal->status_color }}">{{ $animal->status_label }}</span>
                            <span class="badge badge-secondary">{{ $animal->species_label }}</span>
                        </div>
                    </div>

                    <div class="animal-attributes">
                        <div class="animal-attribute">
                            <div class="animal-attribute-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                            <div class="animal-attribute-content">
                                <div class="animal-attribute-label">Genre</div>
                                <div class="animal-attribute-value">{{ $animal->gender_label }}</div>
                            </div>
                        </div>

                        <div class="animal-attribute">
                            <div class="animal-attribute-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12,6 12,12 16,14" />
                                </svg>
                            </div>
                            <div class="animal-attribute-content">
                                <div class="animal-attribute-label">Age</div>
                                <div class="animal-attribute-value">{{ $animal->age_display }}</div>
                            </div>
                        </div>

                        @if($animal->breed)
                            <div class="animal-attribute">
                                <div class="animal-attribute-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                    </svg>
                                </div>
                                <div class="animal-attribute-content">
                                    <div class="animal-attribute-label">Race</div>
                                    <div class="animal-attribute-value">{{ $animal->breed }}</div>
                                </div>
                            </div>
                        @endif

                        @if($animal->color)
                            <div class="animal-attribute">
                                <div class="animal-attribute-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                                    </svg>
                                </div>
                                <div class="animal-attribute-content">
                                    <div class="animal-attribute-label">Couleur</div>
                                    <div class="animal-attribute-value">{{ $animal->color }}</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($animal->description)
                        <div class="animal-description">
                            <h3>Description</h3>
                            <p>{{ $animal->description }}</p>
                        </div>
                    @endif

                    @if($animal->distinctive_features)
                        <div class="animal-description">
                            <h3>Signes distinctifs</h3>
                            <p>{{ $animal->distinctive_features }}</p>
                        </div>
                    @endif

                    <div class="animal-actions">
                        @if($animal->status === 'adoptable')
                            @auth
                                @if($animal->user_id !== auth()->id())
                                    <a href="{{ route('adoptions.create', $animal) }}" class="btn btn-primary btn-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path
                                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                        Demander l'adoption
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Connectez-vous pour adopter</a>
                            @endauth
                        @endif

                        @auth
                            @if($animal->user_id === auth()->id() || (auth()->user()->is_admin ?? false))
                                <div class="owner-actions mt-md">
                                    <a href="{{ route('animals.edit', $animal) }}" class="btn btn-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                        </svg>
                                        Modifier
                                    </a>
                                    <form action="{{ route('animals.destroy', $animal) }}" method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet animal ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            @if($animal->shelter)
                <div class="animal-sidebar">
                    <div class="sidebar-card">
                        <h4 class="sidebar-card-title">Refuge</h4>
                        <p><strong>{{ $animal->shelter->name }}</strong></p>
                        <p class="text-muted">{{ $animal->shelter->full_address }}</p>
                        @if($animal->shelter->phone)
                            <p><a href="tel:{{ $animal->shelter->phone }}">{{ $animal->shelter->phone }}</a></p>
                        @endif
                    </div>

                    @if($animal->latitude && $animal->longitude)
                        <div class="sidebar-card">
                            <h4 class="sidebar-card-title">Localisation</h4>
                            <div id="animal-map" class="map-container map-sm"></div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Potential Matches -->
            @if($potentialMatches->isNotEmpty())
                <div class="report-matches">
                    <h3>Correspondances potentielles</h3>
                    <p class="text-muted mb-lg">Ces animaux pourraient correspondre.</p>
                    <div class="animals-grid" style="grid-template-columns: repeat(4, 1fr);">
                        @foreach($potentialMatches as $match)
                            <article class="animal-card">
                                <div class="animal-card-image">
                                    <img src="{{ $match->primary_photo_url }}" alt="{{ $match->name ?? 'Animal' }}">
                                    <span
                                        class="badge badge-{{ $match->status_color }} animal-card-badge">{{ $match->status_label }}</span>
                                </div>
                                <div class="animal-card-body">
                                    <h3 class="animal-card-name">{{ $match->name ?? 'Sans nom' }}</h3>
                                    <div class="animal-card-meta">
                                        <span>{{ $match->species_label }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('animals.show', $match) }}" class="card-footer flex-between">
                                    <span class="text-muted" style="font-size: var(--font-size-sm);">Voir le profil</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        <script>
            function changeImage(src, thumb) {
                document.getElementById('main-image').src = src;
                document.querySelectorAll('.animal-gallery-thumb').forEach(t => t.classList.remove('active'));
                thumb.classList.add('active');
            }

            @if($animal->latitude && $animal->longitude)
                document.addEventListener('DOMContentLoaded', function () {
                    const map = L.map('animal-map').setView([{{ $animal->latitude }}, {{ $animal->longitude }}], 14);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);
                    L.marker([{{ $animal->latitude }}, {{ $animal->longitude }}]).addTo(map);
                });
            @endif
        </script>
    @endpush
</x-layouts.app>