@props(['name', 'show' => false, 'maxWidth' => '2xl', 'label' => null])
@php
    $size = match ($maxWidth) {
        'sm' => 'modal-sm',
        'lg', 'xl' => 'modal-lg',
        '2xl' => 'modal-xl',
        default => '',
    };
@endphp
<div id="{{ $name }}" class="modal fade" tabindex="-1" aria-label="{{ $label ?? __('Confirm') }}" aria-hidden="true" @if($show) data-core-show-modal @endif>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable {{ $size }}">
        <div class="modal-content">{{ $slot }}</div>
    </div>
</div>
