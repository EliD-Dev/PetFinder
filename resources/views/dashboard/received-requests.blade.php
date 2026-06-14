<x-layouts.app title="Demandes d'adoption reçues">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Demandes d'adoption reçues</h1>
                    <p class="dashboard-subtitle">Gérez les demandes pour vos animaux</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="dashboard-filters">
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <label for="status">Statut</label>
                        <select name="status" id="status" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente
                            </option>
                            <option value="reviewing" {{ request('status') === 'reviewing' ? 'selected' : '' }}>En cours
                                d'examen</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approuvée
                            </option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Refusée
                            </option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="animal_id">Animal</label>
                        <select name="animal_id" id="animal_id" onchange="this.form.submit()">
                            <option value="">Tous mes animaux</option>
                            @foreach($myAnimals as $animal)
                                <option value="{{ $animal->id }}" {{ request('animal_id') == $animal->id ? 'selected' : '' }}>
                                    {{ $animal->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            <!-- Requests List -->
            <div class="dashboard-card">
                <div class="card-content">
                    @forelse($requests as $request)
                        <div class="activity-item">
                            <div class="activity-avatar">
                                <img src="{{ $request->user->profile_photo_url }}" alt="{{ $request->user->name }}">
                            </div>
                            <div class="activity-content">
                                <a href="{{ route('adoptions.show', $request) }}" class="activity-title">
                                    {{ $request->user->name }} souhaite adopter {{ $request->animal->name }}
                                </a>
                                <span class="activity-meta">
                                    {{ $request->created_at->diffForHumans() }} ·
                                    {{ $request->user->email }}
                                </span>
                            </div>
                            <div class="activity-actions">
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'reviewing' => 'info',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'cancelled' => 'secondary',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'En attente',
                                        'reviewing' => 'En examen',
                                        'approved' => 'Approuvée',
                                        'rejected' => 'Refusée',
                                        'cancelled' => 'Annulée',
                                    ];
                                @endphp
                                <span class="badge badge-{{ $statusColors[$request->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$request->status] ?? $request->status }}
                                </span>
                                <a href="{{ route('adoptions.show', $request) }}" class="btn btn-sm btn-outline">Voir
                                    détails</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-placeholder">
                            <p>Aucune demande d'adoption reçue pour le moment</p>
                            @if($myAnimals->isEmpty())
                                <a href="{{ route('animals.create') }}" class="btn btn-primary">Proposer un animal</a>
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination -->
            @if($requests->hasPages())
                <div class="pagination-wrapper">
                    {{ $requests->links() }}
                </div>
            @endif
        </main>
    </div>
</x-layouts.app>