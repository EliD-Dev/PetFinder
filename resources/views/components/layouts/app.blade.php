<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="PetFinder - Plateforme collaborative de signalement d'animaux perdus et de gestion des adoptions">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ auth()->id() }}">
    @endauth

    <title>{{ $title ?? 'PetFinder' }} - Systeme de Sauvetage et d'Adoption</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}?v={{ time() }}">
    @stack('styles')
    <link rel="icon" href="{{ asset('icons/favicon.svg') }}" type="image/svg+xml">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                    <line x1="9" y1="9" x2="9.01" y2="9" />
                    <line x1="15" y1="9" x2="15.01" y2="9" />
                </svg>
                <span>PetFinder</span>
            </a>

            <button class="navbar-toggle" aria-label="Menu"
                onclick="document.querySelector('.navbar-nav').classList.toggle('active')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>

            <ul class="navbar-nav">
                <li><a href="{{ route('home') }}"
                        class="navbar-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
                <li><a href="{{ route('animals.adoptable') }}"
                        class="navbar-link {{ request()->routeIs('animals.adoptable') ? 'active' : '' }}">Adoption</a>
                </li>
                <li><a href="{{ route('reports.lost') }}"
                        class="navbar-link {{ request()->routeIs('reports.lost') ? 'active' : '' }}">Animaux perdus</a>
                </li>
                <li><a href="{{ route('reports.found') }}"
                        class="navbar-link {{ request()->routeIs('reports.found') ? 'active' : '' }}">Animaux
                        trouves</a></li>
                <li><a href="{{ route('animals.index') }}"
                        class="navbar-link {{ request()->routeIs('animals.index') ? 'active' : '' }}">Tous les
                        animaux</a></li>
            </ul>

            <div class="navbar-actions">
                @auth
                    <!-- Notifications -->
                    <div class="notification-wrapper" id="notification-wrapper">
                        <button type="button" class="notification-btn" id="notification-toggle" aria-label="Notifications">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                            <span class="notification-badge" id="notification-badge" style="display: none;">0</span>
                        </button>
                        <div class="notification-dropdown" id="notification-dropdown">
                            <div class="notification-header">
                                <span>Notifications</span>
                                <button type="button" id="mark-all-read" class="notification-mark-all">Tout marquer comme
                                    lu</button>
                            </div>
                            <div class="notification-list" id="notification-list">
                                <div class="notification-empty">Aucune notification</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">Signaler</a>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">Mon compte</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="container mt-md">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-md">
            <div class="alert alert-danger">{{ session('error') }}</div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h4 class="footer-heading">PetFinder</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: var(--font-size-sm);">
                        Plateforme collaborative pour retrouver les animaux perdus et faciliter les adoptions
                        responsables.
                    </p>
                </div>
                <div>
                    <h4 class="footer-heading">Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li><a href="{{ route('animals.adoptable') }}">Adoption</a></li>
                        <li><a href="{{ route('reports.index') }}">Signalements</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Signaler</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('reports.create', ['type' => 'lost']) }}">Animal perdu</a></li>
                        <li><a href="{{ route('reports.create', ['type' => 'found']) }}">Animal trouve</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Ressources</h4>
                    <ul class="footer-links">
                        <li><a href="#">Comment adopter</a></li>
                        <li><a href="#">Conseils animaux</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>{{ date('Y') }} PetFinder. Tous droits reserves.</p>
            </div>
        </div>
    </footer>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- File Upload Handler -->
    <script src="{{ asset('js/file-upload.js') }}"></script>

    <!-- Notifications (for authenticated users) -->
    @auth
        <script src="{{ asset('js/notifications.js') }}?v={{ time() }}"></script>
    @endauth

    @stack('scripts')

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
        }  // Focus search input if present and has value (after reload)
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.querySelector('.search-input');
            if (searchInput && searchInput.value) {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }
        });
    </script>
</body>

</html>