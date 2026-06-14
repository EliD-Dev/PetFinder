<x-layouts.app title="Mon tableau de bord">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        <!-- Sidebar -->
        @include('dashboard._sidebar')

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Bonjour, {{ $user->name }} 👋</h1>
                    <p class="dashboard-subtitle">Bienvenue sur votre tableau de bord PetFinder</p>
                </div>
                <div class="dashboard-header-actions">
                    <a href="{{ route('animals.create') }}" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path
                                d="M10 5.172C10 3.782 8.423 2.679 6.5 3c-2.823.47-4.113 6.006-4 7 .08.703 1.725 1.722 3.656 1 1.261-.472 1.96-1.45 2.344-2.5" />
                            <path
                                d="M14.267 5.172c0-1.39 1.577-2.493 3.5-2.172 2.823.47 4.113 6.006 4 7-.08.703-1.725 1.722-3.656 1-1.261-.472-1.855-1.45-2.239-2.5" />
                            <path d="M8 14v.5M16 14v.5M11.25 16.25h1.5L12 17l-.75-.75Z" />
                            <path
                                d="M4.42 11.247A13.152 13.152 0 0 0 4 14.556C4 18.728 7.582 21 12 21s8-2.272 8-6.444c0-1.061-.162-2.2-.493-3.309" />
                        </svg>
                        Proposer un animal
                    </a>
                    <a href="{{ route('animals.adoptable') }}" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path
                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                        </svg>
                        Adopter un animal
                    </a>
                    <a href="{{ route('reports.create') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Nouveau signalement
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['total_reports'] }}</span>
                        <span class="stat-label">Signalements</span>
                    </div>
                </div>

                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['resolved_reports'] }}</span>
                        <span class="stat-label">Résolus</span>
                    </div>
                </div>

                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['adoption_requests'] }}</span>
                        <span class="stat-label">Demandes d'adoption</span>
                    </div>
                </div>

                <div class="stat-card stat-card-info">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path
                                d="M10 5.172C10 3.782 8.423 2.679 6.5 3c-2.823.47-4.113 6.006-4 7 .08.703 1.725 1.722 3.656 1 1.261-.472 1.96-1.45 2.344-2.5M14.267 5.172c0-1.39 1.577-2.493 3.5-2.172 2.823.47 4.113 6.006 4 7-.08.703-1.725 1.722-3.656 1-1.261-.472-1.855-1.45-2.239-2.5M8 14v.5M16 14v.5M11.25 16.25h1.5L12 17l-.75-.75Z" />
                            <path
                                d="M4.42 11.247A13.152 13.152 0 0 0 4 14.556C4 18.728 7.582 21 12 21s8-2.272 8-6.444c0-1.061-.162-2.2-.493-3.309m-9.243-6.082A8.801 8.801 0 0 1 12 5c.78 0 1.5.108 2.161.306" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['animals_count'] ?? 0 }}</span>
                        <span class="stat-label">Animaux enregistrés</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-grid">
                <!-- Recent Reports -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Mes derniers signalements</h3>
                        <a href="{{ route('dashboard.signalements') }}" class="card-link">Voir tout →</a>
                    </div>
                    <div class="card-content">
                        @forelse($recentReports as $report)
                            <div class="activity-item">
                                <div
                                    class="activity-icon {{ $report->type === 'lost' ? 'activity-icon-danger' : 'activity-icon-success' }}">
                                    @if($report->type === 'lost')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.35-4.35" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path
                                                d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="activity-content">
                                    <a href="{{ route('reports.show', $report) }}"
                                        class="activity-title">{{ Str::limit($report->title, 40) }}</a>
                                    <span class="activity-meta">{{ $report->created_at->diffForHumans() }} ·
                                        {{ $report->city ?? 'Non précisé' }}</span>
                                </div>
                                <span class="badge badge-{{ $report->status === 'active' ? 'warning' : 'success' }}">
                                    {{ $report->status === 'active' ? 'Actif' : 'Résolu' }}
                                </span>
                            </div>
                        @empty
                            <div class="empty-placeholder">
                                <p>Aucun signalement pour le moment</p>
                                <a href="{{ route('reports.create') }}" class="btn btn-sm btn-outline">Créer un
                                    signalement</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Adoptions -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Mes demandes d'adoption</h3>
                        <a href="{{ route('dashboard.adoptions') }}" class="card-link">Voir tout →</a>
                    </div>
                    <div class="card-content">
                        @forelse($recentAdoptions as $adoption)
                            <div class="activity-item">
                                <div class="activity-avatar">
                                    @if($adoption->animal)
                                        <img src="{{ $adoption->animal->primary_photo_url }}"
                                            alt="{{ $adoption->animal->name }}">
                                    @else
                                        <div class="avatar-placeholder">🐾</div>
                                    @endif
                                </div>
                                <div class="activity-content">
                                    <span class="activity-title">{{ $adoption->animal->name ?? 'Animal' }}</span>
                                    <span class="activity-meta">{{ $adoption->created_at->diffForHumans() }}</span>
                                </div>
                                <span
                                    class="badge badge-{{ $adoption->status === 'pending' ? 'warning' : ($adoption->status === 'approved' ? 'success' : 'danger') }}">
                                    {{ $adoption->status === 'pending' ? 'En attente' : ($adoption->status === 'approved' ? 'Approuvée' : 'Refusée') }}
                                </span>
                            </div>
                        @empty
                            <div class="empty-placeholder">
                                <p>Aucune demande d'adoption</p>
                                <a href="{{ route('animals.adoptable') }}" class="btn btn-sm btn-outline">Voir les
                                    animaux</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Second Row: My Animals and Received Requests -->
            <div class="dashboard-grid">
                <!-- My Animals -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Mes annonces d'adoption</h3>
                        <a href="{{ route('dashboard.my-animals') }}" class="card-link">Voir tout →</a>
                    </div>
                    <div class="card-content">
                        @forelse($myAnimals as $animal)
                            <div class="activity-item">
                                <div class="activity-avatar">
                                    <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name }}">
                                </div>
                                <div class="activity-content">
                                    <a href="{{ route('animals.show', $animal) }}"
                                        class="activity-title">{{ $animal->name }}</a>
                                    <span class="activity-meta">{{ ucfirst($animal->species) }} ·
                                        {{ $animal->created_at->diffForHumans() }}</span>
                                </div>
                                <span class="badge badge-success">À adopter</span>
                            </div>
                        @empty
                            <div class="empty-placeholder">
                                <p>Aucun animal proposé</p>
                                <a href="{{ route('animals.create') }}" class="btn btn-sm btn-outline">Proposer un
                                    animal</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pending Received Requests -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Demandes reçues en attente</h3>
                        <a href="{{ route('dashboard.received-requests') }}" class="card-link">Voir tout →</a>
                    </div>
                    <div class="card-content">
                        @forelse($pendingReceivedRequests as $request)
                            <div class="activity-item">
                                <div class="activity-avatar">
                                    <img src="{{ $request->user->profile_photo_url }}" alt="{{ $request->user->name }}">
                                </div>
                                <div class="activity-content">
                                    <a href="{{ route('adoptions.show', $request) }}" class="activity-title">
                                        {{ $request->user->name }} → {{ $request->animal->name }}
                                    </a>
                                    <span class="activity-meta">{{ $request->created_at->diffForHumans() }}</span>
                                </div>
                                <span class="badge badge-warning">En attente</span>
                            </div>
                        @empty
                            <div class="empty-placeholder">
                                <p>Aucune demande en attente</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layouts.app>