<div>
    <x-tailwind-list.bar class="mt-4">
        {{--
                <x-tailwind-list.bar-link-btn href="{{ route('nOwner.config-device') }}">
                    <x-slot name="icon">
                        <x-icons.setting class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">تنظیمات</x-slot>
                </x-tailwind-list.bar-link-btn>
        --}}
    </x-tailwind-list.bar>
    <x-select-piece-owner></x-select-piece-owner>

    @if($alerts->count())
        <div class="mt-4">
            <x-tailwind-list.list>

                @foreach($alerts as $alert)

                    <x-tailwind-list.item>

                        <x-slot name="rslot">
                            <x-icons.alert class="w-12 h-12 hidden md:block text-pink-700	"/>
                        </x-slot>


                        <x-slot name="status">
                            <x-tailwind-status.status color="blue">
                                <p style="direction: ltr;">
                                    {{ verta($alert['Time'])->format('Y/m/d H:i') }}
                                </p>
                            </x-tailwind-status.status>
                        </x-slot>

                        <x-slot name="title">
                            {{ $alert->type_name }}
                            به مقدار
                            {{ $alert['Value'] }}
                        </x-slot>

                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
        </div>

        <div class="mt-2">{{ $alerts->links() }}</div>
    @else
        <h1 CLASS="py-5 text-red-900 text-center text-xl">برای این چاه هیچ هشدار دستگاهی ای ثبت نشده است</h1>

    @endif
</div>
