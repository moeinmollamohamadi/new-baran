<div>
    {{--    @push('head')--}}
    {{--        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>--}}
    {{--        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>--}}
    {{--        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>--}}
    {{--        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">--}}
    {{--    @endpush--}}

    {{--    @push('scripts')--}}
    {{--        <script>--}}
    {{--            $(document).ready(function() {--}}
    {{--                $("#start_date").pDatepicker({--}}
    {{--                    format: 'YYYY/MM/DD',--}}
    {{--                    initialValueType: 'gregorian',--}}
    {{--                    onSelect: function(unix){--}}
    {{--                        livewire.emit('setStartDate', unix);--}}
    {{--                    }--}}
    {{--                });--}}
    {{--                $("#end_date").pDatepicker({--}}
    {{--                    format: 'YYYY/MM/DD',--}}
    {{--                    initialValueType: 'gregorian',--}}
    {{--                    onSelect: function(unix){--}}
    {{--                        livewire.emit('setEndDate', unix);--}}
    {{--                    }--}}
    {{--                });--}}
    {{--            });--}}
    {{--        </script>--}}

    {{--    @endpush--}}

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت عملیات باغبانی

        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @if (session()->has('error'))
                <div class="col-span-6 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif



            <div class="col-span-6 sm:col-span-4"  >
                <x-label for="title" value="عنوان "/>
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

            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <x-label for="start_date" value="زمان شروع"/>--}}
            {{--                <x-input id="start_date" type="text"--}}
            {{--                         class="mt-1 block w-full border-gray-400" wire:ignore value=""/>--}}
            {{--                <x-input-error for="start_date" class="mt-2"/>--}}
            {{--            </div>--}}

            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <x-label for="end_date" value="زمان پایان"/>--}}
            {{--                <x-input id="end_date" type="text"--}}
            {{--                         class="mt-1 block w-full border-gray-400" wire:ignore value=""/>--}}
            {{--                <x-input-error for="end_date" class="mt-2"/>--}}
            {{--            </div>--}}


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
