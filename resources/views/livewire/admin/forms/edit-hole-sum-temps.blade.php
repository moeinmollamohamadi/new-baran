<div>


@push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush
    @push('head')
        <style>
            .bg-blur{
                background: rgb(210 210 210 / 25%);
                box-shadow: 0 0 5px rgba(255, 255, 255, 0.6);
                backdrop-filter: blur(5px);
                -webkit-backdrop-filter: blur(5px);
            }

        </style>
        <style>

            @media (min-width: 1024px) {
                .lg-absolute{
                    position: absolute;
                    bottom: 12%;
                }
            }

            .shadow-c{
                box-shadow: 0 0 10px rgba(0,0,0,0.4);
            }
            .bg-blue-c{
                background: #007bff;
            }
            .bg-yellow-c{
                background: #ff5100;
            }
            .bg-green-c{
                background: #20bb1b;
            }
            .border-green-c{
                border-color: #20bb1b;
            }
            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }
            .eleven {
                box-shadow: 0 0 10px rgba(0,0,0,0.4);

                display: inline-block;
                color: #383b3a;
                border-radius: 5px;
                transition: transform 2000ms;

            }
            .button {
                font-weight: 500;
                color: #ffffff;
                cursor: pointer;
                border: none;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#start").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setStartDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <div class="md:grid md:grid-cols-3 md:gap-6">
        <div class="mt-5 md:mt-0 md:col-span-2 md:col-start-1">
            @if (session()->has('success'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                    {{ session('success') }}
                </div>
            @endif

            <x-global.modal id="sefr-modal-{{ $hole->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                <div class="grid gap-4">
                    <h3 class="text-1xl font-bold">
                        صفرکردن
                        مجموع دمای صفر تا هفت

                    </h3>
                    <p>
                        آیا از
                        صفرکردن
                        مجموع دمای صفر تا هفت
                        چاه

                        {{ $hole->Name }}
                        مطمعن هستید؟؟
                    </p>
                    <div>
                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                @click="hideModal('sefr-modal-{{ $hole->id }}')')">انصراف
                        </button>
                        <button class="inline text-purple-500 hover:bg-purple-200 text-center rounded p-2"
                                @click="hideModal('sefr-modal-{{ $hole->id }}')')"
                                wire:click="sefr()">
                            تایید

                        </button>
                    </div>
                </div>
            </x-global.modal>

            <button onclick="showModal('sefr-modal-{{ $hole->id }}')" class="eleven text-xs button p-2 ml-1 text-xs  bg-gray-600 mb-1" data-bs-toggle="ذخیره داده ها" title="ذخیره داده ها"  >
                صفرکردن
                مجموع دمای صفر تا هفت

            </button>
        </div>

    </div>


    <x-form-section submit="store">


        <x-slot name="form">


            <div class="col-span-6 sm:col-span-4">
                <x-tailwind-list.item>
                    <x-slot name="title">
                        {{ $hole->Name }}
                    </x-slot>
                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            {{ $hole->HoleMobile }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            <x-icons.weather icon="temperature" class="w-4 h-4 ml-1"/>
                            {{ $hole->LastTemp }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            <x-icons.weather icon="wind" class="w-4 h-4 ml-1"/>
                            {{--                            {{ $obj->current->wind_speed }}--}}
                            {{ $hole->LastWindSpeed }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            <x-icons.weather icon="humidity" class="w-4 h-4 ml-1"/>
                            {{--                            {{ $obj->current->humidity*100 }}--}}
                            {{ $hole->LastRotobat }}
                        </x-tailwind-badge.badge>
                    </x-slot>
                </x-tailwind-list.item>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="start" value="از تاریخ"/>
                <x-input wire:ignore type="text" id="start" class="mt-1 block w-full"
                         value="{{ $start_date }}"/>
                <x-input-error for="start" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sum_zero" value="مجموع دمای زیر صفر (دقیقه)"/>
                @foreach($neighbors as $n)
                    <x-button
                            wire:key="{{$loop->index}}"
                            class="p-2 mt-2 w-full" color="blue" type="button"
                            wire:click="$set('sum_zero', '{{ $n['sum_zero'] }}')">
                        #{{ $loop->index +1 }} {{ $n['name'] }}, {{ $n['place'] }}, {{$n['sum_zero']}}
                    </x-button>
                @endforeach
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-input id="sum_zero" type="number" step="1" class="mt-1 block w-full" wire:model.lazy="sum_zero"/>
                <x-input-error for="sum_zero" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sum_zero_7" value="مجموع دمای صفر تا هفت (دقیقه)"/>
                @foreach($neighbors as $n)
                    <x-button
                            wire:key="{{$loop->index}}"
                            class="p-2 mt-2 w-full" color="green" type="button"
                            wire:click="$set('sum_zero_7', '{{ $n['sum_zero_7'] }}')">
                        #{{ $loop->index +1 }} {{ $n['name'] }}, {{ $n['place'] }}, {{$n['sum_zero_7']}}
                    </x-button>
                @endforeach
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-input id="sum_zero_7" type="number" step="1" class="mt-1 block w-full" wire:model.lazy="sum_zero_7"/>
                <x-input-error for="sum_zero_7" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sum_high" value="مجموع دمای بالا (دقیقه)"/>
                @foreach($neighbors as $n)
                    <x-button
                            wire:key="{{$loop->index}}"
                            class="p-2 mt-2 w-full" color="red" type="button"
                            wire:click="$set('sum_high', '{{ $n['sum_high'] }}')">
                        #{{ $loop->index +1 }} {{ $n['name'] }}, {{ $n['place'] }}, {{$n['sum_high']}}
                    </x-button>
                @endforeach
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-input id="sum_high" type="number" step="1" class="mt-1 block w-full" wire:model.lazy="sum_high"/>
                <x-input-error for="sum_high" class="mt-2"/>
            </div>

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
