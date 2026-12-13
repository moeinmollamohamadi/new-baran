<div>
    <x-form-section submit="store">

        <x-slot name="form">

            <div class="col-span-3 sm:col-span-3">
                <x-label for="hid" value="شماره چاه"/>
                <x-input id="hid" type="text" class="mt-1 block w-full" wire:model.lazy="hid"/>
                <x-input-error for="hid" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="sahrayi" value="شماره صحرایی"/>
                <x-input id="sahrayi" type="text" class="mt-1 block w-full" wire:model.lazy="sahrayi"/>
                <x-input-error for="sahrayi" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="name" value="نام"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                <x-input-error for="name" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="mobile" value="موبایل"/>
                <x-input id="mobile" type="text" class="mt-1 block w-full" wire:model.lazy="mobile"/>
                <x-input-error for="mobile" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="dang" value="دانگ"/>
                <x-input id="dang" type="number" class="mt-1 block w-full"
                         wire:model.lazy="dang"/>
                <x-input-error for="dang" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="count_owners" value="تعداد مالکین"/>
                <x-input id="count_owners" type="number" class="mt-1 block w-full"
                         wire:model.lazy="count_owners"/>
                <x-input-error for="count_owners" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="ostan" value="استان"/>
                <select id="ostan" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="ostan">
                    @foreach(\App\Models\Ostan::all() as $o)
                        <option value="{{ $o->Ostan }}">{{ $o->Name }}</option>
                    @endforeach
                </select>
                <x-input-error for="ostan" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="city" value="شهرستان"/>
                <select id="city" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="city">
                    @foreach(\App\Models\City::query()->where('Ostan', $ostan)->get() as $c)
                        <option value="{{ $c->City }}">{{ $c->Name }}</option>
                    @endforeach
                </select>
                <x-input-error for="city" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="state" value="استان (سیستم جدید)"/>
                <select id="state" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="state">
                    @foreach(\App\Models\State::all() as $s)
                        <option value="{{ $s->name }}">{{ $s->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="state" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="township" value="شهرستان (سیستم جدید)"/>
                <select wire:target="state" wire:loading.attr="disabled" id="township"
                        class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="township">
                    @foreach(\App\Models\Township::query()->where('state', $state)->get() as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="township" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="district" value="شهر و منطقه"/>
                <x-input id="district" type="text" class="mt-1 block w-full"
                         wire:model.lazy="district"/>
                <x-input-error for="district" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-6">
                <x-label for="startup" value="وضعیت ایستگاه"/>
                <div class="grid grid-cols-2 mb-3 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="HasDevice" name="HasDevice" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">ایستگاه دارد</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="HasDevice" name="HasDevice" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">ایستگاه ندارد</span>
                    </label>
                </div>
            </div>


            <div class="col-span-6 sm:col-span-6">
                <x-label for="address" value="آدرس"/>
                <x-textarea id="address" class="mt-1 block w-full"
                            wire:model.lazy="address"/>
                <x-input-error for="address" class="mt-2"/>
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
