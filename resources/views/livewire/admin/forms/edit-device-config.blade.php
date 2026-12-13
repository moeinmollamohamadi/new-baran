<div wire:poll.9s>

    {{--
        <x-form-section class="mt-2" submit="refresh">

            <x-slot name="form">
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="refresh" value="درخواست بروز رسانی"/>
                </div>
            </x-slot>

            <x-slot name="actions">

                <x-action-message class="ml-3" on="refresh_sent">
                    ارسال شد.
                </x-action-message>

                <x-button class="p-2">
                    بروز رسانی
                </x-button>
            </x-slot>

        </x-form-section>

        <x-form-section class="mt-2" submit="reset_factory">

            <x-slot name="form">
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="reset_factory" value="درخواست ریست کارخانه"/>
                </div>
            </x-slot>

            <x-slot name="actions">

                <x-action-message class="ml-3" on="reset_factory_sent">
                    ارسال شد.
                </x-action-message>

                <x-button class="p-2">
                    ریست کارخانه
                </x-button>
            </x-slot>

        </x-form-section>
    --}}

    <x-form-section class="mt-2" submit="setTime">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_time" value="تاریخ و ساعت"/>
                <x-input disabled id="cfg_time" type="text" class="mt-1 block w-full" wire:model="cfg_time"/>
                <x-input-error for="cfg_time" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getTimeConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="time_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setSahrayi">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_sahrayi" value="شماره صحرایی"/>
                <x-input disabled id="cfg_sahrayi" type="text" class="mt-1 block w-full" wire:model="cfg_sahrayi"/>
                <x-input-error for="cfg_sahrayi" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getSahrayiConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="sahrayi_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setHole">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_hole" value="نام چاه"/>
                <x-input id="cfg_hole" type="text" class="mt-1 block w-full" wire:model="cfg_hole"/>
                <x-input-error for="cfg_hole" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getHoleConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="hole_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setGiah">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_giah" value="نام گیاه"/>
                <x-input id="cfg_giah" type="text" class="mt-1 block w-full" wire:model="cfg_giah"/>
                <x-input-error for="cfg_giah" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getGiahConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="giah_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setSimChargeMin">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_min_sim_charge" value="حداقل شارژ باتری"/>
                <x-input id="cfg_min_sim_charge" type="number" class="mt-1 block w-full"
                         wire:model="cfg_min_sim_charge"/>
                <x-input-error for="cfg_min_sim_charge" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getSimChargeMinConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="min_sim_charge_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setPIRTime">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_pir_start" value="ساعت شروع عملکرد دزدگیر"/>
                <x-input id="cfg_pir_start" min="0" max="23" type="number" class="mt-1 block w-full"
                         wire:model="cfg_pir_start"/>
                <x-input-error for="cfg_pir_start" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_pir_end" min="0" max="23" value="ساعت پایان عملکرد دزدگیر"/>
                <x-input id="cfg_pir_end" type="number" class="mt-1 block w-full" wire:model="cfg_pir_end"/>
                <x-input-error for="cfg_pir_end" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getPIRTimeConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="pir_time_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setMaxTemp">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_max_temp" value="حداکثر دما"/>
                <x-input id="cfg_max_temp" type="number" step="0.1" class="mt-1 block w-full"
                         wire:model="cfg_max_temp"/>
                <x-input-error for="cfg_max_temp" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getMaxTempConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="max_temp_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setMaxWind">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_max_wind" value="حداکثر سرعت باد"/>
                <x-input id="cfg_max_wind" type="number" step="0.1" class="mt-1 block w-full"
                         wire:model="cfg_max_wind"/>
                <x-input-error for="cfg_max_wind" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getMaxWindConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="max_wind_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setXY">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_xy" value="موقعیت utm"/>
                <x-input disabled id="cfg_xy" type="text" class="mt-1 block w-full" wire:model="cfg_xy"/>
                <x-input-error for="cfg_xy" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getXYConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="xy_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="setPIR">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="cfg_pir" value="وضعیت دزدگیر"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="cfg_pir" name="cfg_pir" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="cfg_pir" name="cfg_pir" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="cfg_pir" class="mt-2"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                {{ $this->getPIRConfigStatus() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="pir_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>

        </x-slot>

    </x-form-section>

</div>
