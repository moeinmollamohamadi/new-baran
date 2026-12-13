<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-product') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن محصول</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($products as $product)
                <div class="flex-shrink pb-2 px-2 w-full">
                    <div
                            class="w-full grid gap-2 text-right px-3 py-5 shadow rounded-md bg-white border"
                    >
                        <div class="flex justify-between flex-row-reverse">
                            <p class="text-left text-yellow-400 text-sm">
                            </p>

                            <h3 class=font-bold">{{ $product->Name }} {{ $product->Type }}</h3>
                        </div>

                        {{--                        <p class="my-1 text-sm">{{ $product->text }}</p>--}}

                        <div class="w-full text-xs flex flex-wrap items-center justify-content-center">
                            {{--                            <span class="m-1 text-blue-500 border border-blue-300 text-center rounded-md p-1"></span>--}}

                            <div class="w-full h-2 md:hidden"></div>

                            <x-abutton tooltip="ویرایش محصول" href="{{ route('nAdmin.edit-product', $product) }}"
                                       color="purple" class="p-2 mr-auto">
                                <x-icons.edit></x-icons.edit>
                            </x-abutton>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-2">{{ $products->links() }}</div>

</div>
