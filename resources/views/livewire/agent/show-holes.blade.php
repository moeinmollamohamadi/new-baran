

<div>
    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($holes as $hole)
                    <?php
                    $now=now()->toDateTimeImmutable();
                    $current= $hole->ForecastCurrent_weatherApi($now);

                    ?>
                <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <div class="flex justify-start items-center">
{{--                            <x-forecast-icon-weatherapi--}}
{{--                                    :icon="isset($current['icon'])?$current['icon']:'--'"--}}
{{--                                    class="w-24 md:w-16 h-24 md:h-16 ml-2"--}}
{{--                            />--}}

                            <div class="font-bold text-lg">
                                <p>{{ $hole->Name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $hole->township->standard_name??'' }}
                                    @if(!$hole->township_id)
                                        <span class="text-red-500">
                                            استان و شهرستان با سیستم جدید ثبت نگردیده و در هواکاو نمایش داده نخواهد شد.
                                        </span>
                                    @endif
                                </p>
                            </div>


                        </div>

                    </x-slot>

                    <x-slot name="status">
{{--                        @if($hole->PumpStatus)--}}
{{--                            <x-tailwind-status.status color="green">--}}
{{--                                پمپ روشن--}}
{{--                            </x-tailwind-status.status>--}}
{{--                        @else--}}
{{--                            <x-tailwind-status.status color="red">--}}
{{--                                پمپ خاموش--}}
{{--                            </x-tailwind-status.status>--}}
{{--                        @endif--}}
                    </x-slot>

                    <x-slot name="title">
{{--                        چاه--}}
{{--                        {{ $hole->Name }}--}}
                    </x-slot>

                    <p class="my-1 text-sm">
                        {{--
                                                {{ $hole->township->standard_name }}
                        --}}
                    </p>

                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">


                            <x-icons.money class="w-4 h-4 ml-1"/>
                            قیمت آب :
                            {{ $hole->UnitPrice }}

                            تومان
                        </x-tailwind-badge.badge>


