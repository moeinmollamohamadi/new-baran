<div>
    @push('head')
        <style>


            .bg-red-c{
                background: #ff0000;
            }
            .bg-green-c{
                background: #058e00;
            }
            .bg-blue-c{
                background: #0080d5;
            }
            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }
            .eleven {
                box-shadow: 0 0 3px rgba(0, 0, 0, 0.4);

                display: inline-block;
                color: #383b3a;
                border-radius: 5px;
                transition: transform 2000ms;

            }
            .button {
                font-weight: 500;
                color: #ffffff;
                cursor: pointer;
                border: none;
            }
        </style>
    @endpush

    <x-tailwind-list.bar class="mt-4">

    @if($oid)
            <x-tailwind-list.bar-link-btn href="{{ route('nAgent.add-piece', $oid) }}">
                <x-slot name="icon">
                    <x-icons.plus class="w-5 h-5"/>
                </x-slot>
                <x-slot name="title">افزودن قطعه</x-slot>
            </x-tailwind-list.bar-link-btn>
        @endif

    </x-tailwind-list.bar>
        <x-select-box model="hid" class="mt-4">
            <x-slot name="options">
                @foreach($holes as $hol)
                    <option value="{{ $hol->id }}">
                        {{$hol->id}}
                        -
                        چاه
                        {{ $hol->Name }}
                    </option>
                @endforeach
            </x-slot>
        </x-select-box>

    @if($oid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس کشاورز : {{ \App\Models\Owner::query()->findOrFail($oid)->full_name }}
        </div>

        <div>
            <div class="col-span-6 sm:col-span-4">
                <x-input id="kmz" type="file" class="mt-1 block w-full" accept=".kmz,.kml"/>
                <script src="{{url('js/zip-full.min.js')}}"></script>
                <script>
                    kmz.addEventListener('change', async function () {
                        if (kmz.files.length) {

                            let kmzfile = kmz.files[0];
                            let kmldata = await kmzfile.text();
                            let str = String(kmz.files[0].name);
                            let name = str.replace(new RegExp('.kmz'), '');



                            if( String(kmzfile.name).includes('.kmz') ) {
                                let w = new zip.BlobWriter();
                                let br = new zip.BlobReader(kmzfile);
                                let zr = new zip.ZipReader(br);
                                let firstEntry = (await zr.getEntries()).shift();
                                let file = new File([await firstEntry.getData(w)], firstEntry.filename);
                                kmldata = await file.text();
                                await zr.close();
                            }

                            const parser = new DOMParser();
                            const doc = parser.parseFromString(kmldata, "application/xml");

                            const nodes = doc.querySelectorAll("coordinates");


                            let pieces = [];

                            for(node of nodes){
                                let latlngs = node.textContent.trim().split(" ").map(it => it.split(',').map(Number))

                                pieces.push(latlngs);

                            }

                            Livewire.emit('storeKmz', '{{ $oid }}', pieces,name);
                        }
                    });

                </script>
            </div>
        </div>
    @endif

    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($pieces as $piece)
                <x-tailwind-list.item>

                    {{--                    <x-slot name="rslot">--}}
                    {{--                        <x-icons.piece class="w-12 h-12 hidden md:block"/>--}}
                    {{--                    </x-slot>--}}

                    <x-slot name="rslot">
                        <div class="flex justify-start items-center gap-4">
                            <x-icons.piece class="w-12 h-12 hidden md:block"/>
                            <div class="font-bold text-lg">
                                <p>{{ $piece->Name ?? 'فاقد نام!' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $piece->level['title'] ?? 'مرحله یافت نشد!' }}
                                </p>
                            </div>


                        </div>
                    </x-slot>

                    <x-slot name="status">
{{--                        @if(isset($piece->owner->is_active)&&$piece->owner->is_active)--}}
{{--                            <x-tailwind-status.status color="green">--}}
{{--                                فعال--}}
{{--                            </x-tailwind-status.status>--}}
{{--                        @else--}}
{{--                            <x-tailwind-status.status color="red">--}}
{{--                                غیر فعال--}}
{{--                            </x-tailwind-status.status>--}}
{{--                        @endif--}}
                    </x-slot>

                    <x-slot name="title">
                        {{--                        {{ $piece->Name ?? 'فاقد نام!' }}--}}
                    </x-slot>

                    {{--                    <p>--}}
                    {{--                        {{ $piece->level['title'] ?? 'مرحله یافت نشد!' }}--}}
                    {{--                    </p>--}}

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            {{ isset($piece->owner->hole->Name)?$piece->owner->hole->Name:'--' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            {{ $piece->product->Name ?? '' }} {{ $piece->product->Type ?? '' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            {{ $piece->owner->hole->township->standard_name??'--' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            {{ $piece->owner->Name??'--' }} {{ $piece->owner->Lname??'--' }}
                        </x-tailwind-badge.badge>
                        @if(isset($piece->owner))
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            آخرین آبیاری:
                            {{ isset($piece->owner->DateAbGhabli)? verta($piece->owner->DateAbGhabli)->format('H:i Y/m/d') : '--' }}
                        </x-tailwind-badge.badge>
                        @endif
                        @if(isset($piece->owner))
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            آبیاری بعدی:
                            {{ isset($piece->owner->DateAbBadi)? verta($piece->owner->DateAbBadi)->format('H:i Y/m/d') : '--' }}
                        </x-tailwind-badge.badge>
                        @endif
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            GDD
                            :
                            {{ round($piece->level['sum_gdd'] ?? 0,2) }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $piece->id }}"/>

                    <x-slot name="buttons">
                        <a href="{{ route('nAgent.show-piece', $piece) }}" class="eleven text-xs button p-2 text-xs  bg-blue-c mb-1"  >
                            <x-icons.edit class="w-4 h-4 inline-block"></x-icons.edit>
                            <span class="mr-1 ml-auto text-xs">ویرایش</span>
                        </a>
                        <button onclick="showModal('delete-modal-{{ $piece->id }}')" class="eleven text-xs button p-2 text-xs  bg-red-c mb-1"  >
                            <x-icons.delete class="w-4 h-4 inline-block"></x-icons.delete>
                            <span class="ml-auto text-xs">حذف</span>
                        </button>

{{--                        <x-tailwind-btn.link-btn--}}
{{--                                href="{{ route('nAgent.show-piece', $piece) }}"--}}
{{--                                color="purple"--}}
{{--                                tooltip="ویرایش "--}}

{{--                                class="p-1 mr-2">--}}
{{--                            <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
{{--                            <span class="mr-1 ml-auto text-xs">ویرایش</span>--}}
{{--                        </x-tailwind-btn.link-btn>--}}
{{--                        <x-tailwind-btn.link-btn--}}
{{--                                onclick="showModal('delete-modal-{{ $piece->id }}')"--}}
{{--                                color="red"--}}
{{--                                tooltip="حذف "--}}

{{--                                class="p-1 mr-2">--}}
{{--                            <x-icons.delete class="w-4 h-4"></x-icons.delete>--}}
{{--                            <span class="ml-auto text-xs">حذف</span>--}}
{{--                        </x-tailwind-btn.link-btn>--}}
{{--                        <x-tailwind-btn.menu-btn--}}
{{--                                color="blue"--}}
{{--                                tooltip="حذف "--}}

{{--                                class="p-1 mr-2">--}}
{{--                            <x-tailwind-btn.menu-btn-item color="red"--}}
{{--                                                          onclick="showModal('delete-modal-{{ $piece->id }}')">--}}
{{--                                <div class="flex">--}}
{{--                                    <x-icons.delete class="w-4 h-4"></x-icons.delete>--}}
{{--                                    <span class="mr-2 ml-auto">حذف</span>--}}
{{--                                </div>--}}
{{--                            </x-tailwind-btn.menu-btn-item>--}}
{{--                        </x-tailwind-btn.menu-btn>--}}
                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $pieces->links() }}</div>
</div>
