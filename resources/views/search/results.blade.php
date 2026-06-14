<x-layouts.app title="Résultats de recherche">
    <div class="container mt-lg mb-lg">
        <h1 class="page-title mb-md">Résultats pour "{{ $query }}"</h1>

        <section class="mb-lg">
            <h2 class="mb-md">Animaux ({{ $animals->count() }})</h2>
            @if($animals->count() > 0)
                <div class="animals-grid">
                    @foreach($animals as $animal)
                        <article class="animal-card">
                            <div class="animal-card-image">
                                <img src="{{ $animal->primary_photo_url }}" alt="{{ $animal->name }}">
                                <span class="badge badge-success animal-card-badge">A adopter</span>
                            </div>
                            <div class="animal-card-body">
                                <h3 class="animal-card-name">{{ $animal->name }}</h3>
                                <div class="animal-card-meta">
                                    <span>{{ $animal->species_label ?? $animal->species }}</span>
                                    <span>{{ $animal->gender === 'male' ? 'Mâle' : 'Femelle' }}</span>
                                </div>
                            </div>
                            <a href="{{ route('animals.show', $animal) }}" class="card-footer flex-between">
                                <span class="text-muted">Voir le profil</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Aucun animal trouvé.</p>
            @endif
        </section>

        <section>
            <h2 class="mb-md">Signalements ({{ $reports->count() }})</h2>
            @if($reports->count() > 0)
                <div class="reports-grid">
                    @foreach($reports as $report)
                        <article class="report-card report-card-{{ $report->type }}">
                            <div class="report-card-image">
                                @if(isset($report->photos[0]))
                                    <img src="{{ asset('storage/' . $report->photos[0]) }}" alt="{{ $report->title }}">
                                @elseif($report->animal && $report->animal->primary_photo_url)
                                    <img src="{{ $report->animal->primary_photo_url }}" alt="{{ $report->title }}">
                                @else
                                    <div class="table-placeholder">🐾</div>
                                @endif
                                <span class="badge badge-{{ $report->type === 'lost' ? 'danger' : 'success' }} report-card-type">
                                    {{ $report->type === 'lost' ? 'Perdu' : 'Trouvé' }}
                                </span>
                            </div>
                            <div class="report-card-body">
                                <h3 class="report-card-title">
                                    <a href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                                </h3>
                                <div class="report-card-location">
                                    {{ $report->city }}
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Aucun signalement trouvé.</p>
            @endif
        </section>
    </div>
</x-layouts.app>
