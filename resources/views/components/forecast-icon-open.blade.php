@if($icon == "01d")
    <img {{ $attributes }}  src="{{ asset('/icons/day sunny.png') }}" {{ $slot }} alt="">
@elseif($icon == "01n")
    <img {{ $attributes }}  src="{{ asset('/icons/night clear.png') }}" {{ $slot }} alt="">
@elseif($icon == "09d" || $icon == "10d" )
    <img {{ $attributes }}  src="{{ asset('/icons/day shower.png') }}" {{ $slot }} alt="">
@elseif($icon == "09n"  || $icon == "10n" )
    <img {{ $attributes }}  src="{{ asset('/icons/night rain.png') }}" {{ $slot }} alt="">
@elseif( $icon == "13d" )
    <img {{ $attributes }}  src="{{ asset('/icons/day snow.png') }}" {{ $slot }} alt="">
@elseif($icon == "13n"  )
    <img {{ $attributes }}  src="{{ asset('/icons/night snow.png') }}" {{ $slot }} alt="">

@elseif($icon == "11d"||$icon == "11n")
    <img {{ $attributes }} src="{{ asset('/icons/day sleet storm.png') }}" {{ $slot }} alt="">
@elseif($icon == "50d")
    <img {{ $attributes }}  src="{{ asset('/icons/day fog.png') }}" {{ $slot }} alt="">
@elseif($icon == "03n" || $icon == "03d"|| $icon == "04n"|| $icon == "04d")
    <img {{ $attributes }}  src="{{ asset('/icons/cloudy.png') }}" {{ $slot }} alt="">
@elseif($icon == "02d")
    <img {{ $attributes }}  src="{{ asset('/icons/day sunny overcast.png') }}" {{ $slot }} alt="">
@elseif($icon == "02n")
    <img {{ $attributes }}  src="{{ asset('/icons/night cloudy.png') }}" {{ $slot }} alt="">
@endif
