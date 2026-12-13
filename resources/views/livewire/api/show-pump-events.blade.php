
<div>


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


    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif
    @php
        $lastStatus = null;
    @endphp
    <div class="mt-4">
        @if($logs->count() > 0)
            <x-tailwind-list.list>
                @foreach($logs as $log)
                    @if($lastStatus !== $log->status)
                        <x-tailwind-list.item>
                            <x-slot name="rslot">
                                <div class="lg:flex justify-start items-center">
                                    <div>
                                        @if($log->status == 1)
                                            <x-icons.electrical class="w-8 h-8 ml-3 hidden md:block text-green-700"/>
                                        @else
                                            <x-icons.off class="w-8 h-8 ml-3 hidden md:block text-red-700	"/>
                                        @endif

                                    </div>
                                    <div class="font-bold text-md">
                                        @if($log->status == 1)
                                            پمپ روشن
                                        @else
                                            پمپ خاموش
                                        @endif
                                    </div>
                                </div>
                            </x-slot>


                            <x-slot name="title">


                            </x-slot>


                            <x-slot name="badges">
                                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                    چاه
                                    {{   $log->HoleName($log->hid)}}
                                </x-tailwind-badge.badge>
                                <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                    <div style="direction: ltr">
                                        {{ verta($log->created_at)->formatDatetime() }}
                                    </div>
                                </x-tailwind-badge.badge>
                                @if($log->statustext)
                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                        <div style="direction: ltr">
                                            {{ $log->statustext??'' }}
                                        </div>
                                    </x-tailwind-badge.badge>
                                @endif

                                @if($log->power == 1)
                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                        <div style="direction: ltr">

                                            برق وصل
                                        </div>
                                    </x-tailwind-badge.badge>

                                @elseif($log->power == 0)
                                    <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                        <div style="direction: ltr">

                                            برق قطع
                                        </div>
                                    </x-tailwind-badge.badge>

                                @endif


                                @if(isset($log->V1))
                                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                        <div style="direction: ltr">
                                            V1:
                                            {{$log->V1}}
                                        </div>
                                    </x-tailwind-badge.badge>
                                @endif
                                @if(isset($log->V2))
                                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                        <div style="direction: ltr">
                                            V2:
                                            {{$log->V2}}
                                        </div>
                                    </x-tailwind-badge.badge>
                                @endif
                                @if(isset($log->V3))
                                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                        <div style="direction: ltr">
                                            V3:
                                            {{$log->V3}}
                                        </div>
                                    </x-tailwind-badge.badge>
                                @endif
                            </x-slot>
                        </x-tailwind-list.item>
                        @php
                            $lastStatus = $log->status;
                        @endphp
                    @endif
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $logs->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ گزارشی ثبت نشده است</h1>
        @endif
    </div>
</div>
