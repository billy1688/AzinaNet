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
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
