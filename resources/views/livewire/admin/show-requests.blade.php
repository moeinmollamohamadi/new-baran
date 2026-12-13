<div>

    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    @if($owner)

        <p class="my-2 p-2 text-lg text-center text-blue-500 border border-blue-500 bg-blue-200 rounded">
            لیست درخواست های کشاورز
            {{$owner->getFullNameAttribute()}}
        </p>
    @endif

    @if(isset($requests))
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
                                {{ verta($request->created_at)->format('j %B Y') }}
                            </x-tailwind-badge.badge>

                        </x-slot>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.edit-request', $request) }}"
                                    color="purple"
                                    tooltip="ویرایش پاسخ"
                                    class="p-1 mr-auto">
                                <x-icons.edit class="w-4 h-4"></x-icons.edit>
                            </x-tailwind-btn.link-btn>
                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
        </div>

        <div class="mt-4">{{ $requests->links() }}</div>
    @else
        <div class="mt-4">هیچ درخواستی برای نمایش وجود ندارد.</div>
    @endif

</div>
