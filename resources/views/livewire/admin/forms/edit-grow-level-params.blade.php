<div>
    <x-form-section submit="store">
        <x-slot name="title">
            ویرایش پارامتر های مرحله رشد
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.title" value="عنوان"/>
                <x-input type="text" id="level.title" class="mt-1 block w-full" wire:model.lazy="level.title"/>
                <x-input-error for="level.title" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.gdd" value="GDD"/>
                <x-input type="number" step="0.001" id="level.gdd" class="mt-1 block w-full"
                         wire:model.lazy="level.gdd"/>
                <x-input-error for="level.gdd" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.kc" value="KC"/>
                <x-input type="number" step="0.001" id="level.kc" class="mt-1 block w-full" wire:model.lazy="level.kc"/>
                <x-input-error for="level.kc" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.garmazadegi_temp" value="دمای گرمازدگی"/>
                <x-input type="number" step="0.001" id="level.garmazadegi_temp" class="mt-1 block w-full"
                         wire:model.lazy="level.garmazadegi_temp"/>
                <x-input-error for="level.garmazadegi_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.sarmazadegi_temp" value="دمای سرمازگی"/>
                <x-input type="number" step="0.001" id="level.دمای سرمازگی" class="mt-1 block w-full"
                         wire:model.lazy="level.sarmazadegi_temp"/>
                <x-input-error for="level.sarmazadegi_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.sarmazadegi_10_temp" value="دمای سرمازگی 10٪"/>
                <x-input type="number" step="0.001" id="level.دمای سرمازگی" class="mt-1 block w-full"
                         wire:model.lazy="level.sarmazadegi_10_temp"/>
                <x-input-error for="level.sarmazadegi_10_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.sarmazadegi_70_temp" value="دمای سرمازگی 70٪"/>
                <x-input type="number" step="0.001" id="level.دمای سرمازگی" class="mt-1 block w-full"
                         wire:model.lazy="level.sarmazadegi_70_temp"/>
                <x-input-error for="level.sarmazadegi_70_temp" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.wind_max" value="حداکثر باد"/>
                <x-input type="number" step="0.001" id="level.wind_max" class="mt-1 block w-full"
                         wire:model.lazy="level.wind_max"/>
                <x-input-error for="level.wind_max" class="mt-2"/>
            </div>


            <div class="col-span-6 md:col-span-3">
                <x-label for="level.soil_rotobat_min" value="حداقل رطوبت خاک"/>
                <x-input type="number" step="0.001" id="level.soil_rotobat_min" class="mt-1 block w-full"
                         wire:model.lazy="level.soil_rotobat_min"/>
                <x-input-error for="level.soil_rotobat_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.water_need_percent" value="درصد نیاز آبی"/>
                <x-input type="number" step="0.001" id="level.water_need_percent" class="mt-1 block w-full"
                         wire:model.lazy="level.water_need_percent"/>
                <x-input-error for="level.water_need_percent" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.light_max" value="حداکثر نور"/>
                <x-input type="number" step="0.001" id="level.light_max" class="mt-1 block w-full"
                         wire:model.lazy="level.light_max"/>
                <x-input-error for="level.light_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.light_min" value="حداقل نور"/>
                <x-input type="number" step="0.001" id="level.light_min" class="mt-1 block w-full"
                         wire:model.lazy="level.light_min"/>
                <x-input-error for="level.light_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.temp_fluctuation_max" value="حداکثر نوسان دما"/>
                <x-input type="number" step="0.001" id="level.temp_fluctuation_max" class="mt-1 block w-full"
                         wire:model.lazy="level.temp_fluctuation_max"/>
                <x-input-error for="level.temp_fluctuation_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.temp_fluctuation_min" value="حداقل نوسان دما"/>
                <x-input type="number" step="0.001" id="level.temp_fluctuation_min" class="mt-1 block w-full"
                         wire:model.lazy="level.temp_fluctuation_min"/>
                <x-input-error for="level.temp_fluctuation_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.rotobat_max" value="حداکثر رطوبت هوا"/>
                <x-input type="number" step="0.001" id="level.rotobat_max" class="mt-1 block w-full"
                         wire:model.lazy="level.rotobat_max"/>
                <x-input-error for="level.rotobat_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.air_rotobat_min" value="حداقل رطوبت هوا"/>
                <x-input type="number" step="0.001" id="level.air_rotobat_min" class="mt-1 block w-full"
                         wire:model.lazy="level.air_rotobat_min"/>
                <x-input-error for="level.air_rotobat_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.pressure_max" value="حداکثر فشار"/>
                <x-input type="number" step="0.001" id="level.pressure_max" class="mt-1 block w-full"
                         wire:model.lazy="level.pressure_max"/>
                <x-input-error for="level.pressure_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.pressure_min" value="حداقل فشار"/>
                <x-input type="number" step="0.001" id="level.pressure_min" class="mt-1 block w-full"
                         wire:model.lazy="level.pressure_min"/>
                <x-input-error for="level.pressure_min" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.radiation_max" value="حداکثر تشعشعات"/>
                <x-input type="number" step="0.001" id="level.radiation_max" class="mt-1 block w-full"
                         wire:model.lazy="level.radiation_max"/>
                <x-input-error for="level.radiation_max" class="mt-2"/>
            </div>

            <div class="col-span-6 md:col-span-3">
                <x-label for="level.radiation_min" value="حداقل تشعشعات"/>
                <x-input type="number" step="0.001" id="level.radiation_min" class="mt-1 block w-full"
                         wire:model.lazy="level.radiation_min"/>
                <x-input-error for="level.radiation_min" class="mt-2"/>
            </div>
            <div class="col-span-3 md:col-span-3">
                <x-label for="level.state" value="مرحله رشد"/>
                <select id="level.state" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="level.state">
                    <option value="0">انتخاب کنید</option>
                    <option value="1">مرحله اولیه</option>
                    <option value="2">مرحله توسعه</option>
                    <option value="3">مرحله میانی</option>
                    <option value="4">مرحله پایانی</option>
                </select>
                <x-input-error for="level.state" class="mt-2"/>
            </div>


            <div class="col-span-6 md:col-span-3">
                <label
                        class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                    <input type="checkbox"
                           wire:model.lazy="level.is_harvest"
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
