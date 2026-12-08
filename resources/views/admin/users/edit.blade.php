<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="fw-semibold h5 text-body">{{ __('core.users.edit', ['name' => $user->name]) }}</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('core.actions.cancel') }}</a>
                <x-primary-button form="core-users-edit">{{ __('core.users.update') }}</x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-3">
        <div class="core-form-width mx-auto px-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3">
                    <form id="core-users-edit" method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')


                        <div class="mb-4">
                            <x-input-label for="name" value="{{ __('core.fields.name') }}" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 d-block w-100"
                                          :value="old('name', $user->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>


                        <div class="mb-4">
                            <x-input-label for="email" value="{{ __('core.fields.email') }}" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 d-block w-100"
                                          :value="old('email', $user->email)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>


                        <div class="mb-4">
                            <x-input-label for="password" value="{{ __('core.fields.new_password') }}" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 d-block w-100" />
                            <p class="form-text">{{ __('Your password must be at least 12 characters, including an uppercase letter, a lowercase letter, a number, and a special character (e.g. Abc@12345678).') }}</p>
<x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>


                        <div class="mb-3">
                            <x-input-label for="password_confirmation" value="{{ __('core.fields.new_password_confirmation') }}" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 d-block w-100" />
                        </div>


                        @can('assignRoles', \App\Models\User::class)
<input type="hidden" name="roles_present" value="1">
<div class="mb-3">
                            <x-input-label value="{{ __('core.users.assign_roles') }}" />
                            <div class="mt-2 d-grid core-grid-md-two gap-2">
                                @foreach($roles as $role)
                                    <label class="d-inline-flex align-items-center">
                                        <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                               class="form-check-input"
                                               {{ in_array($role->name, old('roles', $userRoles ?? [])) ? 'checked' : '' }}>
                                        <span class="ms-2 small">{{ $role->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
@endcan


                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
