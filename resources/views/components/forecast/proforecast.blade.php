<?php
$day = $forecast['day'];
$name_icon = $forecast['name_icon'];
$maxTemp = $forecast['maxTemp'];
$maxTempTime = $forecast['maxTempTime'];
$avgTemp = $forecast['avgTemp'];
$minTemp = $forecast['minTemp'];
$minTempTime = $forecast['minTempTime'];
$maxWind = $forecast['maxWind'];
$rain = $forecast['rain'];
$date = $forecast['date'];
$day = $forecast['day'];
?>

<div class="row justify-content-center">

    <div class="col-lg-12 mt-5">

        <div class="card">
            <div class="card-body">

                <div class="form-header info-color">
                        <span>پیش بینی
                            @if($day == 0)
                                امروز
                            @elseif ($day == 1)
                                فردا
                            @elseif ($day == 2)
                                دو روز آینده
                            @elseif ($day == 3)
                                سه روز آینده
                            @elseif ($day == 4)
                                چهار روز آینده
                            @elseif ($day == 5)
                                پنج روز آینده
                            @elseif ($day == 6)
                                شش روز آینده
                            @elseif ($day == 7)
                                هفت روز آینده
                            @elseif ($day == 8)
                                هشت روز آینده
                            @elseif ($day == 9)
                                نه روز آینده
                            @endif
                    </span>
                </div>


                <div class="row">


                    <div class="col-lg-3 col-sm-6">
                        <div class="card mt-3 text-center white">
                            <div class="card-header text-center text-white">
                                <span>احتمال بارش باران</span>
                            </div>
                            <div class="card-body pb-5 text-center">
                                <h5 class=" text-center Bkoodak mt-1">
                                    {{$rain*100}}

                                </h5>
                                <h5>
                                    درصد
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="card mt-3 text-center white">
                            <div class="card-header text-center text-white">
                                <span>سرعت باد</span>
                                {{--                                    <span>حد اکثر سرعت باد</span>--}}
                            </div>
                            <div class="card-body pb-5 text-center">
                                <h5 class=" text-center Bkoodak mt-1">
                                    {{$maxWind}}
                                </h5>
                                <h5>
                                    کیلومتر بر ساعت
                                </h5>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-3 col-sm-6">
                        <div class="card mt-3 text-center white">
                            <div class="card-header text-center text-white">
                                <span>وضعیت بصری آب و هوا</span>
                            </div>
                            <div class="card-body text-center">
                                <h2 class="m-b-10 text-center ">

                                    @if($name_icon == "clear-day")
                                        <i class="wi wi-day-sunny"></i>
                                    @elseif($name_icon == "clear-night")
                                        <i class="wi wi-night-clear"></i>
                                    @elseif($name_icon == "rain")
                                        <i class="wi wi-day-showers"></i>
                                    @elseif($name_icon == "snow")
                                        <i class="wi wi-day-snow"></i>
                                    @elseif($name_icon == "sleet")
                                        <i class="wi wi-day-sleet-storm"></i>
                                    @elseif($name_icon == "wind")
                                        <i class="wi wi-day-cloudy-gusts"></i>
                                    @elseif($name_icon == "fog")
                                        <i class="wi wi-day-fog"></i>
                                    @elseif($name_icon == "cloudy")
                                        <i class="wi wi-day-cloudy"></i>
                                    @elseif($name_icon == "partly-cloudy-day")
                                        <i class="wi wi-day-sunny-overcast"></i>
                                    @elseif($name_icon == "partly-cloudy-night")
                                        <i class="wi wi-night-cloudy"></i>
                                    @endif
                                </h2>
                                <br>

                            </div>
                            <div class="p-2"></div>
                        </div>
                    </div>


                    {{--                        <div class="col-lg-3 col-sm-6">--}}
                    {{--                            <div class="card mt-3 text-center white">--}}
                    {{--                                <div class="card-header text-center text-white">--}}
                    {{--                                    <span>طلوع آفتاب</span>--}}
                    {{--                                </div>--}}
                    {{--                                <div class="card-body pb-5 text-center ">--}}
                    {{--                                    <br>--}}
                    {{--                                    <h5  class=" text-center Bkoodak mt-1">--}}
                    {{--                                        {{explode(' ',verta($sunrise))[1]}}--}}
                    {{--                                    </h5>--}}
                    {{--                                </div>--}}
                    {{--                            </div>--}}
                    {{--                        </div>--}}



                    {{--                        <div class="col-lg-3 col-sm-6">--}}
                    {{--                            <div class="card mt-3 text-center white">--}}
                    {{--                                <div class="card-header text-center text-white">--}}
                    {{--                                    <span>غروب آفتاب</span>--}}
                    {{--                                </div>--}}
                    {{--                                <div class="card-body pb-5 text-center">--}}
                    {{--                                    <br>--}}
                    {{--                                    <h5  class=" text-center Bkoodak mt-1">--}}
                    {{--                                        {{explode(' ',verta($sunset))[1]}}--}}
                    {{--                                    </h5>--}}
                    {{--                                </div>--}}
                    {{--                            </div>--}}
                    {{--                        </div>--}}

                    <div class="col-lg-3 col-sm-6">
                        <div class="card mt-3 text-center white">
                            <div class="card-header text-center text-white">
                                <span>حد اکثر دما</span>
                            </div>
                            <div class="card-body pb-3  text-center">
                                <h5 class="text-center Bkoodak " style="direction: ltr !important ; ">
                                    {{$maxTemp}}
                                </h5>
                                <h5 class=" text-center mt-1">
                                    درجه سانتی گراد
                                </h5>
                                <h6 class="Bkoodak">
                                    در ساعت
                                    @if(count(explode(' ',verta($maxTempTime))) == 1)
                                        نا معلوم
                                    @else
                                        {{explode(' ',verta($maxTempTime))[1]}}
                                    @endif
                                </h6>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-3 col-sm-6">
                        <div class="card mt-3 text-center white">
                            <div class="card-header text-center text-white">
                                <span>میانگین دما</span>
                            </div>
                            <div class="card-body pb-5 text-center">
                                <h5 class=" text-center Bkoodak mt-1">
                                    {{$avgTemp}}
                                </h5>
                                <h5>
                                    درجه سانتی گراد
                                </h5>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-3 col-sm-6">
                        <div class="card mt-3 text-center white">
                            <div class="card-header text-center text-white">
                                حد اقل دما
                            </div>
                            <div class="card-body pb-3 text-center">
                                <h5 style="direction: ltr !important ; ">
                                    <span class="Bkoodak">{{$minTemp}}</span>

                                </h5>
                                <h5 class=" text-center   mt-1" style="direction: ltr !important ; ">
                                    <span>درجه سانتی گراد</span>
                                </h5>
                                <h6 class="Bkoodak">
                                    در ساعت
                                    @if(count(explode(' ',verta($minTempTime))) == 1)
                                        نا معلوم
                                    @else
                                        {{explode(' ',verta($minTempTime))[1]}}
                                    @endif

                                </h6>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </div>

    </div>

</div>
