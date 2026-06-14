<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\AdoptionRequest;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Display the dashboard overview.
     */
    public function index()
    {
        $user = auth()->user();
        $stats = $user->getDashboardStats();

        // Get recent reports
        $recentReports = $user->reports()
            ->with('animal')
            ->latest()
            ->limit(5)
            ->get();

        // Get recent adoption requests made BY the user
        $recentAdoptions = $user->adoptionRequests()
            ->with('animal')
            ->latest()
            ->limit(5)
            ->get();

        // Get user's animals available for adoption
        $myAnimals = Animal::where('user_id', $user->id)
            ->where('status', 'adoptable')
            ->latest()
            ->limit(5)
            ->get();

        // Get pending requests FOR user's animals
        $pendingReceivedRequests = AdoptionRequest::whereHas('animal', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->where('status', 'pending')
            ->with(['animal', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        // Add counts to stats
        $stats['my_animals'] = Animal::where('user_id', $user->id)->where('status', 'adoptable')->count();
        $stats['pending_received'] = AdoptionRequest::whereHas('animal', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'pending')->count();

        return view('dashboard.index', compact(
            'user',
            'stats',
            'recentReports',
            'recentAdoptions',
            'myAnimals',
            'pendingReceivedRequests'
        ));
    }

    /**
     * Display the profile edit form.
     */
    public function profile()
    {
        $user = auth()->user();
        return view('dashboard.profile', compact('user'));
    }

    /**
     * Update the user's profile.
     */
    public function updateProfile(UpdateUserRequest $request)
    {
        $user = auth()->user();
        $validated = $request->validated();

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['profile_photo_path'] = $path;
        }

        // Remove avatar key from validated data (we use profile_photo_path)
        unset($validated['avatar']);

        $user->update($validated);

        return redirect()->route('dashboard.profile')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    /**
     * Display the user's reports.
     */
    public function signalements(Request $request)
    {
        $user = auth()->user();

        $query = $user->reports()->with('animal');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.signalements', compact('reports'));
    }

    /**
     * Display the user's adoption requests (made BY the user).
     */
    public function adoptions(Request $request)
    {
        $user = auth()->user();

        $query = $user->adoptionRequests()->with('animal');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $adoptions = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.adoptions', compact('adoptions'));
    }

    /**
     * Display the user's animals for adoption.
     */
    public function myAnimals(Request $request)
    {
        $user = auth()->user();

        $query = Animal::where('user_id', $user->id);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $animals = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.my-animals', compact('animals'));
    }

    /**
     * Display adoption requests received FOR user's animals.
     */
    public function receivedRequests(Request $request)
    {
        $user = auth()->user();

        $query = AdoptionRequest::whereHas('animal', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['animal', 'user']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by animal
        if ($request->filled('animal_id')) {
            $query->where('animal_id', $request->animal_id);
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        // Get user's animals for filter dropdown
        $myAnimals = Animal::where('user_id', $user->id)
            ->where('status', 'adoptable')
            ->get();

        return view('dashboard.received-requests', compact('requests', 'myAnimals'));
    }

    /**
     * Delete the user's avatar.
     */
    public function deleteAvatar()
    {
        $user = auth()->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->update(['profile_photo_path' => null]);
        }

        return redirect()->route('dashboard.profile')
            ->with('success', 'Photo de profil supprimée.');
    }
}

