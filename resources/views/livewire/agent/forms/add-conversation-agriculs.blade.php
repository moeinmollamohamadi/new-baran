<div>
    <x-tailwind-list.bar class="mt-4">
        {{--        <x-tailwind-list.bar-link-btn href="{{ route('nAgricul.add-conversation') }}">--}}
        {{--            <x-slot name="icon">--}}
        {{--                <x-icons.plus class="w-5 h-5"/>--}}
        {{--            </x-slot>--}}
        {{--            <x-slot name="title">مکالمه جدید</x-slot>--}}
        {{--        </x-tailwind-list.bar-link-btn>--}}
    </x-tailwind-list.bar>

    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه چاه ها</option>
            @foreach($hols as $hol)
                <option value="{{ $hol->id }}">
                    {{$hol->id}}
                    -
                    چاه
                    {{ $hol->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>


    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($agriculs as $agricul)
                @if(isset($agricul->agricul->user) && $agricul->agricul->user->id != auth()->id())
                    <x-tailwind-list.item>

                        <x-slot name="rslot">
                            <img src="{{ url('images/profile.png') }}"
                                 class="w-16 h-16 rounded-full border-2 border-gray-500">
                        </x-slot>

                        <x-slot name="status">
                            @if(($unread = ($conv = ($ouser = $agricul->agricul->user) ? $ouser->getConversationWith(auth()->user()) : null) ? $conv->unread() : false) > 0)
                                <x-tailwind-status.status color="red">
                                    {{ $unread }}
                                    پیام جدید
                                </x-tailwind-status.status>
                            @endif
                        </x-slot>

                        <x-slot name="title">
                            {{ $agricul->agricul->getName() }}
                        </x-slot>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                چاه
                                :
                                {{ $agricul->hole->Name }}
                            </x-tailwind-badge.badge>
                        </x-slot>

                        {{--                    <x-tailwind-modal.confirm-delete id="{{ $agricul->id }}" />--}}

                        <x-slot name="buttons">
                            <x-tailwind-btn.btn
                                    wire:click="gotoConversation('{{ $agricul->agricul->id }}')"
                                    color="purple"
                                    class="p-1 mr-auto">
                                <x-icons.view class="w-4 h-4"></x-icons.view>
                            </x-tailwind-btn.btn>
                        </x-slot>
                    </x-tailwind-list.item>
                @endif
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $agriculs->links() }}</div>
</div>
