<div>
    <?php
    $count_note_agents=0;
    ?>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-agent') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن متصدی</x-slot>
        </x-tailwind-list.bar-link-btn>
{{--        <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.show-notes-agents') }}">--}}
{{--            <x-slot name="icon">--}}
{{--                <svg  class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M17 16q-1.25 0-2.125-.875T14 13t.875-2.125T17 10t2.125.875T20 13t-.875 2.125T17 16m-6 7v-4.275q1.05-.6 2.15-1t2.3-.6L17 19l1.55-1.875q1.2.15 2.3.575t2.15 1V23zm-2-2H3V3h18v7q-.775-.975-1.75-1.487T17 8V7H7v2h7q-.5.4-.9.9t-.675 1.1H7v2h5q0 .525.113 1.025t.312.975H7v2h2z"/></svg>--}}
{{--            </x-slot>--}}
{{--            <x-slot name="title">مدیریت یادداشت ها</x-slot>--}}
{{--        </x-tailwind-list.bar-link-btn>--}}

{{--    </x-tailwind-list.bar>--}}

            <div class="relative inline-flex">
                <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.show-notes-agents') }}">
                    <x-slot name="icon">
                        <svg  class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M17 16q-1.25 0-2.125-.875T14 13t.875-2.125T17 10t2.125.875T20 13t-.875 2.125T17 16m-6 7v-4.275q1.05-.6 2.15-1t2.3-.6L17 19l1.55-1.875q1.2.15 2.3.575t2.15 1V23zm-2-2H3V3h18v7q-.775-.975-1.75-1.487T17 8V7H7v2h7q-.5.4-.9.9t-.675 1.1H7v2h5q0 .525.113 1.025t.312.975H7v2h2z"/></svg>
                    </x-slot>

                    <x-slot name="title">مدیریت یادداشت ها</x-slot>
                </x-tailwind-list.bar-link-btn>
                <div class="absolute top-0 left-0 -mt-2 -ml-1 px-1.5 bg-red-500 text-white text-xs font-bold rounded-full shadow-md z-10 flex items-center justify-center" style="min-width: 15px; height: 17px; font-size: 0.65rem;">
                    <?php

                    $count_note_agents=$notes=\App\Models\Notes::query()->whereNotNull('agent_id')->get()->count();


                    ?>
                    {{ $count_note_agents }}
                </div>
            </div>
    </x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($agents as $key => $agent)
                    <?php
                    $count_note_agent=0;
                    ?>
                <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <div class="lg:flex justify-start items-center">
                            <div>

                                <img src="{{url($photo_url->address??'images/profile.png') }}"
                                     class="rounded-full w-16 h-16 border border-gray-500"/>

                            </div>

                            <div class="font-bold text-lg mx-1">
                                {{$key+1}}-{{ $agent->getName() }}

                            </div>

                        </div>

                    </x-slot>

                    <x-slot name="status">
                        @if($agent->is_active)
                            <x-tailwind-status.status color="green">
                                فعال
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                غیرفعال
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                    </x-slot>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            {{ $agent->Mobile }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            تعداد چاه ها:
                            {{ $agent->getHoles()->count() }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            آخرین ورود
                            :
                            <p class="inline-block font-bold" style="direction: ltr;">
                                {{ verta($agent->lastLogin())->format('Y/m/d H:i') }}
                            </p>
                        </x-tailwind-badge.badge>


                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $agent->id }}"/>
                    <x-global.modal id="toggleActivation-modal-{{ $agent->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                        <div class="grid gap-4">
                            <h3 class="text-1xl font-bold">تایید {{ $agent->getActivationToggleStatusText() }} سازی</h3>
                            <p>آیا از {{ $agent->getActivationToggleStatusText() }} سازی {{ $agent->getName() }} مطمعن
                                هستید؟</p>
                            <div>
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        onclick="hideModal('toggleActivation-modal-{{ $agent->id }}')">انصراف
                                </button>
                                <button class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                                        onclick="hideModal('toggleActivation-modal-{{ $agent->id }}')"
                                        wire:click="toggleActivation({{ $agent->id }})">{{ $agent->getActivationToggleStatusText() }}
                                    سازی
                                </button>
                            </div>
                        </div>
                    </x-global.modal>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.show-water-management-agent' , ['agent_id'=>$agent->id]) }}"
                                color="blue"
                                tooltip="مدیریت آبیاری"
                                class="p-1 mr-auto">
                            <x-icons.water class="w-4 h-4"></x-icons.water>
                        </x-tailwind-btn.link-btn>
                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                            href="{{ route('nAdmin.show-owner', $agent) }}"--}}
                        {{--                            color="pink"--}}
                        {{--                            tooltip="گفتوگو"--}}
                        {{--                            class="p-1 mr-2">--}}
                        {{--                            <x-icons.conversation class="w-4 h-4"></x-icons.conversation>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}

                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                            href="{{ route('nAdmin.requests',  ['agent_id'=>$agent->id]) }}"--}}
                        {{--                            tooltip=" درخواست ها"--}}
                        {{--                            color="gray"--}}
                        {{--                            class="p-1 mr-2">--}}
                        {{--                            <x-icons.request class="w-4 h-4"></x-icons.request>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}





{{--                        <x-tailwind-btn.link-btn--}}
{{--                                href="{{url(route('nAdmin.notes-agent', ['agent_id'=>$agent->id]))}}"--}}
{{--                                tooltip="یادداشت ها"--}}
{{--                                color="pink"--}}
{{--                                class="p-1 mr-2">--}}
{{--                            <svg  class="w-4 h-4"  xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36"><path fill="currentColor" d="m33 6.4l-3.7-3.7a1.71 1.71 0 0 0-2.36 0L23.65 6H6a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2h22a2 2 0 0 0 2-2V11.76l3-3a1.67 1.67 0 0 0 0-2.36M18.83 20.13l-4.19.93l1-4.15l9.55-9.57l3.23 3.23ZM29.5 9.43L26.27 6.2l1.85-1.85l3.23 3.23Z" class="clr-i-solid clr-i-solid-path-1"/><path fill="none" d="M0 0h36v36H0z"/></svg>--}}
{{--                        </x-tailwind-btn.link-btn>--}}




                        <div class="relative inline-flex">
                            <x-tailwind-btn.link-btn
                                    href="{{url(route('nAdmin.notes-agent', ['agent_id'=>$agent->id]))}}"
                                    tooltip="یادداشت ها"
                                    color="pink"
                                    class="p-1 mr-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36"><path fill="currentColor" d="m33 6.4l-3.7-3.7a1.71 1.71 0 0 0-2.36 0L23.65 6H6a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2h22a2 2 0 0 0 2-2V11.76l3-3a1.67 1.67 0 0 0 0-2.36M18.83 20.13l-4.19.93l1-4.15l9.55-9.57l3.23 3.23ZM29.5 9.43L26.27 6.2l1.85-1.85l3.23 3.23Z" class="clr-i-solid clr-i-solid-path-1"/><path fill="none" d="M0 0h36v36H0z"/></svg>
                            </x-tailwind-btn.link-btn>


                            <div class="absolute top-0 right-0 -mt-1 -mr-1 px-1.5 bg-red-500 text-white text-xs font-bold rounded-full shadow-md z-10 flex items-center justify-center" style="min-width: 15px; height: 17px; font-size: 0.65rem;">
                                    <?php

                                    $count_note_agent=$notes=\App\Models\Notes::query()->where('agent_id',$agent->id)->get()->count();


                                    ?>
                                {{ $count_note_agent }}
                            </div>
                        </div>
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.general-inform', ['agent_id'=>$agent->id]) }}"
                                tooltip=" پیامک"
                                color="green"
                                class="p-1 mr-2">
                            <x-icons.sms class="w-4 h-4"></x-icons.sms>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.show-cart-agent', ['agent'=>$agent]) }}"
                                color="gray"
                                target="_blank"
                                tooltip="نمایش کارت"
                                class="p-1 mr-2">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                                 width="1.13em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 576 512">
                                <path fill="currentColor"
                                      d="M528 64H384v96H192V64H48C21.5 64 0 85.5 0 112v352c0 26.5 21.5 48 48 48h480c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48zM288 224c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64zm93.3 224H194.7c-10.4 0-18.8-10-15.6-19.8c8.3-25.6 32.4-44.2 60.9-44.2h8.2c12.3 5.1 25.7 8 39.8 8s27.6-2.9 39.8-8h8.2c28.4 0 52.5 18.5 60.9 44.2c3.2 9.8-5.2 19.8-15.6 19.8zM352 32c0-17.7-14.3-32-32-32h-64c-17.7 0-32 14.3-32 32v96h128V32z"/>
                            </svg>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.edit-agent', $agent) }}"
                                color="purple"
                                tooltip="ویرایش مشخصات"
                                class="p-1 mr-2">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>

                        @if($agent->is_active)
                            <x-tailwind-btn.btn
                                    color="pink"
                                    tooltip="  غیرفعال سازی "
                                    onclick="showModal('toggleActivation-modal-{{ $agent->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.sad class="w-4 h-4"></x-icons.sad>

                            </x-tailwind-btn.btn>
                        @else
                            <x-tailwind-btn.btn
                                    color="green"
                                    tooltip="فعال "
                                    onclick="showModal('toggleActivation-modal-{{ $agent->id }}')"
                                    class="p-1 mr-2">

                                <x-icons.happy class="w-4 h-4"></x-icons.happy>

                            </x-tailwind-btn.btn>
                        @endif



{{--                        <x-tailwind-btn.btn--}}
{{--                                color="yellow"--}}
{{--                                tooltip="فعال یا غیرفعال سازی "--}}
{{--                                onclick="showModal('toggleActivation-modal-{{ $agent->id }}')"--}}
{{--                                class="p-1 mr-2">--}}
{{--                            @if($agent->is_active)--}}
{{--                                <x-icons.sad class="w-4 h-4"></x-icons.sad>--}}
{{--                            @else--}}
{{--                                <x-icons.happy class="w-4 h-4"></x-icons.happy>--}}
{{--                            @endif--}}
{{--                        </x-tailwind-btn.btn>--}}

                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف"
                                onclick="showModal('delete-modal-{{ $agent->id }}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>


                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-4">
        {{ $agents->links() }}
    </div>

</div>
