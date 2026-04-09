<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Incident extends Model
{
    protected $fillable = [
        "user_id",
        "assigned_to",
        "title",
        "description",
        "category",
        "priority",
        "status",
        "evidence_path",
        "resolved_at",
    ];

    protected $casts = [
        "resolved_at" => "datetime",
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, "assigned_to");
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, "auditable");
    }
}
