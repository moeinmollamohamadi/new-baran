@extends("Owner.master")


@section("style")

@stop


@section("body")

    {{--row 1--}}
    @if(false)
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">

                <div class="card">

                    <div class="card-body">

                        <div class="form-header danger-color">
                         <span>
                             ارتباط دستگاه با سامانه
                        </span>
                        </div>

                        <h5 class="text-center">
                            ارتباط قطع شده است
                        </h5>

                    </div>

                </div>

            </div>
        </div>
    @else
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">

                <div class="card ">

                    <div class="card-body text-center ">

                        <div class="form-header success-color">
                         <span>
                             ارتباط دستگاه با سامانه
                        </span>
                        </div>

                        <h5 class="text-center mb-4">
                            آخرین بروزرسانی در امروز
                            :
                            <span class="Bkoodak">
                                18:00:0
                            </span>
                        </h5>


                        {{--                        <button type="button" class="btn btn-success btn-rounded">--}}
                        {{--                            به روز رسانی اطلاعات دستگاه--}}
                        {{--                        </button>--}}

                    </div>

                </div>

            </div>
        </div>
    @endif


    {{--margin--}}
    <div class="row justify-content-center ">
        <div class="col-12 mt-3 mb-4"></div>
    </div>


    {{--row 2--}}
    <div class="row justify-content-center ">

        <div class="col-lg-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header unique-color-dark">
                         <span>
                            تغییر باغ
                        </span>
                    </div>

                    <div class="dropdown text-center">
                        <!--Trigger-->
                        <button class="btn unique-color text-white dropdown-toggle" type="button" id="dropdownMenu1-1"
                                data-toggle="dropdown">باغ اکبری
                        </button>
                        <!--Menu-->
                        <div class="dropdown-menu dropdown-primary" id="your-custom-id">
                            <input class="form-control" type="text" placeholder="جستجو در باغ های شما"
                                   aria-label="جستجو در باغ های شما">
                            <a class="dropdown-item mdb-dropdownLink-1 text-right"
                               href="https://mdbootstrap.com/">MDB</a>
                        </div>
                    </div>


                </div>
            </div>

        </div>


        <div class="col-lg-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header unique-color-dark">
                         <span>
                            تغییر چاه
                        </span>
                    </div>

                    <div class="dropdown text-center">
                        <!--Trigger-->
                        <button class="btn unique-color text-white dropdown-toggle" type="button" id="dropdownMenu1-1"
                                data-toggle="dropdown">چاه غفاری
                        </button>
                        <!--Menu-->
                        <div class="dropdown-menu dropdown-primary" id="your-custom-id">
                            <input class="form-control" type="text" placeholder="جستجو در چاه های شما"
                                   aria-label="جستجو در چاه های شما">
                            <a class="dropdown-item mdb-dropdownLink-1 text-right"
                               href="https://mdbootstrap.com/">MDB</a>
                        </div>
                    </div>


                </div>
            </div>

        </div>

    </div>


    {{--margin--}}
    <div class="row justify-content-center ">
        <div class="col-12 mt-3 mb-4"></div>
    </div>

    {{--row 3--}}
    <div class="row justify-content-center">

        <div class="col-lg-3 col-md-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header success-color-dark mb-4" style="width: 50%">
                         <span>
                            سرعت باد
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 class="Bkoodak" style="font-size:  1.50rem">
                            20
                        </h4>

                        <h5>
                            متر بر ثانیه
                        </h5>

                        <button type="button" class="btn success-color btn-rounded waves-effect text-white waves-light">
                            گذشته جوی
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header success-color-dark mb-4" style="width: 50%">
                         <span>
                            دما
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 class="Bkoodak" style="font-size:  1.50rem">
                            20
                        </h4>

                        <h5>
                            درجه سانتی گراد
                        </h5>

                        <button type="button" class="btn success-color btn-rounded waves-effect text-white waves-light">
                            هواشناسی عمومی
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header success-color-dark mb-4" style="width: 50%">
                         <span>
                             رطوبت
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 class="Bkoodak" style="font-size:  1.50rem">
                            20
                        </h4>

                        <h5>
                            درصد
                        </h5>

                        <button type="button" class="btn success-color btn-rounded waves-effect text-white waves-light">
                            آینده جوی
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header success-color-dark mb-4" style="width: 50%">
                         <span>
                            نیاز سرمایی
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 class="Bkoodak" style="font-size:  1.50rem">
                            34
                        </h4>

                        <h5>
                            درصد
                        </h5>

                        <button type="button" class="btn success-color btn-rounded waves-effect text-white waves-light">
                            هواشناسی کشاورزی
                        </button>

                    </div>


                </div>
            </div>

        </div>

    </div>

    {{--margin--}}
    <div class="row justify-content-center ">
        <div class="col-12 mt-3 mb-4"></div>
    </div>

    {{--row 4--}}
    <div class="row justify-content-center ">

        <div class="col-lg-3 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header primary-color-dark">
                         <span>
                             <i class="fas fa-tint-slash"></i>
                            مجموع آب تبخیر شده
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 class="Bkoodak" style="font-size:  1.50rem">
                            20
                        </h4>

                        <h5>
                            لیتر
                        </h5>

                        <button type="button" class="btn btn-primary btn-rounded waves-effect text-white waves-light">
                            مدیریت مصرف آب
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-3 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header primary-color-dark">
                         <span>
                             <i class="fas fa-calendar-alt "></i>
                            نوبت آبیاری بعدی
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 class="Bkoodak" style="font-size:  1.50rem">
                            25
                        </h4>

                        <h5>
                            روز مانده
                        </h5>

                        <button type="button" class="btn btn-primary btn-rounded waves-effect text-white waves-light">
                            مدیریت آبیاری
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-3 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header primary-color-dark">
                         <span>
                             <i class="  fas fa-tint  "></i>
                            نیاز آبی
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 style="font-size:  1.50rem">
                            باغ اکبری
                        </h4>

                        <h5>
                            کم
                        </h5>

                        <button type="button" class="btn btn-primary btn-rounded waves-effect text-white waves-light">
                            تقویم آبیاری
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-3 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header primary-color-dark">
                         <span>
                             <i class="fas fa-donate  "></i>
                           بازار آب هفتگی
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h4 style="font-size:  1.50rem">
                            این هفته
                        </h4>

                        <h5>
                            فروش نداشتیم
                        </h5>

                        <button type="button" class="btn btn-primary btn-rounded waves-effect text-white waves-light">
                            معاملات اب
                        </button>

                    </div>


                </div>
            </div>

        </div>

    </div>

    {{--margin--}}
    <div class="row justify-content-center ">
        <div class="col-12 mt-3 mb-4"></div>
    </div>

    {{--row 5--}}
    <div class="row justify-content-center ">

        <div class="col-lg-4 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header warning-color-dark">
                         <span>
                          <i class="fas fa-bug  "></i>
                             پیش بینی هفتگی حمله آفات
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h6 style="font-size:  1.50rem">
                            سوسک ریشه
                            <span class="Bkoodak">
                                25
                            </span>
                            درصد
                            :
                            <a href="">
                                تایید میکنم
                            </a>
                        </h6>

                        <button type="button"
                                class="btn warning-color mt-4 btn-rounded waves-effect text-white waves-light">
                            مشاهده کامل
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-4 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header warning-color-dark">
                         <span>
                         <i class="fas fa-seedling  "></i>
                              مرحله رشد
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h5 style="font-size:  1.50rem">
                            پس از برداشت
                        </h5>

                        <button type="button"
                                class="btn warning-color  mt-4 btn-rounded waves-effect text-white  waves-light">
                            تقویم باغبانی
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-4 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header warning-color-dark">
                         <span>
                             <i class="fas fa-clipboard-list  "></i>
                             آخرین توصیه کشاورزی
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h6 style="font-size:  1.50rem">
                            توصیه ای ثبت نشده است
                        </h6>


                        <button type="button"
                                class="btn warning-color mt-4 btn-rounded waves-effect text-white waves-light">
                            مشاهده
                        </button>

                    </div>


                </div>
            </div>

        </div>

    </div>

    {{--margin--}}
    <div class="row justify-content-center ">
        <div class="col-12 mt-3 mb-4"></div>
    </div>

    {{--row 6--}}
    <div class="row justify-content-center ">

        <div class="col-lg-4 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header default-color-dark">
                         <span>
                         <i class="far fa-clipboard  "></i>
                            عملکرد چاه
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h6 style="font-size:  1.50rem">
                            عادی
                        </h6>

                        <button type="button"
                                class="btn default-color mt-4 btn-rounded waves-effect text-white waves-light">
                            پرداخت نفقه
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-4 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header default-color-dark">
                         <span>
                         <i class="fas fa-cog  "></i>
                           وضعیت موتور پمپ
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h5 style="font-size:  1.50rem">
                            روشن
                        </h5>

                        <button type="button"
                                class="btn default-color mt-4 btn-rounded waves-effect text-white waves-light">
                            گزارش ماهیانه موتور پمپ
                        </button>

                    </div>


                </div>
            </div>

        </div>

        <div class="col-lg-4 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header default-color-dark">
                         <span>
                              <i class="far fa-lightbulb  "></i>
                              وضعیت برق چاه
                        </span>
                    </div>

                    <div class="dropdown text-center">

                        <h6 style="font-size:  1.50rem">
                            وصل
                        </h6>


                        <button type="button"
                                class="btn default-color mt-4 btn-rounded waves-effect text-white waves-light">
                            گزارش ماهیانه
                        </button>

                    </div>


                </div>
            </div>

        </div>

    </div>

    {{--margin--}}
    <div class="row justify-content-center ">
        <div class="col-12 mt-3 mb-4"></div>
    </div>

    {{--row 7--}}
    <div class="row justify-content-center">

        <div class="col-lg-6  mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header secondary-color-dark mb-4" style="width: 50%">
                         <span>
                            نمودار دما
                        </span>
                    </div>

                    <canvas id="scatterChart"></canvas>

                </div>
            </div>

        </div>

        <div class="col-lg-6 mb-5">
            <div class="card">

                <div class="card-body">

                    <div class="form-header secondary-color-dark mb-4" style="width: 50%">
                         <span>
                              نمودار آبیاری و نیاز آبی
                        </span>
                    </div>

                    <canvas id="bar-chart"></canvas>

                </div>
            </div>

        </div>

    </div>

