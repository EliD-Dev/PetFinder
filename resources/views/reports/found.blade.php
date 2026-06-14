<x-layouts.app title="Animaux trouvés">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/reports.css') }}">
    @endpush

    <!-- Page Header -->
    <section class="page-header page-header-found">
        <div class="container">
            <div class="flex-between">
                <div>
                    <h1 class="page-title">Animaux trouvés</h1>
                    <p class="page-description">Consultez les signalements d'animaux trouvés près de chez vous</p>
                </div>
                @auth
                    <a href="{{ route('reports.create') }}?type=found" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Signaler un animal trouvé
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Filters -->
    <section class="filters-section">
        <div class="container">
            <form action="{{ route('reports.found') }}" method="GET" class="filters-container">
                <div class="filter-group">
                    <select name="species" class="filter-select" onchange="this.form.submit()">
                        <option value="">Toutes les especes</option>
                        <option value="dog" {{ request('species') == 'dog' ? 'selected' : '' }}>Chiens</option>
                        <option value="cat" {{ request('species') == 'cat' ? 'selected' : '' }}>Chats</option>
                        <option value="rabbit" {{ request('species') == 'rabbit' ? 'selected' : '' }}>Lapins</option>
                        <option value="bird" {{ request('species') == 'bird' ? 'selected' : '' }}>Oiseaux</option>
                        <option value="rodent" {{ request('species') == 'rodent' ? 'selected' : '' }}>Rongeurs</option>
                        <option value="reptile" {{ request('species') == 'reptile' ? 'selected' : '' }}>Reptiles</option>
                    </select>
                </div>

                <div class="filter-group">
                    <input type="text" name="city" class="filter-input" placeholder="Ville"
                        value="{{ request('city') }}" onchange="this.form.submit()">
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

                <script>
                    function debounce(func, wait) {
                        let timeout;
                        return function executedFunction(...args) {
                            const later = () => {
                                clearTimeout(timeout);
                                func(...args);
                            };
                            clearTimeout(timeout);
                            timeout = setTimeout(later, wait);
                        };
                    }

                    // Restore focus after reload
                    document.addEventListener('DOMContentLoaded', function () {
                        const searchInput = document.querySelector('input[name="search"]');
                        if (searchInput) {
                            searchInput.focus();
                            const len = searchInput.value.length;
                            searchInput.setSelectionRange(len, len);
                        }
                        if (searchInput && searchInput.value) {
                            searchInput.focus();
                            const len = searchInput.value.length;
                            searchInput.setSelectionRange(len, len);
                        }
                    });
                </script>

                @if(request()->hasAny(['species', 'city', 'search']))
                    <a href="{{ route('reports.found') }}" class="filter-reset">Reinitialiser</a>
                @endif
            </form>
        </div>
    </section>

    <!-- Reports List -->
    <section class="section">
        <div class="container">
            <div class="reports-header">
                <div class="reports-count">
                    <strong>{{ $reports->total() }}</strong> signalement(s) d'animaux trouvés
                </div>
            </div>

            <div class="reports-grid">
                @forelse($reports as $report)
                    <article class="report-card report-card-found">
                        <div class="report-card-image">
                            @if($report->photos && count($report->photos) > 0)
                                @php
                                    $photoUrl = $report->photos[0];
                                    if (!str_starts_with($photoUrl, 'http://') && !str_starts_with($photoUrl, 'https://')) {
                                        $photoUrl = asset('storage/' . $photoUrl);
                                    }
                                @endphp
                                <img src="{{ $photoUrl }}" alt="{{ $report->title }}">
                            @elseif($report->animal)
                                <img src="{{ $report->animal->primary_photo_url }}" alt="{{ $report->title }}">
                            @else
                                <img src="https://placehold.co/400x300/e2e8f0/64748b?text=Trouvé" alt="{{ $report->title }}">
                            @endif
                            <span class="badge badge-success report-card-type">Trouve</span>
                            <span class="report-card-date-badge">{{ $report->event_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="report-card-body">
                            <h3 class="report-card-title">
                                <a href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                            </h3>
                            <p class="report-card-description">{{ Str::limit($report->description, 120) }}</p>
                            <div class="report-card-footer">
                                <div class="report-card-location">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    {{ $report->city ?? 'Localisation non precisee' }}
                                </div>
                                <a href="{{ route('reports.show', $report) }}" class="report-card-link">
                                    Voir les details
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-state-icon empty-state-icon-success">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="empty-state-title">Aucun signalement d'animal trouve</h3>
                        <p class="empty-state-text">Il n'y a actuellement aucun signalement d'animal trouve.</p>
                    </div>
                @endforelse
            </div>

            @if($reports->hasPages())
                <div class="pagination">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>