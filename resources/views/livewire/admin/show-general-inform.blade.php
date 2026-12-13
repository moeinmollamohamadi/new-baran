<div>

    <x-admin.breadcrumb title="اطلاع رسانی جامع"/>


    <x-form-section class="mt-4" submit="send">

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="text" value="متن پیامک"/>
                <p class="my-2 text-sm text-red-400">
                    **
                    به صورت خودکار در انتها نام شرکت اضافه خواهد گردید.
                </p>
                <x-textarea id="text" class="mt-1 block w-full" wire:model.lazy="text"/>
                <x-input-error for="text" class="mt-2"/>
            </div>
            @if (session()->has('accepted'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                    {{ session('accepted') }}
                </div>
            @endif

        @if(!$agent_id)
                <div class="col-span-6 sm:col-span-4" x-data="{selected:null}">
                    <div class="bg-green-200  cursor-pointer px-6 py-4 text-left"
                         @click="selected !== 4 ? selected = 4 : selected = null">
                        <div class=" text-center">
					<span>
                    کشاورزان
                        @if(!$owner_id)
                            ({{ \App\Models\Owner::query()->count() }} نفر)
                        @else
                            ( یک نفر )
                        @endif
                    </span>
                            <svg fill="currentColor" viewBox="0 0 20 20"
                                 :class="{'rotate-180': selected, 'rotate-0': !selected}"
                                 class="w-4 h-4  transition-transform duration-200 transform inline-block">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="relative  overflow-hidden bg-green-100  transition-all max-h-0 duration-700" style=""
                         x-ref="container4"
                         x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">
                        <div class="px-3 pt-4">
                            <div wire:loading.class="bg-gray-100" wire:target="search" class="relative rounded-lg shadow overflow-hidden bg-white">
                                <input type="search" wire:model.debounce.2s="search_owner" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                        <circle cx="10" cy="10" r="7"></circle>
                                        <line x1="21" y1="21" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            @if(!$owner_id)
                                <label
                                        class="text-teal-500 flex justify-start items-center hover:bg-green-200 px-2 py-2 rounded-lg cursor-pointer">
                                    <input type="checkbox"
                                           wire:click="OwnerAll()"
                                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                    تمام کشاورزان
                                </label>
                            @endif

                            @foreach($own as $i =>$o)
                                <label
                                        class="text-teal-500 flex justify-start items-center hover:bg-green-200 px-2 py-2 rounded-lg cursor-pointer">
                                    <input type="checkbox"
                                           wire:model.lazy="owners.{{$i}}.check"
                                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                    {{ $o['name'] }}
                                    ({{ $o['mobile'] }})
                                </label>
                            @endforeach

                        </div>
                    </div>

                </div>
            @endif

            @if(!$owner_id)
                <div class="col-span-6 sm:col-span-4" x-data="{selected:null}">
                    <div class="bg-blue-200  cursor-pointer px-6 py-4 text-left"
                         @click="selected !== 4 ? selected = 4 : selected = null">
                        <div class=" text-center">
					<span>
                        متصدیان
                        @if(!$agent_id)
                            ({{ \App\Models\Agent::query()->count() }} نفر)
                        @else
                            ( یک نفر )
                        @endif


                    </span>
                            <svg fill="currentColor" viewBox="0 0 20 20"
                                 :class="{'rotate-180': selected, 'rotate-0': !selected}"
                                 class="w-4 h-4  transition-transform duration-200 transform inline-block">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="relative  overflow-hidden bg-blue-100  transition-all max-h-0 duration-700" style=""
                         x-ref="container4"
                         x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">
                        <div class="px-3 pt-4">
                            <div wire:loading.class="bg-gray-100" wire:target="search" class="relative rounded-lg shadow overflow-hidden bg-white">
                                <input type="search" wire:model.debounce.2s="search_agent" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                        <circle cx="10" cy="10" r="7"></circle>
                                        <line x1="21" y1="21" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            @if(!$agent_id)
                                <label
                                        class="text-teal-500 flex justify-start items-center hover:bg-blue-200 px-2 py-2 rounded-lg cursor-pointer">
                                    <input type="checkbox"
                                           wire:click="AgentAll()"
                                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                    تمام متصدیان
                                </label>
                            @endif

                            @foreach($agen as $i =>$ag)
                                <label
                                        class="text-teal-500 flex justify-start items-center hover:bg-blue-200 px-2 py-2 rounded-lg cursor-pointer">
                                    <input type="checkbox"
                                           wire:model.lazy="agents.{{$i}}.check"
                                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                    {{ $ag['name'] }}
                                    ({{ $ag['mobile'] }})
                                </label>
                            @endforeach

                        </div>
                    </div>

                </div>
            @endif

            @if(!$owner_id && !$agent_id)
                <div class="col-span-6 sm:col-span-4" x-data="{selected:null}">
                    <div class="bg-yellow-200  cursor-pointer px-6 py-4 text-left"
                         @click="selected !== 4 ? selected = 4 : selected = null">
                        <div class=" text-center">
					<span>
                        کارشناسان
                        ({{ \App\Models\Agricul::query()->count() }} نفر)
                    </span>
                            <svg fill="currentColor" viewBox="0 0 20 20"
                                 :class="{'rotate-180': selected, 'rotate-0': !selected}"
                                 class="w-4 h-4  transition-transform duration-200 transform inline-block">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"></path>
                            </svg>

                        </div>
                    </div>

                    <div class="relative  overflow-hidden bg-yellow-100  transition-all max-h-0 duration-700" style=""
                         x-ref="container4"
                         x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">
                        <div class="px-3 pt-4">
                            <div wire:loading.class="bg-gray-100" wire:target="search" class="relative rounded-lg shadow overflow-hidden bg-white">
                                <input type="search" wire:model.debounce.2s="search_agricul" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                        <circle cx="10" cy="10" r="7"></circle>
                                        <line x1="21" y1="21" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <label
                                    class="text-teal-500 flex justify-start items-center hover:bg-yellow-200 px-2 py-2 rounded-lg cursor-pointer">
                                <input type="checkbox"
                                       wire:click="AgricultureAll"
                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                تمام کارشناسان
                            </label>

                            @foreach($agri as $i =>$agr)
                                <label
                                        class="text-teal-500 flex justify-start items-center hover:bg-yellow-200 px-2 py-2 rounded-lg cursor-pointer">
                                    <input type="checkbox"
                                           wire:model.lazy="agricultures.{{$i}}.check"
                                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                    {{ $agr['name'] }}
                                    ({{ $agr['mobile'] }})
                                </label>
                            @endforeach

                        </div>
                    </div>

                </div>

            @endif

            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <label--}}
            {{--                    class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">--}}
            {{--                    <input type="checkbox"--}}
            {{--                           wire:model.lazy="owners"--}}
            {{--                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">--}}
            {{--                    کشاورزان--}}
            {{--                    ({{ \App\Models\Owner::query()->count() }} نفر)--}}
            {{--                </label>--}}
            {{--                <label--}}
            {{--                    class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">--}}
            {{--                    <input type="checkbox"--}}
            {{--                           wire:model.lazy="agents"--}}
            {{--                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">--}}
            {{--                    متصدیان--}}
            {{--                    ({{ \App\Models\Agent::query()->count() }} نفر)--}}
            {{--                </label>--}}
            {{--                <label--}}
            {{--                    class="text-teal-500 inline-flex justify-between items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">--}}
            {{--                    <input type="checkbox"--}}
            {{--                           wire:model.lazy="agricultures"--}}
            {{--                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">--}}
            {{--                    کارشناسان--}}
            {{--                    ({{ \App\Models\Agricul::query()->count() }} نفر)--}}
            {{--                </label>--}}
            {{--            </div>--}}
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ارسال شد.
            </x-action-message>

            <x-button class="p-2">
                ارسال
            </x-button>
        </x-slot>
    </x-form-section>
</div>
