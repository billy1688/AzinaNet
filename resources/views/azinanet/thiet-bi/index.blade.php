<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.thiet_bi.tieu_de') }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    @if($thietBi->isEmpty())
                        <p class="mb-0">{{ __('azinanet.thiet_bi.trong') }}</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('azinanet.cot.ten') }}</th>
                                        <th>{{ __('azinanet.cot.ip') }}</th>
                                        <th>{{ __('azinanet.cot.mac') }}</th>
                                        <th>{{ __('azinanet.cot.hang') }}</th>
                                        <th>{{ __('azinanet.cot.lan_cuoi_thay') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($thietBi as $tb)
                                        <tr>
                                            <td>{{ $tb->ten ?? '—' }}</td>
                                            <td>{{ $tb->dia_chi_ip }}</td>
                                            <td>{{ $tb->dia_chi_mac }}</td>
                                            <td>{{ $tb->hang_san_xuat ?? '—' }}</td>
                                            <td>{{ $tb->lan_cuoi_thay_luc?->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">{{ $thietBi->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
