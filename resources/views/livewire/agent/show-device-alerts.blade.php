<div>


    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه ایستگاها</option>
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

    <div class="mt-4">
        @if($pir_alerts->count() > 0)
            <x-tailwind-list.list>
                @foreach($pir_alerts as $pir_alert)
                    <x-tailwind-list.item>
                        <x-slot name="rslot">
                            <x-icons.alert_user class="w-12 h-12 mt-3 hidden md:block text-red-900	"/>
                        </x-slot>

                        <x-slot name="title">
                            هشدار ورودغیرمجاز
                        </x-slot>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                چاه
                                {{ $pir_alert->hole->Name }}
                            </x-tailwind-badge.badge>
                        </x-slot>
                        <p style="direction: ltr;">
                            {{ verta($pir_alert->datetime)->formatJalaliDatetime() }}
                        </p>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $pir_alerts->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ هشدار ورود غیر مجازی ثبت نشده است</h1>
        @endif
    </div>

</div>

