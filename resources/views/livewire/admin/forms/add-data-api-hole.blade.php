<div>
    <x-form-section submit="store">


        <x-slot name="title">
            ثبت داده برای استگاه
            {{$hole->Name}}
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">
            @foreach($hourlyForecast as $i=>$hourly)
                <div class="col-span-6 gap-1 grid grid-cols-3 border p-2 rounded border-dashed border-green-700">
                <div class="col-span-3 text-left">
                    <p class="inline-block">{{verta($hourly['time'])->format('H:i Y/m/d ')}}</p>

                    <button wire:click="Remjob('{{$i}}')" type="button" class="inline rounded text-red-500">
                        <x-icons.delete/>
                    </button>


                </div>
                    <div class="">
                        @if($existingData[$i]['temp'])
                            <p class="text-sm text-red-600 mt-1">
                                ساعت {{ \Carbon\Carbon::parse($hourly['time'])->format('H:i') }}
                                | دما  : {{ $existingData[$i]['temp']->temp }}

                            </p>
                        @else
                            <x-label class="mb-1 inline text-md" for="hourlyForecast.{{$i}}.temp" value="  دما  :"/>
                            <x-input value="{{$hourly['temp']}}" type="text" id="hourlyForecast.{{$i}}.temp"  class="mt-1 block w-full" wire:model.lazy="hourlyForecast.{{$i}}.temp"/>
                            {{--                        <x-input id="last_name" type="text" class="mt-1 block w-full" wire:model.lazy="last_name"/>--}}
                            <x-input-error for="hourlyForecast.{{$i}}.temp" class="mt-2"/>

                        @endif
                </div>
                    <div class="">
                        @if($existingData[$i]['humidity'])
                            <p class="text-sm text-red-600 mt-1">
                                ساعت {{ \Carbon\Carbon::parse($hourly['time'])->format('H:i') }}
                                | رطوبت : {{ $existingData[$i]['humidity']->rotobat }}
                            </p>
                        @else
                            <x-label class="mb-1 inline text-md" for="hourlyForecast.{{$i}}.humidity" value="  رطوبت  :"/>
                            <x-input value="{{$hourly['humidity']}}" type="text" id="hourlyForecast.{{$i}}.humidity"  class="mt-1 block w-full" wire:model.lazy="hourlyForecast.{{$i}}.humidity"/>
                            {{--                        <x-input id="last_name" type="text" class="mt-1 block w-full" wire:model.lazy="last_name"/>--}}
                            <x-input-error for="hourlyForecast.{{$i}}.humidity" class="mt-2"/>

                        @endif
                    </div>
                    <div class="">
                        @if($existingData[$i]['wind_speed'])
                            <p class="text-sm text-red-600 mt-1">
                                ساعت {{ \Carbon\Carbon::parse($hourly['time'])->format('H:i') }}
                                | سرعت باد : {{ $existingData[$i]['wind_speed']->windspeed }}
                            </p>
                        @else
                            <x-label class="mb-1 inline text-md" for="hourlyForecast.{{$i}}.wind_speed" value="  سرعت باد  :"/>
                            <x-input value="{{$hourly['wind_speed']}}" type="text" id="hourlyForecast.{{$i}}.wind_speed"  class="mt-1 block w-full" wire:model.lazy="hourlyForecast.{{$i}}.wind_speed"/>
                            {{--                        <x-input id="last_name" type="text" class="mt-1 block w-full" wire:model.lazy="last_name"/>--}}
                            <x-input-error for="hourlyForecast.{{$i}}.wind_speed" class="mt-2"/>

                        @endif
                    </div>
                </div>
            @endforeach

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button color="green" class="p-2">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>

</div>