{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">--}}
{{--                            <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>--}}
{{--                            {{$hole->LastTemp>$obj->daily[0]->temp->max? round( $obj->daily[0]->temp->max,1):round($hole->LastTemp,1)  }}--}}
{{--                        </x-tailwind-badge.badge>--}}

{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}
{{--                            <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>--}}
{{--                            {{$hole->LastTemp>$obj->daily[0]->temp->min? round( $obj->daily[0]->temp->min,1):round($hole->LastTemp,1)  }}--}}
{{--                        </x-tailwind-badge.badge>--}}

{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">--}}
{{--                            <x-icons.weather icon="wind" class="w-4 h-4 ml-1"/>--}}
{{--                            --}}{{--                            {{ $obj->current->wind_speed }}--}}
{{--                            {{ $hole->LastWindSpeed }}--}}
{{--                        </x-tailwind-badge.badge>--}}

{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">--}}
{{--                            <x-icons.weather icon="humidity" class="w-4 h-4 ml-1"/>--}}
{{--                            --}}{{--                            {{ $obj->current->humidity*100 }}--}}
{{--                            {{ $hole->LastRotobat }}--}}
{{--                        </x-tailwind-badge.badge>--}}
{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}

{{--                            بروزرسانی:--}}
{{--                            {{ verta($hole->updated_at)->format('H:i Y/m/d ') }}--}}

{{--                        </x-tailwind-badge.badge>--}}

                    </x-slot>

                    <x-slot name="buttons">
{{--                        <x-tailwind-btn.link-btn--}}
{{--                                href="--}}{{--{{ route('nAgent.nafages', ['hid'=>$hole->id]) }}--}}{{--"--}}
{{--                                color="pink"--}}
{{--                                class="p-1 mr-2">--}}
{{--                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"--}}
{{--                                 aria-hidden="true" focusable="false"--}}
{{--                                 width="0.97em" height="1em"--}}
{{--                                 style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"--}}
{{--                                 preserveAspectRatio="xMidYMid meet" viewBox="0 0 960 993">--}}
{{--                                <path d="M704 992q-45 1-224 1t-224-1q-127-3-191.5-17T0 928q0-20 20-80.5t44-127t44-153T128 416q0-192 352-192t352 192q0 65 20 151.5t44 153t44 127t20 80.5q0 33-64.5 47T704 992zM480 448q68 0 113.5 16t46.5 47v1q0 13 9.5 22.5T672 544t22.5-9.5T704 512q0-117-192-127v-33q0-13-9.5-22.5T480 320t-22.5 9.5T448 352v33q-192 10-192 127q0 22 6.5 38t21 26.5t31.5 17t45 9.5t54 4t66 1q69 0 114.5 16.5T640 672t-45.5 47.5T480 736q-68 0-113.5-16T320 673v-1q0-13-9.5-22.5T288 640t-22.5 9.5T256 672q0 117 192 127v33q0 13 9.5 22.5T480 864t22.5-9.5T512 832v-33q192-10 192-127q0-128-224-128q-14 0-35 .5t-34 1t-29 0t-26-2.5t-19-5.5t-13-10t-4-15.5q0-31 46-47.5T480 448zm0-288q-60 0-110 6q-21-42-35.5-81.5T320 32q0-16 26-32q24 14 61 23t73 9t73-9t61-23q26 16 26 32q0 13-14.5 52.5T590 166q-50-6-110-6z"--}}
{{--                                      fill="currentColor"/>--}}
{{--                                <rect x="0" y="0" width="960" height="993" fill="rgba(0, 0, 0, 0)"/>--}}
{{--                            </svg>--}}
{{--                        </x-tailwind-btn.link-btn>--}}

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgent.add-owner', $hole) }}"
                                color="green"
                                title="ثبت کشاورز"
                                class="p-1 mr-2">
                            <x-icons.add class="w-4 h-4"></x-icons.add>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgent.weather-hole', $hole) }}"
                                color="purple"
                                title="هواشناسی هوشمند"
                                class="p-1 mr-2">
                            <x-icons.weather class="w-4 h-4"></x-icons.weather>
                        </x-tailwind-btn.link-btn>


                        <x-tailwind-btn.link-btn

                                title="تغییر قیمت آب چاه"
                                x-on:click="showModal('modal-modal-money{{$hole->id}}')"
                                color="yellow"
                                class="p-1 mr-2">
                            <x-icons.money class="w-4 h-4"></x-icons.money>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-modal.confirm-modal id="money{{$hole->id}}">
                            <x-slot name="content">
                                <h3 class="text-xl text-center font-bold">
                                    تغییر قیمت آب چاه
                                    <span class="text-green-600">{{ $hole->Name }}</span>
                                </h3>
                                <br>
                                <form wire:submit.prevent="change_price({{ $hole->id }})">
                                    <div class="col-span-6 sm:col-span-4" style="direction: ltr">
                                        <x-label for="price" value=":قیمت(تومان)"/>
                                        <x-input wire:change="$set('price',$event.target.value)" type="number"
                                                 class="mt-1 block w-full border-gray-400"
                                                 value="{{ $hole->UnitPrice }}"/>
                                        <x-input-error for="price" class="mt-2"/>
                                    </div>
                                    <br>
                                    <div>
                                        <a class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                           @click="hideModal('modal-modal-money{{$hole->id}}')">
                                            انصراف
                                        </a>
                                        <button type="submit"
                                                class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"

                                        >
                                            تایید
                                        </button>
                                    </div>
                                </form>
                            </x-slot>

                        </x-tailwind-modal.confirm-modal>

                        {{--
                                                <x-tailwind-modal.confirm-modal id="pump{{$hole->id}}" >
                                                    <x-slot name="content">
                                                        <h3 class="text-xl text-center font-bold">
                                                            تغییر وضعیت پمپ  چاه
                                                            <span class="text-green-600">{{ $hole->Name }}</span>
                                                        </h3>
                                                        <br>
                                                        <div class="text-lg text-center ">
                                                            آیا نسبت به
                                                            @if($hole->PumpStatus)
                                                                <span class="text-red-600">
                                                                        خاموش کردن پمپ
                                                                 چاه
                                                                    {{ $hole->Name }}
                                                                </span>
                                                            @else
                                                                <span class="text-green-600">

                                                                روشن کردن پمپ
                                                                    چاه
                                                                    {{ $hole->Name }}
                                                                </span>
                                                            @endif

                                                            مطمعن هستید؟؟
                                                        </div>


                                                        <br>
                                                        <div>
                                                            <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                                    @click="hideModal('modal-modal-pump{{$hole->id}}')">
                                                                انصراف
                                                            </button>
                                                            <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                                    @click="hideModal('modal-modal-pump{{$hole->id}}')"
                                                                    wire:click="togglePumpStatus('{{ $hole->id }}')">
                                                                تایید
                                                            </button>
                                                        </div>
                                                    </x-slot>

                                                </x-tailwind-modal.confirm-modal>
                        --}}
                        {{--
                                                @if($hole->PumpStatus)
                                                    <x-tailwind-btn.link-btn
                                                        @click="showModal('modal-modal-pump{{$hole->id}}')"
                                                        color="red"
                                                        class="p-1 mr-2">
                                                        <x-icons.pump class="w-4 h-4"></x-icons.pump>
                                                    </x-tailwind-btn.link-btn>
                                                @else
                                                    <x-tailwind-btn.link-btn
                                                        @click="showModal('modal-modal-pump{{$hole->id}}')"
                                                        color="blue"
                                                        class="p-1 mr-2">
                                                        <x-icons.pump class="w-4 h-4"></x-icons.pump>
                                                    </x-tailwind-btn.link-btn>
                                                @endif
                        --}}


                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $holes->links() }}</div>

    @push('scripts')
        <script>
            setTimeout(function () {

                window.location.href = window.location;
            }, 75000);
        </script>
    @endpush
</div>
