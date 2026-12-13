<div>

{{--    <x-tailwind-list.bar class="mt-1">--}}
{{--        <x-tailwind-list.bar-link-btn href="{{ route('nOwner.add-division-ab-defulat') }}">--}}
{{--            <x-slot name="icon">--}}
{{--                <x-icons.plus class="w-5 h-5"/>--}}
{{--            </x-slot>--}}
{{--            <x-slot name="title">تقسیم بندی پیشفرض </x-slot>--}}
{{--        </x-tailwind-list.bar-link-btn>--}}
{{--    </x-tailwind-list.bar>--}}

    <h3 class="text-right font-bold my-2 text-sm">
        دوره های آبیاری آینده
        ایستگاه
        <span class="font-bold text-blue-700 text-xl">
            {{$owner->hole->Name}}
        </span>

    </h3>

    <div class="flex flex-wrap">
        <x-tailwind-list.item class="" style="border:3px dashed #0b51c5;border-radius: 40px;box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;">

            <x-slot name="badges">
                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                    دوره آبیاری
                    :
                    {{ $owner->PriodDay }}
                    روزه
                </x-tailwind-badge.badge>

                <x-tailwind-badge.badge class="m-1 p-1" color="red">
                        آب تقسیم بندی نشده است
                    </x-tailwind-badge.badge>

                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">

                    زمان آبیاری
                    بعدی
                    :
                    {{ isset($owner->DateAbBadi)?verta($owner->DateAbBadi)->addDays($owner->PriodDay)->format('H:i Y/m/d '):'ثبت نشده' }}
                </x-tailwind-badge.badge>

                <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                    مدت زمان آبیاری
                    :
                    {{$this->decimalToHoursMinutes($HourSum)  }}
                    ساعت
                </x-tailwind-badge.badge>

            </x-slot>

            <x-slot name="title">
                <div class="flex justify-center">

                    <div class=" mb-2">
                        <svg class="w-12 h-12 mt-3 hidden md:block text-green-700"  xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><g fill="none"><path fill="#b4acbc" d="m2 9l13.267-2.843a3.5 3.5 0 0 1 1.466 0L30 9v15.8a5.2 5.2 0 0 1-5.2 5.2H7.2A5.2 5.2 0 0 1 2 24.8z"/><path fill="#f3eef8" d="M3 10.905V24.5A4.5 4.5 0 0 0 7.5 29h16l5.5-5.667V10.905L16 9z"/><path fill="#998ea4" d="M8.2 13a.2.2 0 0 0-.2.2v2.6c0 .11.09.2.2.2h2.6a.2.2 0 0 0 .2-.2v-2.6a.2.2 0 0 0-.2-.2zm6.5 0a.2.2 0 0 0-.2.2v2.6c0 .11.09.2.2.2h2.6a.2.2 0 0 0 .2-.2v-2.6a.2.2 0 0 0-.2-.2zm6.3.2c0-.11.09-.2.2-.2h2.6c.11 0 .2.09.2.2v2.6a.2.2 0 0 1-.2.2h-2.6a.2.2 0 0 1-.2-.2zM8.2 18a.2.2 0 0 0-.2.2v2.6c0 .11.09.2.2.2h2.6a.2.2 0 0 0 .2-.2v-2.6a.2.2 0 0 0-.2-.2zm6.3.2c0-.11.09-.2.2-.2h2.6c.11 0 .2.09.2.2v2.6a.2.2 0 0 1-.2.2h-2.6a.2.2 0 0 1-.2-.2zM8.2 23a.2.2 0 0 0-.2.2v2.6c0 .11.09.2.2.2h2.6a.2.2 0 0 0 .2-.2v-2.6a.2.2 0 0 0-.2-.2zm6.3.2c0-.11.09-.2.2-.2h2.6c.11 0 .2.09.2.2v2.6a.2.2 0 0 1-.2.2h-2.6a.2.2 0 0 1-.2-.2zm6.7-.2a.2.2 0 0 0-.2.2v2.6c0 .11.09.2.2.2h2.6a.2.2 0 0 0 .2-.2v-2.6a.2.2 0 0 0-.2-.2zm8.81 3.24V23l-4.51 2.5l-2.49 4.5h3.24c2.08 0 3.76-1.69 3.76-3.76"/><path fill="#e1d8ec" d="M23.01 26.76V30l7-7h-3.24c-2.07 0-3.76 1.69-3.76 3.76"/><path fill="#0084ce" d="M30 8.785V11H2V8.785C2 6.691 3.69 4.99 5.759 5h19.277l.728-.57l.772.582C28.468 5.162 30 6.792 30 8.785M21.2 18a.2.2 0 0 0-.2.2v2.6c0 .11.09.2.2.2h2.6a.2.2 0 0 0 .2-.2v-2.6a.2.2 0 0 0-.2-.2z"/><path fill="#cdc4d6" d="M11.52 5a1.77 1.77 0 0 0 1.11 1.92c.328.128.62.403.62.754c0 .477-.395.875-.855.748a3.271 3.271 0 0 1-2.381-3.456A1.77 1.77 0 1 0 7.63 6.92c.328.127.62.402.62.753c0 .477-.395.875-.855.748A3.271 3.271 0 0 1 8.27 2c1.003 0 1.9.451 2.5 1.162A3.263 3.263 0 0 1 13.27 2c1.003 0 1.9.451 2.5 1.162A3.263 3.263 0 0 1 18.27 2c1.003 0 1.9.451 2.5 1.162A3.27 3.27 0 0 1 26.529 5h-1.51a1.77 1.77 0 0 0-3.493-.034l.003.034h-.009a1.77 1.77 0 0 0 1.11 1.92c.328.128.62.403.62.754c0 .477-.395.875-.855.748a3.271 3.271 0 0 1-2.381-3.456a1.77 1.77 0 0 0-3.488 0l.003.034h-.009a1.77 1.77 0 0 0 1.11 1.92c.328.128.62.403.62.754c0 .477-.395.875-.855.748a3.271 3.271 0 0 1-2.381-3.456a1.77 1.77 0 0 0-3.488 0l.003.034z"/></g></svg>
                    </div>

                    <h3 class="w-full my-auto font-bold text-right">
                        دوره
                        آبیاری
                        بعدی
                        {{ isset($owner->DateAbBadi)?verta($owner->DateAbBadi)->addDays($owner->PriodDay)->format('H:i Y/m/d '):'ثبت نشده' }}
                    </h3>


                </div>


            </x-slot>


        </x-tailwind-list.item>
    </div>

    <h3 class="text-right font-bold my-2 text-sm">
        دوره آبیاری فعلی
    </h3>
    <div class="flex flex-wrap">
        <x-tailwind-list.item class="" style="border:4px solid green;border-radius: 40px;box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;">
            <x-slot name="status">
                @if($owner->AbNow)
                    <x-tailwind-status.status color="blue" class="font-bold text-sm">
                        <span>
                            <svg class="inline text-2xl" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 512 512"><path fill="currentColor" d="M167.6 26.93s-6.1 50.65 6.7 70.42c7 10.75 21.2 22.55 33.5 18.85c9.4-2.9 14.4-16.56 13.2-26.29c-3.3-27.33-53.4-62.98-53.4-62.98m150.1.32s10.7 69.41 33.7 93.05c8.7 8.9 23.9 19.4 34.8 13.5c8.4-4.6 8.5-19 5.9-28.2c-9.8-34.67-74.4-78.35-74.4-78.35M24.56 42.28S35.02 115 57.61 141.6c7.76 9.1 23.6 20.5 31.84 16.7c6.65-3 8.15-18.9 5.85-28.2c-8.75-36.62-70.74-87.82-70.74-87.82M261.7 110.1s-1.2 61.1 17.1 82.2c7.7 8.7 22.4 16.8 32.9 11.8c9-4.4 11.7-18.9 9.6-28.8c-6.2-28.8-59.6-65.2-59.6-65.2m-115.4 26.6s-7.1 48.7 6.6 66.1c7.4 9.4 22.8 16.5 33.9 11.9c8.8-3.6 14.1-16.4 12.5-25.8c-4.2-24.5-53-52.2-53-52.2m292 84.9c-45.7 18-119.3-5.9-142.4 35.9c-8 11.3 2.9 24 7.8 33.5c-13 11.1-26.2 23.7-36.9 36.9c-19.2-3.3-31.4-7-39.6-12.6l.1-.1c2.9-81.3-95.3-29-147.99-57c6.99 51.9 74.29 49.2 86.49 65c10.7 11.1 30.3 10.2 46 2.9c1.2 1.1 2.5 2.2 3.9 3.2c10.3 7.4 22.9 11.6 39.8 14.8c-2.6 4.5-4.8 9-6.5 13.6c-3.3 9.2-5 19.7-5.6 30.8c-16.7-11.7-50.2-6.4-76.3-21.9c2.7 18.4 39.1 77.6 77.7 57c1.1 9.7 2.6 19.4 4.2 28.6c2.9 16.6 6.4 31.4 9.1 41.8h18.5c-2.6-9.8-6.6-26.3-9.9-44.9c-.2-1-.3-2.1-.5-3.1c26.1-5.7 53.9-15.9 71.6-38.6c4.5 1.5 10.3 1.9 17.1.8c29.9-14.7 51.7-37.3 109-25.5c-29.5-14.2-66.5-28.1-95-28.4h-2.1c-21 .2-37.1 8.4-41.3 30.3c-.6 3.3-.6 6.3-.1 9.1c-13.6 19.5-37.2 28.9-61.8 34.4c-2.8-24.5-3.1-49.3 2.4-64.2c6.8-18.8 31.4-44.2 54.5-63.5c1.7-1.4 3.3-2.8 5-4.1c6.8 2.8 12.6 6.9 21.6 5.8c42.1-7.1 70.4-49.9 91.2-80.5"/></svg>
                        </span>
                        <span class="text-blue-700 pl-2 text-md">درحال آبیاری...</span>

                    </x-tailwind-status.status>
                @endif


            </x-slot>
            <x-slot name="badges">
                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                    دوره آبیاری
                    :
                    {{ $owner->PriodDay }}
                    روزه
                </x-tailwind-badge.badge>

            @if(count($ab_piece) > 0)
                    <x-tailwind-badge.badge class="m-1 p-1" color="green">
                        تقسیم بندی انجام شده
                    </x-tailwind-badge.badge>
                @else
                    <x-tailwind-badge.badge class="m-1 p-1" color="red">
                        آب تقسیم بندی نشده است
                    </x-tailwind-badge.badge>
                @endif

                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                    زمان آبیاری
                    :
                    {{ isset($owner->DateAbBadi)?verta($owner->DateAbBadi)->format('H:i Y/m/d '):'ثبت نشده' }}
                </x-tailwind-badge.badge>

                <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                    مدت زمان آبیاری
                    :
                    {{$this->decimalToHoursMinutes($HourSum)  }}
                    ساعت
                </x-tailwind-badge.badge>

            </x-slot>

            <x-slot name="title">

                <div class="flex justify-center">

                    <div class=" mb-2">
                        <svg class="w-12 h-12 mt-3 hidden md:block text-green-700"
                             xmlns="http://www.w3.org/2000/svg"
                             aria-hidden="true"
                             focusable="false" width="1em" height="1em"
                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 128 128">
                            <path d="M6.81 35.5v75.03c0 3.12 2.9 5.21 6.32 7.61c3.53 2.48 5.48 2.25 7.17 2.25l95.86.62c3.77 0 5.03-2.57 5.03-5.34V35.5H6.81z"
                                  fill="#bdbdbd"/>
                            <linearGradient id="IconifyId-17b100df8ff-960185-4"
                                            gradientUnits="userSpaceOnUse" x1="117.05"
                                            y1="68.631" x2="117.05" y2="111.352">
                                <stop offset=".337" stop-color="#616161"/>
                                <stop offset="1" stop-color="#616161" stop-opacity="0"/>
                            </linearGradient>
                            <path opacity=".29" fill="url(#IconifyId-17b100df8ff-960185-4)"
                                  d="M121.19 115.66l-8.28-8.51V35.5l8.28 5.02z"/>
                            <path d="M121.19 41.22l-6.46-4.05L104.62 14h5.44c9.65 0 11.13 5.57 11.13 7.47v19.75z"
                                  fill="green"/>
                            <path d="M9.75 36.33v72.13c0 2.7 2.19 4.88 4.88 4.88h94.85c2.7 0 5.22-2.01 5.22-4.71v-72.3H9.75z"
                                  fill="#fafafa"/>
                            <path d="M114.73 37.17H6.81V18.55c0-2.51 2.57-4.55 5.75-4.55h96.59c3.19 0 5.77 2.05 5.75 4.58l-.17 18.59z"
                                  fill="green"/>
                            <path d="M103.71 116.62c-3.18.39-6.36.55-9.54.83c-3.18.2-6.36.38-9.54.49c-3.18.16-6.36.19-9.54.28l-9.54.09l-9.54-.09c-3.18-.09-6.36-.13-9.54-.28c-3.18-.11-6.36-.29-9.54-.49c-3.18-.28-6.36-.45-9.54-.83v-.2l38.15-.1l38.15.1v.2z"
                                  fill="#757575"/>
                            <path fill="#b3e5fc"
                                  d="M42.46 45.08V57.2h-26.3v49.25h52.15V94.18h38.74v-49.1z"/>
                            <ellipse cx="19.11" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                            <path d="M20.48 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S15.33 8.52 15.33 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                  fill="#94d1e0"/>
                            <path d="M30.35 14c0-3.35-1.27-6.31-3.19-8.11c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.48z"
                                  fill="#2f7889"/>
                            <ellipse cx="35.59" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                            <path d="M36.96 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S31.81 8.52 31.81 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                  fill="#94d1e0"/>
                            <path d="M43.64 5.89c.02.06.57 1.49-.21 2.86C42.64 10.14 41 9.93 41 9.93c.81.9 1.35 2.4 1.35 4.07h4.49c0-3.35-1.28-6.31-3.2-8.11z"
                                  fill="#2f7889"/>
                            <ellipse cx="52.06" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                            <path d="M53.44 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S48.29 8.52 48.29 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                  fill="#94d1e0"/>
                            <path d="M60.11 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.51c.01-3.35-1.29-6.31-3.22-8.11z"
                                  fill="#2f7889"/>
                            <g>
                                <ellipse cx="68.54" cy="19.8" rx="2.96" ry="3.3"
                                         fill="#af1e1e"/>
                                <path d="M69.92 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S64.77 8.52 64.77 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.19-2.36.62-3.56z"
                                      fill="#94d1e0"/>
                                <path d="M76.59 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.52c.01-3.35-1.3-6.31-3.23-8.11z"
                                      fill="#2f7889"/>
                            </g>
                            <g>
                                <ellipse cx="85.02" cy="19.8" rx="2.96" ry="3.3"
                                         fill="#af1e1e"/>
                                <path d="M86.39 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S81.24 8.52 81.24 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                      fill="#94d1e0"/>
                                <path d="M93.07 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.54c0-3.35-1.33-6.31-3.25-8.11z"
                                      fill="#2f7889"/>
                            </g>
                            <g>
                                <ellipse cx="101.5" cy="19.8" rx="2.96" ry="3.3"
                                         fill="#af1e1e"/>
                                <path d="M102.87 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S97.72 8.52 97.72 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                      fill="#94d1e0"/>
                                <path d="M112.8 14.18c-.15-4.02-1.45-6.6-3.26-8.28c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.21 2.4 1.21 4.07h1.53c1.27-.02 3.16.17 3.16.17z"
                                      fill="#2f7889"/>
                            </g>
                            <g fill="none" stroke="#1e88e5" stroke-linecap="square"
                               stroke-miterlimit="10">
                                <path d="M16.66 45.12v61.33"/>
                                <path d="M29.57 45.12v61.33"/>
                                <path d="M42.48 45.12v61.33"/>
                                <path d="M55.4 45.12v61.33"/>
                                <path d="M68.31 45.12v61.33"/>
                                <path d="M81.22 45.12v61.33"/>
                                <path d="M94.14 45.12v61.33"/>
                                <path d="M107.05 45.12v61.33"/>
                                <g>
                                    <path d="M16.66 106.45h90.39"/>
                                    <path d="M16.66 94.18h90.39"/>
                                    <path d="M16.66 81.92h90.39"/>
                                    <path d="M16.66 69.65h90.39"/>
                                    <path d="M16.66 57.39h90.39"/>
                                    <path d="M16.66 45.12h90.39"/>
                                </g>
                            </g>
                            <g fill="#1e88e5">
                                <circle cx="103.68" cy="48.12" r="1.26"/>
                                <circle cx="90.7" cy="48.12" r="1.26"/>
                                <circle cx="77.72" cy="48.12" r="1.26"/>
                                <circle cx="64.73" cy="48.12" r="1.26"/>
                                <circle cx="51.75" cy="48.12" r="1.26"/>
                                <circle cx="38.77" cy="48.12" r="1.26"/>
                                <circle cx="25.79" cy="48.12" r="1.26"/>
                            </g>
                            <g fill="#1e88e5">
                                <circle cx="103.68" cy="60.39" r="1.26"/>
                                <circle cx="90.7" cy="60.39" r="1.26"/>
                                <circle cx="77.72" cy="60.39" r="1.26"/>
                                <circle cx="64.73" cy="60.39" r="1.26"/>
                                <circle cx="51.75" cy="60.39" r="1.26"/>
                                <circle cx="38.77" cy="60.39" r="1.26"/>
                                <circle cx="25.79" cy="60.39" r="1.26"/>
                            </g>
                            <g fill="#1e88e5">
                                <circle cx="103.68" cy="72.65" r="1.26"/>
                                <circle cx="90.7" cy="72.65" r="1.26"/>
                                <circle cx="77.72" cy="72.65" r="1.26"/>
                                <circle cx="64.73" cy="72.65" r="1.26"/>
                                <circle cx="51.75" cy="72.65" r="1.26"/>
                                <circle cx="38.77" cy="72.65" r="1.26"/>
                                <circle cx="25.79" cy="72.65" r="1.26"/>
                            </g>
                            <g fill="#1e88e5">
                                <circle cx="103.68" cy="97.18" r="1.26"/>
                                <circle cx="90.7" cy="97.18" r="1.26"/>
                                <circle cx="77.72" cy="97.18" r="1.26"/>
                                <circle cx="64.73" cy="97.18" r="1.26"/>
                                <circle cx="51.75" cy="97.18" r="1.26"/>
                                <circle cx="38.77" cy="97.18" r="1.26"/>
                                <circle cx="25.79" cy="97.18" r="1.26"/>
                            </g>
                            <g fill="#1e88e5">
                                <circle cx="103.68" cy="84.92" r="1.26"/>
                                <circle cx="90.7" cy="84.92" r="1.26"/>
                                <circle cx="77.72" cy="84.92" r="1.26"/>
                                <circle cx="64.73" cy="84.92" r="1.26"/>
                                <circle cx="51.75" cy="84.92" r="1.26"/>
                                <circle cx="38.77" cy="84.92" r="1.26"/>
                                <circle cx="25.79" cy="84.92" r="1.26"/>
                            </g>
                            <rect x="0" y="0" width="128" height="128" fill="rgba(0, 0, 0, 0)"/>
                        </svg>
                    </div>

                    <h3 class="w-full my-auto font-bold text-right">
                        دوره
                        آبیاری
                        فعلی
                        {{ isset($owner->DateAbBadi)?verta($owner->DateAbBadi)->format('H:i Y/m/d '):'ثبت نشده' }}
                    </h3>


                </div>
            </x-slot>

            @if(!$owner->AbNow)
            <x-slot name="buttons">
                <a href="{{ route('nOwner.add-division-ab-defulat') }}"
                   class="eleven p-1 mr-auto button px-4 text-xs py-2 bg-green-c m-1">
                    <svg  class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><path fill="currentColor" d="M26 19c-2.206 0-4 1.794-4 4c0 .684.188 1.317.492 1.88A11 11 0 0 1 16 27C9.935 27 5 22.065 5 16H3c0 7.168 5.832 13 13 13a12.98 12.98 0 0 0 7.843-2.642A3.97 3.97 0 0 0 26 27c2.206 0 4-1.794 4-4s-1.794-4-4-4m0 6c-1.103 0-2-.897-2-2s.897-2 2-2s2 .898 2 2s-.897 2-2 2M16 3a12.98 12.98 0 0 0-7.843 2.642A3.97 3.97 0 0 0 6 5C3.794 5 2 6.794 2 9s1.794 4 4 4s4-1.794 4-4c0-.684-.188-1.317-.492-1.88A11 11 0 0 1 16 5c6.065 0 11 4.935 11 11h2c0-7.168-5.832-13-13-13M6 11c-1.103 0-2-.897-2-2s.897-2 2-2s2 .898 2 2s-.897 2-2 2"/></svg>
                    <span>
                        تقسیم هوشمند آب
                    </span>

                </a>

            </x-slot>
            @endif


        </x-tailwind-list.item>
    </div>

    <h3 class="text-right font-bold my-2 text-sm">
        دوره های آبیاری گذشته
    </h3>
    @push('scripts')

        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
    @endpush

    @foreach($ab_histories as $ab)
        <?php
            $AbPieces=\App\Models\AbPieces::query()->where('ab_id',$ab->id)->get();
            ?>

        <script>
            document.addEventListener("DOMContentLoaded", function () {


                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                let chart_datasets = [];

                chart_datasets.push({
                    label:  ["حجم آب آبیاری شده(مترمکعب)",],
                    data: [
                            @foreach($AbPieces as $AbPiece)
                        {
                            x: '{{$AbPiece->decimalToHoursMinutes()}}',
                            y: {{$AbPiece->sumAb}},
                            label: '{{$AbPiece->Piece->Name}}', // Adding custom label here
                        },
                        @endforeach
                    ],

                    borderColor: "rgba(0,102,255,0.3)",
                    borderWidth: "0",
                    backgroundColor: "rgba(0,21,255,0.3)",
                    fill: false,
                });



                let ctx = document.getElementById('bar-chart-{{$ab->id}}');
                window.myLine = Chart.Bar(ctx, {
                    data: {
                        labels: [
                            @foreach($AbPieces as $AbPiece)
                                '{{$AbPiece->decimalToHoursMinutes()}}'+'({{$AbPiece->Piece->Name}})',
                            @endforeach

                        ],
                        datasets: chart_datasets,
                    },

                    options: {
                        legend: {
                            position: 'top',
                            labels: {}

                        },
                        tooltip: {
                            callbacks: {
                                title: function(tooltipItems) {
                                    // Custom tooltip title
                                    return tooltipItems[0].raw.label;
                                },
                                label: function(tooltipItem) {
                                    // Custom tooltip label
                                    return 'حجم آب: ' + tooltipItem.raw.y + ' مترمکعب';
                                }
                            }
                        },
                        title: {
                            display: true,
                        },
                        scales: {
                            xAxes: [{

                                ticks: {}
                            }],
                            yAxes: [{
                                ticks: {

                                    beginAtZero: true,
                                }
                            }]
                        },
                        elements: {
                            point:{
                                radius: 0
                            }
                        },
                        responsive: true,
                        hoverMode: 'index',
                        color:'white',
                        stacked: false,

                    }
                });
                window.myLine.update();
            });
        </script>


        <div class="flex flex-wrap" >
            <x-tailwind-list.item class="" style="border:6px double #dd2e44;border-radius: 40px;box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;">

                <x-slot name="badges">
                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">

                        دوره آبیاری
                        :
                        {{ $owner->PriodDay }}
                        روزه
                    </x-tailwind-badge.badge>


                @if(count($ab->abPieces) > 0)
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            تقسیم بندی انجام شده
                        </x-tailwind-badge.badge>
                    @elseif($ab->recived_ab == 0)
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            آب را دریافت نکرده اید
                        </x-tailwind-badge.badge>
                    @else
                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                            آب تقسیم بندی نشده است
                        </x-tailwind-badge.badge>
                    @endif

                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                        ساعت شروع
                        :
                        {{ $ab->time }}
                    </x-tailwind-badge.badge>

                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                        مدت زمان آبیاری
                        :
                        {{ $HourSum }}
                        ساعت
                    </x-tailwind-badge.badge>

                </x-slot>

                <x-slot name="title">
                    <div class="flex justify-center">

                        <div class=" mb-2">
                            <svg class="w-12 h-12 mt-3 hidden md:block text-green-700" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 36 36"><path fill="#66757f" d="M28.815 4h1.996v1h-1.996z"/><path fill="#ccd6dd" d="M2 12v20a4 4 0 0 0 4 4h24a4 4 0 0 0 4-4V12z"/><path fill="#dd2e44" d="M30 4H6a4 4 0 0 0-4 4v5h32V8a4 4 0 0 0-4-4"/><path fill="#292f33" d="M8.836 8.731c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.27.667 1.27 1.489c0 .822-.569 1.489-1.27 1.489m6 0c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.27.667 1.27 1.489c0 .822-.569 1.489-1.27 1.489m6 0c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.271.667 1.271 1.489c-.001.822-.57 1.489-1.271 1.489m6 0c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.271.667 1.271 1.489c-.001.822-.57 1.489-1.271 1.489"/><path fill="#66757f" d="M27.315.179c-1.277 0-2.383.802-2.994 1.97c-.606-1.143-1.717-1.97-3.006-1.97c-1.277 0-2.383.802-2.994 1.97c-.606-1.143-1.717-1.97-3.006-1.97c-1.277 0-2.383.802-2.994 1.97c-.606-1.143-1.717-1.97-3.006-1.97c-1.934 0-3.5 1.819-3.5 4.005c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.48-.374-.793-.729-1.018c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095s1.5.905 1.5 1.905h1.016c-.003.062-.016.121-.016.184c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.479-.374-.792-.729-1.017c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095S16.815 3 16.815 4h1.016c-.003.062-.016.121-.016.184c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.479-.374-.792-.729-1.017c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095S22.815 3 22.815 4h1.016c-.003.062-.016.121-.016.184c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.479-.374-.792-.729-1.017c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095S28.815 3 28.815 4h1.996C30.79 2 29.235.179 27.315.179"/><path fill="#fff" d="M11 15h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zM6 20h4v4H6zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zM6 25h4v4H6zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zM6 30h4v4H6zm5 0h4v4h-4zm5 0h4v4h-4z"/></svg>
                        </div>

                        <h3 class="w-full my-auto font-bold text-right">

                            آبیاری
                            {{$ab->time? verta($ab->time)->format('H:i'):'--' }}
                            {{$ab->Created_at? verta($ab->Created_at)->format('Y/m/d'):'--'}}

                            {{--                        {{$ab->getDate()}}--}}
                        </h3>



                    </div>


                </x-slot>
                <x-tailwind-modal.javascript-modal id="show-modal-{{ $ab->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                    <div class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-75 z-50">
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden w-11/12 md:w-2/3 lg:w-1/2">
                            <div class="flex justify-between items-center p-4 border-b bg-gray-100">
                                <h3 class="text-xl font-bold">  آبیاری
                                    {{ verta($ab->Created_at)->format('Y/m/d')}}
                                </h3>
                                <button class="text-red-500 text-2xl rounded p-1 bg-red-200 hover:bg-red-300" @click="hideModal('show-modal-{{ $ab->id }}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="p-4 space-y-4">
                                <div style="width: 95%;" wire:ignore>
                                    <canvas wire:ignore style="width: 90%; height: 80vh;" id="bar-chart-{{ $ab->id }}"></canvas>
                                </div>
                            </div>
                            <div class="flex justify-end p-4 border-t bg-gray-100">
{{--                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
{{--                                        @click="hideModal('show-modal-{{ $ab->id }}')">--}}
{{--                                    بستن--}}
{{--                                </button>--}}
                            </div>
                        </div>
                    </div>

                </x-tailwind-modal.javascript-modal>

                <x-slot name="buttons">
                    <a onclick="showModal('show-modal-{{ $ab->id }}')"
                       class="eleven p-1 mr-auto button px-2 text-xs py-1  bg-blue-c m-1">
                        <x-icons.view class="w-4 h-4 inline"></x-icons.view>
                        <span>
                        مشاهده

                    </span>

                    </a>
                    <a  href="{{ route('nOwner.add-division-ab', ['ab_id'=>$ab->id,$ab]) }}"
                        class="eleven p-1 mr-auto button px-2 text-xs py-1  bg-yellow-c m-1">
                        <span>
                            <svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" fill-opacity="0" d="M20 7L17 4L15 6L18 9L20 7Z"><animate fill="freeze" attributeName="fill-opacity" begin="1.2s" dur="0.15s" values="0;0.3"/></path><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="20" stroke-dashoffset="20" d="M3 21H21"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.3s" values="20;0"/></path><path stroke-dasharray="44" stroke-dashoffset="44" d="M7 17V13L17 3L21 7L11 17H7"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.4s" dur="0.6s" values="44;0"/></path><path stroke-dasharray="8" stroke-dashoffset="8" d="M14 6L18 10"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1s" dur="0.2s" values="8;0"/></path></g></svg>
                        ویرایش تقسیم آب
                    </span>

                    </a>

                </x-slot>


            </x-tailwind-list.item>

        </div>
    @endforeach

    <div class="mt-4">{{ $ab_histories->links() }}</div>

</div>
