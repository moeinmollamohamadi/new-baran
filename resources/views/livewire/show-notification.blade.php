<div wire:poll.60s>
    <x-select-box model="category" class="mt-4">
        <x-slot name="options">
            <option value="all">همه اعلان ها</option>
            <option value="seen">اعلان های دیده شده</option>
            <option value="not-seen">اعلان های دیده نشده</option>
        </x-slot>
    </x-select-box>

    <div class="mt-4">

        @if($user_notifications->count() == 0)
            <p class="p-4 bg-white rounded-md border-1 text-center">خالی</p>
        @endif

        <x-tailwind-list.list>
            @foreach($user_notifications as $notif)
                <x-tailwind-list.item class="border-r-4 text-sm" border="{{$notif->typeColor}}-500">

                    <x-slot name="rslot">
                        <svg
                                class="w-12 h-12 text-{{$notif->typeColor}}-500"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                        >
                            <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                            />
                        </svg>
                    </x-slot>

                    <x-slot name="status">
                        @if($notif->seen_at)
                            <x-tailwind-status.status color="green">
                                مشاهده شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                مشاهده نشده
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                        {{ $notif->title }}
                    </x-slot>

                    <p class="px-1 text-gray-700">
                        {!! str_replace("\n",'<br>', $notif->content) !!}
                    </p>

                    <x-slot name="badges">
                        @if($notif->scheduled_sms_for)
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                پیامک
                                :
                                {{ $notif->sms_at ? '' : 'برنامه ریزی شده برای' }} {{verta($notif->sms_at ?? $notif->scheduled_sms_for)->formatJalaliDatetime()}}
                            </x-tailwind-badge.badge>
                        @endif
                        @if($notif->scheduled_call_for)
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                تماس
                                :
                                {{ $notif->call_at ? '' : 'برنامه ریزی شده برای' }} {{verta($notif->call_at ?? $notif->scheduled_call_for)->formatJalaliDatetime()}}
                            </x-tailwind-badge.badge>
                        @endif
                        @if($notif->scheduled_push_for)
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                نوتیفیکیشن
                                :
                                {{ $notif->push_at ? '' : 'برنامه ریزی شده برای' }} {{verta($notif->push_at ?? $notif->scheduled_push_for)->formatJalaliDatetime()}}
                            </x-tailwind-badge.badge>
                        @endif
                    </x-slot>

                    <x-tailwind-modal.confirm-accept id="{{ $notif->id }}"/>

                    <x-slot name="buttons">
                        @if(!$notif->seen_at)
                            <x-tailwind-btn.btn
                                    color="green"
                                    onclick="showModal('accept-modal-{{ $notif->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.accept class="w-4 h-4"></x-icons.accept>
                            </x-tailwind-btn.btn>
                        @endif
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $user_notifications->links() }}</div>
</div>
