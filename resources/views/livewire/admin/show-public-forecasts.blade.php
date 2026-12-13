<div>

    <x-tailwind-modal.javascript-modal id="delete-modal-AllDelete" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
        <div class="grid gap-4">
            <h3 class="text-1xl font-bold">تایید حذف</h3>
            <p>آیا از حذف
                همزمان تمام پیشبینی های عمومی انتخاب شده
                مطمعن هستید؟</p>
            <div>
                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                        @click="hideModal('delete-modal-AllDelete')">
                    انصراف
                </button>
                <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                        @click="hideModal('delete-modal-AllDelete')"
                        wire:click="AllDelete()">
                    حذف
                </button>
            </div>
        </div>
    </x-tailwind-modal.javascript-modal>
    <x-tailwind-modal.javascript-modal id="reject-modal-AllReject" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
        <div class="grid gap-4">
            <h3 class="text-1xl font-bold">تایید رد</h3>
            <p>آیا از رد
                همزمان تمام پیشبینی های عمومی انتخاب شده
                مطمعن هستید؟</p>
            <div>
                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                        @click="hideModal('reject-modal-AllReject')">
                    انصراف
                </button>
                <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                        @click="hideModal('reject-modal-AllReject')"
                        wire:click="AllReject()">
                    رد
                </button>
            </div>
        </div>
    </x-tailwind-modal.javascript-modal>
    <x-tailwind-modal.javascript-modal id="accept-modal-AllAccept" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
        <div class="grid gap-4">
            <h3 class="text-1xl font-bold">تایید توصیه</h3>
            <p>آیا از تایید
                همزمان تمام پیشبینی های عمومی انتخاب شده
                مطمعن هستید؟</p>
            <div>
                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                        @click="hideModal('accept-modal-AllAccept')">
                    انصراف
                </button>
                <button class="inline text-green-500 hover:bg-green-200 text-center rounded p-2"
                        @click="hideModal('accept-modal-AllAccept')"
                        wire:click="AllAccept()">
                    تایید
                </button>
            </div>
        </div>
    </x-tailwind-modal.javascript-modal>
    <div class="w-full text-right px-2 py-2  bg-blue-100 border-2 border-dashed border-blue-500">
        <h4 class="text-sm font-bold my-2">
            فیلتر ها:
        </h4>
        <div class="lg:flex justify-content-start gap-4">
            <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled"
                   class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium"
                   placeholder="جست و جو ..">
            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">همه چاه ها</option>
                @foreach($holes as $hole)
                    <option value="{{ $hole->id }}">
                        {{$hole->id}}
                        -
                        چاه
                        {{ $hole->Name }}
                    </option>
                @endforeach

            </select>
            <select wire:loading.class="bg-gray-100" wire:target="filter" wire:model="filter"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">همه پیشبینی ها</option>

                <option value="1">درحال برسی</option>
                <option value="2">تایید شده</option>
                <option value="3">ردشده</option>
            </select>
            {{--            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"--}}
            {{--                    class="relative rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">--}}

            {{--                <option value="0">همه چاه ها</option>--}}
            {{--                @foreach($holes as $hole)--}}
            {{--                    <option value="{{ $hole->id }}">--}}
            {{--                        {{$hole->id}}--}}
            {{--                        ---}}
            {{--                        چاه--}}
            {{--                        {{ $hole->Name }}--}}
            {{--                    </option>--}}
            {{--                @endforeach--}}

            {{--            </select>--}}

        </div>

        <h4 class="text-sm font-bold my-2">
            اعمال:
        </h4>
        <div class="my-4 lg:flex justify-between">

            <div>
                <x-tailwind-btn.btn
                        color="yellow"
                        tooltip="انتخاب درحال بررسی ها"
                        wire:click="SelectPending()"
                        class="p-1 mr-2">
                    انتخاب درحال بررسی ها
                </x-tailwind-btn.btn>
                <x-tailwind-btn.btn
                        color="green"
                        tooltip="انتخاب تایید شده ها"
                        wire:click="SelectAccepted()"
                        class="p-1 mr-2">
                    انتخاب تایید شده ها
                </x-tailwind-btn.btn>
                <x-tailwind-btn.btn
                        color="pink"
                        tooltip="انتخاب رد شده ها"
                        wire:click="SelectReject()"
                        class="p-1 mr-2">
                    انتخاب رد شده ها
                </x-tailwind-btn.btn>

            </div>
            <div>
                <x-tailwind-btn.btn
                        color="green"
                        tooltip="تایید پیشبینی های عمومی انتخاب شده"
                        onclick="showModal('accept-modal-AllAccept')"
                        class="p-1 mr-2">
                    <x-icons.checked class="w-4 h-4"></x-icons.checked>
                    تایید
                </x-tailwind-btn.btn>
                <x-tailwind-btn.btn
                        color="red"
                        tooltip="حذف پیشبینی های عمومی انتخاب شده"
                        onclick="showModal('delete-modal-AllDelete')"
                        class="p-1 mr-2">
                    <x-icons.delete class="w-4 h-4"></x-icons.delete>
                    حذف
                </x-tailwind-btn.btn>
            </div>


            {{--        <button  onclick="showModal('reject-modal-AllReject')"--}}
            {{--            class="inline-flex items-center justify-center border border-yellow-500 bg-yellow-100 rounded-md text-sm text-yellow-500 uppercase hover:border-yellow-300 active:border-yellow-700 focus:outline-none focus:border-yellow-200 focus:shadow-outline-yellow disabled:opacity-25 transition ease-in-out duration-150 p-1 mr-2" >--}}
            {{--            <x-icons.unchecked class="w-4 h-4"></x-icons.unchecked>--}}
            {{--            رد انتخاب شده ها--}}
            {{--        </button>--}}

        </div>

    </div>


    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($forecasts as $forecast)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($forecast->accepted_at)
                            <x-tailwind-status.status color="green">
                                تایید شده
                            </x-tailwind-status.status>
                        @elseif($forecast->rejected_at)
                            <x-tailwind-status.status color="red">
                                رد شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                درحال بررسی
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>
                        <?php
                        $check = in_array($forecast->id, $advices_array);
                        ?>

                    <x-slot name="title">
                        <input type="checkbox"
                               wire:click="addarry({{$forecast}})"
                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline"
                               @if($check) checked @endif>

                        @php($string = ( mb_strlen($forecast->text) > 50) ? mb_substr($forecast->text,0,45).'...' :$forecast->text )

                        {{ $string }}
                    </x-slot>

                    <p class="my-1 text-sm">
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            چاه
                            :
                            {{ $forecast->hole->Name }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            {{ verta($forecast->date)->format('d %B Y') }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            {{ $forecast->agricul->getName() }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $forecast->id }}"/>
                    <x-tailwind-modal.confirm-accept id="{{ $forecast->id }}"/>
                    <x-tailwind-modal.confirm-reject id="{{ $forecast->id }}"/>

                    <x-tailwind-modal.javascript-modal id="view-modal-{{ $forecast->id }}"
                                                       class="w-auto sm:w-4/5 lg:w-2/3 m-4">
                        <div class="grid gap-4">
                            <h2 class="text-center text-body py-3">
                                متن پیش بینی
                            </h2>
                            <p class="text-sm text-center">
                                {{ $forecast->text }}
                            </p>
                            <div class="flex justify-center my-2">
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('view-modal-{{ $forecast->id }}')">بستن
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>

                    <x-slot name="buttons">
                        @if(!$forecast->accepted_at && !$forecast->rejected_at)
                            <x-tailwind-btn.btn
                                    color="yellow"
                                    tooltip="رد"
                                    @click="showModal('reject-modal-{{ $forecast->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.reject class="w-4 h-4"></x-icons.reject>
                            </x-tailwind-btn.btn>
                            <x-tailwind-btn.btn
                                    color="green"
                                    tooltip="تایید"
                                    @click="showModal('accept-modal-{{ $forecast->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.accept class="w-4 h-4"></x-icons.accept>
                            </x-tailwind-btn.btn>
                        @endif
                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف"
                                @click="showModal('delete-modal-{{ $forecast->id }}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>
                        <x-tailwind-btn.btn
                                color="green"
                                tooltip="نمایش"
                                x-on:click="showModal('view-modal-{{ $forecast->id }}')"
                                class="p-1 mr-2">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.btn>

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $forecasts->links() }}</div>

</div>
