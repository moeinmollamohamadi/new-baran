<div>
    <x-form-section class="pb-2" submit="">
        <x-slot name="form">
            @if($device)
                <div class="col-span-6">
                    <x-label class="mb-2" for="device" value="دستگاه فعلی"/>
                    @php($d = \App\Models\Device::query()->find($device))
                    <x-tailwind-list.item>

                        <x-slot name="status">
                            @if($d->IsConfiged)
                                <x-tailwind-status.status color="green">
                                    کانفیگ شده
                                </x-tailwind-status.status>
                            @elseif($d->Is_Startup)
                                <x-tailwind-status.status color="yellow">
                                    راه اندازی شده
                                </x-tailwind-status.status>
                            @else
                                <x-tailwind-status.status color="red">
                                    درحال راه اندازی
                                </x-tailwind-status.status>
                            @endif
                        </x-slot>

                        <x-slot name="rslot">
                            <img src="{{ $d->getIcon() }}" class="w-12 h-16">
                        </x-slot>

                        <x-slot name="title">
                            دستگاه
                            {{ $d->type->name }}
                        </x-slot>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                گیاه
                                :
                                {{ $d->Giah }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                باتری
                                :
                                {{ $d->Battry_Charge ?? '--' }}٪
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                آنتن
                                :
                                {{ $d->Last_Antena_Percent ?? '--' }}٪
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                سریال
                                :
                                {{ $d->Serial ?? '' }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                کد
                                :
                                {{ $d->code ?? '' }}
                            </x-tailwind-badge.badge>
                        </x-slot>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.show-device', $d) }}"
                                    color="purple"
                                    class="p-1 mr-auto">
                                <x-icons.view class="w-4 h-4"></x-icons.view>
                            </x-tailwind-btn.link-btn>
                        </x-slot>
                    </x-tailwind-list.item>
                </div>
            @endif
            <div class="col-span-6">
                <x-label class="mb-2" for="device" value="دستگاه"/>
                @if(empty($device))
                    <div class="flex-1 pl-4 w-full md:w-3/4">
                        <div wire:loading.class="bg-gray-100"
                             wire:target="searchDevice"
                             class="relative rounded-lg shadow overflow-hidden bg-white">
                            <input type="search"
                                   wire:model.debounce.2s="searchDevice"
                                   wire:loading.attr="disabled"
                                   class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg focus:outline-none focus:shadow-outline text-gray-600 font-medium"
                                   placeholder="جست و جو ..">
                            <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400"
                                     viewBox="0 0 24 24"
                                     stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                    <circle cx="10" cy="10" r="7"/>
                                    <line x1="21" y1="21" x2="15" y2="15"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="my-2"></div>
                    @foreach($devices as $d)
                        <button type="button"
                                class="w-full flex p-1 rounded border bg-gray-100 cursor-pointer"
                                wire:click="setDevice('{{ $d->id }}')">
                                <span class="p-2">
                                    @if(!$device == $d->id)
                                        <x-icons.unchecked class="w-6 h-6"></x-icons.unchecked>
                                    @else
                                        <x-icons.checked class="w-6 h-6"></x-icons.checked>
                                    @endif
                                </span>
                            <span class="p-2" wire:loading>
                                    <x-icons.loading class="w-6 h-6"></x-icons.loading>
                                </span>
                            <span class="p-2">{{ $d->Serial }}</span>
                            <span class="mr-auto p-2">{{ $d->code }}</span>
                        </button>
                    @endforeach
                @else
                    @if($d = \App\Models\Device::query()->find($device))
                        <button type="button"
                                class="w-full flex p-1 rounded border bg-gray-100 cursor-pointer"
                                wire:click="$set('device',0)">
                                <span class="p-2">
                                    @if(!$device == $d->id)
                                        <x-icons.unchecked class="w-6 h-6"></x-icons.unchecked>
                                    @else
                                        <x-icons.checked class="w-6 h-6"></x-icons.checked>
                                    @endif
                                </span>
                            <span class="p-2" wire:loading>
                                    <x-icons.loading class="w-6 h-6"></x-icons.loading>
                                </span>
                            <span class="p-2">{{ $d->Serial }}</span>
                            <span class="mr-auto p-2">{{ $d->code }}</span>
                        </button>
                    @endif
                @endif
                <x-input-error for="device" class="mt-2"/>
            </div>
        </x-slot>
    </x-form-section>

    <x-form-section class="pb-2" submit="store">
        <x-slot name="form">
            @if($agent)
                <div class="col-span-6">
                    <x-label class="mb-2" for="device" value="متصدی فعلی"/>
                    @php($a = \App\Models\Agent::query()->find($agent))
                    <x-tailwind-list.item>

                        <x-slot name="status">
                            @if($a->is_active)
                                <x-tailwind-status.status color="green">
                                    فعال
                                </x-tailwind-status.status>
                            @else
                                <x-tailwind-status.status color="yellow">
                                    غیرفعال
                                </x-tailwind-status.status>
                            @endif
                        </x-slot>

                        <x-slot name="title">
                            {{ $a->getName() }}
                        </x-slot>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                {{ $a->Mobile }}
                            </x-tailwind-badge.badge>
                        </x-slot>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.edit-agent', $a) }}"
                                    color="purple"
                                    class="p-1 mr-auto">
                                <x-icons.edit class="w-4 h-4"></x-icons.edit>
                            </x-tailwind-btn.link-btn>
                        </x-slot>
                    </x-tailwind-list.item>
                </div>
            @endif
            <div class="col-span-6">
                <x-label class="mb-2" for="agent" value="متصدی"/>
                @if(empty($agent))
                    <div class="flex-1 pl-4 w-full md:w-3/4">
                        <div wire:loading.class="bg-gray-100"
                             wire:target="searchAgent"
                             class="relative rounded-lg shadow overflow-hidden bg-white">
                            <input type="search"
                                   wire:model.debounce.2s="searchAgent"
                                   wire:loading.attr="disabled"
                                   class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg focus:outline-none focus:shadow-outline text-gray-600 font-medium"
                                   placeholder="جست و جو ..">
                            <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400"
                                     viewBox="0 0 24 24"
                                     stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                    <circle cx="10" cy="10" r="7"/>
                                    <line x1="21" y1="21" x2="15" y2="15"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="my-2"></div>
                    @foreach($agents as $ag)
                        <button type="button"
                                class="w-full flex p-1 rounded border bg-gray-100 cursor-pointer"
                                wire:click="setAgent('{{ $ag->id }}')">
                                <span class="p-2">
                                    @if(!$agent == $ag->id)
                                        <x-icons.unchecked class="w-6 h-6"></x-icons.unchecked>
                                    @else
                                        <x-icons.checked class="w-6 h-6"></x-icons.checked>
                                    @endif
                                </span>
                            <span class="p-2" wire:loading>
                                    <x-icons.loading class="w-6 h-6"></x-icons.loading>
                                </span>
                            <span class="p-2">{{ $ag->Name_Lname }}</span>
                            <span class="mr-auto p-2">{{ $ag->Mobile }}</span>
                            <span class="p-2">{{ $ag->MelliCode }}</span>
                        </button>
                    @endforeach
                @else
                    @if($ag = \App\Models\Agent::query()->find($agent))
                        <button type="button"
                                class="w-full flex p-1 rounded border bg-gray-100 cursor-pointer"
                                wire:click="$set('agent','0')">
                                <span class="p-2">
                                    @if(!$agent == $ag->id)
                                        <x-icons.unchecked class="w-6 h-6"></x-icons.unchecked>
                                    @else
                                        <x-icons.checked class="w-6 h-6"></x-icons.checked>
                                    @endif
                                </span>
                            <span class="p-2" wire:loading>
                                    <x-icons.loading class="w-6 h-6"></x-icons.loading>
                                </span>
                            <span class="p-2">{{ $ag->Name_Lname }}</span>
                            <span class="mr-auto p-2">{{ $ag->Mobile }}</span>
                            <span class="p-2">{{ $ag->MelliCode }}</span>
                        </button>
                    @endif
                @endif
                <x-input-error for="agent" class="mt-2"/>
            </div>
        </x-slot>
    </x-form-section>

    <x-form-section submit="store">
        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="bargh" value="شماره برق"/>
                <x-input id="bargh" type="number" class="mt-1 block w-full"
                         wire:model.lazy="bargh"/>
                <x-input-error for="bargh" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="water_level" value="سطح آب"/>
                <x-input id="water_level" type="number" step="0.01" class="mt-1 block w-full"
                         wire:model.lazy="water_level"/>
                <x-input-error for="water_level" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="abdehi" value="آبدهی"/>
                <x-input id="abdehi" type="number" class="mt-1 block w-full"
                         wire:model.lazy="abdehi"/>
                <x-input-error for="abdehi" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="unit_price" value="قیمت واحد آب"/>
                <x-input id="unit_price" type="number" class="mt-1 block w-full"
                         wire:model.lazy="unit_price"/>
                <x-input-error for="unit_price" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="zarar" value="ضرر خاموشی"/>
                <x-input id="zarar" type="number" step="0.01" class="mt-1 block w-full"
                         wire:model.lazy="zarar"/>
                <x-input-error for="zarar" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="depth" value="عمق"/>
                <x-input id="depth" type="number" step="0.01" class="mt-1 block w-full"
                         wire:model.lazy="depth"/>
                <x-input-error for="depth" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="eshteghal" value="اشتغال زایی"/>
                <x-input id="eshteghal" type="number" class="mt-1 block w-full"
                         wire:model.lazy="eshteghal"/>
                <x-input-error for="eshteghal" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="area" value="مساحت زیر کشت"/>
                <x-input id="area" type="number" class="mt-1 block w-full"
                         wire:model.lazy="area"/>
                <x-input-error for="area" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="quality" value="کیفیت آب"/>
                <x-input id="quality" type="number" step="any" class="mt-1 block w-full"
                         wire:model.lazy="quality"/>
                <x-input-error for="quality" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="m2_price" value="ارزش هر متر مربع زمین اطراف"/>
                <x-input id="m2_price" type="number" step="any" class="mt-1 block w-full"
                         wire:model.lazy="m2_price"/>
                <x-input-error for="m2_price" class="mt-2"/>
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
