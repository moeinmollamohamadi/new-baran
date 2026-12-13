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
            ویرایش دستگاه رطوبت خاک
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
                <x-label for="piece_id" value="باغ"/>
                <select id="piece_id" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="piece_id">
                    <option value="0">انتخاب کنید</option>
                    @if($pieces)
                        @foreach($pieces as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->Name }}
                            </option>
                        @endforeach
                    @endif
                </select>
                <x-input-error for="piece_id" class="mt-2"/>
            </div>


            <div class="col-span-3 sm:col-span-3">
                <x-label for="name" value="عنوان رطوبت سنج خاک"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                <x-input-error for="name" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="serial_number" value="سریال دستگاه"/>
                <x-input id="serial_number" type="text" class="mt-1 block w-full" wire:model.lazy="serial_number"/>
                <x-input-error for="serial_number" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="birthday" value="تاریخ نصب"/>
                <x-input wire:ignore type="text" id="birthday" class="mt-1 block w-full" value="{{ $birthday }}"/>
                <x-input-error for="birthday" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="type" value="نوع دستگاه"/>
                <select id="type" class="form-input rounded-md shadow-sm mt-1 block w-full" wire:model="type">
                    @foreach($dev_types as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="type" class="mt-2"/>
            </div>

            @if($type_name == 'kav.8.1.2')
                <div class="col-span-3 sm:col-span-3">
                    <x-label for="sim_number" value="شماره سیم کارت"/>
                    <x-input id="sim_number" type="text" class="mt-1 block w-full" wire:model.lazy="sim_number"/>
                    <x-input-error for="sim_number" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="sim_charge" value="شارژ سیم کارت"/>
                    <x-input id="sim_charge" type="number" class="mt-1 block w-full" wire:model.lazy="sim_charge"/>
                    <x-input-error for="sim_charge" class="mt-2"/>
                </div>

                <div class="col-span-6 sm:col-span-6">
                    <x-label for="startup" value="وضعیت راه اندازی"/>
                    <div class="grid grid-cols-2 mb-3 gap-2">
                        <label class="inline-flex items-center mt-3">
                            <input wire:model.lazy="startup" name="startup" type="radio" class="form-radio h-5 w-5"
                                   value="1"><span class="mr-2">راه اندازی شده</span>
                        </label>
                        <label class="inline-flex items-center mt-3">
                            <input wire:model.lazy="startup" name="startup" type="radio" class="form-radio h-5 w-5"
                                   value="0"><span class="mr-2">راه اندازی نشده</span>
                        </label>
                    </div>
                </div>
            @endif

            @if($type_name == 'kav.8.1.1')
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="config" value="وضعیت کانفیگ"/>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="inline-flex items-center mt-3">
                            <input wire:model.lazy="config" name="config" type="radio" class="form-radio h-5 w-5" value="1"><span
                                    class="mr-2">کانفیگ شده</span>
                        </label>
                        <label class="inline-flex items-center mt-3">
                            <input wire:model.lazy="config" name="config" type="radio" class="form-radio h-5 w-5" value="0"><span
                                    class="mr-2">کانفیگ نشده</span>
                        </label>
                    </div>
                </div>
            @endif



            <div class="col-span-6 sm:col-span-4">
                <x-label for="config" value="وضعیت vip"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="vip" name="vip" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">vip نیست</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="vip" name="vip" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">vip هست</span>
                    </label>
                </div>
            </div>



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