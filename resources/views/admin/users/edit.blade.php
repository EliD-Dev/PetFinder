<x-layouts.app title="Modifier {{ $user->name }}">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <a href="{{ route('admin.users.index') }}" class="back-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                        Retour à la liste
                    </a>
                    <h1 class="dashboard-title">Modifier l'utilisateur</h1>
                    <p class="dashboard-subtitle">{{ $user->name }} - {{ $user->email }}</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="profile-grid">
                <!-- Edit Form -->
                <div class="dashboard-card profile-card">
                    <div class="card-header">
                        <h3>Informations de l'utilisateur</h3>
                    </div>
                    <div class="card-content">
                        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Avatar Section -->
                            <div class="avatar-upload-section">
                                <div class="current-avatar">
                                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" id="avatar-preview">
                                </div>
                                <div class="avatar-actions">
                                    <label for="avatar" class="btn btn-outline btn-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                        Changer la photo
                                    </label>
                                    <input type="file" name="avatar" id="avatar" accept="image/*" class="hidden" onchange="previewAvatar(this)">
                                </div>
                                @error('avatar')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name" class="form-label">Nom complet *</label>
                                    <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" name="email" id="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" name="phone" id="phone" class="form-input" value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="city" class="form-label">Ville</label>
                                    <input type="text" name="city" id="city" class="form-input" value="{{ old('city', $user->city) }}">
                                    @error('city')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address" class="form-label">Adresse</label>
                                <input type="text" name="address" id="address" class="form-input" value="{{ old('address', $user->address) }}">
                                @error('address')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea name="bio" id="bio" class="form-textarea" rows="4">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <hr class="divider">

                            <div class="form-group">
                                <label class="form-checkbox">
                                    <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    <span>Administrateur</span>
                                </label>
                                @if($user->id === auth()->id())
                                    <span class="form-hint">Vous ne pouvez pas modifier votre propre statut admin.</span>
                                @endif
                            </div>

                            <hr class="divider">

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" name="password" id="password" class="form-input" placeholder="Laisser vide pour ne pas modifier">
                                    @error('password')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input">
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                        <polyline points="17 21 17 13 7 13 7 21"/>
                                        <polyline points="7 3 7 8 15 8"/>
                                    </svg>
                                    Enregistrer les modifications
                                </button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- User Stats -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Statistiques</h3>
                    </div>
                    <div class="card-content">
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Membre depuis</span>
                                <span class="info-value">{{ $user->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Dernière mise à jour</span>
                                <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email vérifié</span>
                                <span class="info-value">
                                    @if($user->email_verified_at)
                                        <span class="text-success">✓ {{ $user->email_verified_at->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-danger">Non vérifié</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <hr class="divider">

                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Signalements</span>
                                <span class="info-value">{{ $user->reports_count }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Demandes d'adoption</span>
                                <span class="info-value">{{ $user->adoption_requests_count }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Animaux enregistrés</span>
                                <span class="info-value">{{ $user->animals_count }}</span>
                            </div>
                        </div>

                        @if($user->id !== auth()->id())
                            <hr class="divider">
                            <div class="danger-zone">
                                <h4>Zone de danger</h4>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-block"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                        Supprimer l'utilisateur
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    @push('scripts')
    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush
</x-layouts.app>
