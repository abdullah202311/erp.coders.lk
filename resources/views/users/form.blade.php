<x-layouts.app :title="$mode === 'create' ? 'Create User' : 'Edit User'" :heading="$mode === 'create' ? 'Create User' : 'Edit User'" :subheading="'Assign one role per account and link client users to a client record.'">
    <form method="POST" action="{{ $mode === 'create' ? route('users.store') : route('users.update', $user) }}" class="surface">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Role</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">Select role</option>
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption }}" @selected($selectedRole === $roleOption)>{{ $roleOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected(old('status', $user->status ?: 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $user->status) === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ $mode === 'create' ? 'Password' : 'New Password' }}</label>
                <input type="password" name="password" class="form-control" {{ $mode === 'create' ? 'required' : '' }}>
                @if ($mode === 'edit')
                    <div class="form-text">Leave blank to keep the current password.</div>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" {{ $mode === 'create' ? 'required' : '' }}>
            </div>

            <div class="col-12" id="client-link-section">
                <label class="form-label">Linked Client</label>
                <select name="client_id" class="form-select">
                    <option value="">Select client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id', $user->client_id) === (string) $client->id)>{{ $client->name }}{{ $client->company_name ? ' - ' . $client->company_name : '' }}</option>
                    @endforeach
                </select>
                <div class="form-text">Required only when the selected role is `Client`.</div>
            </div>

            <div class="col-12">
                <div class="mini-panel">
                    <strong>Role behavior:</strong>
                    Employee-side roles automatically create or update a linked employee record. Client role links this login to an existing client account.
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('users.index') }}" class="btn btn-outline-dark">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $mode === 'create' ? 'Create User' : 'Save Changes' }}</button>
        </div>
    </form>

    @push('scripts')
        <script>
            (() => {
                const roleSelect = document.getElementById('role');
                const clientSection = document.getElementById('client-link-section');

                const syncClientSection = () => {
                    const isClient = roleSelect?.value === 'Client';
                    clientSection.style.display = isClient ? 'block' : 'none';
                };

                roleSelect?.addEventListener('change', syncClientSection);
                syncClientSection();
            })();
        </script>
    @endpush
</x-layouts.app>
