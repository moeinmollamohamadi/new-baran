{{--<?php--}}
{{--    $night=0;--}}
{{--    $day=0;--}}

{{--    if (isset($time))--}}
{{--        $currentHour = $time;--}}
{{--    else--}}
{{--        $currentHour = date('G');--}}
{{--    $dayStart = 6;--}}
{{--    $nightStart = 18;--}}
{{--    if ($currentHour >= $dayStart && $currentHour < $nightStart) {--}}

{{--        $day=1;--}}

{{--    } else {--}}
{{--        $night=1;--}}
{{--    }--}}

{{--?>--}}

{{--@if($day&&$icon == "1000")--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day sunny.png') }}" {{ $slot }} alt="">--}}
{{--@elseif($night&&$icon == "1000")--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/night clear.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($day&&($icon == "1063"||$icon == "1240"||$icon == "1243"||$icon == "1246"||$icon == "1261"||$icon == "1264"||$icon == "1249"  || $icon == "1252" || $icon == "1255"|| $icon == "1273" || $icon == "1276"))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day shower.png') }}" {{ $slot }} alt="">--}}
{{--@elseif($night&&($icon == "1063"||$icon == "1240"||$icon == "1243"||$icon == "1246"||$icon == "1261"||$icon == "1264"||$icon == "1249"  || $icon == "1252" || $icon == "1255"|| $icon == "1273" || $icon == "1276"))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/night rain.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($day&&($icon == "1216" || $icon == "1219"|| $icon == "1222"|| $icon == "1225"||$icon == "1066" ||$icon == "1210" ||$icon == "1213"||$icon == "1258" ||$icon == "1279"  ||$icon == "1282" ))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day snow.png') }}" {{ $slot }} alt="">--}}
{{--@elseif($night&&($icon == "1216" || $icon == "1219"|| $icon == "1222"|| $icon == "1225"||$icon == "1066" ||$icon == "1210" ||$icon == "1213"||$icon == "1258" ||$icon == "1279"  ||$icon == "1282" ))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/night snow.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($icon == "1069"||$icon == "1204"||$icon == "1207")--}}
{{--    <img {{ $attributes }} src="{{ asset('/icons/day sleet storm.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($icon == "1009")--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day sunny overcast.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($icon == "1030"||$icon == "1135"||$icon == "1147")--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day fog.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($icon == "19"||$icon == "20"||$icon == "21"  )--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day cloudy gusts.png') }}" {{ $slot }} alt="">--}}

{{--@elseif($day&&($icon == "1003"||$icon == "1006"))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/day cloudy.png') }}" {{ $slot }} alt="">--}}
{{--@elseif($night&&($icon == "1003"||$icon == "1006"))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/night cloudy.png') }}" {{ $slot }} alt="">--}}
{{--@elseif(($icon == "1003"||$icon == "1006"))--}}
{{--    <img {{ $attributes }}  src="{{ asset('/icons/cloudy.png') }}" {{ $slot }} alt="">--}}

{{--@else--}}
{{--    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2A10 10 0 1 0 22 12A10 10 0 0 0 12 2Zm0 18a8 8 0 1 1 8-8A8 8 0 0 1 12 20Z" opacity="0.5"/><path fill="currentColor" d="M20 12h2A10 10 0 0 0 12 2V4A8 8 0 0 1 20 12Z"><animateTransform attributeName="transform" dur="1s" from="0 12 12" repeatCount="indefinite" to="360 12 12" type="rotate"/></path></svg>--}}
{{--@endif--}}
@php
    $night = 0;
    $day = 0;

    $currentHour = isset($time) ? intval($time) : intval(date('G'));
    $dayStart = 6;
    $nightStart = 18;

    if ($currentHour >= $dayStart && $currentHour < $nightStart) {
        $day = 1;
    } else {
        $night = 1;
    }

    // جلوگیری از خطای تبدیل
    $icon = is_numeric($icon) ? intval($icon) : null;
@endphp

@if($day && $icon === 0)
    <img {{ $attributes }} src="{{ asset('/icons/day sunny.png') }}" alt="">
@elseif($night && $icon === 0)
    <img {{ $attributes }} src="{{ asset('/icons/night clear.png') }}" alt="">

@elseif($day && in_array($icon, [51, 53, 55, 61, 63, 65, 80, 81, 82]))
    <img {{ $attributes }} src="{{ asset('/icons/day shower.png') }}" alt="">
@elseif($night && in_array($icon, [51, 53, 55, 61, 63, 65, 80, 81, 82]))
    <img {{ $attributes }} src="{{ asset('/icons/night rain.png') }}" alt="">

@elseif($day && in_array($icon, [71, 73, 75, 85, 86]))
    <img {{ $attributes }} src="{{ asset('/icons/day snow.png') }}" alt="">
@elseif($night && in_array($icon, [71, 73, 75, 85, 86]))
    <img {{ $attributes }} src="{{ asset('/icons/night snow.png') }}" alt="">

@elseif(in_array($icon, [66, 67]))
    <img {{ $attributes }} src="{{ asset('/icons/day sleet storm.png') }}" alt="">

@elseif($icon === 3)
    <img {{ $attributes }} src="{{ asset('/icons/day sunny overcast.png') }}" alt="">

@elseif(in_array($icon, [45, 48]))
    <img {{ $attributes }} src="{{ asset('/icons/day fog.png') }}" alt="">

@elseif($day && in_array($icon, [1, 2]))
    <img {{ $attributes }} src="{{ asset('/icons/day cloudy.png') }}" alt="">
@elseif($night && in_array($icon, [1, 2]))
    <img {{ $attributes }} src="{{ asset('/icons/night cloudy.png') }}" alt="">
@elseif(in_array($icon, [1, 2]))
    <img {{ $attributes }} src="{{ asset('/icons/cloudy.png') }}" alt="">

@elseif(in_array($icon, [95, 96, 99]))
    <img {{ $attributes }} src="{{ asset('/icons/day storm.png') }}" alt="">

@else
    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
        <path fill="currentColor" d="M12 2A10 10 0 1 0 22 12A10 10 0 0 0 12 2Zm0 18a8 8 0 1 1 8-8A8 8 0 0 1 12 20Z" opacity="0.5"/>
        <path fill="currentColor" d="M20 12h2A10 10 0 0 0 12 2V4A8 8 0 0 1 20 12Z">
            <animateTransform attributeName="transform" dur="1s" from="0 12 12" repeatCount="indefinite" to="360 12 12" type="rotate"/>
        </path>
    </svg>
@endif
