<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="fw-semibold h5 text-body">{{ __('core.roles.edit', ['name' => $role->name]) }}</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">{{ __('core.actions.cancel') }}</a>
                <x-primary-button form="core-roles-edit">{{ __('core.roles.update') }}</x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-3">
        <div class="core-form-width mx-auto px-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3">
                    <form id="core-roles-edit" method="POST" action="{{ route('admin.roles.update', $role) }}">
                        @csrf
                        @method('PUT')


                        <div class="mb-3">
                            <x-input-label for="name" value="{{ __('core.roles.name') }}" />
                            <x-text-input
                                id="name"
                                name="name"
                                type="text"
                                class="mt-1 d-block w-100"
                                :value="old('name', $role->name)"
                                required
                                autofocus
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>


                        <div class="mb-3">
                            <x-input-label value="{{ __('core.permissions.label') }}" />
                            <div class="mt-3 d-grid core-grid-md-two gap-3 core-scroll-list overflow-y-auto p-3 border rounded">
                                @forelse($permissions as $permission)
                                    <label class="d-inline-flex align-items-center">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission->name }}"
                                            class="form-check-input"
                                            {{ in_array($permission->name, old('permissions', $rolePermissions ?? [])) ? 'checked' : '' }}
                                        >
                                        <span class="ms-2 small text-body">
                                            {{ $permission->name }}
                                        </span>
                                    </label>
                                @empty
                                    <p class="small text-body-secondary">{{ __('core.permissions.none') }}</p>
                                @endforelse
                            </div>
                        </div>



                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
