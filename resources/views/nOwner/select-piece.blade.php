@extends('layouts.tailwind-auth')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
          integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
          crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
            integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
            crossorigin=""></script>

    <style>

        .title {
            font-weight: bold;
            font-size: 30px;
            text-align: center;
            line-height: 1.4;
            color: #2B7A0B;
        }

        .dropdown a {
            text-decoration: none;
        }
        .item {
            position: relative;
            display: block;
            color: white;
            background: #258941;
            -moz-box-shadow: 0 1px 0 #39a310 inset, 0 -1px 0 #2B7A0B inset;
            -webkit-box-shadow: 0 1px 0 #39a310 inset, 0 -1px 0 #2B7A0B inset;
            box-shadow: 0 1px 0 #39a310 inset, 0 -1px 0 #2B7A0B inset;
            text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.3);
            padding: 10px;
        }
        .item:hover {
            background: #079f34;
        }
        .shadow-c:hover{
            box-shadow: 0 0 10px rgba(0,0,0,0.6);
        }
        .shadow-c{
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }

    </style>

@endpush

@push('scripts')
{{--    <script>--}}

{{--        const mapper = (target, marker, polygon) => {--}}

{{--            let map = L.map(target, {zoomControl: false}).setView(marker, 14);--}}

{{--            L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {--}}
{{--                attribution: '<span>کاوشگران</span>',--}}
{{--                maxZoom: 25,--}}
{{--                id: 'mapbox/satellite-v9',--}}
{{--                tileSize: 512,--}}
{{--                zoomOffset: -1,--}}
{{--                accessToken: 'pk.eyJ1IjoiYW1pcmlsaWRhbjc4IiwiYSI6ImNqdDBpZDJpOTBoNzczem14dHJteWkxeTEifQ.c6s_pTTmyL6HSnCj-_jNgA'--}}
{{--            }).addTo(map);--}}

{{--            if (false) L.marker(marker).addTo(map);--}}

