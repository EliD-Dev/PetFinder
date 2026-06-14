<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdoptionRequest;
use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Services\AdoptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdoptionController extends Controller
{
    public function __construct(
        private readonly AdoptionService $adoptionService
    ) {
    }

    /**
     * Display a listing of adoption requests (admin).
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AdoptionRequest::class);

        $requests = $this->adoptionService->getFilteredRequests(
            $request->only(['status', 'animal_id', 'sort', 'direction']),
            15
        );

        return view('adoptions.index', [
            'requests' => $requests,
            'filters' => $request->all(),
            'stats' => $this->adoptionService->getStats(),
        ]);
    }

    /**
     * Display user's adoption requests.
     */
    public function myRequests(Request $request): View
    {
        $requests = $this->adoptionService->getUserRequests($request->user());

        return view('adoptions.my-requests', [
            'requests' => $requests,
        ]);
    }

    /**
     * Show the form for creating an adoption request.
     */
    public function create(Animal $animal): View
    {
        $canAdopt = $this->adoptionService->canUserAdopt(auth()->user(), $animal);

        if (!$canAdopt['can_adopt']) {
            return view('adoptions.cannot-adopt', [
                'animal' => $animal,
                'reason' => $canAdopt['reason'],
                'existingRequest' => $canAdopt['existing_request'] ?? null,
            ]);
        }

        return view('adoptions.create', [
            'animal' => $animal,
        ]);
    }

    /**
     * Store a newly created adoption request.
     */
    public function store(StoreAdoptionRequest $request, Animal $animal): RedirectResponse
    {
        try {
            $adoptionRequest = $this->adoptionService->create(
                $animal,
                $request->user(),
                $request->validated()
            );

            return redirect()
                ->route('adoptions.show', $adoptionRequest)
                ->with('success', 'Votre demande d\'adoption a ete soumise avec succes.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified adoption request.
     */
    public function show(AdoptionRequest $adoptionRequest): View
    {
        $this->authorize('view', $adoptionRequest);

        $adoptionRequest->load(['animal', 'user', 'reviewer']);

        return view('adoptions.show', [
            'request' => $adoptionRequest,
        ]);
    }

    /**
     * Approve an adoption request (admin).
     */
    public function approve(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $this->authorize('approve', $adoptionRequest);

        $this->adoptionService->approve(
            $adoptionRequest,
            $request->user(),
            $request->input('notes')
        );

        return redirect()
            ->route('adoptions.show', $adoptionRequest)
            ->with('success', 'Demande d\'adoption approuvee.');
    }

    /**
     * Reject an adoption request (admin).
     */
    public function reject(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $this->authorize('reject', $adoptionRequest);

        $this->adoptionService->reject(
            $adoptionRequest,
            $request->user(),
            $request->input('notes')
        );

        return redirect()
            ->route('adoptions.show', $adoptionRequest)
            ->with('success', 'Demande d\'adoption refusee.');
    }

    /**
     * Cancel an adoption request.
     */
    public function cancel(AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $this->authorize('cancel', $adoptionRequest);

        $adoptionRequest->cancel();

        return redirect()
            ->route('adoptions.my-requests')
            ->with('success', 'Demande d\'adoption annulee.');
    }
}
