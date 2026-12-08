<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold h5 text-body">{{ __('azinanet.luot_do.chi_tiet', ['id' => $luotDo->id]) }}</h2>
    </x-slot>

    <div class="py-3">
        <div class="container-fluid mx-auto px-md-3 px-lg-4">
            @if($luotDo->trang_thai === 'dang_do')
                <div class="alert alert-primary" role="alert">{{ __('azinanet.do_web.dang_do') }}</div>
                <script>setTimeout(function () { location.reload(); }, 5000);</script>
            @endif
            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.luot_do.thong_so') }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <tbody>
                                <tr><th>{{ __('azinanet.cot.khu') }}</th><td>{{ $luotDo->ten_khu }}</td>
                                    <th>{{ __('azinanet.cot.thiet_bi_do') }}</th><td>{{ $luotDo->ten_thiet_bi ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.nguon_do') }}</th><td>{{ __('azinanet.nguon_do.'.$luotDo->nguon_do) }}</td>
                                    <th>{{ __('azinanet.cot.trang_thai') }}</th><td>{{ __('azinanet.trang_thai.'.$luotDo->trang_thai) }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.ssid') }}</th><td>{{ $luotDo->ssid ?? '—' }}</td>
                                    <th>{{ __('azinanet.cot.bang_tan') }} / {{ __('azinanet.cot.kenh') }}</th><td>{{ $luotDo->bang_tan ?? '—' }} / {{ $luotDo->kenh ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.song_dbm') }}</th><td>{{ $luotDo->cuong_do_song_dbm ?? '—' }}</td>
                                    <th>{{ __('azinanet.cot.diem_on_dinh') }}</th><td>{{ $luotDo->diem_on_dinh ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.tai_xuong') }}</th><td>{{ $luotDo->toc_do_tai_xuong_mbps ?? '—' }} → {{ $luotDo->toc_do_tai_xuong_lai_mbps ?? '—' }}</td>
                                    <th>{{ __('azinanet.cot.tai_len') }}</th><td>{{ $luotDo->toc_do_tai_len_mbps ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.ping_tb') }}</th><td>{{ $luotDo->ping_tb_ms ?? '—' }}</td>
                                    <th>{{ __('azinanet.cot.jitter') }}</th><td>{{ $luotDo->jitter_tb_ms ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.mat_goi_tb') }}</th><td>{{ $luotDo->ti_le_mat_goi ?? '—' }}</td>
                                    <th>{{ __('azinanet.cot.dns') }}</th><td>{{ $luotDo->dns_ms ?? '—' }}</td></tr>
                                <tr><th>{{ __('azinanet.cot.dns_ung_vien') }}</th><td>{{ $luotDo->dns_ung_vien_ms ?? '—' }}</td>
                                    <th></th><td></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.luot_do.chi_tiet_cham') }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('azinanet.cot.tieu_chi') }}</th>
                                    <th>{{ __('azinanet.cot.diem_dat') }}</th>
                                    <th>{{ __('azinanet.cot.ly_do') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($luotDo->diemThanhPhan as $thanhPhan)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Facades\Lang::has('azinanet.cham_diem.'.$thanhPhan->ten_tieu_chi) ? __('azinanet.cham_diem.'.$thanhPhan->ten_tieu_chi) : $thanhPhan->ten_tieu_chi }}</td>
                                        <td>{{ $thanhPhan->ap_dung ? $thanhPhan->diem_dat.' / '.$thanhPhan->diem_toi_da : __('azinanet.luot_do.khong_ap_dung') }}</td>
                                        <td>{{ $thanhPhan->ly_do ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.luot_do.goi_y') }}</h3>
                    @include('azinanet.luot-do._goi_y', ['goiYToiUu' => $luotDo->goiYToiUu])
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.luot_do.mau_do') }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('azinanet.cot.thoi_diem') }}</th>
                                    <th>{{ __('azinanet.cot.ping') }}</th>
                                    <th>{{ __('azinanet.cot.mat_goi') }}</th>
                                    <th>{{ __('azinanet.cot.song_dbm') }}</th>
                                    <th>{{ __('azinanet.cot.toc_do_lien_ket') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($luotDo->mauDo as $mau)
                                    <tr>
                                        <td>{{ $mau->thoi_diem?->format('H:i:s') }}</td>
                                        <td>{{ $mau->ping_ms ?? '—' }}</td>
                                        <td>{{ $mau->mat_goi ? __('azinanet.cot.co') : __('azinanet.cot.khong') }}</td>
                                        <td>{{ $mau->cuong_do_song_dbm ?? '—' }}</td>
                                        <td>{{ $mau->toc_do_lien_ket_mbps ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3 mb-4">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.luot_do.mang_hang_xom') }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('azinanet.cot.ssid') }}</th>
                                    <th>{{ __('azinanet.cot.bang_tan') }}</th>
                                    <th>{{ __('azinanet.cot.kenh') }}</th>
                                    <th>{{ __('azinanet.cot.song_dbm') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($luotDo->mangHangXom as $mang)
                                    <tr>
                                        <td>{{ $mang->ssid }}</td>
                                        <td>{{ $mang->bang_tan ?? '—' }}</td>
                                        <td>{{ $mang->kenh ?? '—' }}</td>
                                        <td>{{ $mang->cuong_do_song_dbm ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3">
                <div class="p-3 text-body">
                    <h3 class="h6 fw-medium mb-3">{{ __('azinanet.luot_do.log') }}</h3>
                    @if($logLuotDo === null)
                        <p class="mb-0">{{ __('azinanet.luot_do.chua_co_log') }}</p>
                    @else
                        <pre class="bg-dark text-light p-3 rounded mb-0" style="font-family: var(--bs-font-monospace); white-space: pre-wrap;">{{ $logLuotDo }}</pre>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
