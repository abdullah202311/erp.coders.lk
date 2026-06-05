<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'status',
        'user_type',
        'employee_id',
        'client_id',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function primaryRoleName(): string
    {
        foreach (['Super Admin', 'Admin', 'Manager', 'Accountant', 'Developer / Employee', 'Client'] as $role) {
            if ($this->hasRole($role)) {
                return $role;
            }
        }

        return 'User';
    }

    public function dashboardLabel(): string
    {
        return match ($this->primaryRoleName()) {
            'Super Admin', 'Admin' => 'Admin Dashboard',
            'Manager' => 'Manager Dashboard',
            'Accountant' => 'Accountant Dashboard',
            'Developer / Employee' => 'Developer Dashboard',
            'Client' => 'Client Dashboard',
            default => 'Dashboard',
        };
    }
}
