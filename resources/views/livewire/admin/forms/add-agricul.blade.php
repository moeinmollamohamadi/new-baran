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

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت کارشناس جدید
            @if($hole)
                برای چاه
                {{ $hole->Name }}
            @endif
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @if($hole)
                <div class="col-span-6 sm:col-span-3">
                    <x-label for="hole" value="چاه"/>
                    <x-input id="hole" disabled type="text" class="mt-1 block w-full border-gray-400"
                             value="{{ $hole->id }} {{ $hole->Name }} - {{ $hole->township->standard_name }}"/>
                    <x-input-error for="hole" class="mt-2"/>
                </div>
            @endif

            <div class="col-span-3 sm:col-span-3">
                <x-label for="name" value="نام"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                <x-input-error for="name" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="last_name" value="نام خانوادگی"/>
                <x-input id="last_name" type="text" class="mt-1 block w-full" wire:model.lazy="last_name"/>
                <x-input-error for="last_name" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="national_code" value="کد ملی"/>
                <x-input id="national_code" type="text" class="mt-1 block w-full"
                         wire:model.lazy="national_code"/>
                <x-input-error for="national_code" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="gender" value="جنسیت"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="gender" name="gender" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">آقا</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="gender" name="gender" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">خانم</span>
                    </label>
                </div>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="mobile" value="موبایل"/>
                <x-input id="mobile" type="text" class="mt-1 block w-full" wire:model.lazy="mobile"/>
                <x-input-error for="mobile" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="madrak" value="مدرک"/>
                <x-input id="madrak" type="text" class="mt-1 block w-full" wire:model.lazy="madrak"/>
                <x-input-error for="madrak" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="ssn" value="کد نظام مهندسی"/>
                <x-input id="ssn" type="text" class="mt-1 block w-full" wire:model.lazy="ssn"/>
                <x-input-error for="ssn" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="cart" value="شماره کارت بانکی"/>
                <x-input id="cart" type="text" class="mt-1 block w-full" wire:model.lazy="cart"/>
                <x-input-error for="cart" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="shaba" value="شماره شبا"/>
                <x-input id="shaba" type="text" class="mt-1 block w-full"
                         wire:model.lazy="shaba"/>
                <x-input-error for="shaba" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="start_date" value="تاریخ شروع"/>
                <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full" value="{{ $start_date }}"/>
                <x-input-error for="start_date" class="mt-2"/>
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
                <select id="township" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="township">
                    @foreach(\App\Models\Township::query()->where('state', $state)->get() as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="township" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-6">
                    <x-label for="address" value="آدرس"/>
                    <x-textarea rows="3" id="address" class="mt-1 block w-full" wire:model.lazy="address"/>
                    <x-input-error for="address" class="mt-2"/>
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
