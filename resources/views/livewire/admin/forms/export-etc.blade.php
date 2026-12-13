<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#start_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setStartDate', unix);
                    }
                });
                $("#end_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setEndDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <div class="md:grid md:grid-cols-3 md:gap-6">


        <x-section-title>
            <x-slot name="title">دریافت خروجی
                ETC
                ایستگاه

                {{$hole->Name}}

            </x-slot>

            <x-slot name="description">
                همکار محترم شما میتوانید خروجی داده های 60 روزگذشته رادریافت نمایید.
            </x-slot>

        </x-section-title>


        <div class="mt-5 md:mt-0 md:col-span-4 md:col-start-1">


            <div class="shadow overflow-hidden sm:rounded-md">
                <div class="px-4 py-5 bg-white sm:p-6">
                    <div class="grid grid-cols-6 gap-4">

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="start_date" value="تاریخ شروع"/>
                            <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full"
                                     value="{{ $start_date }}"/>
                            <x-input-error for="start_date" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="end_date" value="تاریخ پایان"/>
                            <x-input wire:ignore type="text" id="end_date" class="mt-1 block w-full"
                                     value="{{ $end_date }}"/>
                            <x-input-error for="end_date" class="mt-2"/>
                        </div>

                    </div>
                </div>


                <div class="flex items-center justify-end px-4 py-3 bg-white text-right sm:px-6">
                    <x-action-message class="ml-3 p-2" on="saved">
                        تولید و ارسال شد.
                    </x-action-message>

                    <x-button wire:click="print()" class="p-2 mx-2" color="blue">
                        مشاهده خروجی
                    </x-button>

                    <x-button wire:click="store()" class="p-2" color="green">
                        دریافت
                    </x-button>

                </div>

                <div class="p-6 bg-white">
                        @if(isset($datas))
                        <h3 class="text-md my-4 text-center font-bold">
                            نمایش خروجی از تاریخ
                            <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                            تا
                            <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                        </h3>
                        <table class="min-w-full">
                            <thead class="border-b">
                            <tr>
{{--                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                    #--}}
{{--                                </th>--}}
{{--                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                    تاریخ (میلادی)--}}
{{--                                </th>--}}
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    تاریخ(هجری شمسی)
                                </th>
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    waterinput
                                </th>
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    kc
                                </th>
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    etc0station
                                </th>
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    area
                                </th>
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    etc
                                </th>
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    etcfarm
                                </th>
{{--                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">--}}
{{--                                    sigmaetcfarm--}}
{{--                                </th>--}}
                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                    Σetcfarm
                                </th>

                                <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                  waterrequirement
                                </th>


                            </tr>
                            </thead>
                            <tbody>

{{--                                <?php $etcf=0 ?>--}}
{{--<!--                                --><?php //$sigmaetcfarm = 0; ?><!---->--}}
{{--                            @foreach($datas as $key => $d)--}}
{{--                                    <?php $etcf+=$d->etcf ?>--}}
{{--<!--                                    --><?php //$sigmaetcfarm += (float) ($d->etcf ?? 0); ?><!---->--}}
{{--                                <tr class="bg-white border-b">--}}
{{--                                    <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}
{{--                                        {{$key+1}}--}}
{{--                                    </td>--}}

{{--                                    <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}
{{--                                        <p class="text-center font-bold" style="direction: ltr;">--}}
{{--                                            {{$d->created_at}}--}}
{{--                                        </p>--}}

{{--                                    </td>--}}
{{--                                    <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">--}}
{{--                                        <p class="text-center font-bold" style="direction: ltr;">--}}
{{--                                            {{verta("{$d->created_at}")->format('Y/m/d H:i')}}--}}
{{--                                        </p>--}}

{{--                                    </td>--}}
{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}
{{--                                        {{ $piece->last_ab_sum ?? '-' }}--}}
{{--                                    </td>--}}

{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}

{{--                                        {{$d->kc}}--}}
{{--                                    </td>--}}
{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}

{{--                                        {{$d->et0}}--}}
{{--                                    </td>--}}
{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}
{{--                                        {{ $piece->area ?? '-' }}--}}
{{--                                    </td>--}}
{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}

{{--                                        {{$d->etc}}--}}
{{--                                    </td>--}}
{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}

{{--                                        {{$d->etcf}}--}}
{{--                                    </td>--}}
{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}
{{--                                        {{ $sigmaetcfarm }}--}}
{{--                                    </td>--}}

{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}

{{--                                        {{$etcf}}--}}
{{--                                    </td>--}}

{{--                                    <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">--}}
{{--                                        {{ $this->WaterNeed($d->created_at) }}--}}
{{--                                    </td>--}}

{{--                                </tr>--}}
{{--                            @endforeach--}}
@php
    $dailyDatas = collect($datas)
        ->groupBy(function ($d) {
            return \Carbon\Carbon::parse($d->created_at)->format('Y-m-d');
        })
        ->map(function ($items) {
            $d = clone $items->first();

            foreach (['kc', 'et0', 'etc', 'etcf'] as $field) {
                $values = $items->pluck($field)
                    ->filter(fn($value) => $value !== null && is_numeric($value));

                $d->{$field} = $values->count() > 0
                    ? $values->avg()
                    : 0;
            }

            $d->created_at = \Carbon\Carbon::parse($d->created_at)->startOfDay();

            return $d;
        });

    $etcf = 0;
@endphp

@foreach($dailyDatas as $key => $d)
    @php
        $etcf += (float) $d->etcf;
    @endphp

    <tr class="bg-white border-b">
        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
            <p class="text-center font-bold" style="direction: ltr;">
                {{ verta($d->created_at)->format('Y/m/d') }}
            </p>
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ $piece->last_ab_sum ?? '-' }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ round($d->kc, 2) }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ round($d->et0, 2) }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ $piece->area ?? '-' }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ round($d->etc, 2) }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ round($d->etcf, 2) }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ round($etcf, 2) }}
        </td>

        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
            {{ $this->WaterNeed($d->created_at) }}
        </td>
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
