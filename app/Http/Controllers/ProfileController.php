<?php

namespace App\Http\Controllers;

use App\Models\User;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $user->load(['posts' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        return view('profile.show', compact('user'));
    }
}
