<div>
    {{--
        <x-owner.breadcrumb title="تخصیص دوره آبیاری"/>
    --}}
    @push('head')

        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush



    <x-form-section submit="store">
        <x-slot name="title">
            تقسیم بندی آب قطعات چاه
            {{ $hole->Name }}
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-6">
                <p class="text-right font-bold text-sm text-green-600">
                    تقسیم بندی
                    پیش فرض
                    <span class="text-lg">
                            {{$this->decimalToHoursMinutes( $HourSum)}}
                            </span>
                    ساعت
                    آب بین
                    <span class="text-lg">{{ count($abs_time) }}</span>
                    قطعه

                </p>

                @if (session()->has('success'))
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session()->has('AbdehiParvaneh'))
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-yellow-400 bg-yellow-100 rounded text-yellow-700 p-4">
                        {{ session('AbdehiParvaneh') }}
                    </div>
                @endif

                @if ($session)
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-purple-500 bg-purple-100 rounded text-purple-700 p-4">
                        **
                        توجه داشته باشید که ساعات پیش فرض برای هر باغ با در نظر گرفتن مساحت باغ شما و الگوریتم های هوش مصنوعی تعیین شده و در صورت ذخیره
                        دوره های آبیاری شما شروع میشوند.

                    </div>
                @else
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-purple-500 bg-purple-100 rounded text-purple-700 p-4">
                        **
                        توجه داشته باشید که ساعات پیش فرض برای هر باغ
                        براساس آخرین دوره آبیاری ثبت شده توسط شما درنظر گرفته شده است.
                    </div>
                @endif
            </div>


            @foreach($abs_time as $key => $ab)
                <script>

                    $(document).ready(function () {
                        $("#{{$key}}").onSelect({
                            format: 'HH:mm',
                            initialValueType: 'gregorian',
                            onlyTimePicker: true,
                            defaultDate: '{{$this->decimalToHoursMinutes($ab['hour'])}}', // Add default date here
                            onSelect: function (unix) {
                                livewire.emit('setAbiariTime', unix,{{$key}});
                            },
                        });
                    });

                </script>

                <div class="col-span-6 mt-1 sm:col-span-6">
                    <p class="text-right font-bold">
                        باغ {{ $ab['Name']}} به مساحت ({{  round($ab['piece_area']/10000,2).'هکتار'}})
                    </p>
                </div>
                <div class="col-span-3 sm:col-span-3">

                    <x-label for="abs_time.{{$key}}.hour" value="ساعت: "/>
                    <x-input wire:model.lazy="abs_time.{{$key}}.hour"  id="abs_time.{{$key}}.hour" type="number" class=" block w-full border-gray-400" value="{{$ab['hour']}}"/>
                    <x-input-error for="abs_time.{{$key}}.hour" class="mt-2"/>

                </div>
                <div class="col-span-3 sm:col-span-3">

                    <x-label for="abs_time.{{$key}}.minutes" value=" دقیقه: "/>
                    <x-input wire:model.lazy="abs_time.{{$key}}.minutes" id="abs_time.{{$key}}.minutes" type="number" class=" block w-full border-gray-400" value="{{$ab['minutes']}}"/>
                    <x-input-error for="abs_time.{{$key}}.minutes" class="mt-2"/>

                </div>
            @endforeach

        </x-slot>

        <x-slot name="actions">
            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2" color="green">
                ذخیره
            </x-button>

        </x-slot>
    </x-form-section>

</div>

{{--<div>--}}
{{--    --}}{{----}}
{{--        <x-owner.breadcrumb title="تخصیص دوره آبیاری"/>--}}
{{--    --}}


{{--    <x-form-section submit="store">--}}
{{--        <x-slot name="title">--}}
{{--            تقسیم بندی آب قطعات چاه--}}
{{--            {{ $hole->Name }}--}}
{{--        </x-slot>--}}

{{--        <x-slot name="description">--}}
{{--            جمع ساعات آبیاری باغ--}}
{{--            <span>{{$HourSum}}</span>--}}
{{--            ساعت--}}

{{--        </x-slot>--}}

{{--        <x-slot name="form">--}}
{{--            @if($ab_history->hasDivisionedPieces())--}}
{{--                @php($sum=0)--}}
{{--                --}}{{----}}
{{--                                    <div class="col-span-12 mb-5">--}}
{{--                                        <h6 class="text-center text-xl font-bold text-blue-600">--}}
{{--                                            آب به شرح زیر تقسیم شده است--}}
{{--                                        </h6>--}}
{{--                                    </div>--}}
{{--                --}}
{{--                --}}{{----}}
{{--                                    @php($abPieces = $ab_history->abPieces)--}}

{{--                                    @foreach($abPieces as $key=>$ab)--}}
{{--                                        @php($piece = $ab->piece)--}}
{{--                                        <div class="text-lg col-span-12 ">--}}
{{--                                            <div class=" text-center   ">--}}
{{--                                                <h5 class="shadow-sm border border-gray rounded-lg bg-white p-4">--}}
{{--                                                    {{$piece->Name}}--}}
{{--                                                    :--}}
{{--                                                    <span class="font-bold text-blue-600">{{$ab->sumHour}}</span>--}}
{{--                                                    ساعت--}}
{{--                                                </h5>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    @php($sum+=$ab->sumHour)--}}
{{--                --}}
{{--                --}}{{----}}
{{--                                        <div class="col-span-12 ">--}}
{{--                                           <hr>--}}
{{--                                        </div>--}}
{{--                --}}{{----}}{{----}}

