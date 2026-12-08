<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.nha.tieu_de') }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    @if($danhSachNha->isEmpty())
                        <p class="mb-0">{{ __('azinanet.nha.trong') }}</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('azinanet.cot.nha') }}</th>
                                        <th>{{ __('azinanet.cot.dia_chi') }}</th>
                                        <th>{{ __('azinanet.cot.nha_mang') }}</th>
                                        <th>{{ __('azinanet.cot.goi_cuoc') }}</th>
                                        <th>{{ __('azinanet.cot.so_luot') }}</th>
                                        <th>{{ __('azinanet.cot.diem_tb') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($danhSachNha as $nha)
                                        <tr>
                                            <td><a href="{{ route('azinanet.nha.show', $nha) }}">{{ $nha->ten_nha }}</a></td>
                                            <td>{{ $nha->diaChiGop() }}</td>
                                            <td>{{ $nha->nha_mang ?? '—' }}</td>
                                            <td>{{ $nha->goi_cuoc_mbps ?? '—' }}</td>
                                            <td>{{ $nha->luot_do_count }}</td>
                                            <td>{{ $nha->diemOnDinhTrungBinh() ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">{{ $danhSachNha->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
