<div wire:poll.9s>
    <x-form-section class="mt-2" submit="refresh">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="refresh" value="درخواست بروز رسانی"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                آخرین بار
                {{ $this->lastRefresh() }}
            </p>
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

    <x-form-section class="mt-2" submit="reset_normal">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="reset_normal" value="درخواست ریست"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                آخرین بار
                {{ $this->lastResetNormal() }}
            </p>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="reset_normal_sent">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ریست
            </x-button>
        </x-slot>

    </x-form-section>

    <x-form-section class="mt-2" submit="reset_factory">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="reset_factory" value="درخواست ریست کارخانه"/>
            </div>
            <p class="col-span-6 mt-2 text-blue-500">
                آخرین بار
                {{ $this->lastResetFactory() }}
            </p>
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


</div>
