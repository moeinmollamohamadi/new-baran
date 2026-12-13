<div>

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAdmin.devices') }}"/>
            <x-tailwind-tab.button index="1">اخرین وضعیت</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4">مشخصات</x-tailwind-tab.button>
            <x-tailwind-tab.button index="6">مکان</x-tailwind-tab.button>
            <x-tailwind-tab.button index="5">کانفیگ</x-tailwind-tab.button>
            <x-tailwind-tab.button index="7">عملیات</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">هشدارها</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">خروجی</x-tailwind-tab.button>
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">

                <div class="grid gap-2 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            وضعیت چاه
                        </span>
                            <span class="mt-2">
                            @if($hole)
                                    {{ $hole->Status ==1 ? 'روشن' : 'خاموش' }}
                                @else
                                    --
                                @endif
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            برق چاه
                        </span>
                            <span class="mt-2">
                            @if($hole)
                                    {{ $hole->AcStatus ==1 ? 'وصل' : 'قطع' }}
                                @else
                                    --
                                @endif
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            پمپ چاه
                        </span>
                            <span class="mt-2">
                            @if($hole)
                                    {{ $hole->PumpStatus ==1 ? 'روشن' : 'خاموش' }}
                                @else
                                    --
                                @endif
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آخرین ارتباط (دمای دریافتی)
                        </span>
                            <span class="mt-2">
                            @if($hole)
                                    {{ verta($device->getLastTempDateTime())->formatDifference() }}
                                    در
                                    {{ verta($device->getLastTempDateTime())->formatJalaliDatetime() }}
                                @endif
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آخرین هشدار شارژ سیم کارت
                        </span>
                            <span class="mt-2">
                                {{ verta($device->getLastSimChargeAlertDateTime())->formatDifference() }}
                                در
                                {{ verta($device->getLastSimChargeAlertDateTime())->formatJalaliDatetime() }}
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            هشدار پمپ
                        </span>
                            <span class="mt-2">
                            @if($device->Repeat1516())
                                    فعال
                                @else
                                    غیرفعال
                                @endif
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            باتری
                        </span>
                            <span class="mt-2">
                            {{ $device->Battry_Charge ?? '--' }}٪
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            آنتن
                        </span>
                            <span class="mt-2">
                            {{ $device->Last_Antena_Percent ?? '--' }}٪
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            گیاه
                        </span>
                            <span class="mt-2">
                            {{ $device->Giah }}
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            اپراتور سیم کارت
                        </span>
                            <span class="mt-2">
                            {{ $device->Sim_Operator }}
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            سریال
                        </span>
                            <span class="mt-2">
                            {{ $device->Serial }}
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            نوع دستگاه
                        </span>
                            <span class="mt-2">
                            {{ $device->type->name }}
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            مکان دستگاه
                        </span>
                            <span class="mt-2">
                            {{ $device->Place }}
                        </span>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-md p-2">
                        <div class="flex flex-col">
                        <span class="text-gray-500 text-xs">
                            چاه
                        </span>
                            <span class="mt-2">
                            @if($hole)
                                    {{ $hole->Name }}
                                @else
                                    --
                                @endif
                        </span>
                        </div>
                    </div>

                </div>

            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="4">
                <livewire:admin.forms.edit-device :device="$device"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="6">
                <livewire:admin.forms.edit-device-location :device="$device"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="5">
                <livewire:admin.forms.edit-device-config :device="$device"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="7">
                <livewire:admin.forms.edit-device-operation :device="$device"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.show-device-alerts :device="$device"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <livewire:admin.forms.export-device :device="$device"/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
