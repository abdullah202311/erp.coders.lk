<x-layouts.app :title="$user->name" :heading="$user->name" :subheading="'Account access, assigned role, and linked profile record.'">
    <div class="row g-4">
        <div class="col-xl-4">
            <div class="surface h-100">
                <h3 class="h5 mb-3">Account Profile</h3>
                <div class="list-stack">
                    <div class="list-row"><span class="text-secondary">Email</span><strong>{{ $user->email }}</strong></div>
                    <div class="list-row"><span class="text-secondary">Phone</span><strong>{{ $user->phone ?: '-' }}</strong></div>
                    <div class="list-row"><span class="text-secondary">Role</span><strong>{{ $user->getRoleNames()->join(', ') ?: '-' }}</strong></div>
                    <div class="list-row"><span class="text-secondary">Status</span><span class="status-pill status-{{ $user->status }} text-uppercase">{{ $user->status }}</span></div>
                    <div class="list-row"><span class="text-secondary">User Type</span><strong class="text-capitalize">{{ $user->user_type }}</strong></div>
                    <div class="list-row"><span class="text-secondary">Last Login</span><strong>{{ optional($user->last_login_at)->format('d M Y h:i A') ?: 'Never' }}</strong></div>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="surface mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h5 mb-0">Linked Record</h3>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-primary">Edit User</a>
                </div>
                @if ($user->user_type === 'client')
                    <div class="list-stack">
                        <div class="list-row"><span class="text-secondary">Client Name</span><strong>{{ $user->client?->name ?? 'No client linked' }}</strong></div>
                        <div class="list-row"><span class="text-secondary">Company</span><strong>{{ $user->client?->company_name ?: '-' }}</strong></div>
                        <div class="list-row"><span class="text-secondary">Client Email</span><strong>{{ $user->client?->email ?: '-' }}</strong></div>
                        <div class="list-row"><span class="text-secondary">Client Phone</span><strong>{{ $user->client?->phone ?: '-' }}</strong></div>
                    </div>
                @else
                    <div class="list-stack">
                        <div class="list-row"><span class="text-secondary">Employee Code</span><strong>{{ $user->employee?->employee_code ?? '-' }}</strong></div>
                        <div class="list-row"><span class="text-secondary">Role Title</span><strong>{{ $user->employee?->role_title ?? '-' }}</strong></div>
                        <div class="list-row"><span class="text-secondary">Joining Date</span><strong>{{ optional($user->employee?->joining_date)->format('d M Y') ?: '-' }}</strong></div>
                        <div class="list-row"><span class="text-secondary">Employee Status</span><strong>{{ $user->employee?->status ?? '-' }}</strong></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