@stop

@section("script")

    <script>
        $(document).ready(function () {
            $('#your-custom-id').mdbDropSearch();
        });
    </script>


    {{--chart temp--}}
    <script>
        @php($chartTempDates = ["06:00","08:00","10:00","12:00","15:00","18:00"])
        @php($chartTempvals = [8,15,18,24,17,10])
        //Sales chart
        var ctx = document.getElementById("scatterChart");
        if (ctx) {
            ctx.height = 200;
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [

                        @foreach($chartTempDates as $date)
                            "{{$date}}",
                        @endforeach
                    ],
                    type: 'line',
                    defaultFontFamily: 'IRANSansDN',
                    datasets: [{
                        label: "دما",
                        data: [
                            @foreach($chartTempvals as $temp)
                                "{{$temp}}",
                            @endforeach
                        ],
                        backgroundColor: 'transparent',
                        borderColor: '#222222',
                        borderWidth: 2,
                        pointStyle: 'circle',
                        pointRadius: 3,
                        pointBorderColor: 'transparent',
                        pointBackgroundColor: '#222222',
                    },]
                },
                options: {
                    responsive: true,
                    tooltips: {
                        mode: 'index',
                        titleFontSize: 12,
                        titleFontColor: '#000',
                        bodyFontColor: '#000',
                        backgroundColor: '#fff',
                        titleFontFamily: 'IRANSansDN',
                        bodyFontFamily: 'IRANSansDN',
                        cornerRadius: 3,
                        intersect: false,
                    },
                    legend: {
                        display: false,
                        labels: {
                            usePointStyle: true,
                            fontFamily: 'IRANSansDN',
                        },
                    },
                    scales: {
                        xAxes: [{
                            display: true,
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            scaleLabel: {
                                display: false,
                                labelString: 'Month'
                            },
                            ticks: {
                                fontFamily: "IRANSansDN"
                            }
                        }],
                        yAxes: [{
                            display: true,
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'دما',
                                fontFamily: "IRANSansDN"

                            },
                            ticks: {
                                fontFamily: "IRANSansDN"
                            }
                        }]
                    },
                    title: {
                        display: false,
                        text: 'Normal Legend'
                    }
                }
            });
        }
    </script>


    {{--chart whater need--}}
    <script>
        //mileyi
        var ctx = document.getElementById("bar-chart");
        if (ctx) {
            ctx.height = 200;
            var myChart = new Chart(ctx, {
                type: 'bar',
                defaultFontFamily: 'IRANSansDN',
                data: {
                    labels: ["1398-07-6", "1398-07-7", "1398-07-8", "1398-07-9", "1398-07-10", "1398-07-11", "1398-07-12", "1398-07-13", "1398-07-14"],
                    datasets: [
                        {
                            label: "آب باقی مانده در زمین",
                            data: [100, 80, 50, 20, 0, 100, 70, 50, 20],
                            borderColor: "rgba(0, 123, 255, 0.9)",
                            borderWidth: "0",
                            backgroundColor: "rgba(0, 123, 255, 0.5)",
                            fontFamily: "IRANSansDN"
                        },
                        {
                            label: "آب تبخیر شده",
                            data: [0, 20, 50, 80, 100, 0, 30, 50, 80],
                            borderColor: "rgba(0,0,0,0.09)",
                            borderWidth: "0",
                            backgroundColor: "rgba(0,0,0,0.07)",
                            fontFamily: "IRANSansDN"
                        }
                    ]
                },
                options: {
                    legend: {
                        position: 'top',
                        labels: {
                            fontFamily: 'IRANSansDN'
                        }

                    },
                    scales: {
                        xAxes: [{
                            ticks: {
                                fontFamily: "IRANSansDN"

                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                fontFamily: "IRANSansDN"
                            }
                        }]
                    }
                }
            });
        }
    </script>

@stop
