<?php
namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function globalSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2|max:100',
        ]);

        $query = $request->query;
        $filters = $request->only(['types', 'status', 'date_from', 'date_to', 'doctor_id', 'patient_id', 'specialty', 'gender', 'limit']);

        if (isset($filters['types']) && is_string($filters['types'])) {
            $filters['types'] = explode(',', $filters['types']);
        }

        $results = $this->searchService->globalSearch($query, $filters);

        return response()->json($results);
    }

    public function searchPage(Request $request)
    {
        return view('search.index');
    }

    public function quickSearch(Request $request)
    {
        $request->validate(['query' => 'required|string|min:2']);

        $query = $request->query;
        $filters = ['limit' => 5];

        $results = $this->searchService->globalSearch($query, $filters);

        return response()->json($results);
    }
}
