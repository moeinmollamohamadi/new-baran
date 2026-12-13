<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title> - کاوشگران آب - </title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{url('awesome/css/all.css')}}">
    <!-- Bootstrap core CSS -->
    <link href="{{url('Home/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="{{url('Home/css/mdb.min.css')}}" rel="stylesheet">
    <!-- Your custom styles (optional) -->
    <link href="{{url('Home/css/style.css')}}" rel="stylesheet">

    <style>
        * {
            direction: rtl;
        }

        div {
            text-align: right
        }

        @font-face {
            font-family: "IRANSansDN";
            src: url({{url('Home/font/iransansdn.ttf')}}) format('truetype');
        }

        div, b, h1, h2, h3, h4, h5, h6, a, span, p {
            font-family: "IRANSansDN" !important;
        }


    </style>
    <link href="{{url("css/Fonts/fa/BkoodakOwner.css")}}" rel="stylesheet">
    <style>
        .Bkoodak {
            font-family: "B Koodak" !important;
            font-size: 20px;
        }

        .collapsible-header {
            font-size: 15px !important;
            margin-top: 4px !important;
            margin-bottom: 4px !important;
        }

        .sn-bg-1 {
            background-image: url(https://images.app.goo.gl/Qgxa7yRcYiyACqUz9https://images.app.goo.gl/Qgxa7yRcYiyACqUz9) !important;
        }

        .white-skin {
            background: white;
        }

    </style>
    @yield('style')

</head>

<body class=" white-skin">
<style>
    .page-loader-wrapper {
        z-index: 99999999;
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #eee;
        overflow: hidden;
        text-align: center;
    }

    .page-loader-wrapper p {
        font-size: 13px;
        margin-top: 10px;
        font-weight: bold;
        color: #444;
    }

    .page-loader-wrapper .loader {
        position: relative;
        top: calc(50% - 30px);
    }
</style>

<div class="page-loader-wrapper" style="background: white !important;" id="loader">
    <div class="loader" style="background: white !important;">
        <div class="m-t-30 text-center" style="background: white !important;">
            <img src="{{url("logo/loading.gif")}}">
        </div>
    </div>
</div>

<!--Main Navigation-->

<header>

    <!-- Sidebar navigation -->
    <div id="slide-out" class="side-nav sn-bg-4 fixed">
        <ul class="custom-scrollbar ">

            <li>
                <div class="logo-wrapper waves-light ">
                    <a href="#">
                        <img src="{{url('img/logo.png')}}" class="img-fluid flex-center" style="height: 100px">
                    </a>
                </div>
            </li>

            <li class="m-0 p-0 pb-0">
                <a class="m-0 p-0 pb-0 text-black" href="{{url("/switch")}}" style="color: #0d0d0d">
                    <ul class="social  text-right justify-content-center text-black">
                        <li class="pt-2 pb-2 text-black">
                            <h6 class="text-black text-center" style="font-size: 20px">
                                {{session("Name")}}  {{session("Lname")}}
                            </h6>
                            <h6 class="text-black text-center" style="font-size: 12px">
                                کشاورز
                            </h6>
                        </li>
                    </ul>
                </a>
            </li>

            {{--          <!--Search Form-->--}}
            {{--          <li>--}}
            {{--            <form class="search-form" role="search">--}}
            {{--              <div class="form-group md-form mt-0 pt-1 waves-light">--}}
            {{--                <input--}}
            {{--                        type="text"--}}
            {{--                       class="form-control text-center"--}}
            {{--                       placeholder="جستجو در تخفیف ها ...">--}}
            {{--              </div>--}}
            {{--            </form>--}}
            {{--          </li>--}}
            {{--          <!--/.Search Form-->--}}
            <!-- Side navigation links -->
            <li>
                <ul class="collapsible collapsible-accordion">

                    <li>
                        <a href="{{url('/OwnerDashborad')}}"
                           class=" @if($_SERVER['REQUEST_URI']=="/OwnerDashborad") active @endif text-darken-1">
                            <i class="fas fa-tachometer-alt blue-text"></i>
                            <span>میز کشاورز</span>
                        </a>
                    </li>

                    <li>
                        <a class="collapsible-header waves-effect"
                           onclick="alert('در دست تدوین')">
                            <i class="fas fa-chalkboard-teacher green-text"></i>
                            <span class="clearfix ">آمورش مجازی</span>
                        </a>
                    </li>

                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/notes") active @endif"
                                href="{{url('/OwnerDashborad/notes')}}">
                            <i class="fas fa-book yellow-text"></i>
                            <span class="clearfix ">یادداشت ها</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/ABcalendar") active @endif"
                                href="{{url('/OwnerDashborad/ABcalendar')}}">
                            <i class="far fa-calendar-alt cyan-text"></i>
                            <span class="clearfix ">تقویم  آبیاری</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/BAGHcalendar") active @endif"
                                href="{{url('/OwnerDashborad/BAGHcalendar')}}">
                            <i class="fas fa-calendar cyan-text"></i>
                            <span class="clearfix ">تقویم  باغداری</span>
                        </a>
                    </li>

                    <li>
                        <a
                                class="collapsible-header waves-effect  @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/weather") active @endif"
                                href="{{url('/OwnerDashborad/weather')}}">
                            <i class="fas fa-cloud cyan-text"></i>
                            <span class="clearfix ">هواشناسی کشاورزی</span>
                        </a>
                    </li>

                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/masrafAB") active @endif"
                                href="{{url('/OwnerDashborad/masrafAB')}}">
                            <i class="fas fa-tint cyan-text"></i>
                            <span class="clearfix ">مدیریت مصرف آب</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashboard/manageHole") active @endif"
                                href="{{ route('OwnerUpdates.manageHole') }}">
                            <i class="fas fa-sitemap brown-text"></i>
                            <span class="clearfix ">وضعیت چاه های شما</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/monitoring") active @endif"
                                href="{{url('/OwnerDashborad/monitoring')}}">
                            <i class="fas fa-desktop brown-text"></i>
                            <span class="clearfix ">مانیتورینگ مزرعه</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/forecast") active @endif"
                                href="{{url('/OwnerDashborad/forecast')}}">
                            <i class="fas fa-circle cyan-text"></i>
                            <span class="clearfix ">پیش بینی آب و هوا</span>
                        </a>
                    </li>

                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/alarms") active @endif"
                                href="{{url('/OwnerDashborad/alarms')}}">
                            <i class="fas fa-exclamation-triangle red-text"></i>
                            <span class="clearfix ">اطلاعیه و هشدار ها</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/reportChart") active @endif"
                                href="{{url("/OwnerDashborad/reportChart")}}">
                            <i class="fas fa-chart-area blue-text"></i>
                            <span class="clearfix ">نمودار ها</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/report") active @endif"
                                href="{{url("/OwnerDashborad/report")}}">
                            <i class="fas fa-file-alt blue-text"></i>
                            <span class="clearfix ">گزارش ها</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/Nafaghe") active @endif"
                                href="{{ url('/OwnerDashborad/Nafaghe') }}">
                            <i class="fas fa-dollar-sign purple-text"></i>
                            <span class="clearfix ">پرداخت نفقه</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/Requests") active @endif"
                                href="{{url('/OwnerDashborad/Requests')}}">
                            <i class="far fa-edit brown-text"></i>
                            <span class="clearfix ">ثبت درخواست</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/AdviceForOwner") active @endif"
                                href="{{url("/OwnerDashborad/AdviceForOwner")}}">
                            <i class="fas fa-file-alt brown-text"></i>
                            <span class="clearfix ">توصیه های ثبت شده</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/adminHole") active @endif"
                                href="{{url("/OwnerDashborad/adminHole")}}">
                            <i class="fas fa-users-cog green-text"></i>
                            <span class="clearfix ">مدیران و کارشناسان چاه</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/LogSms") active @endif"
                                href="{{url('/OwnerDashborad/LogSms')}}">
                            <i class="far fa-envelope yellow-text"></i>
                            <span class="clearfix ">گزارش پیامک های شما</span>
                        </a>
                    </li>


                    <li>
                        <a
                                class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/LogCall") active @endif"
                                href="{{url('/OwnerDashborad/LogCall')}}">
                            <i class="material-icons yellow-text">call</i>
                            <span class="clearfix ">گزارش تماس های شما</span>
                        </a>
                    </li>


                    <li>
                        <a href="{{url('/OwnerDashborad/information')}}"
                           class="collapsible-header waves-effect @if($_SERVER['REQUEST_URI']=="/OwnerDashborad/information") active @endif">
                            <i class=" far fa-address-card cyan-text"></i>
                            <span class="clearfix ">اطلاعات چاه و تایید مدارک</span>
                        </a>
                    </li>


                    <li>
                        <a class="collapsible-header waves-effect" href="{{url("/logout")}}">
                            <i class="fas fa-door-open red-text"></i>
                            <span class="clearfix ">خروج</span>
                        </a>
                    </li>


                </ul>
            </li>
            <!--/. Side navigation links -->
        </ul>
        <div class="sidenav-bg rgba-blue-strong"></div>
    </div>
    <!--/. Sidebar navigation -->

    <nav class="navbar fixed-top navbar-toggleable-md navbar-expand-lg navbar-light white double-nav">
        <!-- SideNav slide-out button -->
        <div>
            <a href="#" data-activates="slide-out" class="text-black-50 button-collapse float-right">
                <i class="fas fa-bars"></i>
            </a>
        </div>
        <!-- Breadcrumb-->
        <div class="breadcrumb-dn mr-auto">
            {{--      <p>کاوشگران آب رفسنجان</p>--}}
        </div>
        <ul class="nav navbar-nav nav-flex-icons ml-auto ">


            <li class="nav-item" title="ساعت">
                <a class="nav-link">
          <span class="clearfix ">
               <span id="time-part3" class="Bkoodak"></span> : <span id="time-part2" class="Bkoodak"></span> : <span
                      id="time-part1" class="Bkoodak"></span>
          </span>
                </a>
            </li>

            <li class="nav-item" title="تاریخ">
                <a class="nav-link">
          <span class="clearfix Bkoodak">
                 {{\Hekmatinasser\Verta\Verta::now()->formatJalaliDate()}}
          </span>
                </a>
            </li>


        </ul>

        <ul class="nav navbar-nav nav-flex-icons mr-auto ">


            <li class="nav-item">
                <!--Dropdown profile-->
                <div class=" nav-link dropdown p-0 m-0">

                    <!--Trigger-->
                    <button class="btn btn-primary dropdown-toggle ml-1 mr-1  mb-0 text-black"
                            style="background: transparent !important ; color:black !important ; box-shadow: none !important"
                            type="button" id="dropdownMenu1" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">

                        @foreach($holes as $hole)
                            @if($hole->oid==$oid)
                                {{$hole->hName}}
                                <span class="Bkoodak">
                          {{$hole->Habbeh}}
                      </span>
                                حبه
                            @endif
                        @endforeach
                    </button>

                    <!--Menu-->
                    <div class="dropdown-menu dropdown-secondary">
                        <a class="dropdown-item text-center disabled">
                            چاه های شما
                            <hr>
                        </a>
                        @foreach($holes as $hole)
                            @if($hole->Scan_Nafaghe_Is_Ok)
                                <a class="dropdown-item text-right"
                                   href="{{url('/OwnerDashborad/'.$hole->id.'/'.$hole->oid)}}">
                                    {{$hole->hName}}
                                    {{$hole->Habbeh}}
                                    حبه
                                </a>
                            @else
                                <a class="dropdown-item text-right active">
                                    {{$hole->hName}}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <!--/Dropdown profile-->
            </li>


            <li class="nav-item">
                <!--Dropdown alert-->
                <div class=" nav-link dropdown p-0 m-0">

                    <!--Trigger-->
                    <button class="btn btn-warning p-2" style="border-radius: 50% " type="button" id="dropdownMenu1"
                            data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                        <i class="far fa-bell"></i>
                    </button>

                    <!--Menu-->
                    <div class="dropdown-menu dropdown-warning">

                        <a class="dropdown-item disabled text-center">
                            اطلاعیه ها
                            <hr>
                        </a>

                        @if(count($d_alerts_note)>0)
                            @foreach($d_alerts_note as $d)
                                <a class="dropdown-item text-right">
                                    <p class="p-0 m-0">{{ $d->type_name }}</p>
                                    <span class="p-0 m-0" style="font-size: 12px">
                    مقدار :
                  {{ $d['Value'] }}
                  </span>
                                </a>
                            @endforeach
                        @endif

                        @if(count($p_alerts_note)>0)
                            @foreach($p_alerts_note as $d)
                                <a class="dropdown-item text-right">
                                    <p class="p-0 m-0">ورود غیر مجاز</p>
                                    <span class="p-0 m-0" style="font-size: 12px">
                    ساعت:{{ \Carbon\Carbon::parse($d['datetime'])->toTimeString()}}
                  </span>
                                </a>
                            @endforeach
                        @endif

                    </div>
                </div>
                <!--/Dropdown alert-->
            </li>


            <li class="nav-item pt-0">
                <!--Dropdown profile-->
                <div class=" nav-link dropdown p-0 m-0 ">

                    <!--Trigger-->
                    <button class="btn btn-primary p-2" style="border-radius: 50% " type="button" id="dropdownMenu1"
                            data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user-alt"></i>
                    </button>

                    <!--Menu-->
                    <div class="dropdown-menu dropdown-primary">
                        <a class="dropdown-item text-right" href="#">
                            <i class="fas fa-user-alt"></i>
                            پروفایل
                        </a>
                        <a class="dropdown-item text-right" href="{{url('/OwnerDashborad/information')}}">
                            <i class=" far fa-address-card"></i>
                            اطلاعات چاه
                        </a>
                        <a class="dropdown-item text-right" href="{{url('/SelectHole')}}">
                            <i class="fas fa-clipboard-list"></i>
                            لیست چاه های شما
                        </a>

                        <a class="dropdown-item text-right" href="{{url('/logout')}}">
                            <i class="fas fa-door-open"></i>
                            خروج
                        </a>
                    </div>
                </div>
                <!--/Dropdown profile-->
            </li>


        </ul>


    </nav>

