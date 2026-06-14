<x-layouts.app title="Mes demandes d'adoption">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Mes demandes d'adoption</h1>
                    <p class="dashboard-subtitle">Suivez vos demandes d'adoption en cours</p>
                </div>
                <div class="dashboard-header-actions">
                    <a href="{{ route('animals.adoptable') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        Voir les animaux
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="dashboard-filters">
                <form action="{{ route('dashboard.adoptions') }}" method="GET" class="filters-inline">
                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvées
                        </option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Refusées</option>
                    </select>

                    @if(request('status'))
                        <a href="{{ route('dashboard.adoptions') }}" class="filter-reset">Réinitialiser</a>
                    @endif
                </form>
            </div>

            <!-- Adoptions List -->
            <div class="dashboard-card">
                <div class="card-content no-padding">
                    @if($adoptions->count() > 0)
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Animal</th>
                                    <th>Refuge / Propriétaire</th>
                                    <th>Date de demande</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($adoptions as $adoption)
                                    <tr>
                                        <td>
                                            <div class="table-item-with-image">
                                                @if($adoption->animal)
                                                    <img src="{{ $adoption->animal->primary_photo_url }}"
                                                        alt="{{ $adoption->animal->name }}">
                                                    <div>
                                                        <a href="{{ route('animals.show', $adoption->animal) }}"
                                                            class="table-item-title">{{ $adoption->animal->name }}</a>
                                                        <span class="table-item-subtitle">{{ $adoption->animal->species_label }} ·
                                                            {{ $adoption->animal->breed ?? 'Race inconnue' }}</span>
                                                    </div>
                                                @else
                                                    <div class="table-placeholder">🐾</div>
                                                    <div>
                                                        <span class="table-item-title">Animal supprimé</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($adoption->animal && $adoption->animal->shelter)
                                                {{ $adoption->animal->shelter->name }}
                                            @elseif($adoption->animal && $adoption->animal->user)
                                                {{ $adoption->animal->user->name }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $adoption->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            @if($adoption->status === 'pending')
                                                <span class="badge badge-warning">En attente</span>
                                            @elseif($adoption->status === 'approved')
                                                <span class="badge badge-success">Approuvée</span>
                                            @else
                                                <span class="badge badge-danger">Refusée</span>
                                            @endif
                                        </td>
                                        <td class="table-actions">
                                            @if($adoption->animal)
                                                <a href="{{ route('animals.show', $adoption->animal) }}"
                                                    class="btn btn-sm btn-outline" title="Voir l'animal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state-simple">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                            <h3>Aucune demande d'adoption</h3>
                            <p>Vous n'avez pas encore fait de demande d'adoption.</p>
                            <a href="{{ route('animals.adoptable') }}" class="btn btn-primary">Voir les animaux à
                                adopter</a>
                        </div>
                    @endif
                </div>
            </div>

            @if($adoptions->hasPages())
                <div class="pagination">
                    {{ $adoptions->links() }}
                </div>
            @endif
        </main>
    </div>
</x-layouts.app>