<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with("user");

        if ($request->has("action") && $request->action) {
            $query->where("action", $request->action);
        }

        if ($request->has("user_id") && $request->user_id) {
            $query->where("user_id", $request->user_id);
        }

        if ($request->has("date_from") && $request->date_from) {
            $query->whereDate("created_at", ">=", $request->date_from);
        }

        if ($request->has("date_to") && $request->date_to) {
            $query->whereDate("created_at", "<=", $request->date_to);
        }

        if ($request->has("model_type") && $request->model_type) {
            $query->where("auditable_type", $request->model_type);
        }

        $logs = $query->orderByDesc("created_at")->paginate(20);
        $users = User::select("id", "name")->orderBy("name")->get();
        $modelTypes = AuditLog::select("auditable_type")->distinct()->pluck("auditable_type");

        return view("audit-logs.index", compact("logs", "users", "modelTypes"));
    }
}
