<div>

    <div class="mt-4 flex justify-start items-center">
        <div class=" pl-4 ">
            <div wire:loading.class="bg-gray-100"
                 wire:target="search"
                 class="relative rounded-lg shadow overflow-hidden bg-white ">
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
        <div class="w-full">
            <x-select-box model="hid" class="w-full">
                <x-slot name="options" class="w-full">
                    <option value="0">همه چاه ها</option>
                    @foreach($holes as $hole)
                        <option value="{{ $hole->hole->id }}">
                            {{$hole->hole->id}}
                            -
                            چاه
                            {{ $hole->hole->Name }}
                        </option>
                    @endforeach

                </x-slot>
            </x-select-box>

        </div>

    </div>

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($pieces as $piece)
                @php($isLevelSet = $piece->isLevelSet())
                <div class="flex-shrink pb-2 px-2 w-full">
                    <div
                            class="w-full grid gap-2 text-right p-2 shadow rounded-md bg-white border @if($isLevelSet) border-green-300 @else border-yellow-300 @endif">
                        <div class="flex justify-between flex-row-reverse">
                            @if($isLevelSet)
                                <p class="text-left text-yellow-400 text-sm">

                                </p>
                            @else
                                <p class="text-left text-yellow-400 text-sm">
                                    بدون مرحله
                                </p>
                            @endif

                            <h3 class="font-bold text-md">
                                <span >{{ $piece->Name }}</span>
                            </h3>

                        </div>
                        <p>
                            @if($piece->level)
                                <span class="text-sm">
                                    ({{ $piece->level['title']}})
                                </span>
                            @else
                                <span class="text-red-700 text-sm">
                                    ( مرحله یافت نشد!)
                                </span>

                            @endif
                        </p>



                        <div class="w-full text-xs flex flex-wrap items-center justify-content-center">
                            <span class="m-1 text-blue-500 border border-blue-300 text-center rounded-md p-1">
                                چاه {{ $piece->hole->Name }}
                            </span>

                            <span class="m-1 text-purple-500 border border-purple-300 text-center rounded-md p-1">
                                {{$piece->owner->Name??''}} {{$piece->owner->Lname??'یافت نشد'}}
                            </span>

                            <span class="m-1 text-green-500 border border-green-300 text-center rounded-md p-1">
                                {{ $piece->product->Name }} {{ $piece->product->Type }}
                            </span>

                            <span class="m-1 text-yellow-500 border border-yellow-300 text-center rounded-md p-1">
                                {{ $piece->soil_name ?? '' }}
                            </span>

                            <span class="m-1 text-green-500 border border-green-300 text-center rounded-md p-1">
                                GDD
                                :
                                {{ round($piece->level['sum_gdd'] ?? 0,2) }}
                            </span>


                        <?php $dev=$piece->hole->Get_soilmoisture($piece->id) ?>
                            @if($dev)
                                <span class="m-1 text-pink-500 border border-pink-300 text-center rounded-md p-1">
                                 <span>
                                       <svg class="inline w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3c1.864 0 2.796 0 3.53.304A4 4 0 0 1 8.697 5.47C9 6.204 9 7.136 9 9c-1.864 0-2.796 0-3.53-.304A4 4 0 0 1 3.303 6.53C3 5.796 3 4.864 3 3m10 2c-1.242 0-1.864 0-2.354.203c-.653.27-1.172.79-1.443 1.443C9 7.136 9 7.757 9 9c1.242 0 1.864 0 2.354-.203a2.67 2.67 0 0 0 1.443-1.443C13 6.864 13 6.243 13 5M9 9v5m4 0H3m10 3H3m10 3H3m16 1a3 3 0 0 0 2.365-4.846c-.504-.645-.756-.967-.81-1.125s-.055-.366-.055-.781V10.5a1.5 1.5 0 0 0-3 0v3.748c0 .415 0 .622-.055.78c-.054.159-.306.481-.81 1.126A3 3 0 0 0 19 21" color="currentColor"/></svg>
                                  </span>
                                مجهز به
                                دستگاه رطوبت خاک
                                شماره
                                <span class="text-md">
                                                            {{$dev->serial_number}}
                                 </span>
                            </span>
                            @endif
                            <!-- کارهای انجام‌شده  -->
{{--                            @if($piece->tasks_done->count())--}}
{{--                                <span class="m-1 text-red-500 border border-red-300 text-center rounded-md p-1 inline-block">--}}
{{--        @foreach($piece->tasks_done as $index => $task)--}}
{{--                                        {{ $task->title }}--}}
{{--                                        @if($task->description)--}}
{{--                                            - <span class="text-xs text-gray-500">{{ $task->description }}</span>--}}
{{--                                        @endif--}}
{{--                                        @if(!$loop->last)--}}
{{--                                            ,--}}
{{--                                        @endif--}}
{{--                                    @endforeach--}}
{{--    </span>--}}
{{--                            @endif--}}





                            <div class="w-full h-2 md:hidden"></div>

                            <x-abutton tooltip="ویرایش "
                                       href="{{ route('nAgricul.edit-piece', $piece) }}" color="yellow"
                                       class="p-1 mr-auto">
                                <x-icons.edit class="w-4 h-4"></x-icons.edit>
                            </x-abutton>
                            <x-abutton tooltip="خروجی رطوبت خاک "
                                       href="{{ route('nAgricul.export-piece', $piece) }}" color="gray"
                                       class="p-1 mr-1">
                                <x-icons.export class="w-4 h-4"></x-icons.export>
                            </x-abutton>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-2">{{ $pieces->links() }}</div>

</div>
