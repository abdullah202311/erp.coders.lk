<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;

class QuotationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user): bool { return $user->can('quotations.view'); }
    public function view(User $user, Quotation $quotation): bool { return $user->can('quotations.view'); }
    public function create(User $user): bool { return $user->can('quotations.create'); }
    public function update(User $user, Quotation $quotation): bool { return $user->can('quotations.update'); }
    public function delete(User $user, Quotation $quotation): bool { return $user->can('quotations.delete'); }
}
