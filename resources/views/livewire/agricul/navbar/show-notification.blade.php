<div wire:poll.45s>
    <div class="relative" x-data="{ isOpen: false }">
        @if($user_notifications->count() > 0)
            <!-- red dot -->
            {{--            <div class="absolute left-0 p-1 bg-red-400 rounded-full animate-ping"></div>--}}
            <div class="absolute left-0 px-1 bg-red-400 text-center text-white rounded-full animate-pulse"
                 style="font-size: 0.7rem">{{$user_notifications->count()}}</div>
        @endif
        <button
                @click="isOpen = !isOpen"
                class="p-2 bg-white border rounded-full hover:bg-gray-200 focus:outline-none focus:ring"
        >
            <svg
                    class="w-6 h-6 text-gray-500"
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
        </button>

        <!-- Dropdown card -->
        <div
                @click.away="isOpen = false"
                x-show.transition.opacity="isOpen"
                style="display: none"
                class="w-48 md:w-64 lg:w-96 absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md"
        >
            <div class="p-2 font-bold border-b text-center">
                <span class="text-gray-800">اعلان ها</span>
            </div>
            @if($user_notifications->count()==0)
                <p class="text-center text-gray-500 py-4">خالی!</p>
            @else
                <ul class="flex flex-col p-2 space-y-1 h-96 overflow-y-auto">
                    @foreach($user_notifications as $notif)
                        <li>
                            <a href="{{ route('nAgricul.user_notification') }}"
                               class="text-sm block px-2 py-1 transition rounded-md border border-r-4 border-{{$notif->typeColor}}-500 hover:border-{{$notif->typeColor}}-900">
                                <span class="font-bold">{{ $notif->title }}</span>
                                <br>
                                {!! str_replace("\n",'<br>', $notif->content) !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
            @isset($slot)
                {{ $slot }}
            @endif
            <div
                    class="flex items-center justify-center p-2 text-blue-700 underline border-t">
                <a href="{{ route('nAgricul.user_notification') }}">نمایش همه</a>
            </div>
        </div>
    </div>
</div>
