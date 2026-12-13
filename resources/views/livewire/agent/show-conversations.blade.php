<div>

    @if(count(\auth()->user()->agent->getHoleIds()))
        <div>
            <x-tailwind-list.bar class="mt-4">
                <x-tailwind-list.bar-link-btn href="{{ route('nAgent.add-conversation') }}">
                    <x-slot name="icon">
                        <x-icons.plus class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">مکالمه جدید</x-slot>
                </x-tailwind-list.bar-link-btn>
            </x-tailwind-list.bar>

            <div class="mt-4">
                <x-tailwind-list.list>
                    @foreach($conversations as $conversation)
                        <x-tailwind-list.item>

                            <x-slot name="rslot">
                                <img src="{{ url('images/profile.png') }}"
                                     class="w-16 h-16 rounded-full border-2 border-gray-500">
                            </x-slot>

                            <x-slot name="status">
                                @if($conversation->hasUnread())
                                    <x-tailwind-status.status color="red">
                                        {{ $conversation->unread() }}
                                        پیام جدید
                                    </x-tailwind-status.status>
                                @endif
                            </x-slot>

                            <x-slot name="title">
                                @if($conversation->user_id != auth()->id())
                                    @php( $user=\App\Models\User::query()->find($conversation->user_id))


                                @else
                                    @php( $user=\App\Models\User::query()->find($conversation->contact_id))
                                @endif
                                    {{$user?$user->name:'بدون نام' }}
                            </x-slot>

                            {{--                    <x-slot name="badges">--}}
                            {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
                            {{--                            تماس--}}
                            {{--                        </x-tailwind-badge.badge>--}}
                            {{--                    </x-slot>--}}

                            {{--                    <x-tailwind-modal.confirm-delete id="{{ $conversation->id }}" />--}}

                            <x-slot name="buttons">
                                <x-tailwind-btn.link-btn
                                        href="{{ route('nAgent.edit-conversation', $conversation) }}"
                                        color="purple"
                                        class="p-1 mr-auto">
                                    <x-icons.view class="w-4 h-4"></x-icons.view>
                                </x-tailwind-btn.link-btn>
                                {{--                        <x-tailwind-btn.btn--}}
                                {{--                            color="red"--}}
                                {{--                            @click="showModal('delete-modal-{{ $conversation->id }}')"--}}
                                {{--                            class="p-1 mr-2">--}}
                                {{--                            <x-icons.delete class="w-4 h-4"></x-icons.delete>--}}
                                {{--                        </x-tailwind-btn.btn>--}}
                            </x-slot>
                        </x-tailwind-list.item>
                    @endforeach
                </x-tailwind-list.list>
            </div>

            <div class="mt-2">{{ $conversations->links() }}</div>
        </div>

    @else
        <h1 CLASS="py-5 text-red-900 text-center text-xl">شما هیچ چاهی ندارید...</h1>
    @endif
</div>
