<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {
    }

    /**
     * Display a listing of reports.
     */
    public function index(Request $request): View
    {
        $reports = $this->reportService->getFilteredReports(
            $request->only(['type', 'status', 'city', 'latitude', 'longitude', 'radius', 'days', 'sort', 'direction']),
            12
        );

        return view('reports.index', [
            'reports' => $reports,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Display lost animal reports.
     */
    public function lost(Request $request): View
    {
        $filters = array_merge($request->all(), ['type' => 'lost']);
        $reports = $this->reportService->getFilteredReports($filters, 12);

        return view('reports.lost', [
            'reports' => $reports,
            'filters' => $filters,
        ]);
    }

    /**
     * Display found animal reports.
     */
    public function found(Request $request): View
    {
        $filters = array_merge($request->all(), ['type' => 'found']);
        $reports = $this->reportService->getFilteredReports($filters, 12);

        return view('reports.found', [
            'reports' => $reports,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new report.
     */
    public function create(Request $request): View
    {
        $type = $request->get('type', 'lost');

        return view('reports.create', [
            'type' => $type,
        ]);
    }

    /**
     * Store a newly created report.
     */
    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = $this->reportService->create(
            $request->validated(),
            $request->user()->id
        );

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Signalement cree avec succes.');
    }

    /**
     * Display the specified report.
     */
    public function show(Report $report): View
    {
        $report->incrementViews();
        $report->load(['animal', 'user']);

        $matches = $this->reportService->findMatches($report);

        return view('reports.show', [
            'report' => $report,
            'matches' => $matches,
        ]);
    }

    /**
     * Show the form for editing the specified report.
     */
    public function edit(Report $report): View
    {
        $this->authorize('update', $report);

        return view('reports.edit', [
            'report' => $report,
        ]);
    }

    /**
     * Update the specified report.
     */
    public function update(StoreReportRequest $request, Report $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $this->reportService->update($report, $request->validated());

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Signalement mis a jour avec succes.');
    }

    /**
     * Mark report as resolved.
     */
    public function resolve(Report $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $this->reportService->resolve($report);

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Signalement marque comme resolu.');
    }

    /**
     * Remove the specified report.
     */
    public function destroy(Report $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Signalement supprime avec succes.');
    }

    /**
     * Get reports for map display (API endpoint).
     */
    public function mapData(Request $request): JsonResponse
    {
        $days = $request->get('days', 30);
        $reports = $this->reportService->getReportsForMap($days, 100);

        return response()->json($reports);
    }

    /**
     * Delete a specific photo from the report.
     */
    public function deletePhoto(Request $request, Report $report, int $index)
    {
        $this->authorize('update', $report);

        $photos = $report->photos ?? [];

        // Filter to only valid string paths
        $validPhotos = array_values(array_filter($photos, fn($p) => is_string($p) && !empty($p)));

        if (isset($validPhotos[$index])) {
            $photoPath = $validPhotos[$index];

            // Delete the file from storage
            \Illuminate\Support\Facades\Storage::disk('public')->delete($photoPath);

            // Remove from array
            unset($validPhotos[$index]);
            $report->photos = array_values($validPhotos);
            $report->save();

            // Return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Photo supprimée avec succès.',
                    'remaining_photos' => count($report->photos)
                ]);
            }
        } else {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Photo non trouvée.'
                ], 404);
            }
        }

        return redirect()
            ->route('reports.edit', $report)
            ->with('success', 'Photo supprimée avec succès.');
    }
}
