<div>

    @push('scripts')
        <script>

        </script>
    @endpush

    <div>
        <div class="">

            <x-section-title>
                <x-slot name="title">دریافت خروجی etc
                    ایستگاه

                    {{$hole->Name}}

                </x-slot>

                <x-slot name="description">

                </x-slot>

            </x-section-title>


            <div class="mt-5 md:mt-0 md:col-span-2 md:col-start-1">


                <div class="shadow overflow-hidden sm:rounded-md">
                    <div class="px-4 py-5 bg-white sm:p-6">
                        <div class="grid grid-cols-6 gap-4">

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="year" value="سال"/>
                                <x-input id="year" type="number" class="mt-1 block w-full" wire:model.lazy="year"/>
                                <x-input-error for="year" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="month" value="ماه"/>
                                <select
                                        wire:model.lazy="month"
                                        name="month"
                                        id="month"
                                        class="form-input rounded-md shadow-sm mt-1 block w-full"
                                >
                                    <option value="1">1 - فروردین</option>
                                    <option value="2">2 - اردیبهشت</option>
                                    <option value="3">3 - خرداد</option>
                                    <option value="4">4 - تیر</option>
                                    <option value="5">5 - مرداد</option>
                                    <option value="6">6 - شهریور</option>
                                    <option value="7">7 - مهر</option>
                                    <option value="8">8 - آبان</option>
                                    <option value="9">9 - آذر</option>
                                    <option value="10">10 - دی</option>
                                    <option value="11">11 - بهمن</option>
                                    <option value="12">12 - اسفند</option>
                                </select>
                                <x-input-error for="month" class="mt-2"/>
                            </div>


                        </div>
                    </div>


                    <div class="flex items-center justify-end px-4 py-3 bg-white text-right sm:px-6">

                        <x-action-message class="ml-3" on="exported">
                            تولید شد.
                        </x-action-message>

                        <x-button wire:target="export()" wire:click="export()" class="p-2 mx-2" color="blue">
                            مشاهده خروجی
                        </x-button>


                        <x-button wire:target="download()" wire:click="download()" class="p-2" color="green">
                            دریافت
                        </x-button>


                    </div>

                    <div class="p-6 bg-white">

                        @if(isset($data_etc))


                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی etc از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{Verta::createJalaliDate($year, $month, 1)->format('Y/m/d')}}
                        </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{Verta::createJalaliDate($year, $month, 30)->format('Y/m/d')}}


                        </span>
                                برای باغ
                                <span class="text-green-600 inline-block" >
                                        {{$piece->Name}}
                                    </span>
                                بامساحت
                                <span class="text-green-600 inline-block" >
                                       {{$piece->area}}
                                        مترمربع
                                    </span>


                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        kc
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        etc0
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        etc
                                    </th>

                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        etcf
                                    </th>

                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        sumetc
                                    </th>

                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        نیازآبی
                                    </th>

                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ
                                        (شمسی)

                                    </th>

{{--                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                        تاریخ--}}
{{--                                        (میلادی)--}}
{{--                                    </th>--}}
                                </tr>
                                </thead>
                                <tbody>

                                @php
                                    $etzsum=0
                                @endphp

                                @foreach($data_etc as $key => $etc)
                                    @php
                                        $etzsum+=round($etc['etc']*$etc['area'], 1)
                                    @endphp
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">

                                            {{$etc['kc']}}

                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">


                                            {{round($etc['etc']/$etc['kc'], 1)}}

                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">

                                            {{$etc['etc']}}

                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">

                                            {{round($etc['etc']*$etc['area'], 1)}}

                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">

                                            {{round($etzsum, 1)}}

                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">

                                            @php
                                                $water_need = \Kavoshgaran\Services\WaterNeedRepository::niazText($piece, $etc['date_g']);

                                                @endphp
                                            {{$water_need}}

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{$etc['date_j']}}

                                            </p>

                                        </td>
{{--                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}

{{--                                            <p class="text-center font-bold" style="direction: ltr;">--}}
{{--                                                {{$etc['date_g']}}--}}

{{--                                            </p>--}}

{{--                                        </td>--}}
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>





                        @endif


                    </div>

                </div>

            </div>

        </div>
    </div>

</div>


{{--        <x-form-section submit="">--}}

{{--            <x-slot name="title">--}}
{{--                خروجی etc--}}
{{--            </x-slot>--}}

{{--            <x-slot name="description">--}}

{{--            </x-slot>--}}

{{--            <x-slot name="form">--}}

{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <x-label for="year" value="سال"/>--}}
{{--                    <x-input id="year" type="number" class="mt-1 block w-full" wire:model.lazy="year"/>--}}
{{--                    <x-input-error for="year" class="mt-2"/>--}}
{{--                </div>--}}

