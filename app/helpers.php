<?php

use Illuminate\Support\Facades\Auth;
use App\Models\LogActivity;

if (!function_exists('hasRole')) {
    function hasRole($roles)
    {
        if (!Auth::check()) return false;

        return in_array(
            Auth::user()->detailUser->role ?? null,
            (array) $roles
        );
    }
}

/**
 * Global Log Activity Helper
 */
if (!function_exists('logActivity')) {
    function logActivity(string $activity, ?string $description = null)
    {
        if (!Auth::check()) return;

        LogActivity::create([
            'user_id'     => Auth::id(),
            'role'        => Auth::user()->detailUser->role ?? null,
            'activity'    => $activity,
            'description' => $description,
        ]);
    }
}

