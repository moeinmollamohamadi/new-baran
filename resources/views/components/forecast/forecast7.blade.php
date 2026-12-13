<div class="row mt-4">
    @foreach($days as $key=>$day)
        <div class="col-lg-3 p-1">

            <div class="card @if($day->icon == "clear-day") orange lighten-3  @elseif($day->icon == "partly-cloudy-day") indigo lighten-3  @elseif($day->icon == "rain") indigo white-text @else  grey lighten-2 @endif  ">
                <div class="card-body pb-0">
                    @if($day->icon == "clear-day")
                        <i class="wi fa-3x pb-4 wi-day-sunny"></i>
                    @elseif($day->icon == "clear-night")
                        <i class="wi fa-3x pb-4 wi-night-clear"></i>
                    @elseif($day->icon == "rain")
                        <i class="wi fa-3x pb-4 wi-day-showers"></i>
                    @elseif($day->icon == "snow")
                        <i class="wi fa-3x pb-4 wi-day-snow"></i>
                    @elseif($day->icon == "sleet")
                        <i class="wi fa-3x pb-4 wi-day-sleet-storm"></i>
                    @elseif($day->icon == "wind")
                        <i class="wi fa-3x pb-4 wi-day-cloudy-gusts"></i>
                    @elseif($day->icon == "fog")
                        <i class="wi fa-3x pb-4 wi-day-fog"></i>
                    @elseif($day->icon == "cloudy")
                        <i class="wi fa-3x pb-4 wi-day-cloudy"></i>
                    @elseif($day->icon == "partly-cloudy-day")
                        <i class="wi fa-3x pb-4 wi-day-sunny-overcast"></i>
                    @elseif($day->icon == "partly-cloudy-night")
                        <i class="wi fa-3x pb-4 wi-night-cloudy"></i>
                    @endif

                    <div class="d-flex justify-content-between">

                        <p class="mb-0 h5">
                            <i class="fas fa-temperature-high"></i>
                            دما بین
                            °<span class="Bkoodak">{{$day->temp->day}}</span>
                            و
                            °<span class="Bkoodak">{{$day->temp->night}}</span>
                        </p>


                        <p class="mb-0 hour">

                            @if($key == 0)
                                امروز
                            @elseif ($key == 1)
                                فردا
                            @elseif ($key == 2)
                                دو روز آینده
                            @elseif ($key == 3)
                                سه روز آینده
                            @elseif ($key == 4)
                                چهار روز آینده
                            @elseif ($key == 5)
                                پنج روز آینده
                            @elseif ($key == 6)
                                شش روز آینده
                            @elseif ($key == 7)
                                هفت روز آینده
                            @elseif ($key == 8)
                                هشت روز آینده
                            @elseif ($key == 9)
                                نه روز آینده
                            @endif

                        </p>


                    </div>
                </div>
                <hr>
                <div class="card-body pt-0 pb-0">
                    <h6 class="font-weight-bold  ">
                        <i class="fas fa-wind "></i>
                        سرعت باد
                        :
                        <span class="Bkoodak">{{$day->wind_speed}}</span>
                        کیلومتر بر ساعت
                    </h6>
                </div>
                <hr>
                <div class="card-body pt-0">
                    <h6 class="font-weight-bold  ">
                        <i class="fas fa-cloud-rain"></i>
                        احتمال بارش باران
                        :
                        <span class="Bkoodak">{{$day->pop*100}}</span>
                        درصد
                    </h6>
                </div>
            </div>

        </div>
    @endforeach
</div>


