<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="fw-semibold h5 text-body">{{ __('core.permissions.create') }}</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary">{{ __('core.actions.cancel') }}</a>
                <x-primary-button form="core-permissions-create">{{ __('core.permissions.create') }}</x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-3">
        <div class="core-form-width mx-auto px-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3">
                    <form id="core-permissions-create" action="{{ route('admin.permissions.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <x-input-label for="name" value="{{ __('core.permissions.name') }}" />
                            <x-text-input id="name"
                                          name="name"
                                          type="text"
                                          class="mt-1 d-block w-100"
                                          :value="old('name')"
                                          required
                                          autofocus
                                          placeholder="{{ __('core.permissions.placeholder') }}" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            <p class="mt-1 small text-body-secondary">{{ __('core.permissions.hint') }}</p>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
