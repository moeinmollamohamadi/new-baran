@include('layouts.global.header_home')

<div class="mt-8" style="direction: rtl;">


    <a href="{{url('/')}}" class="float" id="menu-share">

        <div class="flex justify-center my-float">
            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                 role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                <g fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M10 2a1 1 0 0 0-1.79-.614l-7 9a1 1 0 0 0 0 1.228l7 9A1 1 0 0 0 10 20v-3.99c5.379.112 7.963 1.133 9.261 2.243c1.234 1.055 1.46 2.296 1.695 3.596l.061.335a1 1 0 0 0 1.981-.122c.171-2.748-.086-6.73-2.027-10.061C19.087 8.768 15.694 6.282 10 6.022V2z"
                          fill="currentColor"/>
                </g>
            </svg>
        </div>
    </a>

    <form wire:submit.prevent="store">
        <div class="shadow overflow-hidden w-80 lg:w-1/3  my-3 mx-auto sm:rounded-md">
            <div class="px-4 py-5 bg-white  sm:p-6">
                <div class="grid grid-cols-6 gap-6 text-right" style="direction: rtl;">
                    <div class="col-span-6 ">

                        <h3 class="text-center font-bold">
                            پیش ثبت نام کارشناس
                        </h3>
                    </div>
                    <div class="col-span-6 ">
                        @if (session()->has('error'))
                            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                    <div class="col-span-6 ">
                        <x-label for="name" value="نام*"/>
                        <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                        <x-input-error for="name" class="mt-2"/>
                    </div>

                    <div class="col-span-6 ">
                        <x-label for="last_name" value="نام خانوادگی*"/>
                        <x-input id="last_name" type="text" class="mt-1 block w-full" wire:model.lazy="last_name"/>
                        <x-input-error for="last_name" class="mt-2"/>
                    </div>

                    <div class="col-span-6 ">
                        <x-label for="mobile" value="موبایل*"/>
                        <x-input id="mobile" type="text" class="mt-1 block w-full" wire:model.lazy="mobile"/>
                        <x-input-error for="mobile" class="mt-2"/>
                    </div>


                    <div class="col-span-6 ">
                        <x-label for="national_code" value="کد ملی"/>
                        <x-input id="national_code" type="text" class="mt-1 block w-full"
                                 wire:model.lazy="national_code"/>
                        <x-input-error for="national_code" class="mt-2"/>
                    </div>

                    <div class="col-span-6">
                        <x-label for="madrak" value="مدرک"/>
                        <x-input id="madrak" type="text" class="mt-1 block w-full" wire:model.lazy="madrak"/>
                        <x-input-error for="madrak" class="mt-2"/>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-right sm:px-6">
                <x-action-message class="ml-3 p-2" on="saved">
                    ذخیره شد.
                </x-action-message>

                <x-button class="p-2">
                    ذخیره
                </x-button>
            </div>
        </div>
    </form>


    <p class="text-center text-gray-500 text-xs">
        شرکت کاوشگران آب رفسنجان ۱۳۹۱ - ۱۴۰۰
    </p>


</div>
