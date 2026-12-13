<div> <?php
      $count_note_apies=0;
      ?>

    <x-admin.breadcrumb title="مدیریت APIs"/>

    <div class="mb-4 mt-5 flex justify-between items-center">
        <div class="flex-1 pl-4">
            <div wire:loading.class="bg-gray-100"
                 wire:target="search"
                 class="relative rounded-lg shadow overflow-hidden bg-white md:w-1/3">
                <input type="search"
                       wire:model.debounce.2s="search"
                       wire:loading.attr="disabled"
                       class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg focus:outline-none focus:shadow-outline text-gray-600 font-medium"
                       placeholder="جست و جو ..">
                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                        <circle cx="10" cy="10" r="7"/>
                        <line x1="21" y1="21" x2="15" y2="15"/>
                    </svg>
                </div>
            </div>
        </div>
        <div>
            <div class="flex">
                <div class="shadow rounded-lg relative">
                    <a href="{{ route('nAdmin.add-api') }}"
                       class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 font-semibold py-2 px-2 md:px-4">
                        <span class="hidden md:block">افزودن</span>
                        <svg class="w-5 h-5 md:mr-2" xmlns="http://www.w3.org/2000/svg"
                             focusable="false" width="1em" height="1em"
                             stroke="currentColor"
                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 16 16">
                            <g fill="black">
                                <path fill-rule="evenodd"
                                      d="M8 3.5a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5H4a.5.5 0 0 1 0-1h3.5V4a.5.5 0 0 1 .5-.5z"/>
                                <path fill-rule="evenodd"
                                      d="M7.5 8a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0V8z"/>
                            </g>
                        </svg>
                    </a>
                </div>
{{--                <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.show-notes-apies') }}">--}}
{{--                    <x-slot name="icon">--}}
{{--                        <svg  class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M17 16q-1.25 0-2.125-.875T14 13t.875-2.125T17 10t2.125.875T20 13t-.875 2.125T17 16m-6 7v-4.275q1.05-.6 2.15-1t2.3-.6L17 19l1.55-1.875q1.2.15 2.3.575t2.15 1V23zm-2-2H3V3h18v7q-.775-.975-1.75-1.487T17 8V7H7v2h7q-.5.4-.9.9t-.675 1.1H7v2h5q0 .525.113 1.025t.312.975H7v2h2z"/></svg>--}}
{{--                    </x-slot>--}}
{{--                    <x-slot name="title">مدیریت یادداشت ها</x-slot>--}}
                {{--                </x-tailwind-list.bar-link-btn>--}}



                    <div class="relative inline-flex">
                        <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.show-notes-apies') }}">
                            <x-slot name="icon">
                                <svg  class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M17 16q-1.25 0-2.125-.875T14 13t.875-2.125T17 10t2.125.875T20 13t-.875 2.125T17 16m-6 7v-4.275q1.05-.6 2.15-1t2.3-.6L17 19l1.55-1.875q1.2.15 2.3.575t2.15 1V23zm-2-2H3V3h18v7q-.775-.975-1.75-1.487T17 8V7H7v2h7q-.5.4-.9.9t-.675 1.1H7v2h5q0 .525.113 1.025t.312.975H7v2h2z"/></svg>
                            </x-slot>

                            <x-slot name="title">مدیریت یادداشت ها</x-slot>
                        </x-tailwind-list.bar-link-btn>
                        <div class="absolute top-0 left-0 -mt-2 -ml-1 px-1.5 bg-red-500 text-white text-xs font-bold rounded-full shadow-md z-10 flex items-center justify-center" style="min-width: 15px; height: 17px; font-size: 0.65rem;">
                            <?php

                            $count_note_apies=$notes=\App\Models\Notes::query()->whereNotNull('api_company_id')->get()->count();


                            ?>
                            {{ $count_note_apies }}
                        </div>
                    </div>



            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($apis as $api)
                <livewire:admin.components.api wire:ignore :company="$api->id"/>
            @endforeach
        </div>
    </div>

{{--    <div  class="mt-2">{{ $apis->links() }}</div>--}}

</div>
