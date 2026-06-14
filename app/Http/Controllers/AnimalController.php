<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnimalRequest;
use App\Models\Animal;
use App\Services\AnimalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimalController extends Controller
{
    public function __construct(
        private readonly AnimalService $animalService
    ) {
    }

    /**
     * Display a listing of animals.
     */
    public function index(Request $request): View
    {
        $animals = $this->animalService->getFilteredAnimals(
            $request->only(['species', 'status', 'gender', 'size', 'search', 'latitude', 'longitude', 'radius', 'shelter_id', 'sort', 'direction']),
            12
        );

        return view('animals.index', [
            'animals' => $animals,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Display animals available for adoption.
     */
    public function adoptable(Request $request): View
    {
        $filters = array_merge($request->all(), ['status' => 'adoptable']);
        $animals = $this->animalService->getFilteredAnimals($filters, 12);

        return view('animals.adoptable', [
            'animals' => $animals,
            'filters' => $filters,
        ]);
    }

    /**
     * Display lost animals.
     */
    public function lost(Request $request): View
    {
        $filters = array_merge($request->all(), ['status' => 'lost']);
        $animals = $this->animalService->getFilteredAnimals($filters, 12);

        return view('animals.lost', [
            'animals' => $animals,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new animal.
     */
    public function create(): View
    {
        return view('animals.create');
    }

    /**
     * Store a newly created animal.
     */
    public function store(StoreAnimalRequest $request): RedirectResponse
    {
        $animal = $this->animalService->create(
            array_merge($request->validated(), ['user_id' => $request->user()->id])
        );

        return redirect()
            ->route('animals.show', $animal)
            ->with('success', 'Animal ajoute avec succes.');
    }

    /**
     * Display the specified animal.
     */
    public function show(Animal $animal): View
    {
        $animal->load(['shelter', 'user', 'reports']);
        $potentialMatches = collect();

        if (in_array($animal->status, ['lost', 'found'])) {
            $potentialMatches = $this->animalService->findPotentialMatches($animal);
        }

        return view('animals.show', [
            'animal' => $animal,
            'potentialMatches' => $potentialMatches,
        ]);
    }

    /**
     * Show the form for editing the specified animal.
     */
    public function edit(Animal $animal): View
    {
        $this->authorize('update', $animal);

        return view('animals.edit', [
            'animal' => $animal,
        ]);
    }

    /**
     * Update the specified animal.
     */
    public function update(StoreAnimalRequest $request, Animal $animal): RedirectResponse
    {
        $this->authorize('update', $animal);

        $this->animalService->update($animal, $request->validated());

        return redirect()
            ->route('animals.show', $animal)
            ->with('success', 'Animal mis a jour avec succes.');
    }

    /**
     * Remove the specified animal.
     */
    public function destroy(Animal $animal): RedirectResponse
    {
        $this->authorize('delete', $animal);

        $animal->delete();

        return redirect()
            ->route('animals.index')
            ->with('success', 'Animal supprime avec succes.');
    }
}
