<div>
    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($alerts as $alert)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($alert->isSeen)
                            <x-tailwind-status.status color="green">
                                {{ verta($alert->Date.' '.$alert->Time)->formatJalaliDatetime() }}
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                {{ verta($alert->Date.' '.$alert->Time)->formatJalaliDatetime() }}
                                -
                                رسیدگی نشده!
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                        {{ \App\Models\Device::ALERTS[$alert->Alart_Type] ?? $alert->Alart_Type }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        {{ $alert->Value }}
                    </p>

                    <x-slot name="badges">
                        {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
                        {{--                            گیاه--}}
                        {{--                            :--}}
                        {{--                            {{ $alert->Giah }}--}}
                        {{--                        </x-tailwind-badge.badge>--}}
                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.btn
                                color="green"
                                tooltip="تایید"
                                wire:click="set_seen('{{ $alert->id }}')"
                                class="p-1 mr-2">
                            <x-icons.accept class="w-4 h-4"></x-icons.accept>
                        </x-tailwind-btn.btn>
                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                            href="{{ route('nAdmin.edit-device', $alert) }}"--}}
                        {{--                            color="purple"--}}
                        {{--                            class="p-1 mr-auto">--}}
                        {{--                            <x-icons.edit class="w-4 h-4"></x-icon.edit>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $alerts->links() }}</div>
</div>
