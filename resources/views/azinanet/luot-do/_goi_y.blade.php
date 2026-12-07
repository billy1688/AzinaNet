<div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
        <thead>
            <tr>
                <th>{{ __('azinanet.cot.khu') }}</th>
                <th>{{ __('azinanet.cot.muc_do') }}</th>
                <th>{{ __('azinanet.cot.noi_dung') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($goiYToiUu as $goiY)
                <tr>
                    <td>{{ $goiY->ten_khu ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $goiY->muc_do === 'nghiem_trong' ? 'text-bg-danger' : ($goiY->muc_do === 'canh_bao' ? 'text-bg-warning' : 'text-bg-info') }}">
                            {{ __('azinanet.muc_do.'.$goiY->muc_do) }}
                        </span>
                    </td>
                    <td>{{ $goiY->noi_dung }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
