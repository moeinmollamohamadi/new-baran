<div>
    <x-select-piece-owner></x-select-piece-owner>
    <div class="mt-4">
        @if($logs->count() > 0)
            <h1 class="mb-4 text-right font-bold text-xl">
                <u>



                    هشدار های رطوبت خاک
                </u>
            </h1>

            <x-tailwind-list.list>
                @foreach($logs as $log)
                    <x-tailwind-list.item class="bg-yellow-50 border-yellow-700">

                        <x-slot name="rslot">
                            <div class="flex justify-start items-center">
                                <div>
                                    <svg class="w-12 h-12 hidden md:block text-green-700" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><g fill="none"><path fill="url(#fluentColorAlert320)" d="M20 24a4 4 0 1 1-8 0a4 4 0 0 1 8 0"/><path fill="url(#fluentColorAlert321)" d="M7 13a9 9 0 0 1 18 0v3.807l1.928 4.822A1 1 0 0 1 26 23H6a1 1 0 0 1-.928-1.371L7 16.807z"/><defs><linearGradient id="fluentColorAlert320" x1="16" x2="16.026" y1="22.857" y2="27.999" gradientUnits="userSpaceOnUse"><stop stop-color="#eb4824"/><stop offset="1" stop-color="#ffcd0f" stop-opacity="0.988"/></linearGradient><linearGradient id="fluentColorAlert321" x1="24.243" x2="8.48" y1="20.889" y2="5.769" gradientUnits="userSpaceOnUse"><stop stop-color="#ff6f47"/><stop offset="1" stop-color="#ffcd0f"/></linearGradient></defs></g></svg>
                                    {{--                                    <x-icons.alert class="w-12 h-12 mt-3 hidden md:block text-green-700"/>--}}
                                </div>

                                <div class="font-bold text-sm">
                                    <div>
                                        مقدار رطوبت خاک برابر با
                                        <span class="font-bold text-lg">
                                        %{{ $log->value}}
                                            </span>
                                        است.
                                    </div>
                                </div>

                            </div>
                        </x-slot>

                        <x-slot name="status">
                        </x-slot>

                        <x-slot name="title">
                        </x-slot>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="p-1" color="yellow">
                                بروزرسانی:
                                <p class="text-left " style="direction: ltr">

                                    {{   verta($log->created_at)->format('Y/m/d H:i')}}
                                </p>

                            </x-tailwind-badge.badge>
                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $logs->links() }}</div>
        @else
            <h1 class="text-center text-red-900 py-6">هیچ گزارشی ثبت نشده است</h1>
        @endif
    </div>

</div>