{{--                                    @endforeach--}}
{{--                                    <div class="col-span-12 text-lg text-red-600 text-center">--}}
{{--                                        جمع ساعات آبیاری--}}
{{--                                        <span >{{$sum}}</span>--}}
{{--                                        ساعت--}}
{{--                                    </div>--}}
{{--                                    <div class="col-span-12 text-sm text-gray-600 text-center">--}}
{{--                                        آب خریداری شده:--}}
{{--                                        <span >{{$sum-$HourSum }}</span>--}}
{{--                                        ساعت--}}
{{--                                    </div>--}}
{{--                --}}
{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <p class="text-right font-bold text-sm text-blue-600">--}}
{{--                        تقسیم بندی--}}
{{--                        دوره آبیاری--}}
{{--                        <span class="text-lg">{{ $ab_history->getDate() }}</span>--}}

{{--                        ساعت--}}
{{--                        <span class="text-lg">{{ $ab_history->getTime() }}</span>--}}
{{--                        به شرح زیر است.--}}

{{--                    </p>--}}
{{--                </div>--}}
{{--                <div class="col-span-6 sm:col-span-4">--}}

{{--                    <a wire:click="$emit( 'Received' )"--}}
{{--                       class="rounded cursor-pointer bg-red-600 p-2 text-white text-xs">--}}
{{--                        آب را دریافت نکرده ام--}}
{{--                    </a>--}}

{{--                </div>--}}

{{--                @php($abPieces = $ab_history->abPieces)--}}
{{--                @foreach($abPieces as $key=>$ab)--}}
{{--                    @php($piece = $ab->piece)--}}
{{--                    <div class="col-span-6 sm:col-span-4">--}}

{{--                        <x-label for="ab_id.{{$key}}.hour" value=" باغ {{$piece->Name}} "/>--}}
{{--                        <x-input--}}
{{--                                wire:model.lazy="abs_time.{{$key}}.hour"--}}
{{--                                id="ab_id.{{$key}}.hour" pattern="[0-9]*" maxlength="3" type="number"--}}
{{--                                class="mt-1 block w-full border-gray-400"/>--}}
{{--                        <x-input-error for="ab_id.{{$key}}.hour" class="mt-2"/>--}}

{{--                    </div>--}}
{{--                @endforeach--}}

{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <x-label for="sumHour" value="جمع ساعات آب خریداری شده"/>--}}
{{--                    <x-input--}}
{{--                            wire:model.lazy="addHour"--}}
{{--                            id="addHour" type="number"--}}
{{--                            class="mt-1 block w-full border-gray-400"/>--}}
{{--                    <x-input-error for="addHour" class="mt-2"/>--}}
{{--                </div>--}}

{{--            @elseif($ab_history->recived_ab == 0)--}}
{{--                <div class="col-span-12 ">--}}
{{--                    <h6 class="text-center font-bold text-red-600">--}}
{{--                        آب را دریافت نکرده اید--}}
{{--                    </h6>--}}
{{--                </div>--}}
{{--            @else--}}
{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <p class="text-right font-bold text-sm text-green-600">--}}
{{--                        تقسیم بندی--}}
{{--                        دوره آبیاری--}}
{{--                        <span class="text-lg">{{ $ab_history->getDate() }}</span>--}}

{{--                        ساعت--}}
{{--                        <span class="text-lg">{{ $ab_history->getTime() }}</span>--}}

{{--                    </p>--}}
{{--                </div>--}}
{{--                <div class="col-span-6 sm:col-span-4">--}}

{{--                    <a wire:click="$emit( 'Received' )"--}}
{{--                       class="rounded cursor-pointer bg-red-600 p-2 text-white text-xs">--}}
{{--                        آب را دریافت کرده ام--}}
{{--                    </a>--}}

{{--                </div>--}}

{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <x-label for="sumHour" value="جمع ساعات آب خریداری شده"/>--}}
{{--                    <x-input--}}
{{--                            wire:model.lazy="addHour"--}}
{{--                            id="addHour" type="number"--}}
{{--                            class="mt-1 block w-full border-gray-400"/>--}}
{{--                    <x-input-error for="addHour" class="mt-2"/>--}}
{{--                </div>--}}

{{--                @foreach($pieces as $key => $piece)--}}
{{--                    <div class="col-span-6 sm:col-span-4">--}}

{{--                        <x-label for="ab_id.{{$key}}.hour" value=" باغ {{ $piece['Name']}} "/>--}}
{{--                        <x-input--}}
{{--                                wire:model.lazy="abs_time.{{$key}}.hour"--}}
{{--                                id="ab_id.{{$key}}.hour" pattern="[0-9]*" maxlength="3" type="number"--}}
{{--                                class="mt-1 block w-full border-gray-400"/>--}}
{{--                        <x-input-error for="ab_id.{{$key}}.hour" class="mt-2"/>--}}

{{--                    </div>--}}
{{--                @endforeach--}}

{{--            @endif--}}


{{--        </x-slot>--}}

{{--        <x-slot name="actions">--}}
{{--            @if($ab_history->recived_ab == 0)--}}

{{--            @else--}}
{{--                <x-action-message class="ml-3 p-2" on="saved">--}}
{{--                    ذخیره شد.--}}
{{--                </x-action-message>--}}

{{--                <x-button class="p-2">--}}
{{--                    ذخیره--}}
{{--                </x-button>--}}
{{--            @endif--}}
{{--        </x-slot>--}}
{{--    </x-form-section>--}}

{{--</div>--}}
