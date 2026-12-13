<div>

    <x-tailwind-list.bar class="mt-4">
        @if($hid)
            <x-tailwind-list.bar-link-btn href="{{ route('nAgent.add-owner', $hid) }}">
                <x-slot name="icon">
                    <x-icons.plus class="w-5 h-5"/>
                </x-slot>
                <x-slot name="title">افزودن کشاورز</x-slot>
            </x-tailwind-list.bar-link-btn>
        @endif
    </x-tailwind-list.bar>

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


    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($owners as $owner)
                <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <div class="flex justify-start items-center">
                            <x-icons.farmer class="w-12 h-12 hidden md:block"/>
                            <div class="font-bold text-lg">
                                <p> {{ $owner->full_name }}</p>
                            </div>


                        </div>


                    </x-slot>

                    <x-slot name="status">
                        @if($owner->IsActive)
                            <x-tailwind-status.status color="green">
                                فعال
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                غیرفعال
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
{{--                        {{ $owner->full_name }}--}}
                    </x-slot>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            {{ $owner->hole->Name }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            {{ $owner->hole->township->standard_name }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            {{ $owner->Mobile1 }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgent.show-owner', $owner) }}"
                                color="purple"
                                tooltip="جزئیات کشاورزان"
                                class="p-1 mr-auto">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $owners->links() }}</div>

</div>
