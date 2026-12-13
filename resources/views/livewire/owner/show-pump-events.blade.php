<div>


    <x-select-piece-owner>

    </x-select-piece-owner>

    <div class="mt-4">
        @if($reports->count() > 0)
            <x-tailwind-list.list>
                @foreach($reports as $report)


                        <x-tailwind-list.item>
{{--                        <x-slot name="rslot">--}}
{{--                            @if($report->status == "OFF")--}}
{{--                                <x-icons.off class="w-12 h-12 mt-3 hidden md:block text-red-700	"/>--}}
{{--                            @else--}}
{{--                                <x-icons.electrical class="w-12 h-12 mt-3 hidden md:block text-green-700	"/>--}}
{{--                            @endif--}}
{{--                        </x-slot>--}}


{{--                        <x-slot name="title">--}}
{{--                            {{$report->Alart_Type == 'ACOFF' ? 'خاموش' : 'روشن'}}--}}

{{--                        </x-slot>--}}
                        <x-slot name="title">
                            <div class="flex items-center gap-2">
                                @if($report->Status == "OFF")
                                    <x-icons.off class="w-12 h-12 mt-3 hidden md:block text-red-700"/>
                                    <span>
        پمپ خاموش
    </span>
                                @else
                                    <x-icons.electrical class="w-12 h-12 mt-3 hidden md:block text-green-700"/>
                                    <span>
        پمپ روشن
    </span>
                                @endif

                            </div>
                        </x-slot>


                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                <div style="direction: ltr">
                                    {{ verta($report->created_at)->formatDatetime() }}
                                </div>
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                <div style="direction: ltr">
                                    ساعت:
                                    {{ verta($report->created_at)->format('H:i:s') }}
                                </div>
                            </x-tailwind-badge.badge>
                        </x-slot>
                    </x-tailwind-list.item>
                        @php
                            $lastStatus = $report->Status;
                        @endphp


                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $reports->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ گزارشی ثبت نشده است</h1>
        @endif
    </div>
</div>
