@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-1.5 my-auto rounded-md text-sm font-semibold leading-5 bg-[#2EC4B6]/15 text-[#2EC4B6] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-3 py-1.5 my-auto rounded-md text-sm font-medium leading-5 text-[#FDFFFC]/75 hover:text-[#FDFFFC] hover:bg-white/5 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' =>$classes]) }}>
    {{ $slot }}
</a>