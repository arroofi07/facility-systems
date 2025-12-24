<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Facility;
use App\Models\Location;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        // Get condition counts
        $byCondition = Facility::query()
            ->select('condition', DB::raw('count(*) as count'))
            ->groupBy('condition')
            ->pluck('count', 'condition');

        $stats = [
            'total_facilities' => Facility::count(),
            'total_categories' => Category::count(),
            'total_locations' => Location::count(),
            'needs_attention' => Facility::needsAttention()->count(),
            'by_condition' => $byCondition,
            'by_category' => Category::withCount('facilities')
                ->orderByDesc('facilities_count')
                ->take(5)
                ->get(),
            'recent_facilities' => Facility::with(['category', 'location'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
