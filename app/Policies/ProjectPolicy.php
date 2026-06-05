<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user): bool { return $user->can('projects.view'); }
    public function view(User $user, Project $project): bool { return $user->can('projects.view'); }
    public function create(User $user): bool { return $user->can('projects.create'); }
    public function update(User $user, Project $project): bool { return $user->can('projects.update'); }
    public function delete(User $user, Project $project): bool { return $user->can('projects.delete'); }
}
