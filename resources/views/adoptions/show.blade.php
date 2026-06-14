<x-layouts.app :title="'Demande d\'adoption #' . $request->id">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/animals.css') }}">
        <style>
            /* Container */
            .adoption-detail-container {
                max-width: 900px;
                margin: 0 auto;
                padding: 0 1rem;
            }

            /* Header - Responsive */
            .adoption-header {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                margin-bottom: 2rem;
            }

            .adoption-header-top {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .adoption-header h1 {
                font-size: clamp(1.25rem, 4vw, 1.75rem);
                margin: 0 0 0.25rem;
                word-break: break-word;
            }

            .adoption-header .text-muted {
                font-size: var(--font-size-sm);
            }

            /* Status Badge */
            .adoption-status-badge {
                padding: 0.5rem 1rem;
                border-radius: var(--radius-full);
                font-weight: 600;
                font-size: var(--font-size-sm);
                white-space: nowrap;
                flex-shrink: 0;
            }

            .adoption-status-badge.pending {
                background: #fef3c7;
                color: #92400e;
            }

            .adoption-status-badge.reviewing {
                background: #dbeafe;
                color: #1e40af;
            }

            .adoption-status-badge.approved {
                background: #d1fae5;
                color: #065f46;
            }

            .adoption-status-badge.rejected,
            .adoption-status-badge.cancelled {
                background: #fee2e2;
                color: #991b1b;
            }

            /* Grid Layout */
            .adoption-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.5rem;
            }

            /* Cards */
            .adoption-card {
                background: var(--color-bg-light);
                border-radius: var(--radius-lg);
                padding: 1.25rem;
                box-shadow: var(--shadow-sm);
                overflow: hidden;
            }

            .adoption-card h3 {
                margin: 0 0 1rem;
                font-size: 1rem;
                font-weight: 600;
                color: var(--color-primary-dark);
            }

            /* Animal Preview */
            .animal-preview {
                display: flex;
                gap: 1rem;
                align-items: center;
                text-decoration: none;
                color: inherit;
                transition: opacity 0.2s;
            }

            .animal-preview:hover {
                opacity: 0.8;
            }

            .animal-preview img {
                width: 70px;
                height: 70px;
                object-fit: cover;
                border-radius: var(--radius-md);
                flex-shrink: 0;
            }

            .animal-preview-info {
                min-width: 0;
            }

            .animal-preview-info h4 {
                margin: 0 0 0.25rem;
                font-size: 1rem;
                color: var(--color-primary);
            }

            .animal-preview-info p {
                margin: 0;
                color: var(--color-text-muted);
                font-size: var(--font-size-sm);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Detail List */
            .detail-list {
                display: flex;
                flex-direction: column;
                gap: 0.75rem;
            }

            .detail-item {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 1rem;
                padding-bottom: 0.5rem;
                border-bottom: 1px solid var(--color-border);
            }

            .detail-item:last-child {
                border-bottom: none;
                padding-bottom: 0;
            }

            .detail-label {
                color: var(--color-text-muted);
                font-size: var(--font-size-sm);
                flex-shrink: 0;
            }

            .detail-value {
                font-weight: 500;
                color: var(--color-text);
                text-align: right;
                word-break: break-word;
            }

            /* Motivation Box */
            .motivation-box {
                background: var(--color-bg);
                border: 1px solid var(--color-border);
                border-radius: var(--radius-md);
                padding: 1rem;
                margin-top: 0.5rem;
                overflow-wrap: break-word;
                word-break: break-word;
            }

            .motivation-box p {
                margin: 0;
                line-height: 1.6;
                font-size: var(--font-size-sm);
            }

            /* Admin Notes */
            .admin-notes {
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                border-radius: var(--radius-md);
                padding: 1rem;
                margin-top: 1rem;
            }

            .admin-notes h4 {
                margin: 0 0 0.5rem;
                color: #1e40af;
                font-size: var(--font-size-sm);
                font-weight: 600;
            }

            .admin-notes p {
                margin: 0;
                font-size: var(--font-size-sm);
            }

            /* Actions */
            .adoption-actions {
                margin-top: 2rem;
                display: flex;
                gap: 0.75rem;
                flex-wrap: wrap;
                align-items: center;
            }

            .adoption-actions form {
                display: inline-flex;
            }

            .adoption-actions .btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }

            .adoption-actions .alert {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin: 0;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .adoption-grid {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }

                .adoption-header-top {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .adoption-card {
                    padding: 1rem;
                }

                .animal-preview img {
                    width: 60px;
                    height: 60px;
                }

                .detail-item {
                    flex-direction: column;
                    gap: 0.25rem;
                }

                .detail-value {
                    text-align: left;
                }

                .adoption-actions {
                    flex-direction: column;
                    align-items: stretch;
                }

                .adoption-actions form,
                .adoption-actions .btn {
                    width: 100%;
                    justify-content: center;
                }
            }
        </style>
    @endpush

    <section class="section">
        <div class="container adoption-detail-container">
            @php
                $isOwner = auth()->check() && $request->animal->user_id === auth()->id();
                $isRequester = auth()->check() && $request->user_id === auth()->id();
                $backUrl = $isOwner 
                    ? route('dashboard.received-requests') 
                    : ($isRequester ? route('dashboard.adoptions') : url()->previous());
                $backLabel = $isOwner ? 'Mes demandes reçues' : ($isRequester ? 'Mes demandes' : 'Retour');
            @endphp
            <a href="{{ $backUrl }}" class="back-link mb-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                {{ $backLabel }}
            </a>

            <!-- Header -->
            <div class="adoption-header">
                <div>
                    <h1>Demande d'adoption #{{ $request->id }}</h1>
                    <p class="text-muted">Soumise le {{ $request->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                @php
                    $statusLabels = [
                        'pending' => 'En attente',
                        'reviewing' => 'En cours d\'examen',
                        'approved' => 'Approuvée',
                        'rejected' => 'Refusée',
                        'cancelled' => 'Annulée',
                    ];
                @endphp
                <span class="adoption-status-badge {{ $request->status }}">
                    {{ $statusLabels[$request->status] ?? $request->status }}
                </span>
            </div>

            <div class="adoption-grid">
                <!-- Left Column -->
                <div>
                    <!-- Animal Card -->
                    <div class="adoption-card mb-lg">
                        <h3>Animal concerné</h3>
                        <a href="{{ route('animals.show', $request->animal) }}" class="animal-preview">
                            <img src="{{ $request->animal->primary_photo_url }}" alt="{{ $request->animal->name }}">
                            <div class="animal-preview-info">
                                <h4>{{ $request->animal->name }}</h4>
                                <p>{{ $request->animal->species_label }} · {{ $request->animal->breed }}</p>
                                <p>{{ $request->animal->age_display }}</p>
                            </div>
                        </a>
                    </div>

                    <!-- Demandeur Card -->
                    <div class="adoption-card">
                        <h3>Demandeur</h3>
                        <div class="detail-list">
                            <div class="detail-item">
                                <span class="detail-label">Nom</span>
                                <span class="detail-value">{{ $request->user->name }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Email</span>
                                <span class="detail-value">{{ $request->user->email }}</span>
                            </div>
                            @if($request->user->phone)
                            <div class="detail-item">
                                <span class="detail-label">Téléphone</span>
                                <span class="detail-value">{{ $request->user->phone }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Situation Card -->
                    <div class="adoption-card mb-lg">
                        <h3>Situation du demandeur</h3>
                        <div class="detail-list">
                            @if($request->housing_type)
                            <div class="detail-item">
                                <span class="detail-label">Type de logement</span>
                                <span class="detail-value">
                                    @switch($request->housing_type)
                                        @case('house') Maison @break
                                        @case('apartment') Appartement @break
                                        @case('farm') Ferme @break
                                        @default {{ $request->housing_type }}
                                    @endswitch
                                </span>
                            </div>
                            @endif
                            <div class="detail-item">
                                <span class="detail-label">Jardin/Extérieur</span>
                                <span class="detail-value">{{ $request->has_garden ? 'Oui' : 'Non' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Autres animaux</span>
                                <span class="detail-value">{{ $request->has_other_pets ? 'Oui' : 'Non' }}</span>
                            </div>
                            @if($request->other_pets_description)
                            <div class="detail-item">
                                <span class="detail-label">Détails</span>
                                <span class="detail-value">{{ $request->other_pets_description }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Motivation Card -->
                    <div class="adoption-card">
                        <h3>Motivation</h3>
                        <div class="motivation-box">
                            <p>{{ $request->motivation }}</p>
                        </div>

                        @if($request->admin_notes && (auth()->user()?->isAdmin() || $request->status !== 'pending'))
                            <div class="admin-notes">
                                <h4>Notes de l'équipe</h4>
                                <p>{{ $request->admin_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="adoption-actions">
                @if($request->status === 'pending')
                    @can('cancel', $request)
                        <form action="{{ route('adoptions.cancel', $request) }}" method="POST" 
                            onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette demande ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 6 6 18M6 6l12 12"/>
                                </svg>
                                Annuler ma demande
                            </button>
                        </form>
                    @endcan

                    @can('approve', $request)
                        <form action="{{ route('adoptions.approve', $request) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                Approuver
                            </button>
                        </form>
                        <form action="{{ route('adoptions.reject', $request) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 6 6 18M6 6l12 12"/>
                                </svg>
                                Refuser
                            </button>
                        </form>
                    @endcan
                @endif

                @if($request->status === 'approved')
                    <div class="alert alert-success" style="width: 100%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <span>Félicitations ! Votre demande d'adoption a été approuvée.</span>
                    </div>
                @endif

                @if($request->status === 'rejected')
                    <div class="alert alert-danger" style="width: 100%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        <span>Votre demande d'adoption a été refusée.</span>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
