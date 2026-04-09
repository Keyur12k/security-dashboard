<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    public function statusChart()
    {
        $data = [
            'open' => Incident::where('status', 'open')->count(),
            'in_progress' => Incident::where('status', 'in_progress')->count(),
            'resolved' => Incident::where('status', 'resolved')->count(),
            'closed' => Incident::where('status', 'closed')->count(),
        ];

        return response()->json([
            'labels' => ['Open', 'In Progress', 'Resolved', 'Closed'],
            'data' => array_values($data)
        ]);
    }

    public function categoryChart()
    {
        $categories = Incident::select('category')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        return response()->json([
            'labels' => array_keys($categories),
            'data' => array_values($categories)
        ]);
    }

    public function stats()
    {
        $stats = [
            'total' => Incident::count(),
            'open' => Incident::where('status', 'open')->count(),
            'in_progress' => Incident::where('status', 'in_progress')->count(),
            'resolved' => Incident::where('status', 'resolved')->count(),
        ];

        $resolvedIncidents = Incident::whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->get();

        $avgResolutionHours = 0;
        if ($resolvedIncidents->count() > 0) {
            $totalHours = $resolvedIncidents->sum(function($incident) {
                return $incident->created_at->diffInHours($incident->resolved_at);
            });
            $avgResolutionHours = round($totalHours / $resolvedIncidents->count(), 1);
        }

        return response()->json([
            'stats' => $stats,
            'avg_resolution_hours' => $avgResolutionHours
        ]);
    }
}
