<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAgent.add-advice') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن توصیه</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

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


    @if($advices->count())
        <div class="mt-4">
            <x-tailwind-list.list>
                <div class="bg-pink-100 border my-3 w-full border-pink-400 text-pink-700 px-4 py-3 rounded relative"
                     role="alert">
                    <strong class="font-bold"> توجه :</strong>
                    <span class="block sm:inline">متصدی گرامی توجه داشته باشید که توصیه ثبت شده توسط شما تنها تا 16 ساعت قابل ویرایش است.</span>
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


                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                @if($advice->getHole->Name)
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

                        <x-slot name="buttons">

                            @if(!$advice->agricul&&$advice->agent&&$advice->agent->id==\auth()->user()->agent->id)

                                @if($advice->isEditable())
                                    <x-tailwind-btn.link-btn
                                            href="{{ route('nAgent.edit-advice', $advice) }}"
                                            color="purple"
                                            class="p-1 mr-auto">
                                        <x-icons.edit class="w-4 h-4"></x-icons.edit>
                                    </x-tailwind-btn.link-btn>
                                @endif

                                <x-tailwind-btn.btn
                                        color="red"
                                        x-on:click="showModal('delete-modal-{{ $advice->id }}')"
                                        class="p-1 mr-2">
                                    <x-icons.delete class="w-4 h-4"></x-icons.delete>
                                </x-tailwind-btn.btn>

                            @endif


                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
        </div>

        <div class="mt-2">{{ $advices->links() }}</div>
    @else
        <h1 CLASS="py-5 text-red-900 text-center text-xl">برای این چاه هیچ توصیه ای ثبت نشده است</h1>

    @endif
</div>
