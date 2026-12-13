@section('body')

    @include('layouts.global.header_home')

    @push('head')

        <style>
            @font-face {
                font-family: "IRANSansDN";
                src: url({{url('Home/font/iransansdn.ttf')}}) format('truetype');
            }

            div, b, h1, h2, h3, h4, h5, h6, a, span, p {
                font-family: "IRANSansDN" !important;
            }

            .float {
                position: fixed;
                width: 60px;
                height: 60px;
                bottom: 40px;
                left: 20px;
                background-color: #c70039;
                color: #fff;
                border-radius: 50px;
                text-align: center;
                box-shadow: 2px 2px 3px #999;
                z-index: 1000;
                animation: bot-to-top 2s ease-out;
            }

            .my-float {
                font-size: 24px;
                margin-top: 18px;
            }

            #menu-share i {
                animation: rotate-in 0.5s;
            }

            #menu-share:hover > i {
                animation: rotate-out 0.5s;
            }
        </style>

    @endpush

    <a href="{{url('/')}}" class="float" id="menu-share">

        <div class="flex justify-center my-float">
            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                 role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                <g fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M10 2a1 1 0 0 0-1.79-.614l-7 9a1 1 0 0 0 0 1.228l7 9A1 1 0 0 0 10 20v-3.99c5.379.112 7.963 1.133 9.261 2.243c1.234 1.055 1.46 2.296 1.695 3.596l.061.335a1 1 0 0 0 1.981-.122c.171-2.748-.086-6.73-2.027-10.061C19.087 8.768 15.694 6.282 10 6.022V2z"
                          fill="currentColor"/>
                </g>
            </svg>
        </div>
    </a>

    <div>
        <div class="shadow overflow-hidden w-full lg:w-2/3  my-3 mx-auto sm:rounded-md">
            <div class="px-4 py-5 bg-white  sm:p-6">
                <h1 class="lg:text-lg text-sm text-center py-2">پرسش های متداول شرکت کاوشگران آب </h1>

                <section class="my-5">
                    <div class="p-4">
                        <div class="overflow-x-auto">

                            @foreach($questions as $question)

                                <div x-data="{ reportsOpen: false }">
                                    <div class='w-full'>
                                        <div @click="reportsOpen = !reportsOpen"
                                             class='flex items-center text-gray-600 w-full border-b overflow-hidden mb-5 mx-auto'>
                                            <div class='w-10 border-r px-2 transform transition duration-300 ease-in-out'
                                                 :class="{'rotate-90': reportsOpen,' -translate-y-0.0': !reportsOpen }">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                                </svg>
                                            </div>
                                            <div class='flex items-center px-2 py-3'>
                                                <div class='mx-3'>
                                                    <button class="hover:underline">
                                                        <h2>
                                                            {{$question->question}}
                                                        </h2>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3 p-5 md:p-0 w-full  transform transition duration-300 ease-in-out border-b pb-10"
                                             x-show="reportsOpen">
                                            <p class="line-height-3">
                                                {{$question->answer}}
                                            </p>
                                            <br>
                                            <br>

                                        </div>

                                    </div>
                                </div>

                            @endforeach

                        </div>
                    </div>
                </section>

            </div>
        </div>

        {{--        <main class="my-10 lg:w-3/4 mx-5 rounded-lg bg-white lg:m-auto">--}}
        {{--        <h1 class="lg:text-lg text-sm" >پرسش های متداول شرکت کاوشگران آب </h1>--}}

        {{--        <section class="my-5">--}}
        {{--            <div class="p-4">--}}
        {{--                <div class="overflow-x-auto">--}}

        {{--                    @foreach($questions as $question)--}}

        {{--                        <div  x-data="{ reportsOpen: false }">--}}
        {{--                            <div class='w-full'>--}}
        {{--                                <div @click="reportsOpen = !reportsOpen" class='flex items-center text-gray-600 w-full border-b overflow-hidden mb-5 mx-auto'>--}}
        {{--                                    <div class='w-10 border-r px-2 transform transition duration-300 ease-in-out' :class="{'rotate-90': reportsOpen,' -translate-y-0.0': !reportsOpen }">--}}
        {{--                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">--}}
        {{--                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />--}}
        {{--                                        </svg>--}}
        {{--                                    </div>--}}
        {{--                                    <div class='flex items-center px-2 py-3'>--}}
        {{--                                        <div class='mx-3'>--}}
        {{--                                            <button class="hover:underline">--}}
        {{--                                                <h2>--}}
        {{--                                                    {{$question->question}}--}}
        {{--                                                </h2>--}}
        {{--                                            </button>--}}
        {{--                                        </div>--}}
        {{--                                    </div>--}}
        {{--                                </div>--}}

        {{--                                <div class="mb-3 p-5 md:p-0 w-full  transform transition duration-300 ease-in-out border-b pb-10" x-show="reportsOpen"  >--}}
        {{--                                    <p class="line-height-3">--}}
        {{--                                        {{$question->answer}}--}}
        {{--                                    </p>--}}
        {{--                                    <br>--}}
        {{--                                    <br>--}}

        {{--                                </div>--}}

        {{--                            </div>--}}
        {{--                        </div>--}}

        {{--                    @endforeach--}}

        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </section>--}}
        {{--        <p class="text-center text-gray-500 text-xs">--}}
        {{--            شرکت کاوشگران آب رفسنجان   ۱۳۹۱ - ۱۴۰۰--}}
        {{--        </p>--}}

        {{--    </main>--}}
    </div>

@endsection
