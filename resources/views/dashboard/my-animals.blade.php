<x-layouts.app title="Mes annonces d'adoption">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Mes annonces d'adoption</h1>
                    <p class="dashboard-subtitle">Gérez les animaux que vous proposez à l'adoption</p>
                </div>
                <div class="dashboard-header-actions">
                    <a href="{{ route('animals.create') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Proposer un animal
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="dashboard-filters">
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <label for="status">Statut</label>
                        <select name="status" id="status" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="adoptable" {{ request('status') === 'adoptable' ? 'selected' : '' }}>À adopter
                            </option>
                            <option value="adopted" {{ request('status') === 'adopted' ? 'selected' : '' }}>Adopté
                            </option>
                            <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>
                                Indisponible</option>
                            <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Perdu</option>
                            <option value="found" {{ request('status') === 'found' ? 'selected' : '' }}>Trouvé</option>
                        </select>
                    </div>
                </form>
            </div>

            <!-- Animals List -->
            <div class="dashboard-card">
                <div class="card-content">
                    @forelse($animals as $animal)
                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name }}">
                            </div>
                            <div class="activity-content">
                                <a href="{{ route('animals.show', $animal) }}"
                                    class="activity-title">{{ $animal->name }}</a>
                                <span class="activity-meta">
                                    {{ ucfirst($animal->species) }} · {{ $animal->breed ?? 'Race inconnue' }} ·
                                    {{ $animal->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <div class="activity-actions">
                                @php
                                    $pendingCount = $animal->adoptionRequests()->where('status', 'pending')->count();
                                @endphp
                                @if($pendingCount > 0)
                                    <span class="badge badge-warning">{{ $pendingCount }} demande(s)</span>
                                @endif
                                <span
                                    class="badge badge-{{ $animal->status === 'adoptable' ? 'success' : ($animal->status === 'adopted' ? 'primary' : ($animal->status === 'lost' ? 'danger' : ($animal->status === 'found' ? 'warning' : 'secondary'))) }}">
                                    {{ $animal->status === 'adoptable' ? 'À adopter' : ($animal->status === 'adopted' ? 'Adopté' : ($animal->status === 'lost' ? 'Perdu' : ($animal->status === 'found' ? 'Trouvé' : 'Indisponible'))) }}
                                </span>
                                <a href="{{ route('animals.edit', $animal) }}" class="btn btn-sm btn-outline">Modifier</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-placeholder">
                            <p>Vous n'avez pas encore proposé d'animal à l'adoption</p>
                            <a href="{{ route('animals.create') }}" class="btn btn-primary">Proposer un animal</a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination -->
            @if($animals->hasPages())
                <div class="pagination-wrapper">
                    {{ $animals->links() }}
                </div>
            @endif
        </main>
    </div>
</x-layouts.app>