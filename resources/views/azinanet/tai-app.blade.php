<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.tai_app.tieu_de') }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    <p class="mb-3">{{ __('azinanet.tai_app.chua_co_huong_dan') }}</p>
                    <a class="btn btn-secondary" href="{{ route('azinanet.tong-quan') }}">{{ __('azinanet.tai_app.quay_lai') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
