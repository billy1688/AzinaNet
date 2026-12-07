<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.tong_quan.tieu_de') }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            @if($luotDoGanNhat->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-3">
                    <div class="p-3 text-body">{{ __('azinanet.tong_quan.trong') }}</div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                    <div class="p-3 text-body">
                        <h3 class="h6 fw-medium mb-3">{{ __('azinanet.tong_quan.xep_hang_khu') }}</h3>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('azinanet.cot.khu') }}</th>
                                        <th>{{ __('azinanet.cot.so_luot') }}</th>
                                        <th>{{ __('azinanet.cot.diem_tb') }}</th>
                                        <th>{{ __('azinanet.cot.diem_moi_nhat') }}</th>
                                        <th>{{ __('azinanet.cot.ping_tb') }}</th>
                                        <th>{{ __('azinanet.cot.mat_goi_tb') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($xepHangKhu as $hang)
                                        <tr>
                                            <td>{{ $hang['ten_khu'] }}</td>
                                            <td>{{ $hang['so_luot'] }}</td>
                                            <td>{{ $hang['diem_tb'] ?? '—' }}</td>
                                            <td>{{ $hang['diem_moi_nhat'] ?? '—' }}</td>
                                            <td>{{ $hang['ping_tb'] ?? '—' }}</td>
                                            <td>{{ $hang['mat_goi_tb'] ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                    <div class="p-3 text-body">
                        <h3 class="h6 fw-medium mb-3">{{ __('azinanet.tong_quan.luot_gan_nhat') }}</h3>
                        @include('azinanet.luot-do._bang', ['luotDo' => $luotDoGanNhat])
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-3">
                    <div class="p-3 text-body">
                        <h3 class="h6 fw-medium mb-3">{{ __('azinanet.tong_quan.goi_y_moi_nhat') }}</h3>
                        @include('azinanet.luot-do._goi_y', ['goiYToiUu' => $goiYMoiNhat])
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
