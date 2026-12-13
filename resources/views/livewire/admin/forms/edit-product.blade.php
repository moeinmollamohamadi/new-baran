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
            });
        </script>
    @endpush

    <x-tailwind-tab.tab>

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAdmin.products') }}"/>
            <x-tailwind-tab.button index="1">محصول</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">مراحل رشد</x-tailwind-tab.button>
        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <x-form-section submit="store">
                    <x-slot name="title">
                        ویرایش محصول
                    </x-slot>

                    <x-slot name="description">

                    </x-slot>

                    <x-slot name="form">

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="name" value="نام"/>
                            <x-input type="text" id="name" class="mt-1 block w-full" wire:model.lazy="name"/>
                            <x-input-error for="name" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="type" value="نوع"/>
                            <x-input type="text" id="type" class="mt-1 block w-full" wire:model.lazy="type"/>
                            <x-input-error for="type" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="pooki" value="آستانه پوکی"/>
                            <x-input type="number" id="pooki" class="mt-1 block w-full" wire:model.lazy="pooki"/>
                            <x-input-error for="pooki" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="rizesh" value="آستانه ریزش"/>
                            <x-input type="number" id="rizesh" class="mt-1 block w-full" wire:model.lazy="rizesh"/>
                            <x-input-error for="rizesh" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="garmazadegi" value="آستانه گرمازدگی"/>
                            <x-input type="number" id="garmazadegi" class="mt-1 block w-full"
                                     wire:model.lazy="garmazadegi"/>
                            <x-input-error for="garmazadegi" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="cool_need" value="نیاز سرمایی"/>
                            <x-input type="number" id="cool_need" class="mt-1 block w-full"
                                     wire:model.lazy="cool_need"/>
                            <x-input-error for="cool_need" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="heat_need" value="نیاز گرمایی"/>
                            <x-input type="number" id="heat_need" class="mt-1 block w-full"
                                     wire:model.lazy="heat_need"/>
                            <x-input-error for="heat_need" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="water_need" value="آب موردنیاز برای یک کیلوگرم محصول (لیتر)"/>
                            <x-input type="number" step="0.001" id="water_need" class="mt-1 block w-full"
                                     wire:model.lazy="water_need"/>
                            <x-input-error for="water_need" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="gdd_temp_base" value="دمای پایه(min) GDD"/>
                            <x-input type="number" step="0.001" id="gdd_temp_base" class="mt-1 block w-full"
                                     wire:model.lazy="gdd_temp_base"/>
                            <x-input-error for="gdd_temp_base" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="gdd_temp_limit" value="دمای حد(max) GDD"/>
                            <x-input type="number" step="0.001" id="gdd_temp_limit" class="mt-1 block w-full"
                                     wire:model.lazy="gdd_temp_limit"/>
                            <x-input-error for="gdd_temp_limit" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="start_date" value="شروع سال کشاورزی"/>
                            <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full"
                                     value="{{ $start_date }}"/>
                            <x-input-error for="start_date" class="mt-2"/>
                        </div>
                    </x-slot>

                    <x-slot name="actions">

                        <x-action-message class="ml-3 p-2" on="saved">
                            ذخیره شد.
                        </x-action-message>

                        <x-button color="green" class="p-2">
                            ذخیره
                        </x-button>
                    </x-slot>
                </x-form-section>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.show-grow-levels :product="$product"/>
            </x-tailwind-tab.content>
        </x-tailwind-tab.contents>
    </x-tailwind-tab.tab>
</div>
