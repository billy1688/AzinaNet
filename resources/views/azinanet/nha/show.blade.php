<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.nha.chi_tiet', ['ten' => $nha->ten_nha]) }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <tbody>
                                <tr><th>{{ __('azinanet.cot.dia_chi') }}</th><td>{{ $nha->diaChiGop() }}</td>
                                    <th>{{ __('azinanet.cot.nha_mang') }}</th><td>{{ $nha->nha_mang ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.goi_cuoc') }}</th><td>{{ $nha->goi_cuoc_mbps ?? '—' }}</td>
                                    <th>{{ __('azinanet.cot.diem_tb') }}</th><td>{{ $nha->diemOnDinhTrungBinh() ?? '—' }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.nha.luot_do_cua_nha') }}</h3>
                    @if($luotDo->isEmpty())
                        <p class="mb-0">{{ __('azinanet.nha.chua_co_luot') }}</p>
                    @else
                        @include('azinanet.luot-do._bang', ['luotDo' => $luotDo])
                        <div class="mt-3">{{ $luotDo->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
