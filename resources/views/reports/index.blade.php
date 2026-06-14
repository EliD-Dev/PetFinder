<x-layouts.app title="Signalements">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pages/reports.css') }}">
    @endpush

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Signalements</h1>
            <p class="page-description">Consultez les animaux perdus et trouves</p>
        </div>
    </section>

    <!-- Report Type Tabs -->
    <section class="section">
        <div class="container">
            <div class="report-type-tabs">
                <a href="{{ route('reports.index') }}" class="report-type-tab {{ !request('type') ? 'active' : '' }}">
                    <span class="report-type-label">Tous</span>
                    <span class="report-type-count">{{ $reports->total() }}</span>
                </a>
                <a href="{{ route('reports.lost') }}"
                    class="report-type-tab lost {{ request('type') == 'lost' ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="report-type-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <span class="report-type-label">Perdus</span>
                </a>
                <a href="{{ route('reports.found') }}"
                    class="report-type-tab found {{ request('type') == 'found' ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="report-type-icon" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <span class="report-type-label">Trouves</span>
                </a>
            </div>

            <!-- Reports List -->
            <div class="grid gap-lg">
                @forelse($reports as $report)
                    <article class="report-card">
                        <div class="report-card-image">
                            @if($report->photos && count($report->photos) > 0)
                                <img src="{{ asset('storage/' . $report->photos[0]) }}" alt="{{ $report->title }}">
                            @elseif($report->animal && $report->animal->primary_photo_url)
                                <img src="{{ $report->animal->primary_photo_url }}" alt="{{ $report->title }}">
                            @else
                                <img src="https://placehold.co/300x200/e2e8f0/64748b?text={{ urlencode($report->type_label) }}"
                                    alt="{{ $report->title }}">
                            @endif
                            <span
                                class="badge badge-{{ $report->type_color }} report-card-type">{{ $report->type_label }}</span>
                        </div>
                        <div class="report-card-body">
                            <div class="report-card-header">
                                <h3 class="report-card-title">
                                    <a href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                                </h3>
                                <span class="report-card-date">{{ $report->event_date->format('d/m/Y') }}</span>
                            </div>
                            <p class="report-card-description">{{ Str::limit($report->description, 150) }}</p>
                            <div class="report-card-location">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                {{ $report->city ?? $report->location_address ?? 'Localisation non precisee' }}
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14,2 14,8 20,8" />
                            </svg>
                        </div>
                        <h3 class="empty-state-title">Aucun signalement</h3>
                        <p class="empty-state-text">Il n'y a pas encore de signalements pour cette categorie.</p>
                        @auth
                            <a href="{{ route('reports.create') }}" class="btn btn-primary">Creer un signalement</a>
                        @endauth
                    </div>
                @endforelse
            </div>

            @if($reports->hasPages())
                <div class="pagination">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>