<x-layouts.app title="Mon profil">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
    @endpush

    <div class="dashboard-layout">
        @include('dashboard._sidebar')

        <main class="dashboard-main">
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Mon profil</h1>
                    <p class="dashboard-subtitle">Gérez vos informations personnelles</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="profile-grid">
                <!-- Profile Form -->
                <div class="dashboard-card profile-card">
                    <div class="card-header">
                        <h3>Informations personnelles</h3>
                    </div>
                    <div class="card-content">
                        <form action="{{ route('dashboard.profile.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Avatar Section -->
                            <div class="avatar-upload-section">
                                <div class="current-avatar">
                                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                        id="avatar-preview">
                                </div>
                                <div class="avatar-actions">
                                    <label for="avatar" class="btn btn-outline btn-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="17 8 12 3 7 8" />
                                            <line x1="12" y1="3" x2="12" y2="15" />
                                        </svg>
                                        Changer la photo
                                    </label>
                                    <input type="file" name="avatar" id="avatar" accept="image/*" class="hidden"
                                        onchange="previewAvatar(this)">
                                    @if($user->profile_photo_path)
                                        <a href="{{ route('dashboard.avatar.delete') }}" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Supprimer votre photo de profil ?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6" />
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg>
                                            Supprimer
                                        </a>
                                    @endif
                                </div>
                                @error('avatar')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name" class="form-label">Nom complet *</label>
                                    <input type="text" name="name" id="name" class="form-input"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" name="email" id="email" class="form-input"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" name="phone" id="phone" class="form-input"
                                        value="{{ old('phone', $user->phone) }}" placeholder="+33 6 12 34 56 78">
                                    @error('phone')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="city" class="form-label">Ville</label>
                                    <input type="text" name="city" id="city" class="form-input"
                                        value="{{ old('city', $user->city) }}" placeholder="Paris">
                                    @error('city')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address" class="form-label">Adresse</label>
                                <input type="text" name="address" id="address" class="form-input"
                                    value="{{ old('address', $user->address) }}" placeholder="123 Rue Example">
                                @error('address')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea name="bio" id="bio" class="form-textarea" rows="4"
                                    placeholder="Parlez-nous de vous...">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                        <polyline points="17 21 17 13 7 13 7 21" />
                                        <polyline points="7 3 7 8 15 8" />
                                    </svg>
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Account Info -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Informations du compte</h3>
                    </div>
                    <div class="card-content">
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Membre depuis</span>
                                <span class="info-value">{{ $user->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Dernière connexion</span>
                                <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Statut</span>
                                <span class="info-value">
                                    @if($user->is_admin)
                                        <span class="badge badge-primary">Administrateur</span>
                                    @else
                                        <span class="badge badge-secondary">Membre</span>
                                    @endif
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email vérifié</span>
                                <span class="info-value">
                                    @if($user->email_verified_at)
                                        <span class="text-success">✓ Vérifié</span>
                                    @else
                                        <span class="text-danger">Non vérifié</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <hr class="divider">

                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Signalements créés</span>
                                <span class="info-value">{{ $user->reports()->count() }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Demandes d'adoption</span>
                                <span class="info-value">{{ $user->adoptionRequests()->count() }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Animaux favoris</span>
                                <span class="info-value">{{ $user->favoriteAnimals()->count() }}</span>
                            </div>
                        </div>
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
                    reader.onload = function (e) {
                        document.getElementById('avatar-preview').src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    @endpush
</x-layouts.app>