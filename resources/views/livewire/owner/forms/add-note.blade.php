<div>
    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
        <script>
            {{--function initWaterTimePicker() {--}}

            {{--    let input = $("#time_water");--}}

            {{--    if (!input.length) {--}}
            {{--        return;--}}
            {{--    }--}}

            {{--    input.pDatepicker({--}}
            {{--        format: 'HH:mm',--}}
            {{--        initialValueType: 'gregorian',--}}
            {{--        onlyTimePicker: true,--}}

            {{--        onSelect: function (unix) {--}}
            {{--            Livewire.emit('set_water_time', unix);--}}
            {{--        }--}}
            {{--    });--}}

            {{--    @if($time_water)--}}
            {{--    setTimeout(function () {--}}
            {{--        input.val("{{ $time_water }}");--}}
            {{--    }, 100);--}}
            {{--    @endif--}}
            {{--}--}}

            // $(document).ready(function () {
            //     initWaterTimePicker();
            // });
            //
            // document.addEventListener('livewire:load', function () {
            //
            //     Livewire.hook('message.processed', (message, component) => {
            //         initWaterTimePicker();
            //     });
            //
            // });
        </script>

    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت تعمیرات
            {{$piece_name?$piece_name->Name:''}}
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @if (session()->has('error'))
                <div class="col-span-6 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif

                <div class="col-span-6 sm:col-span-2">
                    <x-label for="task_type_id" value="نوع فعالیت"/>
                    <select wire:model.lazy="task_type_id"  id="task_type_id" class="form-input rounded-md shadow-sm mt-1 block w-full" name="activity_type" onchange="showSubOptions()">
                        <option value="">انتخاب کنید</option>
                        @foreach($tasks_type as $tas_type)
                        <option value="{{$tas_type->id}}">{{$tas_type->name}}</option>
                        @endforeach
                    </select>
                    <x-input-error for="task_type_id" class="mt-2"/>
                </div>

                @if($tasks_item)
                <!-- انواع کود -->
                <div id="fertilizer_options" class="col-span-6 sm:col-span-2 ">
                    <x-label for="task_item_id" value="نوع "/>
                    <select  wire:model.lazy="task_item_id" id="task_item_id" class="form-input rounded-md shadow-sm mt-1 block w-full">
                        <option value="">انتخاب کنید</option>
                        @foreach($tasks_item as $tas_item)
                            <option value="{{$tas_item->id}}">{{$tas_item->name}}</option>
                        @endforeach
                    </select>
                    <x-input-error for="task_item_id" class="mt-2"/>
                </div>

                @if($task_type_id==1||$task_type_id==2)

                        <!-- مصرف نهاده -->
                        <div  class="col-span-6 sm:col-span-4" >
                            <x-label for="consumption_amount" value="مصرف نهاده(کیلوگرم / لیتر)"/>
                            <div class="flex items-center gap-2 mt-1">
                                <x-input id="consumption_amount" type="number" min="0" class="block w-full" wire:model.lazy="consumption_amount" />
                            </div>
                            <x-input-error for="consumption_amount" class="mt-2"/>
                        </div>
                        <div  class="col-span-6 sm:col-span-2" ></div>
                    @endif

                @if($task_type_id==3)
                        <div  class="col-span-6 sm:col-span-3" ></div>

                        <!-- ساعت آبیاری  -->
                        <div id="irrigation_options" class="col-span-6 sm:col-span-2">
                            <x-label for="time_water_hour" value="مدت زمان آبیاری (ساعت)"/>
                            <x-input  id="time_water_hour" min="0" type="number" class="mt-1 block w-full" wire:model.lazy="time_water_hour" placeholder=" ساعات آبیاری را وارد کنید"/>
                            <x-input-error for="time_water_hour" class="mt-2"/>
                        </div>
                        <div id="irrigation_options" class="col-span-6 sm:col-span-2">
                            <x-label for="time_water_minute" value="مدت زمان آبیاری (دقیقه)"/>
                            <x-input  id="time_water_minute" max="59" min="0" type="number" class="mt-1 block w-full" wire:model.lazy="time_water_minute" placeholder=" دقیقه آبیاری را وارد کنید"/>
                            <x-input-error for="time_water_minute" class="mt-2"/>
                        </div>

                    @endif

                @else
                    <div  class="col-span-6 sm:col-span-4" ></div>
                @endif


            <div class="col-span-6 sm:col-span-4"  >
                <x-label for="title" value="عنوان تعمیرات باغ"/>
                <x-textarea rows="1" id="title" class="mt-1 block w-full" wire:model.lazy="title"/>
                <x-input-error for="title" class="mt-2"/>
            </div>

                <div class="col-span-6 sm:col-span-4">

                    <x-label for="repetition" value="بازه زمانی تکرار:"/>
                    <select id="repetition" class="form-input rounded-md shadow-sm mt-1 block w-full"
                            wire:model.lazy="repetition">
                        <option value="">انتخاب کنید</option>
                        <option value="30">ماهانه</option>
                        <option value="365">سالانه</option>
                    </select>

                </div>

                <div class="col-span-6 sm:col-span-2"></div>

                <div class="col-span-6 sm:col-span-2">
                    @if($month)
                        <div>
                            <x-label for="month_start" value="ماه شروع:"/>
                            <select id="month_start" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                    wire:model.lazy="month_start">
                                <option value="">انتخاب کنید</option>
                                <option value="1">فروردین</option>
                                <option value="2">اردیبهشت</option>
                                <option value="3">خرداد</option>
                                <option value="4">تیر</option>
                                <option value="5">مرداد</option>
                                <option value="6">شهریور</option>
                                <option value="7">مهر</option>
                                <option value="8">آبان</option>
                                <option value="9">آذر</option>
                                <option value="10">دی</option>
                                <option value="11">بهمن</option>
                                <option value="12">اسفند</option>
                            </select>
                        </div>
                    @endif
                </div>

                <div class="col-span-6 sm:col-span-2">
                    <div>
                        <x-label for="day_start" value="روز شروع:"/>
                        <select id="day_start" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                wire:model.lazy="day_start">
                            <option value="">انتخاب کنید</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14">14</option>
                            <option value="15">15</option>
                            <option value="16">16</option>
                            <option value="17">17</option>
                            <option value="18">18</option>
                            <option value="19">19</option>
                            <option value="20">20</option>
                            <option value="21">21</option>
                            <option value="22">22</option>
                            <option value="23">23</option>
                            <option value="24">24</option>
                            <option value="25">25</option>
                            <option value="26">26</option>
                            <option value="27">27</option>
                            <option value="28">28</option>
                            <option value="29">29</option>
                            <option value="30">30</option>
                            <option value="31">31</option>
                        </select>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-2"></div>
                <div class="col-span-6 sm:col-span-2">
                    @if($month)
                        <div>
                            <x-label for="month_end" value="ماه پایان:"/>
                            <select id="month_end" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                    wire:model.lazy="month_end">
                                <option value="">انتخاب کنید</option>
                                <option value="1">فروردین</option>
                                <option value="2">اردیبهشت</option>
                                <option value="3">خرداد</option>
                                <option value="4">تیر</option>
                                <option value="5">مرداد</option>
                                <option value="6">شهریور</option>
                                <option value="7">مهر</option>
                                <option value="8">آبان</option>
                                <option value="9">آذر</option>
                                <option value="10">دی</option>
                                <option value="11">بهمن</option>
                                <option value="12">اسفند</option>
                            </select>
                        </div>
                    @endif
                </div>

                <div class="col-span-6 sm:col-span-2">
                    <div>
                        <x-label for="day_end" value="روز پایان:"/>
                        <select id="day_end" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                wire:model.lazy="day_end">
                            <option value="">انتخاب کنید</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14">14</option>
                            <option value="15">15</option>
                            <option value="16">16</option>
                            <option value="17">17</option>
                            <option value="18">18</option>
                            <option value="19">19</option>
                            <option value="20">20</option>
                            <option value="21">21</option>
                            <option value="22">22</option>
                            <option value="23">23</option>
                            <option value="24">24</option>
                            <option value="25">25</option>
                            <option value="26">26</option>
                            <option value="27">27</option>
                            <option value="28">28</option>
                            <option value="29">29</option>
                            <option value="30">30</option>
                            <option value="31">31</option>
                        </select>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-2"></div>
                <div class="col-span-6 sm:col-span-2">
                    <div >
                        <x-label id="unit_price" for="unit_price" value="قیمت واحد(تومان)"/>

                        <x-input id="unit_price" type="number" class="mt-1 block w-full"  wire:model.lazy="unit_price"/>
                        <x-input-error for="unit_price" class="mt-2"/>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-2">
                    <div>

                        <x-label for="total_price" value="قیمت کل(تومان)"/>
                        <x-input id="total_price" type="number" class="mt-1 block w-full" wire:model.lazy="total_price"/>
                        <x-input-error for="total_price" class="mt-2"/>

                    </div>
                </div>
                <div class="col-span-6 sm:col-span-4">
                <div class="relative  border-gray-200" x-data="{selected:null}">
                    <div class="w-100 xl:grid lg:grid-cols-1  xl:gap-4">
                        <div class="my-3">
                            <div class="cursor-pointer text-left" @click="selected !== 4 ? selected = 4 : selected = null">
                                <div class=" text-center">
                                    <div class="flex justify-start text-blue-600">
                                        <x-icons.plus class="w-7 h-7 "/>
                                        <h3 class="text-base">
                                            افزودن جزئیات
                                        </h3>
                                    </div>
                                </div>
                            </div>

                            <div class="relative  overflow-hidden   transition-all max-h-0 duration-700" style="" x-ref="container4" x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">

                                <div class="p-2">
                                    <x-label for="description" value="جزئیات"/>
                                    <x-textarea rows="3" id="description" class="mt-1 block w-full" wire:model.lazy="description"/>
                                    <x-input-error for="description" class="mt-2"/>
                                </div>
                            </div>
                        </div>


                    </div>


                </div>
            </div>
{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <div class="relative border-gray-200" x-data="{selected:null}">--}}
{{--                        <div class="w-100 xl:grid lg:grid-cols-1 xl:gap-4">--}}
{{--                            <div class="my-3">--}}
{{--                                <div class="cursor-pointer text-left" @click="selected !== 5 ? selected = 5 : selected = null">--}}
{{--                                    <div class="text-center">--}}
{{--                                        <div class="flex justify-start text-blue-600">--}}
{{--                                            <x-icons.plus class="w-7 h-7 "/>--}}
{{--                                            <h3 class="text-base">افزودن قیمت</h3>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="relative overflow-hidden transition-all max-h-0 duration-700" style="" x-ref="container5" x-bind:style="selected == 5 ? 'max-height: ' + $refs.container5.scrollHeight + 'px' : ''">--}}
{{--                                    <div class="p-2">--}}
{{--                                        <x-label id="unit_price" for="unit_price" value="قیمت واحد(تومان)"/>--}}

