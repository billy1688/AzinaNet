<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-4">{{ __('core.dashboard.greeting', ['name' => Auth::user()->name]) }}</h3>

                    <p class="mb-4">{{ __('core.dashboard.roles') }}
                        <strong>
                            {{ Auth::user()->getRoleNames()->implode(', ') ?: __('core.roles.none') }}
                        </strong>
                    </p>


                        <div class="d-grid core-grid-md-three gap-4 mt-3">
                            @can('role.view')
<a href="{{ route('admin.roles.index') }}"
                               class="btn btn-primary p-4 text-center">
                                {{ __('core.roles.title') }}
                            </a>
@endcan
                            @can('permission.view')
<a href="{{ route('admin.permissions.index') }}"
                               class="btn btn-primary p-4 text-center">
                                {{ __('core.permissions.title') }}
                            </a>
@endcan
                            @can('user.view')
<a href="{{ route('admin.users.index') }}"
                               class="btn btn-primary p-4 text-center">
                                {{ __('core.users.title') }}
                            </a>
@endcan
                        </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
