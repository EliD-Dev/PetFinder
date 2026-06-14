<x-layouts.app :title="'Adoption non disponible - ' . $animal->name">
    <section class="section">
        <div class="container" style="max-width: 600px;">
            <div class="text-center">
                <div class="mb-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="var(--color-warning)" stroke-width="1.5" style="margin: 0 auto;">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                <h1 class="text-2xl mb-md">Adoption non disponible</h1>
                
                <div class="card mb-xl">
                    <div class="card-body">
                        <div class="flex gap-md items-center justify-center mb-lg">
                            <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name }}" 
                                style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius-md);">
                            <div class="text-left">
                                <h3 class="mb-xs">{{ $animal->name }}</h3>
                                <p class="text-muted">{{ $animal->species_label }} · {{ $animal->breed }}</p>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            @switch($reason)
                                @case('already_requested')
                                    <p><strong>Vous avez déjà une demande en cours pour cet animal.</strong></p>
                                    <p class="mt-sm">Votre demande est actuellement en attente de traitement. Nous vous contacterons dès que possible.</p>
                                    @break
                                @case('not_adoptable')
                                    <p><strong>Cet animal n'est pas disponible à l'adoption.</strong></p>
                                    <p class="mt-sm">L'animal a peut-être déjà été adopté ou n'est plus disponible.</p>
                                    @break
                                @case('own_animal')
                                    <p><strong>Vous ne pouvez pas adopter votre propre animal.</strong></p>
                                    @break
                                @default
                                    <p><strong>L'adoption n'est pas possible pour le moment.</strong></p>
                                    <p class="mt-sm">{{ $reason }}</p>
                            @endswitch
                        </div>

                        @if(isset($existingRequest))
                            <div class="mt-lg p-md" style="background: var(--color-bg-secondary); border-radius: var(--radius-md);">
                                <p class="text-sm text-muted mb-xs">Votre demande existante :</p>
                                <p class="mb-xs">
                                    <strong>Statut :</strong>
                                    <span class="badge badge-{{ $existingRequest->status === 'approved' ? 'success' : ($existingRequest->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ $existingRequest->status_label }}
                                    </span>
                                </p>
                                <p class="text-sm text-muted">Soumise le {{ $existingRequest->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex gap-md justify-center">
                    <a href="{{ route('animals.show', $animal) }}" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                        Retour à la fiche
                    </a>
                    <a href="{{ route('animals.adoptable') }}" class="btn btn-primary">
                        Voir d'autres animaux
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
