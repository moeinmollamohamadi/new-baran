@push('head')
    <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
    <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
    <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
@endpush

@push('scripts')

    <script>

        $(document).ready(function () {

            @foreach($owners as $owner)
            $("#date{{$owner->id}}").pDatepicker({
                format: 'YYYY/MM/DD ',
                initialValueType: 'gregorian',
            });
            $("#time{{$owner->id}}").pDatepicker({
                format: 'HH:mm:ss',
                initialValueType: 'gregorian',
                onlyTimePicker: true,
            });
            $("#set_date{{$owner->id}}").click(function () {
                livewire.emit('setAbiariDate', $("#date{{$owner->id}}").val(), $("#time{{$owner->id}}").val(), {{$owner->id}});
            });
            @endforeach
        });

    </script>

@endpush


<div>

    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه چاه ها</option>
            @foreach($holes as $hole)
                <option value="{{ $hole->id }}">
                    {{$hole->id}}
                    -
                    چاه
                    {{ $hole->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>


    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif

    <div class="">
        <x-form-section submit="calculateDate" class="w-full border border-2 border-dashed border-gray-900">

            <x-slot name="title">

            </x-slot>

            <x-slot name="description">

            </x-slot>

            <x-slot name="form" class="mt-1">
                <div class="col-span-6 mb-1">
                    <h1>
                        <b>
                            **
                            پیشنهاد ساعت و تاریخ آبیاری برای ثبت کشاورز جدید
                        </b>
                    </h1>

                </div>

                @if (session()->has('error'))
                    <div class="col-span-6 sm:col-span-6">

                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                            {{ session('error') }}
                        </div>

                    </div>
                @endif
                @if (session()->has('success'))
                    <div class="col-span-6 sm:col-span-6">


                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                            {{ session('success') }}
                        </div>


                    </div>
                @endif

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="abiari_period" value="دوره آبیاری به روز"/>
                    <select id="abiari_period" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                            wire:model.lazy="abiari_period">
                        <option value="0">انتخاب کنید</option>

                        @for($i=1;$i<=10;$i++)
                            <option value="{{ $hole->Dang*$i }}">{{ $hole->Dang*$i }} روزه</option>
                        @endfor

                    </select>
                    <x-input-error for="abiari_period" class="mt-2"/>
                </div>
                <div class="col-span-3 sm:col-span-3">
                    <x-label for="habbeh" value="تعداد حبه"/>
                    <x-input id="habbeh" type="number" step="0.001" class="mt-1 block w-full border-gray-400"
                             wire:model.lazy="habbeh"/>
                    <x-input-error for="habbeh" class="mt-2"/>
                </div>



            </x-slot>

            <x-slot name="actions">

                <div class="block" tabindex="0" data-bs-toggle="پیشنهاد دوره آبیاری" title="پیشنهاد دوره آبیاری">
                    <button wire:click="calculateDate" data-bs-toggle="پیشنهاد دوره آبیاری" title="پیشنهاد دوره آبیاری" class="  disabled:opacity-25 transition ease-in-out duration-150 p-2 mr-2  eleven text-sm button   bg-green-c ">
                        <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove="" wire:target="calculateDate" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                        </svg>
                        <svg class="h-4 h-4  inline animate animate-spin" wire:loading="" wire:target="calculateDate" aria-hidden="true" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                        </svg>
                        <span>پیشنهاد دوره آبیاری</span>
                    </button>
                </div>
            </x-slot>

        </x-form-section>

    </div>








    <div class="mt-4">
        @if($owners->count() > 0)
            <x-tailwind-list.list>
                @foreach($owners as $owner)
                    <x-tailwind-list.item>
                        <x-slot name="title">
                            <div class="flex items-center space-x-2 rtl:space-x-reverse mb-3">
                                <x-icons.water class="w-12 h-12 text-blue-700" />
                                <span class="text-base font-semibold">
            کشاورز محترم {{ $owner->getFullNameAttribute() }}
        </span>
                            </div>
                        </x-slot>


                        {{--                        <x-slot name="rslot">--}}
{{--                            <x-icons.water class="w-12 h-12 mt-3 hidden md:block text-blue-700	"/>--}}
{{--                        </x-slot>--}}

                        {{--
                                                <x-slot name="status">
                                                @if($log->isSeen )
                                                <x-tailwind-status.status color="green">
                                                   مشاهده شده
                                                </x-tailwind-status.status>
                                                @else
                                                    <x-tailwind-status.status color="red">
                                                       مشاهده نشده
                                                    </x-tailwind-status.status>
                                                @endif
                                                </x-slot>
                        --}}

{{--                        <x-slot name="title">--}}
{{--                            کشاورز محترم--}}
{{--                            {{$owner->getFullNameAttribute()}}--}}
{{--                        </x-slot>--}}

                        <div class="text-sm text-gray-500">

                            نوبت آبیاری قبلی :

                            <p style="direction: ltr;display: inline-block;">
                                {{ verta($owner->DateAbGhabli)->formatJalaliDatetime() }}
                            </p>


                            و
                            نوبت آبیاری بعدی :

                            <p style="direction: ltr;display: inline-block;">
                                {{ verta($owner->DateAbBadi)->formatJalaliDatetime() }}
                            </p>

                            است.

                        </div>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                چاه
                                {{ \App\Models\Hole::query()->findOrFail($owner->hid)['Name'] }}

                            </x-tailwind-badge.badge>


                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                شماره تماس :
                                {{ $owner->Mobile1 }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                نصب:
                                {{ verta($owner->created_at)->format('Y/m/d') }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                تعداد باغات:
                                {{ $owner->pieces()->count() }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                {{ isset($owner->hole->township->standard_name) ?$owner->hole->township->standard_name:'--' }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                شروع
                                آبیاری بعدی
                                <p class="inline-block font-bold" style="direction: ltr;">
                                    {{ isset($owner->DateAbBadi) ?verta($owner->DateAbBadi)->format('Y/m/d H:i'):'--' }}
                                </p>
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                پایان
                                آبیاری بعدی
                                :
                                <p class="inline-block font-bold" style="direction: ltr;">

                                    {{ $owner->DateAbBadi ? verta($owner->DateAbBadi)->addHours($owner->HourSum)->format('Y/m/d H:i ') : '--' }}
                                </p>
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                آخرین ورود
                                :
                                <p class="inline-block font-bold" style="direction: ltr;">
                                    {{ $owner->lastLogin() ? verta($owner->lastLogin())->format('Y/m/d H:i') : 'ثبت نشده'}}
                                </p>

                            </x-tailwind-badge.badge>


                            {{--
                                                        <x-tailwind-modal.confirm-modal id="date{{ $owner->id }}" >
                                                            <x-slot name="content">
                                                                <h3 class="text-xl text-center font-bold">ویرایش نوبت آبیاری کشاورز

                                                                    <span class="text-green-600">{{ $owner->getName()}}</span>

                                                                </h3>

                                                                <div class="col-span-6 sm:col-span-4" style="direction: ltr">
                                                                    <x-label for="time{{$owner->id}}" value="زمان آبیاری بعدی"/>
                                                                    <x-input  id="time{{$owner->id}}" type="text" class="mt-1 block w-full border-gray-400" value="{{$owner->DateAbBadi}}" />
                                                                    <x-input-error for="time{{$owner->id}}" class="mt-2"/>
                                                                </div>

                                                                <div class="col-span-6 sm:col-span-4" style="direction: ltr">
                                                                    <x-label  for="date{{$owner->id}}"  value="تاریخ آبیاری بعدی "/>
                                                                    <x-input  type="text"  id="date{{$owner->id}}" class="mt-1   block w-full border-gray-400 date" value="{{ $owner->DateAbBadi}}" />
                                                                    <x-input-error for="date{{$owner->id}}" class="mt-2"/>
                                                                </div>

                                                                <div>
                                                                    <a class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                                            @click="hideModal('modal-modal-date{{ $owner->id }}')">
                                                                        انصراف
                                                                    </a>
                                                                    <button  class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                                            --}}
                            {{-- wire:click="store({{ $owner->id }})"--}}{{--

                                                                            id="set_date{{$owner->id}}">
                                                                        تایید
                                                                    </button>
                                                                </div>

                                                            </x-slot>

                                                        </x-tailwind-modal.confirm-modal>
                            --}}

                            <x-tailwind-modal.confirm-modal id="sms{{$owner->id}}">
                                <x-slot name="content">
                                    <h3 class="text-xl text-center font-bold">یاد آوری</h3>
                                    <br>
                                    <div class="text-lg text-center ">
                                        آیا نسبت به
                                        یاد آوری نوبت آب کشاورز
                                        <span class="text-green-600">{{ $owner->getFullNameAttribute()}}</span>
                                        در تاریخ
                                        <p class="text-green-600" style="direction: ltr;display: inline-block;">
                                            {{ verta($owner->DateAbBadi)->formatJalaliDatetime() }}
                                        </p>
                                        از طریق پیامک
                                        مطمعن هستید؟؟
                                    </div>
                                    <br>
                                    <div>
                                        <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                @click="hideModal('modal-modal-sms{{$owner->id}}')">
                                            انصراف
                                        </button>
                                        <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                @click="hideModal('modal-modal-sms{{$owner->id}}')"
                                                wire:click="Absms({{$owner->id}})">
                                            تایید
                                        </button>
                                    </div>

                                </x-slot>

                            </x-tailwind-modal.confirm-modal>

                            <x-slot name="buttons">

                                <x-tailwind-btn.link-btn
                                        color="purple"
                                        tooltip="ویرایش مشخصات"
                                        href="{{ route('nAgent.edit-date-ab', $owner) }}"
                                        class="p-1 mr-1 hover">
                                    <x-icons.view class="w-4 h-4"></x-icons.view>
                                </x-tailwind-btn.link-btn>

                                {{--
                                                                <x-tailwind-btn.btn
                                                                    color="green"
                                                                    @click="showModal('modal-modal-sms{{$owner->id}}')"
                                                                    class="p-1 mr-1">
                                                                    <x-icons.inform class="w-4 h-4"></x-icons.inform>
                                                                </x-tailwind-btn.btn>
                                --}}
                                <x-tailwind-btn.btn
                                        color="green"
                                        tooltip="ارسال پیامک"
                                        x-on:click="showModal('modal-modal-sms{{$owner->id}}')"
                                        class="p-1 mr-1">
                                    <x-icons.inform class="w-4 h-4"></x-icons.inform>
                                </x-tailwind-btn.btn>

                            </x-slot>


                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $owners->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ نوبت آبیاری ثبت نشده است</h1>
        @endif
    </div>
</div>
