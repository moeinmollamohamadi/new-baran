<div>

    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nOwner.add-request') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن درخواست</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <x-select-piece-owner></x-select-piece-owner>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($requests as $request)

                <x-tailwind-list.item>
                    <x-slot name="status">
                        @if($request->is_anwsered==1)
                            <x-tailwind-status.status color="green">
                                پاسخ داده شده
                            </x-tailwind-status.status>
                        @elseif($request->is_anwsered==0)
                            <x-tailwind-status.status color="red">
                                پاسخ داده نشده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                درانتظار بررسی
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                        {{ $request->title }}
                    </x-slot>

                    {{--
                                        <p class="text-sm">
                                            {{ $request->hole->township->standard_name }}
                                            :
                                            {{ $request->hole->AddressHole }}
                                        </p>
                    --}}

                    <x-slot name="badges">
                        {{--
                                                <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                                    چاه
                                                    {{ $request->hole->Name }}
                                                </x-tailwind-badge.badge>
                        --}}

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            کارشناس

                            {{ $request->getAgri() }}

                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            {{ verta($request->cdate)->format('j %B Y') }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            میانگین زمان پاسخ
                            :
                            {{$request->Zaman??'نامشخص'}}
                        </x-tailwind-badge.badge>
                        @if ($request->is_anwsered==0)
                            <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                مشاهده نشده توسط کارشناس
                            </x-tailwind-badge.badge>
                        @elseif ($request->is_anwsered==1)
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                مشاهده شده توسط کارشناس
                            </x-tailwind-badge.badge>
                        @endif

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            {{$request->getHoleName($request->hid)}}
                        </x-tailwind-badge.badge>

                        @if ($request->Price!=null&&$request->Price==0)
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                رایگان
                            </x-tailwind-badge.badge>
                        @elseif ($request->Price>0)
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                {{$request->Price}}
                                تومان
                            </x-tailwind-badge.badge>
                        @endif

                        <x-tailwind-modal.javascript-modal id="view-modal-{{ $request->reqid }}"
                                                           class="w-auto sm:w-4/5 text-lg lg:w-2/3 m-4">
                            <div class="grid gap-4">

                                    <?php
                                    $req = $this->loadAnswer($request->reqid);
                                    ?>

                                @if(isset($req))
                                    {{$req->txtres}}
                                @else
                                    هیچ پاسخی ثبت نشده است.
                                @endif
                                <div class="flex justify-center my-2">
                                    <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                            @click="hideModal('view-modal-{{ $request->reqid }}')">بستن
                                    </button>
                                </div>
                            </div>
                        </x-tailwind-modal.javascript-modal>


                    </x-slot>

                    @if($request->is_anwsered ==1)
                        <x-slot name="buttons">
                            <x-tailwind-btn.btn
                                    color="purple"
                                    x-on:click="showModal('view-modal-{{ $request->reqid }}')"
                                    class="p-1 mr-auto">
                                <x-icons.view class="w-4 h-4"></x-icons.view>
                            </x-tailwind-btn.btn>
                        </x-slot>
                    @endif

                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
    <p>

    </p>


</div>
