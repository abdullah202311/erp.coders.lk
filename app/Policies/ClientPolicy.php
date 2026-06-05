<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user): bool { return $user->can('clients.view'); }
    public function view(User $user, Client $client): bool { return $user->can('clients.view'); }
    public function create(User $user): bool { return $user->can('clients.create'); }
    public function update(User $user, Client $client): bool { return $user->can('clients.update'); }
    public function delete(User $user, Client $client): bool { return $user->can('clients.delete'); }
}
