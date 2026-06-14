<x-layouts.app title="Inscription">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
    @endpush

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <h1 class="auth-title">Creer un compte</h1>
                        <p class="auth-subtitle">Rejoignez la communaute PetFinder pour aider les animaux</p>
                    </div>

                    <x-validation-errors class="auth-errors" />

                    <form method="POST" action="{{ route('register') }}" class="auth-form">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="form-label">Nom complet</label>
                            <input type="text" id="name" name="name" class="form-input" 
                                value="{{ old('name') }}" required autofocus autocomplete="name"
                                placeholder="Jean Dupont">
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" id="email" name="email" class="form-input" 
                                value="{{ old('email') }}" required autocomplete="username"
                                placeholder="vous@exemple.fr">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" id="password" name="password" class="form-input" 
                                    required autocomplete="new-password" placeholder="Min. 8 caracteres">
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirmer</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" 
                                    class="form-input" required autocomplete="new-password" placeholder="Confirmer">
                            </div>
                        </div>

                        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                            <div class="form-group">
                                <label class="form-checkbox">
                                    <input type="checkbox" name="terms" required>
                                    <span>
                                        J'accepte les <a href="{{ route('terms.show') }}" target="_blank">conditions d'utilisation</a> 
                                        et la <a href="{{ route('policy.show') }}" target="_blank">politique de confidentialite</a>
                                    </span>
                                </label>
                            </div>
                        @endif

                        <div class="auth-actions">
                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                Creer mon compte
                            </button>
                        </div>
                    </form>

                    <div class="auth-footer">
                        <p>Deja inscrit ? <a href="{{ route('login') }}" class="auth-link-accent">Se connecter</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
