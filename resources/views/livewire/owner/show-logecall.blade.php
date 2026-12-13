<div>
    <div class="mt-4">
        @if($calls->count() > 0)
            <x-tailwind-list.list>
                @foreach($calls as $key=>$call)

                    <x-tailwind-list.item>
                        <x-slot name="rslot">
                            <x-icons.phone class="w-12 h-12 mt-3 hidden md:block text-blue-500	"/>
                        </x-slot>


                        <x-slot name="title">
                            گزارش تماس
                        </x-slot>

                        <p class="text-xs">
                            {{$call->txt}}
                        </p>


                        <x-slot name="badges">

                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                {{$call->Mobile}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                <div style="direction: ltr">
                                    {{ verta($call->Created_at)->formatDatetime() }}
                                </div>
                            </x-tailwind-badge.badge>

                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $calls->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ گزارشی تماسی ثبت نشده است</h1>
        @endif
    </div>

</div>
