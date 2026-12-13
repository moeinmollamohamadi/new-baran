@extends('masterhome')
@section('content')

    <div class="w-full min-h-screen overflow-hidden" style="direction: rtl">

        @include('layouts.global.header_home')

        {{-- ===================== MOBILE ===================== --}}
        <div class="md:hidden w-full min-h-screen flex flex-col">

            {{-- سطر اول: متن --}}
            <div class="w-full flex-1 flex items-center justify-center text-center px-4 py-6">

                <div class="w-full">

                    <h1 class="font-black text-3xl text-indigo-700 tracking-tight drop-shadow-md">
                        کشاورزی هوشمند
                    </h1>

                    <h2 class="text-2xl font-semibold text-gray-800 mt-5">
                        سامانه هوشمند
                        <span class="text-indigo-600">باران</span>
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        مدیریت یکپارچه مزرعه و آبیاری
                    </p>

                </div>
            </div>


            {{-- سطر دوم: دکمه‌ها --}}
            <div class="w-full flex-1 flex flex-col items-center justify-center px-4">

                <a
                        href="{{ url('login') }}"
                        class="mb-3 text-center"
                        style="
                    color:#FFFFFF;
                    background:#3bb69a;
                    font-size:13px;
                    border:2px solid #ffffff;
                    border-radius:10px;
                    padding:10px 18px;
                "
                >
                    ورود به وب اپلیکیشن سامانه باران
                </a>

                <div class="flex flex-wrap justify-center gap-2">

                    <a
                            href="#"
                            class="text-center"
                            style="
                        color:#FFFFFF;
                        background:#1e3a8a;
                        font-size:9px;
                        border:2px solid #ffffff;
                        border-radius:10px;
                        padding:9px 10px;
                    "
                    >
                        دانلود اپلیکیشن باران
                    </a>

                    <a
                            href="https://cafebazaar.ir/app/ir.havakav.weather"
                            class="text-center"
                            style="
                        color:#FFFFFF;
                        background:#1e3a8a;
                        font-size:9px;
                        border:2px solid #ffffff;
                        border-radius:10px;
                        padding:9px 10px;
                    "
                    >
                        دانلود اپلیکیشن هواکاو
                    </a>

                    <a
                            target="_blank"
                            href="http://havakav.ir/"
                            class="text-center"
                            style="
                        color:#FFFFFF;
                        background:#1e3a8a;
                        font-size:9px;
                        border:2px solid #ffffff;
                        border-radius:10px;
                        padding:9px 10px;
                    "
                    >
                        وب اپلیکیشن هواکاو
                    </a>

                </div>

            </div>


            {{-- سطر سوم: تصویر --}}
            <div class="w-full flex-1 flex items-end justify-center overflow-hidden">

                <img
                        src="{{ asset('img/aaaa.jpg') }}"
                        alt="تصویر کشاورزی هوشمند"
                        class="w-full h-full object-contain"
                >

            </div>

        </div>


        {{-- ===================== DESKTOP ===================== --}}
        <div class="hidden md:grid w-full h-screen grid-cols-3 overflow-hidden">

            {{-- ستون متن --}}
            <div class="col-span-1">

                <div class="text-center h-screen lg:text-right px-8 flex items-center justify-center">

                    <div>

                        <h1 class="font-black text-5xl md:text-[90px] lg:text-[110px]
                               text-indigo-700 tracking-tight drop-shadow-md whitespace-nowrap">
                            کشاورزی هوشمند
                        </h1>

                        <h2 class="text-3xl font-semibold text-gray-800 md:text-6xl mt-5">
                            سامانه هوشمند
                            <span class="text-indigo-600">باران</span>
                        </h2>

                        <p class="mt-2 text-sm text-gray-500 md:text-base">
                            مدیریت یکپارچه مزرعه و آبیاری
                        </p>

                        {{-- فقط دکمه‌ها در دسکتاپ --}}
                        <div class="flex justify-center mt-5">

                            <a
                                    href="{{ url('login') }}"
                                    class="btn btn-rounded"
                                    style="
                                color:#FFFFFF;
                                background:#3bb69a;
                                font-size:12px;
                                border:2px solid #ffffff;
                                border-radius:10px;
                                padding:9px 16px;
                            "
                            >
                                ورود به وب اپلیکیشن سامانه باران
                            </a>

                        </div>

                        <div class="flex justify-center mt-3 gap-2">

                            <a
                                    href="#"
                                    class="btn btn-rounded"
                                    style="
                                color:#FFFFFF;
                                background:#1e3a8a;
                                font-size:8px;
                                border:2px solid #ffffff;
                                border-radius:10px;
                                padding:10px;
                            "
                            >
                                دانلود اپلیکیشن باران
                            </a>

                            <a
                                    href="https://cafebazaar.ir/app/ir.havakav.weather"
                                    class="btn btn-rounded"
                                    style="
                                color:#FFFFFF;
                                background:#1e3a8a;
                                font-size:8px;
                                border:2px solid #ffffff;
                                border-radius:10px;
                                padding:10px;
                            "
                            >
                                دانلود اپلیکیشن هواکاو
                            </a>

                            <a
                                    target="_blank"
                                    href="http://havakav.ir/"
                                    class="btn btn-rounded"
                                    style="
                                color:#FFFFFF;
                                background:#1e3a8a;
                                font-size:8px;
                                border:2px solid #ffffff;
                                border-radius:10px;
                                padding:10px;
                            "
                            >
                                وب اپلیکیشن هواکاو
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            {{-- تصویر دسکتاپ --}}
            <div class="col-span-2">

                <div
                        class="block h-full"
                        style="clip-path:polygon(0 0, 100% 0%, 80% 100%, 0 100%)"
                >
                    <div class="h-screen w-full">

                        <img
                                class="h-screen w-full object-cover"
                                src="{{ url('img/bg4.jpg') }}"
                                alt="تصویر"
                        >

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection