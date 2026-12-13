<?php
function getDay($day)
{
    $mutable = now()->addDay($day);
    $dayOfWeek = $mutable->format("D");

    switch ($dayOfWeek) {
        case "Wed":
            return "چهارشنبه";
            break;
        case "Thu":
            return "پنجشنبه";
            break;
        case "Fri":
            return "جمعه";
            break;
        case "Sat":
            return "شنبه";
            break;
        case "Sun":
            return "یکشنبه";
            break;
        case "Mon":
            return "دوشنبه";
            break;
        case "Tue":
            return "سه شنبه";
            break;
    }
    return 'undefined!';
}
?>


<div class="row justify-content-center">

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-5">
        <div class="card mt-5">

            <div class="card-body">

                <div class="form-header info-color">
                    <span>
                        پیش بینی هوای
                            <span>مزرعه</span>
                         {{$hname}}
                    </span>
                </div>

                <div class="col-12">

                    <h5 class='text-center mb-4'>
                        <i class="fas fa-star text-warning"></i>
                        اطلاعات زیر میانگین داده های چند ماهواره معتبر است
                    </h5>


                    <div class="justify-content-center text-center">

                        <a href="{{url("{$urlForecast}/0")}}" class="btn btn-info btn-rounded">
                            امروز
                        </a>


                        <a href="{{url("{$urlForecast}/1")}}" class="btn btn-info btn-rounded">
                            فردا
                        </a>

                        <a href="{{url("{$urlForecast}/2")}}" class="btn btn-info btn-rounded">
                            {{getDay(2)}}
                        </a>

                        <a href="{{url("{$urlForecast}/3")}}" class="btn btn-info btn-rounded">
                            {{getDay(3)}}
                        </a>

                        <a href="{{url("{$urlForecast}/4")}}" class="btn btn-info btn-rounded">
                            {{getDay(4)}}
                        </a>

                        <a href="{{url("{$urlForecast}/5")}}" class="btn btn-info btn-rounded">
                            {{getDay(5)}}
                        </a>

                        <a href="{{url("{$urlForecast}/6")}}" class="btn btn-info btn-rounded">
                            {{getDay(6)}}
                        </a>

                        <a href="{{url("{$urlForecast}/7")}}" class="btn btn-info btn-rounded">
                            {{getDay(7)}}
                        </a>
                    </div>

                </div>


                <!-- Modal -->
                <div class="modal fade" id="sarma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                     aria-hidden="true">
                    <div class="modal-dialog modal-notify modal-primary" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-white" id="exampleModalLabel">
                                    <span>احتمال سرمازدگی امشب</span><br></h5>
                            </div>
                            <div class="modal-body">
                                <p style="margin-top: 1rem;">

                                    @php
                                        $hole = \App\Models\Hole::query()->find(\Kavoshgaran\Session\SessionManager::getHoleId());
                                        $date = (intval(date('H'))<6) ? now()->subDay()->toDateString() : date('Y-m-d');
                                        $timeSunset=date('H:00:00', \Kavoshgaran\Sun\Sun::getSunsetTimeStamp($date, $hole->lat, $hole->lon) + 3600 + 3600);
                                    @endphp
                                    @if(\App\Models\HoleTemp::query()->where('hid',\Kavoshgaran\Session\SessionManager::getHoleId())->where('Date',$date)->whereTime('Time','>=',$timeSunset)->first())
                                        @php
                                            $percentSarmazadegi = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate(\App\Models\Hole::find(\Kavoshgaran\Session\SessionManager::getHoleId()),$date);
                                        try {
                                            if($percentSarmazadegi->hasError()){
                                                $percentSarmazadegi = $percentSarmazadegi->getErrorMessage();
                                            }
                                            else {
                                                $percentSarmazadegi = round($percentSarmazadegi->getValue()->getPossibility(),2);
                                                if ($percentSarmazadegi<=50)
                                                    $percentSarmazadegi = "احتمال سرمازدگی کم ($percentSarmazadegi%) می باشد.";
                                                else
                                                    $percentSarmazadegi = "احتمال سرمازدگی زیاد ($percentSarmazadegi%) می باشد.";
                                             }
                                        }
                                        catch (Exception $e){
                                            $percentSarmazadegi = "متاسفانه خطایی در محاسبه میزان سرمازدگی بوجود امد :(";/* . $e->getFile() . $e->getLine()*/;
                                        }
                                        @endphp
                                        {{ $percentSarmazadegi }}
                                    @else
                                        متاسفانه هنوز اطلاعات هواشناسی ساعت {{$timeSunset}} عصر از دستگاه دریافت نشده
                                        است. <br> لطفا تا دریافت اطلاعات از دستگاه منتظر بمانید. سپس صفحه را بارگذاری
                                        مجدد کنید.
                                    @endif
                                </p>
                            </div>
                            <div class="modal-footer text-center">
                                <button type="button" class="btn btn-primary float-r" data-dismiss="modal">بستن</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 justify-content-center text-center m-2">
                    <a href="{{url("{$url48}")}}" class="btn btn-success btn-rounded m-2">
                        پیش بینی ساعتی 48 ساعت آینده
                    </a>
                    <a href="{{url("{$url7}")}}" class="btn btn-warning btn-rounded m-2">
                        پیش بینی 7 روز آینده
                    </a>
                    <a class="btn btn-primary btn-rounded m-2" data-toggle="modal" data-target="#sarma">
                        پیش بینی سرما زدگی
                    </a>
                    {{--                    <a  class="btn btn-primary btn-rounded m-2" onclick="toastr.warning('در دست تدوین')">--}}
                    {{--                        پیش بینی سرما زدگی 48 ساعت آینده--}}
                    {{--                    </a>--}}


                </div>

            </div>
        </div>
    </div>


</div>
