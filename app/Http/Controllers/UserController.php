<?php

namespace App\Http\Controllers;

use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\Client;
use App\Models\User;
use App\Services\Users\UserManagementService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private readonly UserManagementService $userManagement)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $role = trim((string) $request->string('role'));

        $users = User::query()
            ->with(['roles', 'client', 'employee'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($role !== '', function ($query) use ($role): void {
                $query->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', $role));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'roles' => $this->roles(),
        ]);
    }

    public function create(): View
    {
        return view('users.form', [
            'user' => new User(),
            'mode' => 'create',
            'roles' => $this->roles(),
            'clients' => Client::query()->orderBy('name')->get(),
            'selectedRole' => old('role'),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = $this->userManagement->create($request->validated());

        return redirect()->route('users.show', $user)->with('success', 'User created successfully.');
    }

    public function show(User $user): View
    {
        $user->load(['roles', 'client', 'employee']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $user->load(['roles', 'client', 'employee']);

        return view('users.form', [
            'user' => $user,
            'mode' => 'edit',
            'roles' => $this->roles(),
            'clients' => Client::query()->orderBy('name')->get(),
            'selectedRole' => old('role', $user->roles->first()?->name),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $user = $this->userManagement->update($user, $request->validated());

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }

    /**
     * @return array<int, string>
     */
    private function roles(): array
    {
        $orderedRoles = ['Super Admin', 'Admin', 'Manager', 'Accountant', 'Developer / Employee', 'Client'];

        return Role::query()
            ->whereIn('name', $orderedRoles)
            ->get()
            ->sortBy(fn (Role $role) => array_search($role->name, $orderedRoles, true))
            ->pluck('name')
            ->values()
            ->all();
    }
}
