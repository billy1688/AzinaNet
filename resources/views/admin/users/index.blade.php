<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-semibold h5 text-body">
                {{ __('core.users.title') }}
            </h2>
            @can('user.create')
<a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                + {{ __('core.users.create') }}
            </a>
@endcan
        </div>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            @if(session('success'))
                <div class="mb-4 alert alert-success border text-success px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 alert alert-danger border text-danger px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="table-responsive"><table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.fields.id') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.fields.name') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.fields.email') }}</th>
                            <th class="px-3 py-3 text-start small fw-medium text-body-secondary text-uppercase">{{ __('core.roles.label') }}</th>
                            <th class="px-3 py-3 text-end small fw-medium text-body-secondary text-uppercase">{{ __('core.actions.title') }}</th>
                        </tr>
                    </thead>
                    <tbody class="">
                        @foreach($users as $user)
                            <tr>
                                <td class="px-3 py-2">{{ $user->id }}</td>
                                <td class="px-3 py-2 fw-medium">{{ $user->name }}</td>
                                <td class="px-3 py-2">{{ $user->email }}</td>
                                <td class="px-3 py-2">
                                    @foreach($user->roles as $role)
                                        <span class="d-inline-block badge bg-primary-subtle text-primary-emphasis small px-2 py-1 rounded me-1">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="px-3 py-2 text-end core-actions">
                                    @can('update', $user)
<a href="{{ route('admin.users.edit', $user) }}" class="btn btn-az-orange btn-sm">{{ __('core.actions.edit') }}</a>
@endcan
                                    @if($user->id !== auth()->id())
                                        @can('delete', $user)
<form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" data-core-confirm-delete>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('core.actions.delete') }}</button>
                                        </form>
@endcan
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table></div>
                <div class="p-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
