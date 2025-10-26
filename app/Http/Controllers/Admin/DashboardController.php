<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\FinancingRequest;
use App\Models\Partner;
use App\Models\Curiosity;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'properties' => Property::count(),
            'highlighted_properties' => Property::highlighted()->count(),
            'financing_requests' => FinancingRequest::pending()->count(),
            'partners' => Partner::active()->count(),
            'curiosities' => Curiosity::active()->count(),
        ];

        $recent_requests = FinancingRequest::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_requests'));
    }
}

