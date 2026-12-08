<div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('azinanet.cot.thoi_gian') }}</th>
                <th>{{ __('azinanet.cot.khu') }}</th>
                <th>{{ __('azinanet.cot.ssid') }}</th>
                <th>{{ __('azinanet.cot.song_dbm') }}</th>
                <th>{{ __('azinanet.cot.ping_tb') }}</th>
                <th>{{ __('azinanet.cot.diem_on_dinh') }}</th>
                <th>{{ __('azinanet.cot.nguyen_nhan') }}</th>
                <th>{{ __('azinanet.cot.trang_thai') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($luotDo as $luot)
                <tr>
                    <td><a href="{{ route('azinanet.luot-do.show', $luot) }}">{{ $luot->id }}</a></td>
                    <td>{{ $luot->bat_dau_luc?->format('d/m/Y H:i') }}</td>
                    <td>{{ $luot->ten_khu }}</td>
                    <td>{{ $luot->ssid ?? '—' }}</td>
                    <td>{{ $luot->cuong_do_song_dbm ?? '—' }}</td>
                    <td>{{ $luot->ping_tb_ms ?? '—' }}</td>
                    <td>{{ $luot->diem_on_dinh ?? '—' }}</td>
                    <td>
                        @if($luot->ketLuanChinh !== null)
                            @php($mauLop = match($luot->ketLuanChinh->lop_nguyen_nhan) {
                                'wifi_nha' => 'bg-warning text-dark',
                                'nha_mang' => 'bg-danger',
                                'dns_dich_vu' => 'bg-info text-dark',
                                'thiet_bi_dau_cuoi' => 'bg-secondary',
                                default => 'bg-light text-dark',
                            })
                            <span class="badge {{ $mauLop }}">{{ __('azinanet.chan_doan.lop.'.$luot->ketLuanChinh->lop_nguyen_nhan) }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($luot->trang_thai === 'dang_do')
                            <span class="badge bg-primary">{{ __('azinanet.trang_thai.dang_do') }}</span>
                        @elseif($luot->trang_thai === 'loi')
                            <span class="badge bg-danger">{{ __('azinanet.trang_thai.loi') }}</span>
                        @else
                            <span class="badge bg-success">{{ __('azinanet.trang_thai.hoan_thanh') }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
