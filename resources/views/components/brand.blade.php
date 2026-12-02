@props(['variant' => 'light'])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group inline-flex shrink-0 items-center']) }} aria-label="JBSD International — home">
    <img
        src="{{ asset('media/images/jbsd-international-logo.png') }}"
        alt="JBSD International"
        width="400"
        height="267"
        @class(['brand-logo-on-dark' => $variant === 'dark', 'h-14 w-auto transition duration-500 group-hover:scale-[1.03] sm:h-16'])
    >
</a>
