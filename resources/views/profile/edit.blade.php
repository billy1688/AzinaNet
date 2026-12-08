<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="fw-semibold h5 text-body">{{ __('Profile') }}</h2>
            <x-primary-button form="profile-information-form">{{ __('core.profile.save_information') }}</x-primary-button>
        </div>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4 d-grid gap-3">
            <div class="p-4 p-md-4 bg-white shadow rounded-3">
                <div class="core-form-width">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 p-md-4 bg-white shadow rounded-3">
                <div class="core-form-width">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 p-md-4 bg-white shadow rounded-3">
                <div class="core-form-width">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
