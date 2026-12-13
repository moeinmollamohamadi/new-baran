<div class="mt-4">

    @push('scripts')
        <script>
            Livewire.on('township_samed', () => {
                alert('برای چاه های هم شهر تنظیم شد.');
            });
            Livewire.on('province_samed', () => {
                alert('برای چاه های هم استان تنظیم شد.');
            });
            Livewire.on('all_samed', () => {
                alert('برای چاه های هم کشور تنظیم شد.');
            });


            // ======= برای ویس =======
            Livewire.on('township_voice_samed', () => {
                alert('ویس برای چاه های هم شهر تنظیم شد.');
            });
            Livewire.on('province_voice_samed', () => {
                alert('ویس برای چاه های هم استان تنظیم شد.');
            });
            Livewire.on('all_voice_samed', () => {
                alert('ویس برای چاه های هم کشور تنظیم شد.');
            });
        </script>
    @endpush

    <x-form-section submit="store">

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">

                <x-label class="mb-1" for="gif" value="گیف هواشناسی"/>

                @if($gif)
                    <img class="w-full mb-2 border rounded-md border-gray-400" src="{{ $gif }}">
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" wire:click="sameProvince()"
                                class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم استان</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="sameTownship()"
                                class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم شهر</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="sameAll()"
                                class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم کشور</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="deleteGif()"
                                class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">
                            <span class="flex-auto">حذف تصویر</span>
                            <x-icons.delete class="h-6 w-6"/>
                        </button>
                    </div>
                @elseif ($gifImg)
                    <img class="w-full mb-2 border rounded-md border-gray-400" src="{{ $gifImg->temporaryUrl() }}">
                    <button type="button" wire:click="$set('gifImg',null)"
                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف تصویر</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>
                @else
                    <div class="border rounded-md border-gray-400 relative">
                        <input type="file" wire:model="gifImg"
                               accept="image/gif"
                               class="cursor-pointer relative block opacity-0 w-full p-8 z-10">
                        <div class="text-center p-5 absolute top-0 right-0 left-0 m-auto">
                            <p class="">بارگذاری گیف هواشناسی</p>
                            <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                               wire:target="gifImg">درحال آپلود ...</p>
                        </div>
                    </div>
                @endif

                <x-input-error for="gifImg" class="mt-2"/>

            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="gif_text" value="توضیحات گیف"/>
                <x-textarea id="gif_text" class="mt-1 block w-full"
                            wire:model.lazy="gif_text"/>
                <x-input-error for="gif_text" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label class="mb-1" for="videoImg" value="ویدئو متریک"/>

                @if($video)
                    <video controls class="w-full mb-2 border rounded-md border-gray-400" src="{{ $video }}"></video>
                    <button type="button" wire:click="deleteVid()"
                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف ویدئو</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>
                @elseif ($videoImg)
                    <video controls class="w-full mb-2 border rounded-md border-gray-400"
                           src="{{ $videoImg->temporaryUrl() }}"></video>
                    <button type="button" wire:click="$set('videoImg',null)"
                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف ویدئو</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>
                @else
                    <div class="border rounded-md border-gray-400 relative">
                        <input type="file" wire:model="videoImg"
                               accept="video/*"
                               class="cursor-pointer relative block opacity-0 w-full p-8 z-10">
                        <div class="text-center p-5 absolute top-0 right-0 left-0 m-auto">
                            <p class="">بارگذاری ویدئو متریک</p>
                            <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                               wire:target="videoImg">درحال آپلود ...</p>
                        </div>
                    </div>
                @endif

                <x-input-error for="videoImg" class="mt-2"/>

            </div>

            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <x-label class="mb-1" for="voiceImg" value="آپلود ویس هواکاو:"/>--}}

            {{--                @if($voice)--}}
            {{--                    <video controls class="w-full mb-2 border rounded-md border-gray-400" src="{{ $voice }}"></video>--}}
            {{--                    <button type="button" wire:click="deleteVoice()"--}}
            {{--                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">--}}
            {{--                        <span class="flex-auto">حذف ویس</span>--}}
            {{--                        <x-icons.delete class="h-6 w-6"/>--}}
            {{--                    </button>--}}
            {{--                @elseif ($voiceImg)--}}
            {{--                    <video controls class="w-full mb-2 border rounded-md border-gray-400"--}}
            {{--                           src="{{ $voiceImg->temporaryUrl() }}"></video>--}}
            {{--                    <button type="button" wire:click="$set('voiceImg',null)"--}}
            {{--                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">--}}
            {{--                        <span class="flex-auto">حذف ویس</span>--}}
            {{--                        <x-icons.delete class="h-6 w-6"/>--}}
            {{--                    </button>--}}
            {{--                @else--}}
            {{--                    <div class="border rounded-md border-gray-400 relative">--}}
            {{--                        <input type="file" wire:model="voiceImg"--}}
            {{--                               accept="voice/*"--}}
            {{--                               class="cursor-pointer relative block opacity-0 w-full p-8 z-10">--}}
            {{--                        <div class="text-center p-5 absolute top-0 right-0 left-0 m-auto">--}}
            {{--                            <p class="">بارگذاری ویس</p>--}}
            {{--                            <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading--}}
            {{--                               wire:target="videoImg">درحال آپلود ...</p>--}}
            {{--                        </div>--}}
            {{--                    </div>--}}
            {{--                @endif--}}

            {{--                <x-input-error for="voiceImg" class="mt-2"/>--}}

            {{--            </div>--}}
            <div class="col-span-6 sm:col-span-4">
                <x-label class="mb-1" for="voiceImg" value="آپلود ویس هواکاو:"/>

                @if($voice)
                    <audio controls class="w-full mb-2 border rounded-md border-gray-400" src="{{ $voice }}?t={{ now()->timestamp }}"></audio>




                <div class="grid grid-cols-3 gap-2 mb-2">
                        <button type="button" wire:click="sameProvinceVoice()"
                                class="shadow flex text-right w-full p-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم استان</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="sameTownshipVoice()"
                                class="shadow flex text-right w-full p-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم شهر</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="sameAllVoice()"
                                class="shadow flex text-right w-full p-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم کشور</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                    </div>

                    <button type="button" wire:click="deleteVoice()"
                            class="shadow flex text-right w-full p-2 bg-red-600 hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف ویس</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>

                @elseif ($voiceImg)
                    <audio controls>
                        <source src="data:audio/mpeg;base64,{{ base64_encode(file_get_contents($voiceImg->getRealPath())) }}" type="audio/mpeg">
                    </audio>

                    <div class="grid grid-cols-3 gap-2 mb-2">
                        <button type="button" wire:click="sameProvinceVoice()"
                                class="shadow flex text-right w-full p-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم استان</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="sameTownshipVoice()"
                                class="shadow flex text-right w-full p-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم شهر</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                        <button type="button" wire:click="sameAllVoice()"
                                class="shadow flex text-right w-full p-2 bg-blue-600 hover:bg-blue-700 rounded text-white">
                            <span class="flex-auto">هم کشور</span>
                            <x-icons.view class="h-6 w-6"/>
                        </button>
                    </div>

                    <button type="button" wire:click="$set('voiceImg',null)"
                            class="shadow flex text-right w-full p-2 bg-red-600 hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف ویس</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>

                @else
                    <div class="border rounded-md border-gray-400 relative">
                        <input type="file"
                               wire:model="voiceImg"
                               accept="audio/*,.dat,.m4a"
                               class="cursor-pointer relative block opacity-0 w-full p-8 z-10">
                        <div class="text-center p-5 absolute top-0 right-0 left-0 m-auto">
                            <p>بارگذاری ویس</p>
                            <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                               wire:target="voiceImg">درحال آپلود ...</p>
                        </div>
                    </div>
                @endif

                <x-input-error for="voiceImg" class="mt-2"/>
            </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button color="green" class="p-2">
                ذخیره
            </x-button>
        </x-slot>

    </x-form-section>
</div>
