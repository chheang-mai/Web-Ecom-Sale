<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

if (!function_exists('logActivity')) {
    function logActivity($title, $type, $description)
    {
        $userId = Auth::check() ? Auth::id() : null;
        $userEmail = Auth::check() ? Auth::user()->email : 'Guest';

        DB::table('activity_users')->insert([
            'user_id'     => $userId,
            'user_email'  => $userEmail,
            'title'       => $title,
            'type'        => $type,
            'description' => $description,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }
}
