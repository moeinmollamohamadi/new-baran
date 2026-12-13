<div>
    <x-form-section submit="store">
        <x-slot name="title">
            ثبت مرحله رشد جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">
            @if (session()->has('error'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif


            <div class="col-span-6 md:col-span-3">
                <x-label for="title" value="عنوان"/>
                <x-input type="text" id="title" class="mt-1 block w-full" wire:model.lazy="title"/>
                <x-input-error for="title" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="gdd" value="GDD"/>
                <x-input type="number" step="0.001" id="gdd" class="mt-1 block w-full" wire:model.lazy="gdd"/>
                <x-input-error for="gdd" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="kc" value="KC"/>
                <x-input type="number" step="0.001" id="kc" class="mt-1 block w-full" wire:model.lazy="kc"/>
                <x-input-error for="kc" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="sarmazadegi_temp" value="دمای سرمازگی"/>
                <x-input type="number" step="0.001" id="دمای سرمازگی" class="mt-1 block w-full"
                         wire:model.lazy="sarmazadegi_temp"/>
                <x-input-error for="sarmazadegi_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="garmazadegi_temp" value="دمای گرمازدگی"/>
                <x-input type="number" step="0.001" id="garmazadegi_temp" class="mt-1 block w-full"
                         wire:model.lazy="garmazadegi_temp"/>
                <x-input-error for="garmazadegi_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="sarmazadegi_10_temp" value="دمای سرمازگی 10٪"/>
                <x-input type="number" step="0.001" id="دمای سرمازگی" class="mt-1 block w-full"
                         wire:model.lazy="sarmazadegi_10_temp"/>
                <x-input-error for="sarmazadegi_10_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="sarmazadegi_70_temp" value="دمای سرمازگی 70٪"/>
                <x-input type="number" step="0.001" id="دمای سرمازگی" class="mt-1 block w-full"
                         wire:model.lazy="sarmazadegi_70_temp"/>
                <x-input-error for="sarmazadegi_70_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="wind_max" value="حداکثر باد"/>
                <x-input type="number" step="0.001" id="wind_max" class="mt-1 block w-full"
                         wire:model.lazy="wind_max"/>
                <x-input-error for="wind_max" class="mt-2"/>
            </div>


            <div class="col-span-6 md:col-span-3">
                <x-label for="soil_rotobat_min" value="حداقل رطوبت خاک"/>
                <x-input type="number" step="0.001" id="soil_rotobat_min" class="mt-1 block w-full"
                         wire:model.lazy="soil_rotobat_min"/>
                <x-input-error for="soil_rotobat_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="water_need_percent" value="درصد نیاز آبی"/>
                <x-input type="number" step="0.001" id="water_need_percent" class="mt-1 block w-full"
                         wire:model.lazy="water_need_percent"/>
                <x-input-error for="water_need_percent" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="light_max" value="حداکثر نور"/>
                <x-input type="number" step="0.001" id="light_max" class="mt-1 block w-full"
                         wire:model.lazy="light_max"/>
                <x-input-error for="light_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="light_min" value="حداقل نور"/>
                <x-input type="number" step="0.001" id="light_min" class="mt-1 block w-full"
                         wire:model.lazy="light_min"/>
                <x-input-error for="light_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="temp_fluctuation_max" value="حداکثر نوسان دما"/>
                <x-input type="number" step="0.001" id="temp_fluctuation_max" class="mt-1 block w-full"
                         wire:model.lazy="temp_fluctuation_max"/>
                <x-input-error for="temp_fluctuation_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="temp_fluctuation_min" value="حداقل نوسان دما"/>
                <x-input type="number" step="0.001" id="temp_fluctuation_min" class="mt-1 block w-full"
                         wire:model.lazy="temp_fluctuation_min"/>
                <x-input-error for="temp_fluctuation_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="rotobat_max" value="حداکثر رطوبت هوا"/>
                <x-input type="number" step="0.001" id="rotobat_max" class="mt-1 block w-full"
                         wire:model.lazy="rotobat_max"/>
                <x-input-error for="rotobat_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="air_rotobat_min" value="حداقل رطوبت هوا"/>
                <x-input type="number" step="0.001" id="air_rotobat_min" class="mt-1 block w-full"
                         wire:model.lazy="air_rotobat_min"/>
                <x-input-error for="air_rotobat_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="pressure_max" value="حداکثر فشار"/>
                <x-input type="number" step="0.001" id="pressure_max" class="mt-1 block w-full"
                         wire:model.lazy="pressure_max"/>
                <x-input-error for="pressure_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="pressure_min" value="حداقل فشار"/>
                <x-input type="number" step="0.001" id="pressure_min" class="mt-1 block w-full"
                         wire:model.lazy="pressure_min"/>
                <x-input-error for="pressure_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="radiation_max" value="حداکثر تشعشعات"/>
                <x-input type="number" step="0.001" id="radiation_max" class="mt-1 block w-full"
                         wire:model.lazy="radiation_max"/>
                <x-input-error for="radiation_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="radiation_min" value="حداقل تشعشعات"/>
                <x-input type="number" step="0.001" id="radiation_min" class="mt-1 block w-full"
                         wire:model.lazy="radiation_min"/>
                <x-input-error for="radiation_min" class="mt-2"/>
            </div>
                <div class="col-span-3 md:col-span-3">
                    <x-label for="state" value="مرحله رشد"/>
                    <select id="state" class="form-input rounded-md shadow-sm mt-1 block w-full"
                            wire:model="state">
                            <option value="0">انتخاب کنید</option>
                            <option value="1">مرحله اولیه</option>
                            <option value="2">مرحله توسعه</option>
                            <option value="3">مرحله میانی</option>
                            <option value="4">مرحله پایانی</option>
                    </select>
                    <x-input-error for="state" class="mt-2"/>
                </div>

            <div class="col-span-6 md:col-span-3">
                <label
                        class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                    <input type="checkbox"
                           wire:model.lazy="is_harvest"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                    زمان برداشت محصول می باشد
                </label>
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
</div>
