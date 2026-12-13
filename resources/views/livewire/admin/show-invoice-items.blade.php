<div>

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($items as $item)
                <x-tailwind-list.item>

                    <x-slot name="title">
                        {{ $item->title  }}
                    </x-slot>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            واحد
                            :
                            {{ $item->unit }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            قیمت واحد
                            :
                            {{ number_format($item->unit_price) }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            تعداد
                            :
                            {{ $item->quantity }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            تخفیف
                            :
                            {{ $item->unit_price * $item->quantity * $item->discount }}
                            ({{ $item->discount }})%
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            مالیات
                            :
                            {{ $item->unit_price * $item->quantity * $item->tax }}
                            ({{ $item->tax }})%
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                            مجموع
                            :
                            {{ $item->unit_price * $item->quantity * (1 + $item->tax - $item->discount) }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </div>
    </div>

</div>
