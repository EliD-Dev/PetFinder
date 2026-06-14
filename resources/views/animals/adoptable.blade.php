<x-layouts.app title="A adopter">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/animals.css') }}">
    @endpush

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="flex-between">
                <div>
                    <h1 class="page-title">Animaux à adopter</h1>
                    <p class="page-description">Ces compagnons recherchent une famille aimante</p>
                </div>
                @auth
                    <a href="{{ route('animals.create') }}" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Proposer un animal
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Filters -->
    <section class="filters-section">
        <div class="container">
            <form action="{{ route('animals.adoptable') }}" method="GET" class="filters-container">
                <div class="filter-group">
                    <select name="species" class="filter-select" onchange="this.form.submit()">
                        <option value="">Toutes les especes</option>
                        <option value="dog" {{ request('species') == 'dog' ? 'selected' : '' }}>Chiens</option>
                        <option value="cat" {{ request('species') == 'cat' ? 'selected' : '' }}>Chats</option>
                        <option value="bird" {{ request('species') == 'bird' ? 'selected' : '' }}>Oiseaux</option>
                        <option value="rabbit" {{ request('species') == 'rabbit' ? 'selected' : '' }}>Lapins</option>
                        <option value="rodent" {{ request('species') == 'rodent' ? 'selected' : '' }}>Rongeurs</option>
                        <option value="other" {{ request('species') == 'other' ? 'selected' : '' }}>Autres</option>
                    </select>
                </div>

                <div class="filter-group">
                    <select name="gender" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous les genres</option>
                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Femelle</option>
                    </select>
                </div>

                <div class="filter-group">
                    <select name="size" class="filter-select" onchange="this.form.submit()">
                        <option value="">Toutes les tailles</option>
                        <option value="small" {{ request('size') == 'small' ? 'selected' : '' }}>Petit</option>
                        <option value="medium" {{ request('size') == 'medium' ? 'selected' : '' }}>Moyen</option>
                        <option value="large" {{ request('size') == 'large' ? 'selected' : '' }}>Grand</option>
                    </select>
                </div>

                <div class="filter-search">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}"
                        class="search-input"
                        oninput="clearTimeout(window.searchTimeout); window.searchTimeout = setTimeout(() => this.form.submit(), 500)">
                </div>

                @if(request()->hasAny(['species', 'gender', 'size', 'search']))
                    <a href="{{ route('animals.adoptable') }}" class="filter-reset">Reinitialiser</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Animals List -->
    <section class="animals-page-content">
        <div class="container">
            <div class="animals-list-header">
                <span class="animals-count">{{ $animals->total() }} animal(aux) a adopter</span>
            </div>

            <div class="animals-grid">
                @forelse($animals as $animal)
                    <article class="animal-card">
                        <div class="animal-card-image">
                            <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name ?? 'Animal' }}">
                            <span class="badge badge-success animal-card-badge">A adopter</span>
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

            @if($animals->hasPages())
                <div class="pagination">
                    {{ $animals->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>