<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->is_super_admin) {
            return $this->superAdminDashboard($request);
        }
        
        if ($user->is_admin) {
            return $this->adminDashboard($request);
        }
        
        return $this->userDashboard($request);
    }

    protected function userDashboard(Request $request)
    {
        $query = Incident::where("user_id", auth()->id());

        if ($request->status && $request->status !== "") {
            $query->where("status", $request->status);
        }

        if ($request->category && $request->category !== "") {
            $query->where("category", $request->category);
        }

        $incidents = $query->orderByDesc("created_at")->paginate(10);

        return view("dashboard.user", compact("incidents"));
    }

    protected function adminDashboard(Request $request)
    {
        $stats = [
            "total" => Incident::count(),
            "open" => Incident::where("status", "open")->count(),
            "in_progress" => Incident::where("status", "in_progress")->count(),
            "resolved" => Incident::where("status", "resolved")->count(),
        ];

        $recentIncidents = Incident::with(["reporter"])
            ->orderByDesc("created_at")
            ->limit(5)
            ->get();

        $statusChart = [
            "labels" => ["Open", "In Progress", "Resolved", "Closed"],
            "data" => [
                Incident::where("status", "open")->count(),
                Incident::where("status", "in_progress")->count(),
                Incident::where("status", "resolved")->count(),
                Incident::where("status", "closed")->count(),
            ]
        ];

        $categoryChart = Incident::select("category")
            ->selectRaw("COUNT(*) as count")
            ->groupBy("category")
            ->pluck("count", "category")
            ->toArray();

        $categoryLabels = array_keys($categoryChart);
        $categoryData = array_values($categoryChart);

        $resolvedIncidents = Incident::whereNotNull("resolved_at")
            ->whereNotNull("created_at")
            ->get();
        
        $avgResolutionHours = 0;
        if ($resolvedIncidents->count() > 0) {
            $totalHours = $resolvedIncidents->sum(function($incident) {
                return $incident->created_at->diffInHours($incident->resolved_at);
            });
            $avgResolutionHours = round($totalHours / $resolvedIncidents->count(), 1);
        }

        $apiToken = $request->session()->get('api_token', auth()->user()->api_token);

        return view("dashboard.admin", compact("stats", "recentIncidents", "statusChart", "categoryLabels", "categoryData", "avgResolutionHours", "apiToken"));
    }

    protected function superAdminDashboard(Request $request)
    {
        $stats = [
            "total_users" => User::count(),
            "total_incidents" => Incident::count(),
            "open_incidents" => Incident::where("status", "open")->count(),
            "resolved_incidents" => Incident::where("status", "resolved")->count(),
        ];

        $statusChart = [
            "labels" => ["Open", "In Progress", "Resolved", "Closed"],
            "data" => [
                Incident::where("status", "open")->count(),
                Incident::where("status", "in_progress")->count(),
                Incident::where("status", "resolved")->count(),
                Incident::where("status", "closed")->count(),
            ]
        ];

        $categoryChart = Incident::select("category")
            ->selectRaw("COUNT(*) as count")
            ->groupBy("category")
            ->pluck("count", "category")
            ->toArray();

        $categoryLabels = array_keys($categoryChart);
        $categoryData = array_values($categoryChart);

        $resolvedIncidents = Incident::whereNotNull("resolved_at")
            ->whereNotNull("created_at")
            ->get();
        
        $avgResolutionHours = 0;
        if ($resolvedIncidents->count() > 0) {
            $totalHours = $resolvedIncidents->sum(function($incident) {
                return $incident->created_at->diffInHours($incident->resolved_at);
            });
            $avgResolutionHours = round($totalHours / $resolvedIncidents->count(), 1);
        }

        $recentIncidents = Incident::with(["reporter"])
            ->orderByDesc("created_at")
            ->limit(5)
            ->get();

        $apiToken = $request->session()->get('api_token', auth()->user()->api_token);

        return view("dashboard.superadmin", compact("stats", "statusChart", "categoryLabels", "categoryData", "avgResolutionHours", "apiToken", "recentIncidents"));
    }
}
