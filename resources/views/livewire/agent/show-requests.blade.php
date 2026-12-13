<div>

    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>


    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($requests as $request)
                <x-tailwind-list.item>
                    <x-slot name="status">
                        @if($request->is_anwsered)
                            <x-tailwind-status.status color="green">
                                پاسخ داده شده
                            </x-tailwind-status.status>
                        @elseif($request->isSeen)
                            <x-tailwind-status.status color="red">
                                مشاهده شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                درانتظار بررسی
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                        {{ $request->owrequest->title }}
                    </x-slot>

                    <p class="text-sm">
                        {{ $request->hole->township->standard_name }}
                        :
                        {{ $request->hole->AddressHole }}
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            چاه
                            {{ $request->hole->Name }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            کشاورز
                            {{ $request->owner->Name }}
                            {{ $request->owner->Lname }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            {{ verta($request->created_at)->format('j %B y') }}
                        </x-tailwind-badge.badge>

                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgricul.edit-request', $request) }}"
                                color="purple"
                                class="p-1 mr-auto">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>

    {{--
        <h1 class="my-8 p-4">هیچ درخواستی ثبت نشده است</h1>
    --}}

</div>
