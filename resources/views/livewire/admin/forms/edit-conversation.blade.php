<div wire:poll.2s>

    @push('scripts')
        <script>

            window.distanceOfMore = 3 * 1000; //millisec
            window.lastMore = Date.now() - window.distanceOfMore;

            function loadMore(ev) {
                // if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                // console.log(ev.target);

                if (15 >= ev.target.scrollTop && (window.lastMore - Date.now()) <= -window.distanceOfMore) {
                    window.lastMore = Date.now();
                    window.livewire.emit('loadMore');
                    console.log('loading more ...');
                }
            }

            document.getElementById('messages-box').addEventListener("scroll", loadMore);

        </script>
        <script>

            var elem = document.getElementById('messages-box');
            elem.scrollTop = elem.scrollHeight;
        </script>
    @endpush
    <x-admin.breadcrumb title="مکالمه با {{$user->name}}"/>

    <div class="flex flex-col mt-4 shadow bg-white p-2" style="height: 75vh;">
        <div class="flex-grow overflow-y-auto" id="messages-box">
            <div class="flex flex-justify-center" wire:loading wire:target="loadMore">
                <x-icons.loading class="w-6 h-6"></x-icons.loading>
            </div>
            @foreach($messages as $m)
                @if($m->user_id == auth()->id())
                    <div class="flex">
                        <div class="rounded-md p-2 border border-green-100 mt-1 bg-green-200"
                             style="min-width: 25%; max-width: 85%;">
                            <p>{{ $m->content }}</p>
                            <p style="direction: ltr;" class="text-sm text-left w-full text-gray-500">@if($m->seen_at)
                                    <x-icons.checked class="inline w-4 h-4 text-green-600"></x-icons.checked>
                                @endif {{ verta($m->created_at)->format('Y/m/d H:i') }}</p>
                        </div>
                    </div>
                @else
                    <div class="flex flex-row-reverse">
                        <div class="rounded-md p-2 border border-blue-100 mt-1 bg-blue-200"
                             style="min-width: 25%; max-width: 85%;">
                            <p>{{ $m->content }}</p>
                            <p style="direction: ltr;" class="text-sm text-left w-full text-gray-500">@if($m->seen_at)
                                    <x-icons.checked class="inline w-4 h-4 text-blue-600"></x-icons.checked>
                                @endif {{  verta($m->created_at)->format('Y/m/d H:i') }}</p>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <form wire:submit.prevent="store" class="flex mt-2">
            <div class="flex-grow">
                <input type="text" class="w-full form-input rounded-md shadow-sm" wire:model.lazy="message">
            </div>
            <div>
                <x-tailwind-btn.btn
                        wire:click="store"
                        color="purple"
                        class="p-2 mr-2 h-full">
                    <x-icons.send class="w-4 h-4"></x-icons.send>
                </x-tailwind-btn.btn>
            </div>
        </form>
    </div>

</div>
