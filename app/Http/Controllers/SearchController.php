<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Report;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Handle the global search.
     */
    public function search(Request $request)
    {
        $query = $request->input('search');

        if (empty($query)) {
            return redirect()->back();
        }

        $animals = Animal::search($query)->get();
        $reports = Report::search($query)->get();

        return view('search.results', compact('animals', 'reports', 'query'));
    }
}
