<x-layouts.app title="Gestion des utilisateurs">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Gestion des utilisateurs</h1>
                    <p class="dashboard-subtitle">Administrez les comptes utilisateurs de la plateforme</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Stats -->
            <div class="stats-grid stats-grid-3">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['total_users'] }}</span>
                        <span class="stat-label">Utilisateurs total</span>
                    </div>
                </div>

                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['admins'] }}</span>
                        <span class="stat-label">Administrateurs</span>
                    </div>
                </div>

                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <line x1="19" y1="8" x2="19" y2="14" />
                            <line x1="22" y1="11" x2="16" y2="11" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value">{{ $stats['recent_users'] }}</span>
                        <span class="stat-label">Nouveaux (30j)</span>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="dashboard-filters">
                <form action="{{ route('admin.users.index') }}" method="GET" class="filters-inline">
                    <div class="filter-search">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        <input type="text" name="search" placeholder="Rechercher un utilisateur..."
                            value="{{ request('search') }}" oninput="debounce(() => this.form.submit(), 500)()">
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
                            if (searchInput && searchInput.value) {
                                searchInput.focus();
                                const len = searchInput.value.length;
                                searchInput.setSelectionRange(len, len);
                            }
                        });
                    </script>

                    <select name="role" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous les rôles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateurs</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Utilisateurs</option>
                    </select>

                    @if(request()->hasAny(['search', 'role']))
                        <a href="{{ route('admin.users.index') }}" class="filter-reset">Réinitialiser</a>
                    @endif
                </form>
            </div>

            <!-- Users Table -->
            <div class="dashboard-card">
                <div class="card-content no-padding">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Contact</th>
                                <th>Activité</th>
                                <th>Rôle</th>
                                <th>Inscrit le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>
                                        <div class="table-item-with-image">
                                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                                class="table-avatar">
                                            <div>
                                                <span class="table-item-title">{{ $user->name }}</span>
                                                <span
                                                    class="table-item-subtitle">{{ $user->city ?? 'Ville non renseignée' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="table-contact">
                                            <span>{{ $user->email }}</span>
                                            @if($user->phone)
                                                <span class="text-muted">{{ $user->phone }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="table-stats">
                                            <span title="Signalements">📋 {{ $user->reports_count }}</span>
                                            <span title="Adoptions">🏠 {{ $user->adoption_requests_count }}</span>
                                            <span title="Animaux">🐾 {{ $user->animals_count }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($user->is_admin)
                                            <span class="badge badge-primary">Admin</span>
                                        @else
                                            <span class="badge badge-secondary">Membre</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td class="table-actions">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline"
                                            title="Modifier">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="btn btn-sm {{ $user->is_admin ? 'btn-warning' : 'btn-success' }}"
                                                    title="{{ $user->is_admin ? 'Retirer admin' : 'Promouvoir admin' }}"
                                                    onclick="return confirm('{{ $user->is_admin ? 'Retirer les droits admin ?' : 'Promouvoir en admin ?' }}')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                                    </svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($users->hasPages())
                <div class="pagination">
                    {{ $users->links() }}
                </div>
            @endif
        </main>
    </div>
</x-layouts.app>