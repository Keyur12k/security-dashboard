<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\AuditLog;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Incident::where("user_id", auth()->id());

        if ($request->status && $request->status !== "") {
            $query->where("status", $request->status);
        }

        if ($request->category && $request->category !== "") {
            $query->where("category", $request->category);
        }

        $incidents = $query->orderByDesc("created_at")->paginate(10);

        return view("incidents.index", compact("incidents"));
    }

    public function create()
    {
        return view("incidents.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "description" => "required|string",
            "category" => "required|in:phishing,malware,ransomware,unauthorized_access,data_breach,insider_threat,dos_ddos,other",
            "priority" => "required|in:low,medium,high,critical",
            "evidence" => "nullable|file|mimes:jpg,jpeg,png,pdf|max:10240",
        ]);

        $data = [
            "user_id" => auth()->id(),
            "title" => $request->title,
            "description" => $request->description,
            "category" => $request->category,
            "priority" => $request->priority,
            "status" => "open",
        ];

        if ($request->hasFile("evidence")) {
            $path = $request->file("evidence")->store("evidence", "public");
            $data["evidence_path"] = $path;
        }

        $incident = Incident::create($data);

        NotificationHelper::newIncidentReported($incident, auth()->user());

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => Incident::class,
            "auditable_id" => $incident->id,
            "action" => "created",
            "new_values" => $data,
            "ip_address" => $request->ip(),
            "user_agent" => $request->userAgent(),
        ]);

        return redirect()->route("incidents.index")->with("success", "Incident reported successfully.");
    }

    public function show(Incident $incident)
    {
        if (!Auth::user()->is_admin && $incident->user_id !== auth()->id()) {
            abort(403);
        }

        return view("incidents.show", compact("incident"));
    }

    public function adminIndex(Request $request)
    {
        $query = Incident::query();

        if ($request->status && $request->status !== "") {
            $query->where("status", $request->status);
        }

        if ($request->category && $request->category !== "") {
            $query->where("category", $request->category);
        }

        if ($request->date_from && $request->date_from !== "") {
            $query->whereDate("created_at", ">=", $request->date_from);
        }

        if ($request->date_to && $request->date_to !== "") {
            $query->whereDate("created_at", "<=", $request->date_to);
        }

        $incidents = $query->with(["reporter", "assignee"])
            ->orderByDesc("created_at")
            ->paginate(15);

        $admins = User::role(["admin", "super_admin"])->get();

        return view("incidents.admin.index", compact("incidents", "admins"));
    }

    public function adminUpdate(Request $request, Incident $incident)
    {
        $request->validate([
            "status" => "required|in:open,in_progress,resolved,closed",
            "assigned_to" => "nullable|exists:users,id",
        ]);

        $oldValues = [
            "status" => $incident->status,
            "assigned_to" => $incident->assigned_to,
        ];

        $admin = auth()->user();
        $statusChanged = $oldValues["status"] !== $request->status;
        $assignedChanged = $oldValues["assigned_to"] !== $request->assigned_to;

        $incident->update([
            "status" => $request->status,
            "assigned_to" => $request->assigned_to,
            "resolved_at" => $request->status === "resolved" ? now() : null,
        ]);

        if ($statusChanged) {
            NotificationHelper::statusUpdate($incident, $request->status, $admin);
        }

        if ($assignedChanged && $request->assigned_to) {
            $assignee = User::find($request->assigned_to);
            NotificationHelper::incidentAssigned($incident, $assignee, $admin);
        }

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => Incident::class,
            "auditable_id" => $incident->id,
            "action" => "updated",
            "old_values" => $oldValues,
            "new_values" => [
                "status" => $incident->status,
                "assigned_to" => $incident->assigned_to,
            ],
            "ip_address" => $request->ip(),
            "user_agent" => $request->userAgent(),
        ]);

        return back()->with("success", "Incident updated successfully.");
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            "action" => "required|in:resolve,close,in_progress,assign",
            "ids" => "required|array",
        ]);

        $incidents = Incident::whereIn("id", $request->ids)->get();
        $admin = auth()->user();
        $actionLabel = "";
        $newStatus = "";

        foreach ($incidents as $incident) {
            $oldStatus = $incident->status;
            
            if ($request->action === "resolve") {
                $incident->update([
                    "status" => "resolved",
                    "resolved_at" => now(),
                ]);
                $actionLabel = "Bulk Resolve";
                $newStatus = "resolved";
            } elseif ($request->action === "close") {
                $incident->update([
                    "status" => "closed",
                ]);
                $actionLabel = "Bulk Close";
                $newStatus = "closed";
            } elseif ($request->action === "in_progress") {
                $incident->update([
                    "status" => "in_progress",
                ]);
                $actionLabel = "Bulk In Progress";
                $newStatus = "in_progress";
            }

            if ($oldStatus !== $incident->status) {
                NotificationHelper::statusUpdate($incident, $incident->status, $admin);
            }
        }

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => Incident::class,
            "auditable_id" => $incidents->first()->id,
            "action" => "bulk_updated",
            "old_values" => ["ids" => $request->ids, "action" => "status_change"],
            "new_values" => ["ids" => $request->ids, "action" => $actionLabel, "new_status" => $newStatus],
            "ip_address" => $request->ip(),
            "user_agent" => $request->userAgent(),
        ]);

        return back()->with("success", "Bulk action completed successfully.");
    }

    public function bulkAssign(Request $request)
    {
        $request->validate([
            "ids" => "required|array",
            "assign_to" => "required|exists:users,id",
        ]);

        $incidents = Incident::whereIn("id", $request->ids)->get();
        $assignee = User::find($request->assign_to);
        $admin = auth()->user();

        foreach ($incidents as $incident) {
            $incident->update([
                "assigned_to" => $request->assign_to,
            ]);
            NotificationHelper::incidentAssigned($incident, $assignee, $admin);
        }

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => Incident::class,
            "auditable_id" => $incidents->first()->id,
            "action" => "bulk_assigned",
            "old_values" => ["ids" => $request->ids],
            "new_values" => ["ids" => $request->ids, "assign_to" => $assignee->name, "assign_to_id" => $request->assign_to],
            "ip_address" => $request->ip(),
            "user_agent" => $request->userAgent(),
        ]);

        return back()->with("success", "Incidents assigned successfully.");
    }

    public function exportCSV(Request $request)
    {
        $ids = $request->ids ? json_decode($request->ids) : [];
        
        if (!empty($ids)) {
            $incidents = Incident::whereIn("id", $ids)->with(["reporter"])->get();
        } else {
            $incidents = Incident::with(["reporter"])->get();
        }

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=incidents-" . date("Y-m-d") . ".csv",
            "Pragma" => "no-cache",
            "Expires" => "0",
        ];

        $callback = function() use ($incidents) {
            $file = fopen("php://output", "w");
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ["ID", "Title", "Reporter", "Category", "Priority", "Status", "Created At", "Resolved At"]);
            
            foreach ($incidents as $incident) {
                fputcsv($file, [
                    "#" . str_pad($incident->id, 4, "0", STR_PAD_LEFT),
                    $incident->title,
                    $incident->reporter->name ?? "N/A",
                    ucfirst(str_replace("_", " ", $incident->category)),
                    ucfirst($incident->priority),
                    ucfirst(str_replace("_", " ", $incident->status)),
                    $incident->created_at->format("Y-m-d H:i"),
                    $incident->resolved_at ? $incident->resolved_at->format("Y-m-d H:i") : "Not Resolved",
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
