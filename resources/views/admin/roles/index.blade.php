<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-semibold h5 text-body">{{ __('core.roles.title') }}</h2>
            @if (true)
@role('admin')
@can('role.create')
<a href="{{ route('admin.roles.create') }}" class="btn btn-primary">+ {{ __('core.roles.create') }}</a>
@endcan
@endrole
@endif
        </div>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            @if(session('success'))
                <div class="alert alert-success border text-success px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border text-danger px-4 py-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="table-responsive"><table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.fields.id') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.roles.name') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.permissions.label') }}</th>
                            <th class="px-3 py-3 text-end small fw-medium text-body-secondary text-uppercase">{{ __('core.actions.title') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @foreach($roles as $role)
                            <tr>
                                <td class="px-3 py-2">{{ $role->id }}</td>
                                <td class="px-3 py-2 fw-medium">{{ $role->name }}</td>
                                <td class="px-3 py-2">
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($role->permissions as $permission)
                                            <span class="badge bg-primary-subtle text-primary-emphasis small px-2 py-1 rounded">{{ $permission->name }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-3 py-2 text-end core-actions">
                                    @if ($role->name !== 'admin')
@role('admin')
@can('role.edit')
<a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-az-orange btn-sm">{{ __('core.actions.edit') }}</a>
@endcan
@endrole
@endif
                                    @if ($role->name !== 'admin')
@role('admin')
@can('role.delete')
<form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline" data-core-confirm-delete>
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('core.actions.delete') }}</button>
                                    </form>
@endcan
@endrole
@endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table></div>
                <div class="p-4">{{ $roles->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
