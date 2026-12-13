<div>
    <x-form-section class="mt-1" submit="">

        <x-slot name="form">

            @if (session()->has('accepted'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                    {{ session('accepted') }}
                </div>
            @endif



            <div class="col-span-6 sm:col-span-6">
                <h1 class="text-lg font-bold text-center">
                    انتصاب کاربر به ردیاب
                    {{$device->name}}
                </h1>

                <div class="w-full col-span-6 my-3">
                    <div class="gap-4  lg:grid grid-cols-2 my-2">
                        <div class="">
                            <div wire:loading.class="bg-gray-100" wire:target="search" class="relative rounded-lg shadow overflow-hidden bg-white">
                                <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                        <circle cx="10" cy="10" r="7"></circle>
                                        <line x1="21" y1="21" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>
{{--                        <div class="">--}}
{{--                            <select wire:loading.class="bg-gray-100 " wire:target="hid" wire:model="hole_id" class="w-full  rounded-lg shadow overflow-hidden bg-white border-0 text-gray-600 font-medium">--}}
{{--                                <option value="0">همه دستگاه ها</option>--}}
{{--                                @foreach($devices as $device)--}}
{{--                                    <option value="{{ $device->id }}">--}}
{{--                                        {{$device->id}}--}}
{{--                                        ---}}
{{--                                        ردیاب--}}
{{--                                        {{ $device->name }}--}}
{{--                                    </option>--}}
{{--                                @endforeach--}}


{{--                            </select>--}}
{{--                        </div>--}}
                    </div>
                </div>

                <div class="bg-blue-50 shadow-lg" style="height: 60vh;overflow: scroll;border: 2px solid #5c5fff">
                    <div class="p-6">

                        @foreach($users as $user)
                            <x-tailwind-list.item>

                                <x-slot name="status">

                                </x-slot>

                                <x-slot name="rslot">
                                    <div class="w-full justify-between items-start h-full h-100 lg:flex">
                                        <div class="">
                                            <div class="text-lg items-center h-full h-100 flex font-bold mr-2">
                                                <span>
                                                    {{ $user->getNameAttribute() }}-({{ $user->mobile }})
                                                </span>
                                            </div>
                                            <p class="my-1  text-sm">
                                                @if($user->isOwner())
                                                    <span
                                                            class="px-2 text-xs rounded-full border border-blue-500 inline-block text-blue-800">
                                                        کشاورز
                                                    </span>

                                                @endif
                                                @if($user->isOwnerWorker())
                                                    <span
                                                            class="px-2 text-xs rounded-full border border-blue-500 inline-block text-blue-800">
                                                        نماینده کشاورز
                                                    </span>
                                                @endif
                                                @if($user->isAgent())
                                                    <span
                                                            class="px-2 text-xs rounded-full border border-blue-500 inline-block text-blue-800">
                                                        متصدی
                                                    </span>
                                                @endif
                                                @if($user->isAgricul())
                                                    <span
                                                            class="px-2 text-xs rounded-full border border-blue-500 inline-block text-blue-800">
                                                        کارشناس
                                                    </span>
                                                @endif
                                                @if($user->isAdmin())
                                                    <span
                                                            class="px-2 text-xs rounded-full border border-blue-500 inline-block text-blue-800">
                                                        ادمین
                                                    </span>
                                                @endif
                                                @if($user->isApiCompany())
                                                    <span
                                                            class="px-2 text-xs rounded-full border border-blue-500 inline-block text-green-800">
                                                        رابط API
                                                    </span>
                                                @endif
                                            </p>


                                        </div>
                                        <div>
                                            <button
                                                    wire:click="store('{{ $user->id }}')"
                                                    class="box-shadow px-3 py-1 text-xs text-white rounded transition bg-blue-c">
                                                <span>
                                                    <span>
                                                         انتصاب
                                                    </span>
                                                     <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                                          wire:target="store('{{ $user->id }}')"
                                                          aria-hidden="true" focusable="false" data-prefix="far"
                                                          data-icon="sync-alt" role="img"
                                                          xmlns="http://www.w3.org/2000/svg"
                                                          viewBox="0 0 512 512">
                                                            <path fill="currentColor"
                                                                  d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                        </svg>
                                        </span>
                                            </button>

                                        </div>
                                    </div>

                                </x-slot>

                                <x-slot name="title">

                                </x-slot>


                            </x-tailwind-list.item>
                        @endforeach

                    </div>
                </div>

            </div>
        </x-slot>

{{--        <x-slot name="actions">--}}

{{--            <x-action-message class="ml-3" on="store">--}}
{{--                درحال ثبت ...--}}

{{--            </x-action-message>--}}

{{--            <x-button color="green" class="px-4 text-lg py-1 shadow-lg">--}}
{{--                ثبت--}}
{{--            </x-button>--}}
{{--        </x-slot>--}}
    </x-form-section>

</div>
