<?php

namespace App\Services\Auth;

use App\Models\User;

class HomeRedirectService
{
    public function for(User $user): string
    {
        return route('dashboard');
    }
}
