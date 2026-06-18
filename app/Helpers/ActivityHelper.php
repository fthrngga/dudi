<?php

namespace App\Helpers;

use App\Models\ActivityLog;

class ActivityHelper
{
    public static function log(string $action, string $targetTable, ?int $targetId = null, ?string $description = null): void
    {
        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'target_table' => $targetTable,
            'target_id'  => $targetId,
            'description'=> $description,
        ]);
    }
}