{{--                                        <x-input id="unit_price" type="number" class="mt-1 block w-full"  wire:model.lazy="unit_price"/>--}}
{{--                                        <x-input-error for="unit_price" class="mt-2"/>--}}
{{--                                    </div>--}}
{{--                                    <div class="p-2">--}}
{{--                                        <x-label for="total_price" value="قیمت کل(تومان)"/>--}}
{{--                                        <x-input id="total_price" type="number" class="mt-1 block w-full" wire:model.lazy="total_price"/>--}}
{{--                                        <x-input-error for="total_price" class="mt-2"/>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}


                <div class="col-span-6 sm:col-span-4">
{{--                <div class="relative border-gray-200" x-data="{selected:null}">--}}
{{--                    <div class="w-100 xl:grid lg:grid-cols-1  xl:gap-4">--}}
{{--                        <div class="my-3">--}}
{{--                            <div class="cursor-pointer text-left" @click="selected !== 5 ? selected = 5 : selected = null">--}}
{{--                                <div class=" text-center">--}}
{{--                                    <div class="flex justify-start text-blue-600">--}}
{{--                                        <x-icons.plus class="w-7 h-7 "/>--}}
{{--                                        <h3 class="text-base">--}}
{{--                                            تکرار کار--}}
{{--                                        </h3>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="relative  overflow-hidden   transition-all max-h-0 duration-700" style="" x-ref="container4" x-bind:style="selected == 5 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">--}}
{{--                                <div class="p-6">--}}
{{--                                    <x-label for="repetition" value="بازه زمانی تکرار"/>--}}
{{--                                    <select id="repetition" class="form-input rounded-md shadow-sm mt-1 block w-full"--}}
{{--                                            wire:model.lazy="repetition">--}}
{{--                                        <option value="">انتخاب کنید</option>--}}
{{--                                        <option value="30">ماهانه</option>--}}
{{--                                        <option value="365">سالانه</option>--}}
{{--                                    </select>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}


{{--                    </div>--}}


{{--                </div>--}}
            </div>



        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2 bg-green-600">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>
</div>
