<div>
    <div class="mt-4">
        @if($smss->count() > 0)
            <x-tailwind-list.list>
                @foreach($smss as $key=>$sms)

                    <x-tailwind-list.item>
                        <x-slot name="rslot">
                            <svg class="w-12 h-12 mt-3 hidden md:block text-purple-700	"
                                 xmlns="http://www.w3.org/2000/svg"
                                 aria-hidden="true" focusable="false" width="1em" height="1em"
                                 style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                 preserveAspectRatio="xMidYMid meet" viewBox="0 0 36 36">
                                <path class="clr-i-solid clr-i-solid-path-1"
                                      d="M32.33 6a2 2 0 0 0-.41 0h-28a2 2 0 0 0-.53.08l14.45 14.39z"
                                      fill="currentColor"/>
                                <path class="clr-i-solid clr-i-solid-path-2"
                                      d="M33.81 7.39l-14.56 14.5a2 2 0 0 1-2.82 0L2 7.5a2 2 0 0 0-.07.5v20a2 2 0 0 0 2 2h28a2 2 0 0 0 2-2V8a2 2 0 0 0-.12-.61zM5.3 28H3.91v-1.43l7.27-7.21l1.41 1.41zm26.61 0h-1.4l-7.29-7.23l1.41-1.41l7.27 7.21z"
                                      fill="currentColor"/>
                                <rect x="0" y="0" width="36" height="36" fill="rgba(0, 0, 0, 0)"/>
                            </svg>
                        </x-slot>

                        <x-slot name="title">
                            گزارش پیامک
                        </x-slot>

                        <p class="text-xs">
                            {{$sms->text}}
                        </p>


                        <x-slot name="badges">

                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                {{$sms->to}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                <div style="direction: ltr">
                                    {{ verta($sms->Created_at)->formatDatetime() }}
                                </div>
                            </x-tailwind-badge.badge>

                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $smss->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ گزارشی پیامی ثبت نشده است</h1>
        @endif
    </div>

</div>
