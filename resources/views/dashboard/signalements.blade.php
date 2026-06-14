<x-layouts.app title="Mes signalements">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Mes signalements</h1>
                    <p class="dashboard-subtitle">Gérez vos signalements d'animaux perdus ou trouvés</p>
                </div>
                <div class="dashboard-header-actions">
                    <a href="{{ route('reports.create') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Nouveau signalement
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="dashboard-filters">
                <form action="{{ route('dashboard.signalements') }}" method="GET" class="filters-inline">
                    <select name="type" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous les types</option>
                        <option value="lost" {{ request('type') == 'lost' ? 'selected' : '' }}>Perdus</option>
                        <option value="found" {{ request('type') == 'found' ? 'selected' : '' }}>Trouvés</option>
                    </select>

                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actifs</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Résolus</option>
                    </select>

                    @if(request()->hasAny(['type', 'status']))
                        <a href="{{ route('dashboard.signalements') }}" class="filter-reset">Réinitialiser</a>
                    @endif
                </form>
            </div>

            <!-- Reports Table -->
            <div class="dashboard-card">
                <div class="card-content no-padding">
                    @if($reports->count() > 0)
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Signalement</th>
                                    <th>Type</th>
                                    <th>Lieu</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                    <tr>
                                        <td>
                                            <div class="table-item-with-image">
                                                @if($report->animal && $report->animal->primary_photo)
                                                    <img src="{{ $report->animal->primary_photo_url }}" alt="{{ $report->title }}">
                                                @elseif(!empty($report->photos) && isset($report->photos[0]))
                                                    <img src="{{ asset('storage/' . $report->photos[0]) }}"
                                                        alt="{{ $report->title }}">
                                                @else
                                                    <div class="table-placeholder">🐾</div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('reports.show', $report) }}"
                                                        class="table-item-title">{{ Str::limit($report->title, 30) }}</a>
                                                    <span
                                                        class="table-item-subtitle">{{ Str::limit($report->description, 50) }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $report->type === 'lost' ? 'danger' : 'success' }}">
                                                {{ $report->type === 'lost' ? 'Perdu' : 'Trouvé' }}
                                            </span>
                                        </td>
                                        <td>{{ $report->city ?? 'Non précisé' }}</td>
                                        <td>{{ $report->event_date->format('d/m/Y') }}</td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $report->status === 'active' ? 'warning' : 'secondary' }}">
                                                {{ $report->status === 'active' ? 'Actif' : 'Résolu' }}
                                            </span>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline"
                                                title="Voir">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-outline"
                                                title="Modifier">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state-simple">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <h3>Aucun signalement</h3>
                            <p>Vous n'avez pas encore créé de signalement.</p>
                            <a href="{{ route('reports.create') }}" class="btn btn-primary">Créer un signalement</a>
                        </div>
                    @endif
                </div>
            </div>

            @if($reports->hasPages())
                <div class="pagination">
                    {{ $reports->links() }}
                </div>
            @endif
        </main>
    </div>
</x-layouts.app>