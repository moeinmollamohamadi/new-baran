@if($icon == "1"||$icon == "30")
    <img {{ $attributes }}  src="{{ asset('/icons/day sunny.png') }}" {{ $slot }} alt="">
@elseif($icon == "33"||$icon == "31")
    <img {{ $attributes }}  src="{{ asset('/icons/night clear.png') }}" {{ $slot }} alt="">
@elseif($icon == "13"||$icon == "18"||$icon == "12"||$icon == "14")
    <img {{ $attributes }}  src="{{ asset('/icons/day shower.png') }}" {{ $slot }} alt="">
@elseif($icon == "39"  || $icon == "40" || $icon == "41" || $icon == "42" )
    <img {{ $attributes }}  src="{{ asset('/icons/night rain.png') }}" {{ $slot }} alt="">
@elseif($icon == "22"||$icon == "23"||$icon == "24"||$icon == "25"||$icon == "26"||$icon == "27"||$icon == "28"||$icon == "29" )
    <img {{ $attributes }}  src="{{ asset('/icons/day snow.png') }}" {{ $slot }} alt="">
@elseif($icon == "43" || $icon == "44")
    <img {{ $attributes }}  src="{{ asset('/icons/night snow.png') }}" {{ $slot }} alt="">
@elseif($icon == "19"||$icon == "20"||$icon == "21"  )
    <img {{ $attributes }}  src="{{ asset('/icons/day cloudy gusts.png') }}" {{ $slot }} alt="">

@elseif($icon == "15"||$icon == "16"||$icon == "17")
    <img {{ $attributes }} src="{{ asset('/icons/day sleet storm.png') }}" {{ $slot }} alt="">
@elseif($icon == "11")
    <img {{ $attributes }}  src="{{ asset('/icons/day fog.png') }}" {{ $slot }} alt="">
@elseif($icon == "7"||$icon == "8")
    <img {{ $attributes }}  src="{{ asset('/icons/cloudy.png') }}" {{ $slot }} alt="">
@elseif($icon == "2"||$icon == "3")
    <img {{ $attributes }}  src="{{ asset('/icons/day sunny overcast.png') }}" {{ $slot }} alt="">
@elseif($icon == "4"||$icon == "5"||$icon == "6")
    <img {{ $attributes }}  src="{{ asset('/icons/day cloudy.png') }}" {{ $slot }} alt="">
@elseif($icon == "34" || $icon == "35"||$icon == "36"||$icon == "37"||$icon == "38")
    <img {{ $attributes }}  src="{{ asset('/icons/night cloudy.png') }}" {{ $slot }} alt="">
@else
    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2A10 10 0 1 0 22 12A10 10 0 0 0 12 2Zm0 18a8 8 0 1 1 8-8A8 8 0 0 1 12 20Z" opacity="0.5"/><path fill="currentColor" d="M20 12h2A10 10 0 0 0 12 2V4A8 8 0 0 1 20 12Z"><animateTransform attributeName="transform" dur="1s" from="0 12 12" repeatCount="indefinite" to="360 12 12" type="rotate"/></path></svg>
@endif
