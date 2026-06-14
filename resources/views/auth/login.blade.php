<x-layouts.app title="Connexion">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
    @endpush

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <h1 class="auth-title">Connexion</h1>
                        <p class="auth-subtitle">Connectez-vous pour acceder a votre compte PetFinder</p>
                    </div>

                    <x-validation-errors class="auth-errors" />

                    @session('status')
                        <div class="auth-status success">
                            {{ $value }}
                        </div>
                    @endsession

                    <form method="POST" action="{{ route('login') }}" class="auth-form">
                        @csrf

                        <div class="form-group">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" id="email" name="email" class="form-input" 
                                value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="vous@exemple.fr">
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" id="password" name="password" class="form-input" 
                                required autocomplete="current-password" placeholder="Votre mot de passe">
                        </div>

                        <div class="form-group">
                            <label class="form-checkbox">
                                <input type="checkbox" name="remember">
                                <span>Se souvenir de moi</span>
                            </label>
                        </div>

                        <div class="auth-actions">
                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                Se connecter
                            </button>
                        </div>

                        <div class="auth-links">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="auth-link">
                                    Mot de passe oublie ?
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="auth-footer">
                        <p>Pas encore de compte ? <a href="{{ route('register') }}" class="auth-link-accent">Creer un compte</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
