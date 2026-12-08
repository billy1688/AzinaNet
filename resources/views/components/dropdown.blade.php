@props(['align' => 'right', 'width' => '48', 'contentClasses' => ''])
<div {{ $attributes->merge(['class' => 'dropdown']) }}>
    {{-- The trigger slot must contain a button with data-bs-toggle="dropdown". --}}
    {{ $trigger }}
    <div @class(['dropdown-menu', 'dropdown-menu-end' => $align === 'right', $contentClasses])>{{ $content }}</div>
</div>
