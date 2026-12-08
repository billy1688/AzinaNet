@props(['active' => false])
<a {{ $attributes->class(['nav-link', 'active' => $active])->merge($active ? ['aria-current' => 'page'] : []) }}>{{ $slot }}</a>
