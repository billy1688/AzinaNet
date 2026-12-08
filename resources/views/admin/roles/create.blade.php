<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="fw-semibold h5 text-body">{{ __('core.roles.create') }}</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">{{ __('core.actions.cancel') }}</a>
                <x-primary-button form="core-roles-create">{{ __('core.roles.create') }}</x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-3">
        <div class="core-form-width mx-auto px-3 px-lg-4">
            <div class="bg-white shadow-sm rounded-3 p-3">
                <form id="core-roles-create" action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input-label for="name" value="{{ __('core.roles.name') }}" />
                        <x-text-input id="name" name="name" class="d-block mt-1 w-100" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-3">
                        <x-input-label value="{{ __('core.permissions.label') }}" />
                        <div class="mt-2 d-grid core-grid-two gap-2">
                            @foreach($permissions as $permission)
                                <label class="d-inline-flex align-items-center">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="form-check-input" @checked(in_array($permission->name, old('permissions', []), true))>
                                    <span class="ms-2 small">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>
</x-app-layout>
