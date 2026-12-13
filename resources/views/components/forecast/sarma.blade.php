<?php
?>



        <!-- Modal -->
<div class="modal fade" id="sarma" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-notify modal-primary" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-white" id="exampleModalLabel"><span>احتمال سرمازدگی امشب</span><br></h5>
            </div>
            <div class="modal-body">
                <p style="margin-top: 1rem;">

                    @php
                        $hole = \App\Models\Hole::query()->find(\Kavoshgaran\Session\SessionManager::getHoleId());
                        $date = (intval(date('H'))<6) ? now()->subDay()->toDateString() : date('Y-m-d');
                        $hole_llobj = \App\CodeBase\Coordinates\UTMtoLLConverter::convert($hole['GpsX'],$hole['GpsY'],$hole['Zone'],'');
                        $timeSunset=date('H:00:00', \Kavoshgaran\Sun\Sun::getSunsetTimeStamp($date, $hole_llobj->getLat(), $hole_llobj->getLong()) + 3600 + 3600);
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
                                $percentSarmazadegi = "متاسفانه خطایی در محاسبه میزان سرمازدگی بوجود امد :(";
                            }
                        @endphp
                        {{ $percentSarmazadegi }}
                    @else
                        متاسفانه هنوز اطلاعات هواشناسی ساعت {{$timeSunset}} عصر از دستگاه دریافت نشده است. <br> لطفا تا
                        دریافت اطلاعات از دستگاه منتظر بمانید. سپس صفحه را بارگذاری مجدد کنید.
                    @endif
                </p>
            </div>
            <div class="modal-footer text-center">
                <button type="button" class="btn btn-primary float-r" data-dismiss="modal">بستن</button>
            </div>
        </div>
    </div>
</div>

<a class="btn success-color  btn-rounded waves-effect px-4 py-3 text-white waves-light"
   {{--style="padding: 10px;"--}} data-toggle="modal" data-target="#sarma">
    سرمازدگی
</a>
<a class="btn success-color  btn-rounded waves-effect px-4 py-3 text-white waves-light" {{--style="padding: 10px;"--}}>
    گرمازدگی
</a>