</header>

<!--Main Navigation-->

<!--Main layout-->
<main>

    <div class="container-fluid ">

        <div class="row mt-5 justify-content-center">
            <div class="col-12 mt-5"></div>
        </div>

        @if(session("alert"))
            <div class="row justify-content-center mt-4">
                <div class="col-lg-2"></div>
                <div class="col-lg-10">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-8 col-sm-12 text-center justify-content-center">
                            @if(session("alert")[1] == false)
                                <div class="alert alert-danger color-block text-center">
                                    {{session("alert")[2]}}
                                </div>
                            @elseif(session("alert")[1] == true)
                                <div class="alert alert-success color-block text-white text-center">
                                    {{session("alert")[2]}}
                                </div>
                            @else
                                <div class="alert alert-info color-block text-center">
                                    {{session("alert")[2]}}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            @foreach ($errors->all() as $error)
                <div class="row justify-content-center">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-10">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-md-8 col-sm-12 text-center justify-content-center">
                                <div class="alert warm-flame-gradient color-block">
                                    {{ $error }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-10 pt-5">

                @yield('body')

            </div>
        </div>

    </div>

</main>
<!--Main layout-->

<!-- Footer -->
<footer class="page-footer font-small stylish-color-dark mt-3 pt-4">

    <!-- Footer Links -->
    <div class="container text-center text-md-left">

        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-10">
                <!-- Grid row -->
                <div class="row">

                    <!-- Grid column -->
                    <div class="col-md-4 mx-auto text-right">
                        <!-- Content -->
                        <h5 class="font-weight-bold text-uppercase mt-3 mb-4">کاوشگران آب رفسنجان</h5>


                    </div>
                    <!-- Grid column -->

                    <hr class="clearfix w-100 d-md-none">

                    <!-- Grid column -->
                    <div class="col-md-6 mx-auto text-right">

                        <!-- Content -->
                        <h5 class="font-weight-bold text-uppercase mt-3 mb-4">اولین سامانه آبیاری و مدیریت هوشمند</h5>

                    </div>
                    <!-- Grid column -->

                </div>
                <!-- Grid row -->
            </div>
        </div>

    </div>
    <!-- Footer Links -->

    <hr>

    <!-- Call to action -->
    {{--    <ul class="list-unstyled list-inline text-center py-2">--}}
    {{--      <li class="list-inline-item">--}}
    {{--        <a href="#!" class="btn btn-success btn-rounded">--}}
    {{--          <i class="fab fa-android"></i>--}}
    {{--          دانلود اپلیکشن--}}
    {{--        </a>--}}
    {{--      </li>--}}
    {{--      <li class="list-inline-item">--}}
    {{--        <a href="#!" class="btn btn-secondary btn-rounded">--}}
    {{--          <i class="fab fa-apple"></i>--}}
    {{--          دانلود اپلیکشن--}}
    {{--        </a>--}}
    {{--      </li>--}}
    {{--    </ul>--}}
    <!-- Call to action -->

    <!-- Social buttons -->

    <!-- Copyright -->
    <div class="row">
        <div class="col-lg-2"></div>
        <div class="col-lg-10">
            <div class="footer-copyright text-center py-3">© 2019 Copyright:
                <a href="https://mdbootstrap.com/education/bootstrap/"> kavoshgaran.ir</a>
            </div>
        </div>
    </div>

    <!-- Copyright -->

</footer>
<!-- Footer -->

<!-- SCRIPTS -->
<!-- JQuery -->
<script type="text/javascript" src="{{url('Home/js/jquery-3.4.1.min.js')}}"></script>
<!-- Bootstrap tooltips -->
<script type="text/javascript" src="{{url('Home/js/popper.min.js')}}"></script>
<!-- Bootstrap core JavaScript -->
<script type="text/javascript" src="{{url('Home/js/bootstrap.min.js')}}"></script>
<!-- MDB core JavaScript -->
<script type="text/javascript" src="{{url('Home/js/mdb.min.js')}}"></script>

<script type="text/javascript" src="{{url('Home/js/modulessidenav.js')}}"></script>

<script>
    // SideNav Button Initialization
    $(".button-collapse").sideNav({
        edge: 'right', // Choose the horizontal origin
    });
    // SideNav Scrollbar Initialization
    var sideNavScrollbar = document.querySelector('.custom-scrollbar');
    const ps = new PerfectScrollbar(sideNavScrollbar);
</script>

@yield('script')

<script>


    function fadeLoaderIn() {

        $("#loader").fadeIn();
    }

    function fadeLoaderOut() {

        $("#loader").fadeOut();
    }


    fadeLoaderOut();
</script>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-148724353-1"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }

    gtag('js', new Date());

    gtag('config', 'UA-148724353-1');
</script>
<script src="{{url("moment.js")}}"></script>
<script>
    $(document).ready(function () {
        var interval = setInterval(function () {
            $('#time-part1').html(moment().format('HH'));
            $('#time-part2').html(moment().format('MM'));
            $('#time-part3').html(moment().format('ss'));
        }, 100);
    });


</script>


</body>

</html>