{{--                <div class="col-span-6 sm:col-span-4">--}}
{{--                    <x-label for="month" value="ماه"/>--}}
{{--                    <select--}}
{{--                            wire:model.lazy="month"--}}
{{--                            name="month"--}}
{{--                            id="month"--}}
{{--                            class="form-input rounded-md shadow-sm mt-1 block w-full"--}}
{{--                    >--}}
{{--                        <option value="1">1 - فروردین</option>--}}
{{--                        <option value="2">2 - اردیبهشت</option>--}}
{{--                        <option value="3">3 - خرداد</option>--}}
{{--                        <option value="4">4 - تیر</option>--}}
{{--                        <option value="5">5 - مرداد</option>--}}
{{--                        <option value="6">6 - شهریور</option>--}}
{{--                        <option value="7">7 - مهر</option>--}}
{{--                        <option value="8">8 - آبان</option>--}}
{{--                        <option value="9">9 - آذر</option>--}}
{{--                        <option value="10">10 - دی</option>--}}
{{--                        <option value="11">11 - بهمن</option>--}}
{{--                        <option value="12">12 - اسفند</option>--}}
{{--                    </select>--}}
{{--                    <x-input-error for="month" class="mt-2"/>--}}
{{--                </div>--}}

{{--            </x-slot>--}}

{{--            <x-slot name="actions">--}}

{{--                <x-action-message class="ml-3" on="exported">--}}
{{--                    تولید شد.--}}
{{--                </x-action-message>--}}

{{--                <x-button wire:click=export()" class="p-2" color="green">--}}
{{--                    تولید--}}
{{--                </x-button>--}}
{{--                <x-button wire:click=download()" class="p-2" color="green">--}}

{{--                    دریافت--}}
{{--                </x-button>--}}


{{--            </x-slot>--}}


{{--        </x-form-section>--}}
{{--        <div class="md:grid md:grid-cols-3 md:gap-6">--}}
{{--            <div class="p-6 bg-white">--}}

{{--                @if(isset($data_etc))--}}


{{--                    <h3 class="text-md my-4 text-center font-bold">--}}
{{--                        نمایش خروجی etc از تاریخ--}}
{{--                        <span class="text-pink-600 inline-block" style="direction: ltr;">--}}
{{--                                        {{Verta::createJalaliDate($year, $month, 1)->format('Y/m/d')}}--}}
{{--                        </span>--}}
{{--                        تا--}}
{{--                        <span class="text-pink-600 inline-block" style="direction: ltr;">--}}
{{--                                    {{Verta::createJalaliDate($year, $month, 30)->format('Y/m/d')}}--}}
{{--                        </span>--}}

{{--                    </h3>--}}
{{--                    <table class="min-w-full">--}}
{{--                        <thead class="border-b">--}}
{{--                        <tr>--}}
{{--                            <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                #--}}
{{--                            </th>--}}
{{--                            <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                etc--}}
{{--                            </th>--}}

{{--                            <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                تاریخ--}}
{{--                                (شمسی)--}}

{{--                            </th>--}}

{{--                            <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                تاریخ--}}
{{--                                (میلادی)--}}
{{--                            </th>--}}
{{--                        </tr>--}}
{{--                        </thead>--}}
{{--                        <tbody>--}}

{{--                        @foreach($data_etc as $key => $etc)--}}
{{--                            <tr class="bg-white border-b">--}}
{{--                                <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}
{{--                                    {{$key+1}}--}}
{{--                                </td>--}}
{{--                                <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}

{{--                                    {{$etc['etc']}}--}}

{{--                                </td>--}}
{{--                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}

{{--                                    <p class="text-center font-bold" style="direction: ltr;">--}}
{{--                                        {{$etc['date_j']}}--}}

{{--                                    </p>--}}

{{--                                </td>--}}
{{--                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}

{{--                                    <p class="text-center font-bold" style="direction: ltr;">--}}
{{--                                        {{$etc['date_g']}}--}}

{{--                                    </p>--}}

{{--                                </td>--}}
{{--                            </tr>--}}
{{--                        @endforeach--}}

{{--                        </tbody>--}}
{{--                    </table>--}}





{{--                @endif--}}


{{--            </div>--}}
{{--        </div>--}}


