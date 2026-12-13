<div>
    {{--
        <x-tailwind-list.bar class="mt-4">
            <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-advice') }}">
                <x-slot name="icon">
                    <x-icons.plus class="w-5 h-5"/>
                </x-slot>
                <x-slot name="title">افزودن توصیه</x-slot>
            </x-tailwind-list.bar-link-btn>
        </x-tailwind-list.bar>
    --}}
    <x-tailwind-modal.javascript-modal id="delete-modal-AllDelete" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
        <div class="grid gap-4">
            <h3 class="text-1xl font-bold">تایید حذف</h3>
            <p>آیا از حذف
                همزمان تمام توصیه های انتخاب شده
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
                همزمان تمام توصیه های انتخاب شده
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
                همزمان تمام توصیه های انتخاب شده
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

                <option value="0">همه توصیه ها</option>

                <option value="1">درحال برسی</option>
                <option value="2">تایید شده</option>
                <option value="3">ردشده</option>
            </select>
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
                        tooltip="تایید توصیه های انتخاب شده"
                        onclick="showModal('accept-modal-AllAccept')"
                        class="p-1 mr-2">
                    <x-icons.checked class="w-4 h-4"></x-icons.checked>
                    تایید
                </x-tailwind-btn.btn>
                <x-tailwind-btn.btn
                        color="red"
                        tooltip="حذف توصیه های انتخاب شده"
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

        {{--        <x-select-box model="hid" class="mt-4 ">--}}
        {{--            <x-slot name="options">--}}
        {{--                <option value="0">همه چاه ها</option>--}}
        {{--                @foreach($holes as $hole)--}}
        {{--                    <option value="{{ $hole->id }}">--}}
        {{--                        {{$hole->id}}--}}
        {{--                        ---}}
        {{--                        چاه--}}
        {{--                        {{ $hole->Name }}--}}
        {{--                    </option>--}}
        {{--                @endforeach--}}
        {{--            </x-slot>--}}
        {{--        </x-select-box>--}}
        {{--        <x-select-box model="filter" class="mt-4 ">--}}
        {{--            <x-slot name="options">--}}
        {{--                <option value="0">همه توصیه ها</option>--}}

        {{--                <option value="1">درحال برسی</option>--}}
        {{--                <option value="2">تایید شده</option>--}}
        {{--                <option value="3">ردشده</option>--}}

        {{--            </x-slot>--}}
        {{--        </x-select-box>--}}


    </div>
    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($advices as $advice)

                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($advice->is_accept)
                            <x-tailwind-status.status color="green">
                                تایید شده
                            </x-tailwind-status.status>
                        @elseif($advice->is_refused)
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
                        $check = in_array($advice->id, $advices_array);
                        ?>
                    <x-slot name="title">
                        <input type="checkbox"
                               wire:click="addarry({{$advice}})"
                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline"
                               @if($check) checked @endif>

                        {{ $advice->GetTitle() }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        @php($string = ( mb_strlen($advice->text) > 50) ? mb_substr($advice->text,0,45).'...' :$advice->text )

                        {{ $string }}

                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            @if($advice->getHole && $advice->getHole->Name)
                                {{ $advice->getHole->Name }}
                            @else
                                نامشخص
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            {{ $advice->getAuthorName() }}
                        </x-tailwind-badge.badge>
                        @if($advice->voice_call)
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                تماس
                            </x-tailwind-badge.badge>
                        @endif
                        @if($advice->sms)
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                پیامک
                            </x-tailwind-badge.badge>
                        @endif
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            {{ verta($advice->start)->format('j %B') }}
                            تا
                            {{ verta($advice->expire)->format('j %B y') }}
                        </x-tailwind-badge.badge>

                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $advice->id }}"/>
                    <x-tailwind-modal.confirm-accept id="{{ $advice->id }}"/>
                    <x-tailwind-modal.confirm-reject id="{{ $advice->id }}"/>
                    <x-tailwind-modal.javascript-modal id="view-modal-{{ $advice->id }}"
                                                       class="w-auto sm:w-4/5 lg:w-2/3 m-4">
                        <div class="grid gap-4">
                            <h2 class="text-center text-body py-3">
                                متن توصیه
                            </h2>
                            <p class="text-sm text-center">
                                {{ $advice->text }}
                            </p>
                            <div class="flex justify-center my-2">
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('view-modal-{{ $advice->id }}')">بستن
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>

                    @if($advice->is_refused)
                        <x-tailwind-modal.javascript-modal id="refused-modal-{{ $advice->id }}"
                                                           class="w-auto sm:w-4/5 lg:w-2/3 m-4">
                            <div class="grid gap-4">
                                <h2 class="text-center text-body py-3">
                                    دلیل رد توصیه
                                </h2>
                                <p class="text-sm text-center">
                                    {{ $advice->reason_refused }}
                                </p>
                                <div class="flex justify-center my-2">
                                    <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                            @click="hideModal('refused-modal-{{ $advice->id }}')">بستن
                                    </button>
                                </div>
                            </div>
                        </x-tailwind-modal.javascript-modal>
                    @endif

                    @php($text="این توصیه را".$advice->LikeNumber()."کشاورز پسندیده وتعداد".$advice->DislikeNumber()." کشاورز نپسندیده اند")
                    <x-slot name="buttons">
                        <x-tailwind-btn.btn
                                color="white"
                                tooltip={{$text}}
                            class="p-1 mr-auto border-white text-gray-500
                        ">

                        {{$advice->LikeNumber()}}
                        <x-icons.new-like

                                class="w-5 h-5 text-red-600 mx-1">
                        </x-icons.new-like>

                        {{$advice->DislikeNumber()}}
                        <x-icons.new-dislike

                                class="w-5 h-5 text-red-600 mx-1">
                        </x-icons.new-dislike>


                        </x-tailwind-btn.btn>


                        @if(!$advice->is_accept && !$advice->is_refused)
                            <x-tailwind-btn.btn
                                    color="green"
                                    tooltip="تایید توصیه"
                                    onclick="showModal('accept-modal-{{ $advice->id }}')"
                                    class="p-1 mr-auto">
                                <x-icons.checked class="w-4 h-4"></x-icons.checked>
                            </x-tailwind-btn.btn>
                            <x-tailwind-btn.link-btn
                                    color="yellow"
                                    tooltip="رد توصیه"
                                    href="{{ route('nAdmin.reject-advices', ['advice'=>$advice]) }}"
                                    class="p-1 mr-2">
                                <x-icons.unchecked class="w-4 h-4"></x-icons.unchecked>
                            </x-tailwind-btn.link-btn>
                        @endif
                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف توصیه"
                                onclick="showModal('delete-modal-{{ $advice->id }}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>

                        <x-tailwind-btn.btn
                                color="green"
                                tooltip="نمایش کامل توصیه"
                                x-on:click="showModal('view-modal-{{ $advice->id }}')"
                                class="p-1 mr-2">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.btn>
                        @if($advice->is_refused)
                            <x-tailwind-btn.btn
                                    color="pink"
                                    tooltip="دلیل ردتوصیه"
                                    x-on:click="showModal('refused-modal-{{ $advice->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.reject class="w-4 h-4"></x-icons.reject>
                                <span class="text-xs px-1">
                                    دلیل رد
                                </span>
                            </x-tailwind-btn.btn>
                        @endif


                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $advices->links() }}</div>
</div>
