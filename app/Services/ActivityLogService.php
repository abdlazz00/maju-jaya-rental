<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    /**
     * Log an action performed by a user.
     */
    public function log(int $userId, string $action, ?string $description = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id'     => $userId,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => Request::ip(),
        ]);
    }

    /**
     * Get paginated logs for a specific staff member.
     */
    public function getLogsByUser(int $userId, int $perPage = 15)
    {
        return ActivityLog::where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }
}
