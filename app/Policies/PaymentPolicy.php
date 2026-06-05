<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('Super Admin') ? true : null;
    }

    public function viewAny(User $user): bool { return $user->can('payments.view'); }
    public function view(User $user, Payment $payment): bool { return $user->can('payments.view'); }
    public function create(User $user): bool { return $user->can('payments.create'); }
    public function update(User $user, Payment $payment): bool { return $user->can('payments.update'); }
    public function delete(User $user, Payment $payment): bool { return $user->can('payments.delete'); }
}
