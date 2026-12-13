@props(['default'=>'1'])
<div {{ $attributes }}  x-data="{index : $persist('{{ $default }}') }">
    {{ $slot }}
</div>
