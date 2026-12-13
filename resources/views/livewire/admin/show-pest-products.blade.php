<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-pest-product', $pest) }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن محصول</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($products as $product)
                <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <x-icons.drop class="w-12 h-12 hidden md:block"/>
                    </x-slot>

                    <x-slot name="status">
                        @if($product->pivot->at_census)
                            <x-tailwind-status.status color="green">
                                در حال نمونه برداری
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                زمان نمونه برداری فرا نرسیده است.
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                        {{ $product->full_name }}
                    </x-slot>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            peaks:
                            ( 1 => {{ $product->pivot->peak_1 }} ),
                            ( 2 => {{ $product->pivot->peak_2 }} ),
                            ( 3 => {{ $product->pivot->peak_3 }} ),
                            ( 4 => {{ $product->pivot->peak_4 }} )
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            تاریخ شروع نمونه بردرای
                            :
                            {{ verta($product->pivot->census_start)->year(verta()->year)->formatDate() }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            تاریخ پایان نمونه بردرای
                            :
                            {{ verta($product->pivot->census_end)->year(verta()->year)->formatDate() }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $product->id }}"/>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.edit-pest-product', [$pest, $product]) }}"
                                color="purple"
                                class="p-1 mr-2">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.menu-btn
                                color="blue"
                                class="p-1 mr-2">
                            <x-tailwind-btn.menu-btn-item
                                    color="red"
                                    onclick="showModal('delete-modal-{{ $product->id }}')"
                            >
                                <div class="flex">
                                    <x-icons.delete class="w-4 h-4"></x-icons.delete>
                                    <span class="mr-2 ml-auto">حذف</span>
                                </div>
                            </x-tailwind-btn.menu-btn-item>
                        </x-tailwind-btn.menu-btn>
                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $products->links() }}</div>
</div>
