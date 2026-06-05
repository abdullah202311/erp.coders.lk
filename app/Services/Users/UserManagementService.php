<?php

namespace App\Services\Users;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UserManagementService
{
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $role = $data['role'];

            $user = User::create($this->userPayload($data, $role));
            $user->syncRoles([$role]);

            $this->syncLinkage($user, $data, $role);

            return $user->fresh(['roles', 'client', 'employee']);
        });
    }

    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $role = $data['role'];

            $user->update($this->userPayload($data, $role, $user));
            $user->syncRoles([$role]);

            $this->syncLinkage($user, $data, $role);

            return $user->fresh(['roles', 'client', 'employee']);
        });
    }

    private function syncLinkage(User $user, array $data, string $role): void
    {
        if ($role === 'Client') {
            $user->forceFill([
                'user_type' => 'client',
                'client_id' => $data['client_id'],
                'employee_id' => null,
            ])->save();

            return;
        }

        $employee = $user->employee;

        if (! $employee) {
            $employee = Employee::query()
                ->where('email', $user->email)
                ->first();
        }

        if (! $employee) {
            $employee = Employee::create([
                'employee_code' => $this->nextEmployeeCode(),
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role_title' => $role,
                'salary' => 0,
                'joining_date' => now()->toDateString(),
                'status' => $user->status,
            ]);
        } else {
            $employee->update([
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role_title' => $role,
                'status' => $user->status,
            ]);
        }

        $user->forceFill([
            'user_type' => 'employee',
            'client_id' => null,
            'employee_id' => $employee->id,
        ])->save();
    }

    private function userPayload(array $data, string $role, ?User $user = null): array
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'],
            'user_type' => $role === 'Client' ? 'client' : 'employee',
            'client_id' => $role === 'Client' ? $data['client_id'] : null,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        } elseif ($user) {
            $payload['password'] = $user->password;
        }

        return Arr::except($payload, ['role']);
    }

    private function nextEmployeeCode(): string
    {
        $nextId = ((int) Employee::query()->max('id')) + 1;

        return 'EMP-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
    }
}
