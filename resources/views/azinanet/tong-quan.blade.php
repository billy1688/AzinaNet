<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.tong_quan.tieu_de') }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-2">{{ __('azinanet.tai_app.tieu_de') }}</h3>
                    <p class="mb-3">{{ __('azinanet.tai_app.mo_ta') }}</p>
                    @if($banApp['co_ban'])
                        <a class="btn btn-success" href="{{ route('azinanet.tai-app') }}">{{ __('azinanet.tai_app.nut') }}</a>
                        <span class="ms-2 text-secondary">{{ __('azinanet.tai_app.thong_tin_ban', ['dung_luong' => $banApp['dung_luong_mb'], 'thoi_gian' => $banApp['cap_nhat_luc']]) }}</span>
                    @else
                        <p class="mb-0 text-secondary">{{ __('azinanet.tai_app.chua_co') }}</p>
                    @endif
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.do_web.tieu_de') }}</h3>
                    <form method="POST" action="{{ route('azinanet.do-web.store') }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label" for="ten_khu">{{ __('azinanet.do_web.ten_khu') }}</label>
                            <input class="form-control" id="ten_khu" name="ten_khu" required maxlength="255" placeholder="{{ __('azinanet.do_web.goi_y_ten_khu') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="khu_vuc_hanh_chinh">{{ __('azinanet.do_web.khu_vuc') }}</label>
                            <input class="form-control" id="khu_vuc_hanh_chinh" name="khu_vuc_hanh_chinh" maxlength="255" placeholder="{{ __('azinanet.do_web.goi_y_khu_vuc') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="thoi_luong">{{ __('azinanet.do_web.thoi_luong') }}</label>
                            <select class="form-select" id="thoi_luong" name="thoi_luong">
                                <option value="30" selected>30 {{ __('azinanet.do_web.giay') }}</option>
                                <option value="60">60 {{ __('azinanet.do_web.giay') }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" type="submit">{{ __('azinanet.do_web.nut') }}</button>
                        </div>
                    </form>
                </div>
            </div>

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
