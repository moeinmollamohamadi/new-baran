<div>
    <x-form-section class="mt-1" submit="store">

        <x-slot name="form">

            @if (session()->has('accepted'))
                <div class="col-span-6 mb-1 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                    {{ session('accepted') }}
                </div>
            @endif


            @if (session()->has('rejected'))
                <div class="col-span-6 mb-1 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('rejected') }}
                </div>
            @endif



            <div class="col-span-6 sm:col-span-6">
                <h1 class="text-lg font-bold text-center">
                    انتصاب همکار به دستگاه سطح آب
                    <u class="text-blue-700">{{$device->name}}</u>
                    ایستگاه
                    <u class="text-yellow-700">{{$hole->Name}}</u>

                </h1>

                <div class="w-full col-span-6 my-3">
                    <div class="gap-4  lg:grid grid-cols-2 my-2">
                        <div class="">
                            <div wire:loading.class="bg-gray-100" wire:target="search" class="relative rounded-lg shadow overflow-hidden bg-white">
                                <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                                        <circle cx="10" cy="10" r="7"></circle>
                                        <line x1="21" y1="21" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 shadow-lg" style="height: 60vh;overflow: scroll;border: 2px solid #4d4d4d">
                    <div class="p-6">

                        @foreach($apis as $i =>$api)
                            <label
                                    class="text-teal-500 border border-b-2 my-2 flex justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                                <input type="checkbox"
                                       wire:model.lazy="apii.{{$i}}.check"
                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                {{ $api['name'] }}
                                ({{ $api['contact_name'] }} - {{ $api['mobile'] }})
                            </label>
                        @endforeach

                    </div>
                </div>

            </div>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="store">
                ذخیره شد.
            </x-action-message>

            <x-button color="green" class="px-4 text-lg py-1 shadow-lg">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>

</div>
