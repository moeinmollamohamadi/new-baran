<div>
    <x-form-section submit="store">

        @push('scripts')
            <script src="{{ url('js/UTMLatLngFront.js') }}"></script>
            <script async defer
                    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAEqSfLXYO0QDIkyFA3UowAOXZiBlX5z5c&callback=showMap"></script>
            <x-map-scripts/>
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

        <x-slot name="form">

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
                <div wire:ignore id="map" class="z-0 overflow-hidden rounded" style="height: 60vh;">نقشه!
                </div>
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
