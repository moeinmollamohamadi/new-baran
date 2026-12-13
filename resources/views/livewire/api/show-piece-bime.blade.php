<div>
    <div>
        <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">
            <option value="0">همه چاه ها</option>
            @foreach($holes as $hole)
                <option value="{{ $hole->id }}">
                    {{$hole->id}} - چاه {{ $hole->Name }}
                </option>
            @endforeach
        </select>

        <div class="mt-4">
            <div class="flex flex-wrap">
                @foreach($pieces as $piece)
                    @php($isLevelSet = $piece->isLevelSet())
                    <div class="flex-shrink pb-2 w-full">
                        <div class="w-full grid gap-2 text-right px-3 py-5 shadow rounded-md bg-white border @if($isLevelSet) border-green-300 @else border-yellow-300 @endif">
                            <div class="flex justify-between flex-row-reverse">
                                @if($isLevelSet)
                                    <p class="text-left text-yellow-400 text-sm"></p>
                                @else
                                    <p class="text-left text-yellow-400 text-sm">بدون مرحله</p>
                                @endif

                                <h3 class="font-bold">نام قطعه : {{ $piece->Name }}</h3>
                            </div>

                            <p class="my-1 text-sm">مرحله رشد: {{ $piece->level['title'] ?? 'یافت نشد!' }}</p>

                            <div class="w-full text-xs flex flex-wrap items-center justify-content-center">
                            <span class="m-1 text-blue-500 border border-blue-300 text-center rounded-md p-1">
                                چاه {{ $piece->hole->Name }}
                            </span>

                                <span class="m-1 text-purple-500 border border-purple-300 text-center rounded-md p-1">
                                کشاورز: {{ $piece->owner->Name }} {{ $piece->owner->Lname }}
                            </span>

                                <span class="m-1 text-green-500 border border-green-300 text-center rounded-md p-1">
                                محصول: {{ $piece->product->Name }} {{ $piece->product->Type }}
                            </span>

                                <span class="m-1 text-yellow-500 border border-yellow-300 text-center rounded-md p-1">
                                جنس خاک: {{ $piece->soil_name ?? '' }}
                            </span>

                                <span class="m-1 text-pink-500 border border-pink-300 text-center rounded-md p-1">
                                سن قطعه: {{ $piece->tree_old ?? '' }}
                            </span>

                                <div class="m-1 inline-block text-gray-500 border border-gray-300 text-center rounded-md p-1">
                                    آخرین آبیاری:
                                    <p class="inline-block" style="direction: ltr">
                                        {{ verta($piece->owner->DateAbGhabli)->formatDatetime() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
