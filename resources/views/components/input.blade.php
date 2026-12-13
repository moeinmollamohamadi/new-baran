@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'form-input rounded-md shadow-sm'.($disabled ? ' bg-gray-200 text-gray-500' : '')]) !!}>
