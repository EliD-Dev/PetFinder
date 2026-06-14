<?php

namespace App\Services;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AdoptionService
{
    /**
     * Get paginated adoption requests with filters.
     */
    public function getFilteredRequests(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = AdoptionRequest::query()->with(['animal', 'user', 'reviewer']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['animal_id'])) {
            $query->forAnimal($filters['animal_id']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        $sortField = $filters['sort'] ?? 'created_at';
        $sortDirection = $filters['direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Create a new adoption request.
     */
    public function create(Animal $animal, User $user, array $data): AdoptionRequest
    {
        // Check if user already has a pending request for this animal
        $existingRequest = AdoptionRequest::where('animal_id', $animal->id)
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'reviewing'])
            ->first();

        if ($existingRequest) {
            throw new \Exception('Vous avez deja une demande en cours pour cet animal.');
        }

        // Check if animal is still adoptable
        if ($animal->status !== 'adoptable') {
            throw new \Exception('Cet animal n\'est plus disponible a l\'adoption.');
        }

        $adoptionRequest = AdoptionRequest::create([
            'animal_id' => $animal->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'motivation' => $data['motivation'],
            'living_situation' => $data['living_situation'] ?? null,
            'has_garden' => $data['has_garden'] ?? null,
            'has_other_pets' => $data['has_other_pets'] ?? null,
            'other_pets_description' => $data['other_pets_description'] ?? null,
            'has_children' => $data['has_children'] ?? null,
            'experience_with_animals' => $data['experience_with_animals'] ?? null,
            'housing_type' => $data['housing_type'] ?? null,
            'landlord_agreement' => $data['landlord_agreement'] ?? null,
            'veterinarian_info' => $data['veterinarian_info'] ?? null,
        ]);

        // Notify the animal owner
        if ($animal->user_id && $animal->user) {
            $animal->user->notify(new \App\Notifications\NewAdoptionRequest($adoptionRequest));
        }

        return $adoptionRequest;
    }

    /**
     * Approve an adoption request.
     */
    public function approve(AdoptionRequest $request, User $reviewer, ?string $notes = null): void
    {
        $request->approve($reviewer, $notes);

        // Notify the requester
        $request->user->notify(new \App\Notifications\AdoptionRequestStatusChanged($request, 'approved'));

        // Reject all other pending requests for this animal
        $otherRequests = AdoptionRequest::where('animal_id', $request->animal_id)
            ->where('id', '!=', $request->id)
            ->whereIn('status', ['pending', 'reviewing'])
            ->get();

        foreach ($otherRequests as $otherRequest) {
            $otherRequest->update([
                'status' => 'rejected',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'admin_notes' => 'Automatiquement refuse car un autre candidat a ete selectionne.',
            ]);
            // Notify each rejected requester
            $otherRequest->user->notify(new \App\Notifications\AdoptionRequestStatusChanged($otherRequest, 'rejected'));
        }
    }

    /**
     * Reject an adoption request.
     */
    public function reject(AdoptionRequest $request, User $reviewer, ?string $notes = null): void
    {
        $request->reject($reviewer, $notes);

        // Notify the requester
        $request->user->notify(new \App\Notifications\AdoptionRequestStatusChanged($request, 'rejected'));
    }

    /**
     * Get user's adoption requests.
     */
    public function getUserRequests(User $user): Collection
    {
        return AdoptionRequest::where('user_id', $user->id)
            ->with('animal')
            ->latest()
            ->get();
    }

    /**
     * Get pending requests count for dashboard.
     */
    public function getPendingCount(): int
    {
        return AdoptionRequest::pending()->count();
    }

    /**
     * Get stats for dashboard.
     */
    public function getStats(): array
    {
        return [
            'pending' => AdoptionRequest::pending()->count(),
            'reviewing' => AdoptionRequest::reviewing()->count(),
            'approved_this_month' => AdoptionRequest::approved()
                ->where('reviewed_at', '>=', now()->startOfMonth())
                ->count(),
            'rejected_this_month' => AdoptionRequest::rejected()
                ->where('reviewed_at', '>=', now()->startOfMonth())
                ->count(),
        ];
    }

    /**
     * Check if user can adopt.
     */
    public function canUserAdopt(User $user, Animal $animal): array
    {
        // Check if user already has a request for this animal
        $existingRequest = AdoptionRequest::where('animal_id', $animal->id)
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'reviewing', 'approved'])
            ->first();

        if ($existingRequest) {
            return [
                'can_adopt' => false,
                'reason' => 'Vous avez deja une demande pour cet animal.',
                'existing_request' => $existingRequest,
            ];
        }

        // Check if animal is adoptable
        if ($animal->status !== 'adoptable') {
            return [
                'can_adopt' => false,
                'reason' => 'Cet animal n\'est plus disponible a l\'adoption.',
            ];
        }

        return ['can_adopt' => true];
    }
}
