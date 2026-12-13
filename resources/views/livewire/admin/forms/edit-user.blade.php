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
                $("#birthday").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setBirthDay', unix);
                    }
                });

                $("#alert_end_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setAlertEndTime', String(unix));
                    },
                });
                $("#alert_start_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setAlertStartTime', String(unix));
                    },
                });
                $("#info_end_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setInfoEndTime', String(unix));
                    },
                });
                $("#info_start_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setInfoStartTime', String(unix));
                    },
                });
            });
        </script>
    @endpush

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.button index="1">تصویر پروفایل</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">اطلاعات هویّتی</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">اطلاع رسانی</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4">نشانی و محل سکونت</x-tailwind-tab.button>
            <x-tailwind-tab.button index="5">موبایل</x-tailwind-tab.button>
            <x-tailwind-tab.button index="6">رمزعبور</x-tailwind-tab.button>
        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <div class="mt-4" x-data="{photoName: null, photoPreview: null}">
                    <x-form-section submit="storePicture">

                        <x-slot name="title">
                            تصویر پروفایل
                        </x-slot>

                        <x-slot name="description">
                            بروزرسانی یا ویرایش تصویر
                        </x-slot>

                        <x-slot name="form">
                            <!-- Profile Photo -->
                            <div class="col-span-6 sm:col-span-4">
                                <!-- Profile Photo File Input -->
                                <input type="file" class="hidden"
                                       wire:model="photo"
                                       x-ref="photo"
                                       x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            "/>

                                <x-label for="photo" value="تصویر"/>

                                <!-- Current Profile Photo -->
                                <div class="mt-2" x-show="! photoPreview">
                                    <img src="{{ $user->photo_url }}" alt="{{ $user->name }}"
                                         class="rounded-full h-64 w-64 object-cover">
                                </div>

                                <!-- New Profile Photo Preview -->
                                <div class="mt-2" x-show="photoPreview">
                    <span class="block rounded-full h-64 w-64"
                          x-bind:style="'background-size: cover; background-repeat: no-repeat; background-position: center center; background-image: url(\'' + photoPreview + '\');'">
                    </span>
                                </div>

                                <x-input-error for="photo" class="mt-2"/>
                            </div>

                        </x-slot>

                        <x-slot name="actions">

                            <x-action-message class="ml-3" on="saved">
                                بروزرسانی شد.
                            </x-action-message>

                            <x-button class="p-2" color="blue" type="button" @click="$refs.photo.click()">
                                انتخاب تصویر جدید
                            </x-button>

                            <x-button class="mr-2 p-2" type="button" color="red" wire:click="deleteProfilePhoto">
                                حذف تصویر
                            </x-button>

                            <x-button class="mr-2 p-2">
                                بروزرسانی
                            </x-button>
                        </x-slot>

                    </x-form-section>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="2">
                <div class="mt-4">
                    <x-form-section submit="storeIdentity">

                        <x-slot name="title">
                            اطلاعات هویّتی
                        </x-slot>

                        <x-slot name="description">
                            بروزرسانی یا ویرایش اطلاعات هویّتی
                        </x-slot>

                        <x-slot name="form">

                            <!-- Name -->
                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="first_name" value="نام"/>
                                <x-input id="first_name" type="text" class="mt-1 block w-full"
                                         wire:model.defer="first_name"
                                         autocomplete="first_name"/>
                                <x-input-error for="first_name" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="last_name" value="نام خانوادگی"/>
                                <x-input id="last_name" type="text" class="mt-1 block w-full"
                                         wire:model.lazy="last_name"/>
                                <x-input-error for="last_name" class="mt-2"/>
                            </div>

                            <!-- UserName -->
                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="username" value="نام کاربری"/>
                                <x-input lang="en" id="username" type="text" class="mt-1 block w-full"
                                         wire:model.defer="username"/>
                                <x-input-error for="username" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="gender" value="جنسیت"/>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="inline-flex items-center mt-3">
                                        <input wire:model.lazy="gender" name="gender" type="radio"
                                               class="form-radio h-5 w-5"
                                               value="1"><span class="mr-2">آقا</span>
                                    </label>
                                    <label class="inline-flex items-center mt-3">
                                        <input wire:model.lazy="gender" name="gender" type="radio"
                                               class="form-radio h-5 w-5"
                                               value="0"><span class="mr-2">خانم</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="national_code" value="کد ملی"/>
                                <x-input id="national_code" type="text" class="mt-1 block w-full"
                                         wire:model.lazy="national_code"/>
                                <x-input-error for="national_code" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="birthday" value="تاریخ تولد"/>
                                <x-input wire:ignore type="text" id="birthday" class="mt-1 block w-full"
                                         value="{{ $birth_day }}"/>
                                <x-input-error for="birthday" class="mt-2"/>
                            </div>

                        </x-slot>

                        <x-slot name="actions">

                            <x-action-message class="ml-3" on="saved">
                                بروزرسانی شد.
                            </x-action-message>

                            <x-button class="p-2">
                                بروزرسانی
                            </x-button>
                        </x-slot>

                    </x-form-section>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="3">
                <div class="mt-4">
                    <x-form-section submit="storeNotificationsConfig">

                        <x-slot name="title">
                            اطلاع رسانی
                        </x-slot>

                        <x-slot name="description">
                            بروزرسانی یا ویرایش تنظیمات اطلاع رسانی
                        </x-slot>

                        <x-slot name="form">
                            <?php
                            $permissions = [
                                'public' => true,
                                'api' => auth()->user()->isApiCompany(),
                                'admin' => auth()->user()->isAdmin(),
                                'agent' => auth()->user()->isAgent(),
                                'agricul' => auth()->user()->isAgricul(),
                                'owner' => auth()->user()->isOwnerWorker() || auth()->user()->isOwner(),
                            ];
                            ?>
                            @foreach(config('notifications.setting') as $code => $setting)
                                @foreach($setting['scopes'] as $scope)
                                    @if($permissions[$scope])
                                        <div wire:key="{{ $code }}" class="col-span-6 sm:col-span-4 border rounded p-2">
                                            <p class="font-semibold">{{ $setting['name'] }}</p>
                                            <label
                                                    class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                                                <input type="checkbox"
                                                       @if(!$setting['push_at']) disabled @endif
                                                       wire:model.lazy="notifications_config.{{ $code }}.push"
                                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                                                برنامه
                                                (
                                                {{ $setting['push_at'] ? $setting['push_at'] == 'now' ? 'بلافاصله' : $setting['push_at'] : 'غیرفعال' }}
                                                )
                                            </label>
                                            <label
                                                    class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                                                <input type="checkbox"
                                                       @if(!$setting['sms_at']) disabled @endif
                                                       wire:model.lazy="notifications_config.{{ $code }}.sms"
                                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                                                پیامک
                                                (
                                                {{ $setting['sms_at'] ? $setting['sms_at'] == 'now' ? 'بلافاصله' : $setting['sms_at'] : 'غیرفعال' }}
                                                )
                                            </label>
                                            <label
                                                    class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                                                <input type="checkbox"
                                                       @if(!$setting['call_at']) disabled @endif
                                                       wire:model.lazy="notifications_config.{{ $code }}.call"
                                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                                                تماس
                                                (
                                                {{ $setting['call_at'] ? $setting['call_at'] == 'now' ? 'بلافاصله' : $setting['call_at'] : 'غیرفعال' }}
                                                )
                                            </label>
                                        </div>
                                        @break
                                    @endif
                                @endforeach
                            @endforeach
                        </x-slot>

                        <x-slot name="actions">

                            <x-action-message class="ml-3" on="saved">
                                بروزرسانی شد.
                            </x-action-message>

                            <x-button class="p-2">
                                بروزرسانی
                            </x-button>
                        </x-slot>

                    </x-form-section>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="4">
                <div class="mt-4">
                    <x-form-section submit="storeAddress">

                        <x-slot name="title">
                            نشانی و محل سکونت
                        </x-slot>

                        <x-slot name="description">
                            بروزرسانی یا ویرایش نشانی و محل سکونت
                        </x-slot>

                        <x-slot name="form">

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="state" value="استان"/>
                                <select id="state"
                                        class="form-input rounded-md shadow-sm mt-1 block w-full "
                                        wire:model="state">
                                    @foreach(\App\Models\State::all() as $s)
                                        <option value="{{ $s->name }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error for="state" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="township" value="شهرستان"/>
                                <select id="township"
                                        class="form-input rounded-md shadow-sm mt-1 block w-full "
                                        wire:model="township">
                                    @foreach(\App\Models\Township::query()->where('state', $state)->get() as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error for="township" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="postal_code" value="کد پستی"/>
                                <x-input id="postal_code" type="text" class="mt-1 block w-full"
                                         wire:model.lazy="postal_code"/>
                                <x-input-error for="postal_code" class="mt-2"/>
                            </div>

                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="address" value="آدرس"/>
                                <x-textarea id="address" type="text" class="mt-1 block w-full"
                                            wire:model.lazy="address"/>
                                <x-input-error for="address" class="mt-2"/>
                            </div>

                        </x-slot>

                        <x-slot name="actions">

                            <x-action-message class="ml-3" on="saved">
                                بروزرسانی شد.
                            </x-action-message>

                            <x-button class="p-2">
                                بروزرسانی
                            </x-button>
                        </x-slot>

                    </x-form-section>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="5">
                <div class="mt-4">
                    <x-form-section submit="storeMobile">

                        <x-slot name="title">
                            موبایل
                        </x-slot>

                        <x-slot name="description">
                            بروزرسانی یا ویرایش موبایل
                        </x-slot>

                        <x-slot name="form">
                            <!-- Password -->
                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="mobile" value="موبایل"/>
                                <x-input autocomplete="off" lang="en" id="mobile" type="text"
                                         class="mt-1 block w-full"
                                         wire:model.lazy="mobile"/>
                                <x-input-error for="mobile" class="mt-2"/>
                            </div>

                        </x-slot>

                        <x-slot name="actions">

                            <x-action-message class="ml-3" on="saved">
                                بروزرسانی شد.
                            </x-action-message>

                            <x-button class="p-2">
                                بروزرسانی
                            </x-button>
                        </x-slot>

                    </x-form-section>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="6">
                <div class="mt-4">
                    <x-form-section submit="storePassword">

                        <x-slot name="title">
                            رمزعبور
                        </x-slot>

                        <x-slot name="description">
                            بروزرسانی یا ویرایش رمز عبور ثابت شما
                        </x-slot>

                        <x-slot name="form">

                            <!-- Password -->
                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="new_password" value="رمز عبور جدید"/>
                                <x-input autocomplete="off" lang="en" id="new_password" type="password"
                                         class="mt-1 block w-full"
                                         wire:model.lazy="new_password"/>
                                <x-input-error for="new_password" class="mt-2"/>
                            </div>

                            <!-- UserName -->
                            <div class="col-span-6 sm:col-span-4">
                                <x-label for="new_password_confirmation" value="تکرار رمز عبور جدید"/>
                                <x-input autocomplete="off" lang="en" id="new_password_confirmation" type="password"
                                         class="mt-1 block w-full"
                                         wire:model.lazy="new_password_confirmation"/>
                                <x-input-error for="new_password_confirmation" class="mt-2"/>
                            </div>

                        </x-slot>

                        <x-slot name="actions">

                            <x-action-message class="ml-3" on="saved">
                                بروزرسانی شد.
                            </x-action-message>

                            <x-button color="green" class="p-2">
                                بروزرسانی
                            </x-button>
                        </x-slot>

                    </x-form-section>
                </div>
            </x-tailwind-tab.content>
        </x-tailwind-tab.contents>
    </x-tailwind-tab.tab>

</div>
