<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.luot_do.tieu_de') }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    @include('azinanet.luot-do._bang', ['luotDo' => $luotDo])
                    <div class="mt-3">{{ $luotDo->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
