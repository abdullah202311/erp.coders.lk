<x-layouts.app :title="'Users'" :heading="'User Management'" :subheading="'Create system accounts and assign one operational role to each user.'">
    <div class="surface mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-auto">
                    <input type="text" name="search" class="form-control" placeholder="Search users" value="{{ $search }}">
                </div>
                <div class="col-auto">
                    <select name="role" class="form-select">
                        <option value="">All roles</option>
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption }}" @selected($role === $roleOption)>{{ $roleOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-dark">Filter</button>
                </div>
            </form>
            <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
        </div>
    </div>

    <div class="surface table-shell">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Linked Account</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="text-secondary small">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->getRoleNames()->join(', ') ?: '-' }}</td>
                            <td class="text-capitalize">{{ $user->user_type }}</td>
                            <td><span class="status-pill status-{{ $user->status }} text-uppercase">{{ $user->status }}</span></td>
                            <td>
                                @if ($user->user_type === 'client')
                                    {{ $user->client?->name ?? 'No client linked' }}
                                @else
                                    {{ $user->employee?->employee_code ?? 'Employee record auto-created' }}
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-dark">View</a>
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No user accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-3">
            {{ $users->links() }}
        </div>
    </div>
</x-layouts.app>
