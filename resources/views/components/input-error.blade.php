@props(['messages'])
@if ($messages)
    <ul {{ $attributes->merge(['class' => 'list-unstyled small text-danger mb-0']) }} role="alert">
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
