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



    <x-form-section submit="">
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
            <div class="col-span-3 sm:col-span-3">


            </div>


        </x-slot>

        <x-slot name="actions">

            <button
                    wire:loading.attr="disabled"
                    wire:target="divideByArea"
                    wire:click="divideByArea()"
                    style="background: linear-gradient(90deg, #1d61b9, #1d49b9);"
                    class="inline-flex items-center bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase hover:bg-blue-300 active:bg-blue-700 focus:outline-none focus:border-blue-200 focus:shadow-outline-blue disabled:opacity-25 transition ease-in-out duration-150 p-2 mx-2">
                <svg  wire:loading.remove
                      wire:target="divideByArea" class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><path fill="currentColor" d="M26 19c-2.206 0-4 1.794-4 4c0 .684.188 1.317.492 1.88A11 11 0 0 1 16 27C9.935 27 5 22.065 5 16H3c0 7.168 5.832 13 13 13a12.98 12.98 0 0 0 7.843-2.642A3.97 3.97 0 0 0 26 27c2.206 0 4-1.794 4-4s-1.794-4-4-4m0 6c-1.103 0-2-.897-2-2s.897-2 2-2s2 .898 2 2s-.897 2-2 2M16 3a12.98 12.98 0 0 0-7.843 2.642A3.97 3.97 0 0 0 6 5C3.794 5 2 6.794 2 9s1.794 4 4 4s4-1.794 4-4c0-.684-.188-1.317-.492-1.88A11 11 0 0 1 16 5c6.065 0 11 4.935 11 11h2c0-7.168-5.832-13-13-13M6 11c-1.103 0-2-.897-2-2s.897-2 2-2s2 .898 2 2s-.897 2-2 2"/></svg>

                <span class="inline">
                                                        تقسیم هوشمند آب
                 </span>
                <svg class="animate animate-spin h-4 w-4 mr-2" wire:target="divideByArea" wire:loading="wire:loading"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

            </button>

            <button
                    wire:loading.attr="disabled"
                    wire:target="store"
                    wire:click="store()"
                    style="background: linear-gradient(90deg, #1DB954, #1DB954);"
                    class="inline-flex items-center bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase hover:bg-blue-300 active:bg-blue-700 focus:outline-none focus:border-blue-200 focus:shadow-outline-blue disabled:opacity-25 transition ease-in-out duration-150 p-2 ">

                <span class="inline">
                                                       ذخیره
                 </span>
                <svg class="animate animate-spin h-4 w-4 mr-2" wire:target="store" wire:loading="wire:loading"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

            </button>


        </x-slot>
    </x-form-section>

</div>