{{--            if (polygon) {--}}

{{--                var field = L.polygon(polygon, {color: 'darkgreen', fill: false}).addTo(map);--}}

{{--                // zoom the map to the polygon--}}
{{--                map.fitBounds(field.getBounds());--}}
{{--            }--}}

{{--            map.scrollWheelZoom.disable();--}}
{{--            map.dragging.disable();--}}

{{--            return map;--}}
{{--        }--}}

{{--        let polygons = [];--}}
{{--        let markers = [];--}}
{{--        let maps = [];--}}

{{--        @foreach(auth()->user()->ownerAgents as $owner)--}}
{{--                @foreach($owner->pieces as $piece)--}}

{{--            polygons[{{ $piece->id }}] = [--}}
{{--                @if($piece->field)--}}

{{--                @foreach($piece->field->getGeometries()[0]->getGeometries() as $gps)--}}
{{--            [--}}
{{--                parseFloat("{{$gps->latitude}}"),--}}
{{--                parseFloat("{{$gps->longitude}}"),--}}
{{--            ],--}}
{{--            @endforeach--}}
{{--            @endif--}}
{{--        ];--}}

{{--        markers[{{ $piece->id }}] = [--}}

{{--            parseFloat("{{$owner->hole->lat}}"),--}}
{{--            parseFloat("{{$owner->hole->lon}}"),--}}
{{--        ];--}}

{{--        maps[{{ $piece->id }}] = mapper('piece_{{ $piece->id }}_map', markers[{{ $piece->id }}], polygons[{{ $piece->id }}]);--}}

{{--        @endforeach--}}
{{--                @endforeach--}}

{{--                @foreach(auth()->user()->owners as $owner)--}}
{{--                @foreach($owner->pieces as $piece)--}}

{{--            polygons[{{ $piece->id }}] = [--}}

{{--                @if($piece->field)--}}
{{--                @foreach($piece->field->getGeometries()[0]->getGeometries() as $gps)--}}
{{--            [--}}
{{--                parseFloat("{{$gps->latitude}}"),--}}
{{--                parseFloat("{{$gps->longitude}}"),--}}
{{--            ],--}}
{{--            @endforeach--}}
{{--            @endif--}}
{{--        ];--}}

{{--        markers[{{ $piece->id }}] = [--}}

{{--            parseFloat("{{$owner->hole->lat}}"),--}}
{{--            parseFloat("{{$owner->hole->lon}}"),--}}
{{--        ];--}}

{{--        maps[{{ $piece->id }}] = mapper('piece_{{ $piece->id }}_map', markers[{{ $piece->id }}], polygons[{{ $piece->id }}]);--}}

{{--        @endforeach--}}
{{--        @endforeach--}}
{{--    </script>--}}
@endpush

@section('content')



{{--    <div class="mt-3">--}}

{{--        <div class="xl:my-16 my-2  xl:mx-auto bg-white  xl:w-2/3     p-3 xl:border  rounded-xl">--}}
{{--            <div class="w-100 flex justify-start">--}}
{{--                <img src="{{ url('img/logo23.png') }}" class="h-8">--}}
{{--            </div>--}}

{{--            <h4 class="text-center text-xl mt-2 mb-4 text-gray-600"><b>لطفا برای ادامه یک باغ را انتخاب کنید.</b></h4>--}}



{{--            @if(session()->has('alert'))--}}
{{--                <div class="mt-4 pb-2">--}}
{{--                    <x-global.alert color="warning" title="خطا" :text="session('alert')"/>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <div class="lg:grid grid-cols-2  w-full mx-auto">--}}
{{--                @foreach(auth()->user()->owners->load('hole') as $owner)--}}
{{--                    @foreach($owner->pieces as $piece)--}}
{{--                        <div class="mx-auto w-full pb-4 px-2 ">--}}

{{--                        <a wire:ignore href="{{ route('nOwner.setHoleOwnerPiece' , ['hole'=>$owner->hole->id,'owner'=>$owner->id,'piece'=>$piece->id,]) }}">--}}
{{--                            <div class="w-full flex flex-col shadow-sm  transition duration-500 ease-in-out   transform  hover-scale-110  rounded-md ">--}}
{{--                                <div class="" style="overflow-y: auto">--}}

{{--                                    <div class="justify-center flex-col items-center px-3 shadow-lg rounded-md py-2 " style="background:rgba(41,161,43,0.16);border: 3px solid #00A707">--}}


{{--                                        <div class="p-2 rounded-full bg-green-100  w-12 h-12">--}}
{{--                                            <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 26 26">--}}
{{--                                                <path d="M16.563 15.9c-.159-.052-1.164-.505-.536-2.414h-.009c1.637-1.686 2.888-4.399 2.888-7.07c0-4.107-2.731-6.26-5.905-6.26c-3.176 0-5.892 2.152-5.892 6.26c0 2.682 1.244 5.406 2.891 7.088c.642 1.684-.506 2.309-.746 2.396c-3.324 1.203-7.224 3.394-7.224 5.557v.811c0 2.947 5.714 3.617 11.002 3.617c5.296 0 10.938-.67 10.938-3.617v-.811c0-2.228-3.919-4.402-7.407-5.557zm-5.516 8.709c0-2.549 1.623-5.99 1.623-5.99l-1.123-.881c0-.842 1.453-1.723 1.453-1.723s1.449.895 1.449 1.723l-1.119.881s1.623 3.428 1.623 6.018c0 .406-3.906.312-3.906-.028z" fill="currentColor"></path>--}}

{{--                                            </svg>--}}
{{--                                        </div>--}}
{{--                                        <div class="w-100 ">--}}
{{--                                            <div class="mx-3 mt-1 ">--}}
{{--                                                <h4 class="hover:font-bold text-center hover:text-lg text-gray-600">--}}

{{--                                                    {{ $piece->Name }}، چاه {{ $owner->hole->Name }}--}}
{{--                                                </h4>--}}
{{--                                            </div>--}}
{{--                                            <div class="my-auto mt-1 text-center text-xs">--}}
{{--                                                {{round($piece->area/10000,2)}}--}}
{{--                                                هکتار--}}

{{--                                            </div>--}}
{{--                                        </div>--}}


{{--                                    </div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}

{{--                        </div>--}}

{{--                    @endforeach--}}
{{--                @endforeach--}}
{{--            </div>--}}
{{--            <div class="lg:grid grid-cols-2  w-full mx-auto"--}}
{{--            @foreach(auth()->user()->ownerAgents->load('hole') as $owner)--}}
{{--                @foreach($owner->pieces as $piece)--}}
{{--                    <div class="mx-auto w-full pb-4 px-2 ">--}}
{{--                    <a wire:ignore href="{{ route('nOwner.setHoleOwnerPiece' , ['hole'=>$owner->hole->id,'owner'=>$owner->id,'piece'=>$piece->id,]) }}">--}}
{{--                        <div class="w-full flex flex-col shadow-sm  transition duration-500 ease-in-out   transform  hover-scale-110  rounded-md ">--}}
{{--                            <div class="" style="overflow-y: auto">--}}

{{--                                <div class="flex items-center px-3 rounded-md py-2 " style="border: 1px solid #00A707">--}}


{{--                                    <div class="p-2 rounded-full bg-purple-100  ">--}}
{{--                                        <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 26 26">--}}
{{--                                            <path d="M16.563 15.9c-.159-.052-1.164-.505-.536-2.414h-.009c1.637-1.686 2.888-4.399 2.888-7.07c0-4.107-2.731-6.26-5.905-6.26c-3.176 0-5.892 2.152-5.892 6.26c0 2.682 1.244 5.406 2.891 7.088c.642 1.684-.506 2.309-.746 2.396c-3.324 1.203-7.224 3.394-7.224 5.557v.811c0 2.947 5.714 3.617 11.002 3.617c5.296 0 10.938-.67 10.938-3.617v-.811c0-2.228-3.919-4.402-7.407-5.557zm-5.516 8.709c0-2.549 1.623-5.99 1.623-5.99l-1.123-.881c0-.842 1.453-1.723 1.453-1.723s1.449.895 1.449 1.723l-1.119.881s1.623 3.428 1.623 6.018c0 .406-3.906.312-3.906-.028z" fill="currentColor"></path>--}}

{{--                                        </svg></div>--}}
{{--                                    <div class="flex w-100 justify-between ">--}}
{{--                                        <div class="mx-3">--}}
{{--                                            <h4 class="hover:font-bold hover:text-lg text-gray-600">--}}

{{--                                                {{ $piece->Name }}، چاه {{ $owner->hole->Name }}--}}
{{--                                            </h4>--}}
{{--                                        </div>--}}
{{--                                        <div class="my-auto text-xs">--}}
{{--                                            {{round($piece->area/10000,2)}}--}}
{{--                                            هکتار--}}

{{--                                        </div>--}}
{{--                                    </div>--}}


{{--                                </div>--}}

{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </a>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            @endforeach--}}


{{--        </div>--}}

{{--        <div class="justify-center text-center text-gray-500 mb-3 w-full  bottom-0 ">--}}
{{--        <span class="text-center font-bold text-gray-500 text-sm">--}}
{{--                    کاوشگران آب و پایشگران هوا رفسنجان--}}
{{--                    &copy; {{ \Hekmatinasser\Verta\Verta::instance()->year }}--}}
{{--        </span>--}}
{{--        </div>--}}
{{--    </div>--}}
    <!-- Container -->
    <div class="container sm:mx-auto my-4">
        <div class="flex justify-center flex-col">

           <div class="bg-white lg:w-2/3 mx-auto rounded-lg shadow-lg p-8 max-w-md w-full">
                        <div class="mb-3 text-center">
                            <div class="mb-3">

                                <div>
                                    <img src="{{ url('img/logo23.png') }}" alt="" class="block flex  justify-start" style="height:6vh">
                                </div>
                                <div class="mb-3  rounded-lg  title">

                                    <h1 class="block mb-2 text-green-600 font-bold"> شناسنامه باغ های شما</h1>
                                    <p class="text-gray-600 text-xs font-bold">لطفا برای ادامه یکی را انتخاب کنید.</p>

                                </div>

                            </div>

                            @if(session()->has('alert'))
                                <div class="mt-4 pb-2">
                                    <x-global.alert color="warning" title="خطا" :text="session('alert')"/>
                                </div>
                            @endif
                        </div>
                        <ul>
                            @foreach(auth()->user()->owners->load('hole') as $owner)
                                @foreach($owner->pieces as $piece)
                                    <li class="bg-green-500 text-white p-3 rounded-lg mb-4 flex justify-between items-center shadow-c hover:bg-green-600 transition duration-300">
                                        <a wire:ignore
                                           class="lg:flex justify-between items-center w-full"
                                           href="{{ route('nOwner.setHoleOwnerPiece' , ['hole'=>$owner->hole->id,'owner'=>$owner->id,'piece'=>$piece->id,]) }}">
                                            <p class="font-bold my-1">
                                                <span>{{ $piece->Name }}، چاه {{ $owner->hole->Name }}</span>
                                                @if($owner->hole->Is_soilmoisture($piece->id))
                                                    <?php $dev=$owner->hole->Get_soilmoisture($piece->id) ?>

                                                    <br>
                                                    <u style="color: greenyellow" class="text-sm">
                                                        <span>
                                                            <svg class="inline w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3c1.864 0 2.796 0 3.53.304A4 4 0 0 1 8.697 5.47C9 6.204 9 7.136 9 9c-1.864 0-2.796 0-3.53-.304A4 4 0 0 1 3.303 6.53C3 5.796 3 4.864 3 3m10 2c-1.242 0-1.864 0-2.354.203c-.653.27-1.172.79-1.443 1.443C9 7.136 9 7.757 9 9c1.242 0 1.864 0 2.354-.203a2.67 2.67 0 0 0 1.443-1.443C13 6.864 13 6.243 13 5M9 9v5m4 0H3m10 3H3m10 3H3m16 1a3 3 0 0 0 2.365-4.846c-.504-.645-.756-.967-.81-1.125s-.055-.366-.055-.781V10.5a1.5 1.5 0 0 0-3 0v3.748c0 .415 0 .622-.055.78c-.054.159-.306.481-.81 1.126A3 3 0 0 0 19 21" color="currentColor"/></svg>
                                                        </span>
                                                        مجهز به
                                                        دستگاه رطوبت خاک
                                                        شماره
                                                        <span class="text-md">
                                                            {{$dev->serial_number}}
                                                        </span>
                                                    </u>

                                                @endif
                                                @if($owner->hole->IsWaterLevel($owner->id))
                                                        <?php $dev=$owner->hole->GetWaterLevel($owner->id) ?>
                                                    <br>
                                                    <span style="color: #2fd9ff" class="text-sm">
                                                        <span>
                                                            <svg class="inline w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3c1.864 0 2.796 0 3.53.304A4 4 0 0 1 8.697 5.47C9 6.204 9 7.136 9 9c-1.864 0-2.796 0-3.53-.304A4 4 0 0 1 3.303 6.53C3 5.796 3 4.864 3 3m10 2c-1.242 0-1.864 0-2.354.203c-.653.27-1.172.79-1.443 1.443C9 7.136 9 7.757 9 9c1.242 0 1.864 0 2.354-.203a2.67 2.67 0 0 0 1.443-1.443C13 6.864 13 6.243 13 5M9 9v5m4 0H3m10 3H3m10 3H3m16 1a3 3 0 0 0 2.365-4.846c-.504-.645-.756-.967-.81-1.125s-.055-.366-.055-.781V10.5a1.5 1.5 0 0 0-3 0v3.748c0 .415 0 .622-.055.78c-.054.159-.306.481-.81 1.126A3 3 0 0 0 19 21" color="currentColor"/></svg>
                                                        </span>
                                                            مجهز به
                                                            سنسورسطح آب

                                                            شماره
                                                            <span class="text-md">
                                                            {{$dev->number}}
                                                        </span>
                                                        </span>

                                                @endif


                                            </p>
                                            <p class="flex justify-end items-center my-1 gap-2">
                                            <span class="bg-white text-green-500 rounded-full px-3 py-1 text-sm">
                                                  {{round($piece->area/10000,2)}}
                                                هکتار

                                            </span>
                                                <span class="bg-white text-green-500 rounded-full px-3 py-1 text-sm">
                                                    محصول
                                                    :
                                                    {{$piece->product->getFullNameAttribute()}}
                                               </span>


                                            </p>

                                        </a>
                                    </li>

                                @endforeach
                            @endforeach

                                @foreach(auth()->user()->ownerAgents->load('hole') as $owner)
                                    @foreach($owner->pieces as $piece)

                                        <li class="bg-green-500 text-white p-3 rounded-lg mb-4  shadow-c hover:bg-green-600 transition duration-300">
                                            <a wire:ignore
                                               class="lg:flex justify-between items-center w-full"
                                               href="{{ route('nOwner.setHoleOwnerPiece' , ['hole'=>$owner->hole->id,'owner'=>$owner->id,'piece'=>$piece->id,]) }}">
                                                <p class="font-bold my-1">
                                                    <span>{{ $piece->Name }}، چاه {{ $owner->hole->Name }}</span>
                                                    @if($owner->hole->Is_soilmoisture($piece->id))
                                                            <?php $dev=$owner->hole->Get_soilmoisture($piece->id) ?>
                                                        <br>
                                                        <u style="color: greenyellow" class="text-sm">
                                                        <span>
                                                            <svg class="inline w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3c1.864 0 2.796 0 3.53.304A4 4 0 0 1 8.697 5.47C9 6.204 9 7.136 9 9c-1.864 0-2.796 0-3.53-.304A4 4 0 0 1 3.303 6.53C3 5.796 3 4.864 3 3m10 2c-1.242 0-1.864 0-2.354.203c-.653.27-1.172.79-1.443 1.443C9 7.136 9 7.757 9 9c1.242 0 1.864 0 2.354-.203a2.67 2.67 0 0 0 1.443-1.443C13 6.864 13 6.243 13 5M9 9v5m4 0H3m10 3H3m10 3H3m16 1a3 3 0 0 0 2.365-4.846c-.504-.645-.756-.967-.81-1.125s-.055-.366-.055-.781V10.5a1.5 1.5 0 0 0-3 0v3.748c0 .415 0 .622-.055.78c-.054.159-.306.481-.81 1.126A3 3 0 0 0 19 21" color="currentColor"/></svg>
                                                        </span>
                                                            مجهز به
                                                            دستگاه رطوبت خاک

                                                            شماره
                                                            <span class="text-md">
                                                            {{$dev->serial_number}}
                                                        </span>
                                                        </u>

                                                    @endif

                                                    @if($owner->hole->IsWaterLevel($owner->id))
                                                            <?php $dev=$owner->hole->GetWaterLevel($owner->id) ?>
                                                        <br>
                                                        <span style="color: #2fd9ff" class="text-sm">
                                                        <span>
                                                            <svg class="inline w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3c1.864 0 2.796 0 3.53.304A4 4 0 0 1 8.697 5.47C9 6.204 9 7.136 9 9c-1.864 0-2.796 0-3.53-.304A4 4 0 0 1 3.303 6.53C3 5.796 3 4.864 3 3m10 2c-1.242 0-1.864 0-2.354.203c-.653.27-1.172.79-1.443 1.443C9 7.136 9 7.757 9 9c1.242 0 1.864 0 2.354-.203a2.67 2.67 0 0 0 1.443-1.443C13 6.864 13 6.243 13 5M9 9v5m4 0H3m10 3H3m10 3H3m16 1a3 3 0 0 0 2.365-4.846c-.504-.645-.756-.967-.81-1.125s-.055-.366-.055-.781V10.5a1.5 1.5 0 0 0-3 0v3.748c0 .415 0 .622-.055.78c-.054.159-.306.481-.81 1.126A3 3 0 0 0 19 21" color="currentColor"/></svg>
                                                        </span>
                                                            مجهز به
                                                            سنسورسطح آب

                                                            شماره
                                                            <span class="text-md">
                                                            {{$dev->number}}
                                                        </span>
                                                        </span>

                                                    @endif

                                                </p>
                                                <p class="flex justify-end items-center my-1 gap-2">
                                            <span class="bg-white text-green-500 rounded-full px-3 py-1 text-sm">
                                                  {{round($piece->area/10000,2)}}
                                                هکتار

                                            </span>
                                                    <span class="bg-white text-green-500 rounded-full px-3 py-1 text-sm">
                                                    محصول
                                                    :
                                                    {{$piece->product->getFullNameAttribute()}}
                                               </span>


                                                </p>


                                            </a>
                                        </li>

                                    @endforeach
                                @endforeach


                        </ul>
                    </div>
            <div class="my-8 text-center">
                کاوشگران آب و پایشگران هوا رفسنجان
                &copy; {{ \Hekmatinasser\Verta\Verta::instance()->year }}
            </div>


        </div>


@endsection
