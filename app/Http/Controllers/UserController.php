<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with("roles")->where("id", "!=", auth()->id())->paginate(15);
        return view("users.index", compact("users"));
    }

    public function create()
    {
        return view("users.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:8|max:20",
            "role" => "required|in:user,admin,super_admin",
            "status" => "required|in:active,inactive,blocked",
        ]);

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => bcrypt($request->password),
            "status" => $request->status,
        ]);
        $user->assignRole($request->role);

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => User::class,
            "auditable_id" => $user->id,
            "action" => "created",
            "new_values" => [
                "name" => $request->name,
                "email" => $request->email,
                "role" => $request->role,
                "status" => $request->status,
            ],
            "ip_address" => $request->ip(),
            "user_agent" => $request->userAgent(),
        ]);

        return redirect()->route("admin.users.index")->with("success", "User created successfully.");
    }

    public function edit(User $user)
    {
        return view("users.edit", compact("user"));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email," . $user->id,
            "role" => "required|in:user,admin,super_admin",
            "status" => "required|in:active,inactive,blocked",
        ]);

        $oldValues = [
            "name" => $user->name,
            "email" => $user->email,
            "role" => $user->getRoleNames()->first(),
            "status" => $user->status,
        ];

        $data = [
            "name" => $request->name,
            "email" => $request->email,
            "status" => $request->status,
        ];

        $user->update($data);
        $user->syncRoles([$request->role]);

        $newValues = [
            "name" => $request->name,
            "email" => $request->email,
            "role" => $request->role,
            "status" => $request->status,
        ];

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => User::class,
            "auditable_id" => $user->id,
            "action" => "updated",
            "old_values" => $oldValues,
            "new_values" => $newValues,
            "ip_address" => $request->ip(),
            "user_agent" => $request->userAgent(),
        ]);

        return redirect()->route("admin.users.index")->with("success", "User updated successfully.");
    }

    public function toggleStatus(User $user)
    {
        $oldStatus = $user->status;
        $newStatus = $user->status === "blocked" ? "active" : "blocked";
        $user->update(["status" => $newStatus]);

        AuditLog::create([
            "user_id" => auth()->id(),
            "auditable_type" => User::class,
            "auditable_id" => $user->id,
            "action" => "status_changed",
            "old_values" => ["status" => $oldStatus],
            "new_values" => ["status" => $newStatus],
            "ip_address" => request()->ip(),
            "user_agent" => request()->userAgent(),
        ]);

        return back()->with("success", "User status updated.");
    }
}
