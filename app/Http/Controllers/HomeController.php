<?php

namespace App\Http\Controllers;

use App\Services\AnimalService;
use App\Services\ReportService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly AnimalService $animalService,
        private readonly ReportService $reportService
    ) {
    }

    /**
     * Display the home page.
     */
    public function index(): View
    {
        $adoptableAnimals = $this->animalService->getAdoptableAnimals(8);
        $recentlyLostAnimals = $this->animalService->getRecentlyLostAnimals(6);
        $stats = $this->animalService->getStats();
        $reportsForMap = $this->reportService->getReportsForMap(30, 50);

        return view('home', [
            'adoptableAnimals' => $adoptableAnimals,
            'recentlyLostAnimals' => $recentlyLostAnimals,
            'stats' => $stats,
            'reportsForMap' => $reportsForMap,
        ]);
    }
}
