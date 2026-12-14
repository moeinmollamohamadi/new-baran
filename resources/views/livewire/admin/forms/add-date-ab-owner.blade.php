<div>
    @push('head')

        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">

    @endpush

        <div class="flex flex-wrap">
            <x-tailwind-list.item class="" style="border:3px dashed #008821;border-radius: 40px;box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;">

                <x-slot name="title">
                    <div class="flex justify-center">

                        <div class="">
                            <svg class="w-12 h-12  hidden md:block text-green-700" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 512 512">
                                <path d="M0 0h512v512H0z" fill="none" />
                                <path fill="currentColor" d="M254.9 19.34c-72 .4-143 33.5-189.17 95.86c-69.798 94.4-59.097 223.3 19.9 305l-37.2 50.4l151.17-22.7L177 296.7L133.8 355c-44.07-54.4-47.67-133.6-4.1-192.5c30.6-41.5 77.8-63.46 125.7-63.66c16.4-.1 32.8 2.26 48.7 7.36l-7-46.46c-23.9-4.9-47.9-5-71-1c-59.3 7.3-114 39.9-148.17 91.16C113.6 84.04 181.7 44.04 254 42.24c1.6-.1 3.3-.1 5-.1c14.8 0 29.7 1.6 44.6 4.9l48.6-7.3c-31.2-13.9-64.3-20.6-97.3-20.4m212.9 22.1l-151.2 22.6l22.6 151.06l41.2-55.5c42.2 54.2 45.1 132 2.2 190c-40.3 54.4-108.9 75.3-170.2 57.6l6.5 43.6c28.7 5.5 58.2 4.4 86.2-3.1c37.4-6 73.3-22.1 103.1-47.7c-49.1 54.6-122.6 77.5-191.7 64.3l-55.8 8.3c99 43.7 218.4 14.8 285.5-75.9c69.1-93.4 59.4-220.7-17.5-302.46zM256 144s-78.3 99-63.9 152c7 25.7 37.3 47.8 63.9 47.8c26.7 0 56.9-22.1 63.9-47.8c14.4-53-63.9-152-63.9-152" />
                            </svg>
                        </div>

                        <h3 class="w-full my-auto font-bold text-right">
                            تقسیم بندی
                            دوره های
                            <u class="text-blue-700">
                                {{ $owner->PriodDay }}
                                روزه
                            </u>
                             آبیاری
                            گذشته کشاورز
                            <u class="text-blue-700">
                                {{$owner->getFullNameAttribute()}}
                            </u>
                            از ایستگاه
                            {{$hole->Name}}
                            <p class="font-bold my-2 text-xs  text-yellow-700">
                                مجموع ساعات آبیاری
                                <u class="text-blue-700">
                                    {{$this->decimalToHoursMinutes($HourSum)  }}
                                </u>
                                میباشد.
                            </p>

                        </h3>


                    </div>


                </x-slot>


            </x-tailwind-list.item>
        </div>

        <div  class="px-4 py-5 bg-white sm:p-6 lg:grid-cols-2 gap-2 grid">
            @foreach($arry as $i=>$ab)

                <div class=" p-2 rounded bg-blue-100" style="border: 6px double #2e74dd">

                    <div>
                        <div class="flex justify-center">

                            <div class=" mb-2">
                                <svg class="w-12 h-12 mt-3 hidden md:block text-green-700" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 36 36"><path fill="#66757f" d="M28.815 4h1.996v1h-1.996z"/><path fill="#ccd6dd" d="M2 12v20a4 4 0 0 0 4 4h24a4 4 0 0 0 4-4V12z"/><path fill="#dd2e44" d="M30 4H6a4 4 0 0 0-4 4v5h32V8a4 4 0 0 0-4-4"/><path fill="#292f33" d="M8.836 8.731c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.27.667 1.27 1.489c0 .822-.569 1.489-1.27 1.489m6 0c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.27.667 1.27 1.489c0 .822-.569 1.489-1.27 1.489m6 0c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.271.667 1.271 1.489c-.001.822-.57 1.489-1.271 1.489m6 0c-.702 0-1.271-.666-1.271-1.489c0-.822.569-1.489 1.271-1.489c.701 0 1.271.667 1.271 1.489c-.001.822-.57 1.489-1.271 1.489"/><path fill="#66757f" d="M27.315.179c-1.277 0-2.383.802-2.994 1.97c-.606-1.143-1.717-1.97-3.006-1.97c-1.277 0-2.383.802-2.994 1.97c-.606-1.143-1.717-1.97-3.006-1.97c-1.277 0-2.383.802-2.994 1.97c-.606-1.143-1.717-1.97-3.006-1.97c-1.934 0-3.5 1.819-3.5 4.005c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.48-.374-.793-.729-1.018c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095s1.5.905 1.5 1.905h1.016c-.003.062-.016.121-.016.184c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.479-.374-.792-.729-1.017c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095S16.815 3 16.815 4h1.016c-.003.062-.016.121-.016.184c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.479-.374-.792-.729-1.017c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095S22.815 3 22.815 4h1.016c-.003.062-.016.121-.016.184c0 1.854 1.045 3.371 2.569 3.926c.759.275 1.224-.447 1.159-1.026c-.055-.479-.374-.792-.729-1.017c-.485-.307-1-1.008-1-1.877c0-1.104.671-2.095 1.5-2.095S28.815 3 28.815 4h1.996C30.79 2 29.235.179 27.315.179"/><path fill="#fff" d="M11 15h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zM6 20h4v4H6zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zM6 25h4v4H6zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zm5 0h4v4h-4zM6 30h4v4H6zm5 0h4v4h-4zm5 0h4v4h-4z"/></svg>
                            </div>

                            <h3 class="w-full text-sm my-auto font-bold text-right">
                                <p>
                                    شروع :
                                    {{Verta::parse($ab['StartDate'])->format('H:i Y/m/d ')}}
                                </p>
                                <p class="mt-1">
                                    پایان :
                                    {{Verta::parse($ab['EndDate'])->format('H:i Y/m/d ')}}
                                </p>

                            </h3>



                        </div>
                    </div>

                    <div class="shadow overflow-hidden sm:rounded-md p-3 bg-white sm:p-4">
                        <div>
                            @if (session()->has('success'))
                                <div class="col-span-6 text-xs my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session()->has('error'.$i))
                                <div class="col-span-6 text-xs my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                                    {{ session('error'.$i) }}
                                </div>
                            @endif
                            @if (session()->has('AbdehiParvaneh'))
                                <div class="col-span-6 text-xs my-2 sm:col-span-6 text-center text-bold border border-yellow-400 bg-yellow-100 rounded text-yellow-700 p-4">
                                    {{ session('AbdehiParvaneh') }}
                                </div>
                            @endif


                        </div>

                                @foreach($ab['abs_time'] as $key => $item)

                                    <div class="col-span-6 mt-1 sm:col-span-6">
                                        <p class="text-right font-bold">
                                            باغ {{ $item['Name']}} به مساحت ({{  round($item['piece_area']/10000,2).'هکتار'}})
                                        </p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="">

                                            <x-label for="arry.{{$i}}.abs_time.{{$key}}.hour" value="ساعت: "/>
                                            <x-input wire:model.change="arry.{{$i}}.abs_time.{{$key}}.hour"  id="arry.{{$i}}.abs_time.{{$key}}.hour" type="number" class=" block w-full border-gray-400"/>
                                            <x-input-error for="arry.{{$i}}.abs_time.{{$key}}.hour" class="mt-2"/>

                                        </div>
                                        <div class="">

                                            <x-label for="arry.{{$i}}.abs_time.{{$key}}.minutes" value=" دقیقه: "/>
                                            <x-input wire:model.change="arry.{{$i}}.abs_time.{{$key}}.minutes" id="arry.{{$i}}.abs_time.{{$key}}.minutes" type="number" class=" block w-full border-gray-400" />
                                            <x-input-error for="arry.{{$i}}.abs_time.{{$key}}.minutes" class="mt-2"/>

                                        </div>

                                    </div>
                                @endforeach


                    </div>


                </div>
            @endforeach
                <div class="mt-2 w-full flex justify-end items-center">

                    <button
                            wire:loading.attr="disabled"
                            wire:target="store()"
                            wire:click="store()"
                            style="background: linear-gradient(90deg, #1DB954, #1DB954);"
                            class="inline-flex items-center bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase hover:bg-blue-300 active:bg-blue-700 focus:outline-none focus:border-blue-200 focus:shadow-outline-blue disabled:opacity-25 transition ease-in-out duration-150 p-2 ">

                                        <span class="inline text-xl">
                                                                               ذخیره
                                         </span>
                        <svg class="animate animate-spin h-4 w-4 mr-2" wire:target="store()" wire:loading="wire:loading"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>

                    </button>

                </div>


        </div>


</div>
