<div>
    @php($i=0)

    @if($daily_ai)
        <p class="text-center border border-blue-700 bg-blue-100 p-2 font-bold my-5 text-blue-700">
           پیشبینی روزهای آینده با مدل هوش مصنوعی
        </p>

    @foreach($daily_ai as $key=> $daily)@php($i++)

        <div

                class="w-full my-1 flex flex-column flex-wrap items-center justify-center md:justify-start text-right px-3 py-5 shadow rounded-md bg-white border">

{{--            <x-forecast-icon-weatherapi class="w-24 md:w-16 h-24 md:h-16 ml-2">--}}

{{--                <x-slot name="icon">--}}


{{--                </x-slot>--}}

{{--            </x-forecast-icon-weatherapi>--}}


            <div class="text-xs flex flex-wrap items-center justify-center md:justify-start">

                            <span
                                    class="text-center md:text-right w-full pb-2 font-bold text-lg ml-2 inline-block">
                                {{ isset($daily['date'])? verta($daily['date'])->formatDifference(verta()->startDay()):'' }}

                                ({{isset($daily['date'])? verta($daily['date'])->format('%d %B'):'' }})

                            </span>
                <div class="w-full"></div>
                <div class="text-xs flex flex-wrap items-center justify-center md:justify-start">


                            <span class="m-1 flex text-red-500 border border-red-300 text-center rounded-md p-1">
                                 <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
                                بیشینه دما:

                                @if(isset($daily['max_temp']))

                                    <span class="font-bold">
                                        <sup class="degree">°</sup>
                                {{$daily['max_temp']?round($daily['max_temp'],1):'--'}}

                                    </span>
                                @endif

                    </span>

                    <span class="m-1 flex text-blue-500 border border-blue-300 text-center rounded-md p-1">
                        <x-icons.weather icon="temperature" class="w-4 h-4 ml-1 font-bold"/>
                        کمینه دما:
                        @if($daily)
                            <span class="font-bold">
                                <sup class="degree">°</sup>
                                        {{isset($daily['min_temp'])?round($daily['min_temp'],1):'--'}}
                            </span>
                        @endif

                    </span>

                    <span
                            class="m-1 flex text-yellow-500 border border-yellow-300 text-center rounded-md p-1">
                        <x-icons.weather icon="wind" class="w-4 h-4 ml-1 font-bold"/>
                        سرعت باد:
                                            <span class="font-bold">
                                                @if(isset($daily['mean_wind']))
                                                    {{$daily['mean_wind']??'--'}}Km/h
                                                @else
                                                    --
                                                @endif
                                                </span>
                    </span>

                    <span class="m-1 flex text-blue-500 border border-blue-300 text-center rounded-md p-1">
                        حداکثر رطوبت:
                                   @if(isset($daily['max_hum']))
                            %{{$daily['max_hum']??'--'}}
                        @endif
                             </span>
                    <span class="m-1 flex text-blue-500 border border-blue-300 text-center rounded-md p-1">
                        حداقل رطوبت:
                                   @if(isset($daily['min_hum']))
                            %{{$daily['min_hum']??'--'}}
                        @else
                            --
                        @endif
                             </span>
                    <span class="m-1 flex text-purple-500 border border-purple-300 text-center rounded-md p-1">
                        <x-icons.weather icon="rain" class="w-4 h-4 ml-1 font-bold"/>
                                    احتمال بارش:

                                            <span class="font-bold">
                                                @if(isset($daily['sum_rain']))
                                                    {{isset($daily['sum_rain'])}}%

                                                @endif
                                                </span>
                    </span>
                </div>

            </div>
        </div>

        @endforeach


    @else
        <p class="text-center border border-yellow-700 bg-yellow-100 p-2 font-bold my-5 text-yellow-700">
            با عرض پوزش درحال حاضر دسترسی به مدل هوش مصنوعی مقدور نمیباشد.همکاران ما به سرعت در حال رفع مشکل میباشند.
        </p>

    @endif





</div>
