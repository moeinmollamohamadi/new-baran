<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAgricul.add-advice') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن توصیه</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>

            <div class="bg-pink-100 border my-3 w-full border-pink-400 text-pink-700 px-4 py-3 rounded relative"
                 role="alert">
                <strong class="font-bold"> توجه :</strong>
                <span class="block sm:inline">کارشناس گرامی توجه داشته باشید که توصیه ثبت شده توسط شما تنها تا 16 ساعت قابل ویرایش است.</span>
            </div>


            @foreach($advices as $advice)

                <x-tailwind-list.item>

                    <x-tailwind-modal.confirm-delete id="{{ $advice->id }}"/>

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

                    <x-slot name="title">
                        {{ $advice->GetTitle() }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        @php($string = ( mb_strlen($advice->text) > 50) ? mb_substr($advice->text,0,45).'...' :$advice->text )

                        {{ $string }}

                    </p>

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

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            @if($advice->getHole)
                                {{ $advice->getHole->Name }}
                            @else
                                نامشخص
                            @endif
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
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            {{ verta($advice->start)->format('j %B') }}
                            تا
                            {{ verta($advice->expire)->format('j %B y') }}
                        </x-tailwind-badge.badge>

                        @if($advice->agent)
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                متصدی
                                {{$advice->agent->Name_Lname}}
                            </x-tailwind-badge.badge>
                        @elseif($advice->agricul)
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                کارشناس
                                {{$advice->agricul->Name.' '.$advice->agricul->Lname}}
                            </x-tailwind-badge.badge>
                        @endif

                    </x-slot>

                    @php($text="این توصیه را".$advice->LikeNumber()."کشاورز پسندیده وتعداد".$advice->DislikeNumber()." کشاورز نپسندیده اند")
                    <x-slot name="buttons">
                        <x-tailwind-btn.btn
                                color="white"
                                tooltip={{$text}}
                            class="p-1 mr-auto border-white text-gray-500">

                        {{$advice->LikeNumber()}}
                        <x-icons.new-like

                                class="w-5 h-5 text-red-600 mx-1">
                        </x-icons.new-like>

                        {{$advice->DislikeNumber()}}
                        <x-icons.new-dislike

                                class="w-5 h-5 text-red-600 mx-1">
                        </x-icons.new-dislike>


                        </x-tailwind-btn.btn>

                        @if(!$advice->agent&&$advice->agricul&&$advice->agricul->id==\auth()->user()->agricul->id)

                            @if($advice->isEditable())
                                <x-tailwind-btn.link-btn
                                        href="{{ route('nAgricul.edit-advice', $advice) }}"
                                        color="purple"
                                        tooltip="ویرایش توصیه"
                                        class="p-1 mr-auto">
                                    <x-icons.edit class="w-4 h-4"></x-icons.edit>
                                </x-tailwind-btn.link-btn>
                            @endif
                            <x-tailwind-btn.btn
                                    color="red"
                                    tooltip="حذف توصیه"
                                    x-on:click="showModal('delete-modal-{{ $advice->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.delete class="w-4 h-4"></x-icons.delete>
                            </x-tailwind-btn.btn>
                        @endif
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
