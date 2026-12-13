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

    <div class="mt-4">
        @if($water_sellers->count() > 0)
            <x-tailwind-list.list>
                @foreach($water_sellers as $water_seller)
                    <x-tailwind-list.item>

                        <x-slot name="rslot">
                            <x-icons.water-transactions class="w-12 h-12 mt-3 hidden md:block text-blue-900	"/>
                        </x-slot>

                        <x-slot name="title">
                            تاریخ:
                            {{$water_seller["Time"]}}

                            {{ $water_seller["Date_Ab"] }}


                        </x-slot>
                        <p class="text-sm text-gray-500">
                            {{$water_seller["sumhours"]}}
                            ساعت آب به قیمت

                            {{$water_seller["TotalPrice"]}}
                            تومان

                            به فروش میرسد.
                        </p>


                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                شماره تماس:
                                {{ $water_seller->OwnerMobile() }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                چاه
                                {{$water_seller->HoleName($water_seller->hid)}}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                نام:
                                {{ $water_seller->OwnerName($water_seller["owid"]) }}
                            </x-tailwind-badge.badge>

                        </x-slot>

                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $water_sellers->links() }}</div>
        @else
            <h1 class="text-center text-pink-700 py-6">هیچ گزارشی ثبت نشده است</h1>
        @endif
    </div>


</div>
