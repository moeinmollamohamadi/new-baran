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
                $("#abiari_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setAbiariDate', unix);
                    },
                });
                $("#abiari_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setAbiariTime', unix);
                    },
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">

        <x-slot name="title">
            ثبت نفقه جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="hid" value="انتخاب چاه"/>
                <select id="hid" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model.lazy="hid">
                    @foreach($holes as $hole)
                        <option value="{{ $hole->id }}">
                            {{$hole->id}}
                            -
                            چاه
                            {{ $hole->Name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error for="hid" class="mt-2"/>
            </div>

            <hr class="col-span-6 sm:col-span-4">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="title" value="عنوان"/>
                <x-input id="title" type="text" class="mt-1 block w-full border-gray-400" wire:model.lazy="title"/>
                <x-input-error for="title" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sum_price" value="مبلغ کل(تومان):"/>
                <x-input id="sum_price" type="number" class="mt-1 block w-full border-gray-400"
                         wire:model.lazy="sum_price"/>
                <x-input-error for="sum_price" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <div class="relative  border-gray-200" x-data="{selected:null}">
                    <div class="w-100 xl:grid lg:grid-cols-1  xl:gap-4">
                        <div class="my-3">
                            <div class="cursor-pointer text-left"
                                 @click="selected !== 4 ? selected = 4 : selected = null">
                                <div class=" text-center">
                                    <div class="flex justify-start text-blue-600">
                                        <x-icons.plus class="w-7 h-7 "/>
                                        <h3 class="text-base">
                                            افزودن جزئیات
                                        </h3>
                                    </div>
                                </div>
                            </div>

                            <div class="relative  overflow-hidden   transition-all max-h-0 duration-700" style=""
                                 x-ref="container4"
                                 x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">

                                <div class="p-2">
                                    <x-label for="description" value="جزئیات"/>
                                    <x-textarea rows="3" id="description" class="mt-1 block w-full"
                                                wire:model.lazy="description"/>
                                    <x-input-error for="description" class="mt-2"/>
                                </div>
                            </div>
                        </div>


                    </div>


                </div>
            </div>


        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2" wire:loading.attr="disabled">
                ذخیره
            </x-button>
        </x-slot>

    </x-form-section>

</div>
