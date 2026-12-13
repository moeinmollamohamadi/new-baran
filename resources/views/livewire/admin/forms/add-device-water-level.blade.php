<div>
    <x-form-section submit="store">

        @push('head')
            <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
            <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
        @endpush

        @push('scripts')
            <script>
                $(document).ready(function () {
                    $("#birthday").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setBirthDay', unix);
                        }
                    });
                });
            </script>
        @endpush

        @push('scripts')
            @include('scripts.google.map')
            <script>

                let map = null;

                function showMap() {

                    map = createMap();

                    map.addListener('click', (event) => {

                        let lat = event.latLng.lat();
                        let lon = event.latLng.lng();

                        let obj = new UTMLatLng('WGS 84');
                        let utm = obj.convertLatLngToUtm(lat, lon, 12);

                        Livewire.emit('setHoleUtm', utm.Easting, utm.Northing, utm.ZoneLetter, utm.ZoneNumber);

                        console.log('clicked:', lat, lon, utm.Easting, utm.Northing, utm.ZoneLetter, utm.ZoneNumber);
                    });
                }

                // window.onload = function () {

                let markers = [];

                Livewire.on('reDrawMap', (data) => {

                    clearList(markers);

                    let marker = addMarker(map, data.lat, data.lon, null, null);

                    markers.push(marker);
                });

                Livewire.emit('requestDraw', '');
                // }

            </script>
        @endpush

        <x-slot name="title">
            ثبت دستگاه سطح آب استخر
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">


            <div class="col-span-6 sm:col-span-6">
                @if (session()->has('error'))
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="hole_id" value="چاه"/>
                <select id="hole_id" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="hole_id">
                    <option value="0">انتخاب کنید</option>
                    @foreach($holes as $h)
                        <option value="{{ $h->id }}">
                            {{$h->id}}
                            -
                            چاه
                            {{ $h->Name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error for="hole_id" class="mt-2"/>
            </div>


            <div class="col-span-3 sm:col-span-3">
                <x-label for="name" value=" عنوان دستگاه سطح آب:"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                <x-input-error for="name" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="number" value="شماره دستگاه:"/>
                <x-input id="number" type="text" class="mt-1 block w-full" wire:model.lazy="number"/>
                <x-input-error for="number" class="mt-2"/>
            </div>


            <div class="col-span-3 sm:col-span-3">
                <x-label for="date" value="تاریخ نصب:"/>
                <x-input wire:ignore type="text" id="date" class="mt-1 block w-full" value="{{ $birthday }}"/>
                <x-input-error for="date" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="distance" value="فاصله سنسورتا لبه استخر(سانتی متر):"/>
                <x-input id="distance" step=0.01 type="number" class="mt-1 block w-full" wire:model="distance"/>
                <x-input-error for="distance" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="sim_number" value="شماره سیم کارت:"/>
                <x-input id="sim_number" type="number" class="mt-1 block w-full" wire:model="sim_number"/>
                <x-input-error for="sim_number" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="sim_charge" value="شارژ سیمکارت:"/>
                <x-input id="sim_charge" type="text" class="mt-1 block w-full" wire:model="sim_charge"/>
                <x-input-error for="sim_charge" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="type" value="شکل استخر :"/>
                <select id="type" class="form-input rounded-md shadow-sm mt-1 block w-full" wire:model="type">
                        <option value="">انتخاب کنید</option>
                        <option value="1">مستطیل</option>
                        <option value="2">ذورنقه</option>
                </select>
                <x-input-error for="type" class="mt-2"/>
            </div>
            @if($type)
                <div class="border border-blue-600 border-dashed rounded p-1 col-span-6 bg-blue-50 grid grid-cols-6 gap-2">
                    @if($type == '1')

                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="length" value="طول(متر):"/>
                            <x-input id="length" type="number" step=0.01 class="mt-1 block w-full" wire:model="length"/>
                            <x-input-error for="length" class="mt-2"/>
                        </div>

                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="width" value="عرض(متر):"/>
                            <x-input id="width" type="number" step=0.01 class="mt-1 block w-full" wire:model="width"/>
                            <x-input-error for="width" class="mt-2"/>
                        </div>

                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="depth" value="عمق(متر):"/>
                            <x-input id="depth" type="number" step=0.01 class="mt-1 block w-full" wire:model="depth"/>
                            <x-input-error for="depth" class="mt-2"/>
                        </div>
                    @elseif($type == '2')
                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="big_length" value="طول بالای استخر(متر) :"/>
                            <x-input id="big_length" step=0.01 type="number" class="mt-1 block w-full" wire:model="big_length"/>
                            <x-input-error for="big_length" class="mt-2"/>
                        </div>
                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="big_width" value="عرض  بالای استخر (متر):"/>
                            <x-input id="big_width" step=0.01 type="number" class="mt-1 block w-full" wire:model="big_width"/>
                            <x-input-error for="big_width" class="mt-2"/>
                        </div>
                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="small_width" value="عرض  پایین استخر(متر) :"/>
                            <x-input id="small_width" step=0.01 type="number" class="mt-1 block w-full" wire:model="small_width"/>
                            <x-input-error for="small_width" class="mt-2"/>
                        </div>
                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="small_length" value="طول  پایین استخر(متر) :"/>
                            <x-input id="small_length" step=0.01 type="number" class="mt-1 block w-full" wire:model="small_length"/>
                            <x-input-error for="small_length" class="mt-2"/>
                        </div>
                        <div class="col-span-3 sm:col-span-3">
                            <x-label for="depth" value="عمق(متر):"/>
                            <x-input id="depth" step=0.01 type="number" class="mt-1 block w-full" wire:model="depth"/>
                            <x-input-error for="depth" class="mt-2"/>
                        </div>

                    @endif
                </div>
            @endif





            <div class="col-span-6 gap-1 grid grid-cols-1 md:grid-cols-4">
                <div>
                    <x-label class="w-full" for="zl" value="UTM Zone letter"/>
                    <x-input id="zl" type="text" class="block w-full" wire:model.lazy="zl"/>
                    <x-input-error for="zl" class="mt-2"/>
                </div>
                <div>
                    <x-label class="w-full" for="zn" value="number"/>
                    <x-input id="zn" type="number" class="block w-full" wire:model.lazy="zn"/>
                    <x-input-error for="zn" class="mt-2"/>
                </div>
                <div>
                    <x-label class="w-full" for="y" value="y"/>
                    <x-input id="y" type="number" class="block w-full" wire:model.lazy="y"/>
                    <x-input-error for="y" class="mt-2"/>
                </div>
                <div>
                    <x-label class="w-full" for="x" value="x"/>
                    <x-input id="x" type="number" class="block w-full" wire:model.lazy="x"/>
                    <x-input-error for="x" class="mt-2"/>
                </div>
            </div>

            <div class="col-span-6">
                <div wire:ignore id="map" class="z-0 overflow-hidden rounded" style="height: 60vh;">نقشه!</div>
            </div>

            <div class="col-span-6 sm:col-span-6">
                <x-label for="place" value="مکان"/>
                <x-textarea id="place" type="text" class="mt-1 block w-full" wire:model.lazy="place"/>
                <x-input-error for="place" class="mt-2"/>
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
