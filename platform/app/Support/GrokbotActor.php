<?php

namespace App\Support;

use App\Models\User;

class GrokbotActor
{
    public static function user(): ?User
    {
        return User::query()
            ->where('is_active', true)
            ->whereIn('role', ['admin', 'agency', 'owner', 'staff'])
            ->orderByRaw("case role when 'admin' then 0 when 'agency' then 1 when 'owner' then 2 else 3 end")
            ->orderBy('id')
            ->first();
    }
}
