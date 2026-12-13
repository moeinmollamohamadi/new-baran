@if($icon == "clear-day")
    <img {{ $attributes }}  src="{{ asset('/icons/day sunny.png') }}" {{ $slot }} alt="">
@elseif($icon == "clear-night")
    <img {{ $attributes }}  src="{{ asset('/icons/night clear.png') }}" {{ $slot }} alt="">
@elseif($icon == "rain")
    <img {{ $attributes }}  src="{{ asset('/icons/day shower.png') }}" {{ $slot }} alt="">
@elseif($icon == "snow")
    <img {{ $attributes }}  src="{{ asset('/icons/day snow.png') }}" {{ $slot }} alt="">
@elseif($icon == "sleet")
    <img {{ $attributes }} src="{{ asset('/icons/day sleet storm.png') }}" {{ $slot }} alt="">
@elseif($icon == "wind")
    <img {{ $attributes }}  src="{{ asset('/icons/day cloudy gusts.png') }}" {{ $slot }} alt="">
@elseif($icon == "fog")
    <img {{ $attributes }}  src="{{ asset('/icons/day fog.png') }}" {{ $slot }} alt="">
@elseif($icon == "cloudy")
    <img {{ $attributes }}  src="{{ asset('/icons/cloudy.png') }}" {{ $slot }} alt="">
@elseif($icon == "partly-cloudy-day")
    <img {{ $attributes }}  src="{{ asset('/icons/day sunny overcast.png') }}" {{ $slot }} alt="">
@elseif($icon == "partly-cloudy-night")
    <img {{ $attributes }}  src="{{ asset('/icons/night cloudy.png') }}" {{ $slot }} alt="">
@endif
