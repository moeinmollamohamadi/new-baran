
<?php
function getHour($j)
{

    return explode(':', now()->addHour($j)->toTimeString())[0];
}
?>

<div class="row">
    <div class="col-12">
        <div class="card mt-5">
            <div class="card-body">

                <div class="form-header info-color">
                    <span>
                        پیش بینی ساعتی
                        <span class="Bkoodak">
                            48
                        </span>
                        ساعت آینده
                        چاه
                        {{$hname}}
                    </span>
                </div>

                <div class="row">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-8">
                        <div class="card text-center white">
                            <div class="table-responsive" style="text-align: center; overflow-x: scroll;">
                                <table class="table table-striped " style="margin-top: 10px">

                                    <thead class="calenderH">
                                    <tr class="">
                                        <td>ساعت</td>
                                        <td>دما(سانتی گراد)</td>
                                        {{--<td>دمای احساسی(سانتی گراد)</td>--}}
                                        <td>سرعت باد (کیلومتر بر ساعت)</td>
                                        <td>احتمال باران</td>
                                        {{--                                        <td>نقطه شبنم (درجه سانتی گراد)</td>--}}
                                        {{--                                    <td>احتمال برف</td>--}}
                                        {{--                                    <td>بارش برف</td>--}}
                                        {{--<td>درصد ابر</td>--}}
                                    </tr>
                                    </thead>


                                    <tbody class="calenderB">


                                    <?php $j = 0 ?>
                                    @foreach ($hoursRequestedDay as $hour)

                                        <tr>
                                            @if($j == 0)
                                                @php($j++)
                                                <td>هم اکنون</td>
                                            @else
                                                <td class="Bkoodak">{{getHour($j++).":00"}}</td>
                                            @endif
                                            <td class="Bkoodak" style="direction: ltr">{{$hour[0]}}</td>
                                            {{--<td class=Bkoodak>{{$hour[3]}}</td>--}}
                                            <td class="Bkoodak">{{$hour[1]}}</td>
                                            <td class="Bkoodak">{{$hour[2]*100}}%</td>
                                            {{--                                            <td class="Bkoodak">{{$hour[3]}}</td>--}}
                                            {{--                                            <td class="Bkoodak">--}}
                                            {{--                                                {{$hour[4]}}--}}
                                            {{--                                                @if ($hour[5] == 1)--}}
                                            {{--                                                    <i class="fa fa-check text-info"></i>--}}
                                            {{--                                                @endif--}}
                                            {{--                                            </td>--}}
                                            {{--                                        <td class=Bkoodak>--}}
                                            {{--                                            @if ($hour[5] == 0)--}}
                                            {{--                                                <i class="fa fa-times text-danger"></i>--}}
                                            {{--                                            @else--}}
                                            {{--                                                <i class="fa fa-check text-info"></i>--}}
                                            {{--                                            @endif--}}
                                            {{--                                        </td>--}}
                                            {{--                                        <td class=Bkoodak>{{$hour[6]}}</td>--}}
                                            {{--                                        <td class=Bkoodak>--}}
                                            {{--                                            @if ($hour[7] == 0)--}}
                                            {{--                                                <i class="fa fa-times text-danger"></i>--}}
                                            {{--                                            @else--}}
                                            {{--                                                <i  class="fa fa-check text-info"></i>--}}
                                            {{--                                            @endif--}}
                                            {{--                                        </td>--}}
                                            {{--                                            <td class="Bkoodak" style="direction: ltr">{{$hour[1]*3.6}}</td>--}}
                                            {{--                                            --}}{{--<td class=Bkoodak>{{$hour[2]}}</td>--}}
                                            {{--                                            <td class="Bkoodak" class="Rtl_shabnam" style="direction: ltr">--}}
                                            {{--                                                {{$hour[9]}}--}}
                                            {{--                                            </td>--}}
                                        </tr>

                                    @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2"></div>
                </div>

            </div>
        </div>
    </div>
</div>
