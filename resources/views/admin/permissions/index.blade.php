<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-semibold h5 text-body">
                {{ __('core.permissions.title') }}
            </h2>
            @if (true)
@role('admin')
@can('permission.create')
<a href="{{ route('admin.permissions.create') }}"
               class="btn btn-primary">
                + {{ __('core.permissions.create') }}
            </a>
@endcan
@endrole
@endif
        </div>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            @if(session('success'))
                <div class="mb-4 alert alert-success border text-success px-4 py-3 rounded position-relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="table-responsive"><table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.fields.id') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.permissions.name') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.fields.created_at') }}</th>
                            <th class="px-3 py-3 text-end small fw-medium text-body-secondary text-uppercase">{{ __('core.actions.title') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($permissions as $permission)
                            <tr>
                                <td class="px-3 py-2 text-nowrap small text-body">
                                    {{ $permission->id }}
                                </td>
                                <td class="px-3 py-2 text-nowrap small fw-medium text-body">
                                    {{ $permission->name }}
                                </td>
                                <td class="px-3 py-2 text-nowrap small text-body-secondary">
                                    {{ $permission->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-3 py-2 text-nowrap text-end small fw-medium core-actions">
                                    @if (! in_array($permission->name, \App\Support\CorePermissions::ALL, true))
@role('admin')
@can('permission.edit')
<a href="{{ route('admin.permissions.edit', $permission) }}"
                                       class="btn btn-az-orange btn-sm">
                                        {{ __('core.actions.edit') }}
                                    </a>
@endcan
@endrole
@endif
                                    @if (! in_array($permission->name, \App\Support\CorePermissions::ALL, true))
@role('admin')
@can('permission.delete')
<form action="{{ route('admin.permissions.destroy', $permission) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          data-core-confirm-delete>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            {{ __('core.actions.delete') }}
                                        </button>
                                    </form>
@endcan
@endrole
@endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-3 text-center text-body-secondary">
                                    {{ __('core.permissions.none') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table></div>

                <div class="px-3 py-2">
                    {{ $permissions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
