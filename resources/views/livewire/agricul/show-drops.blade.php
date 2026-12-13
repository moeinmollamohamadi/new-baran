<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAgricul.add-drop') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن آفت</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>
    <div class="lg:flex justify-content-start gap-4 mt-1">
        <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

            <option value="0">همه چاه ها</option>
            @foreach($holes as $h)
                <option value="{{ $h->id }}">
                    {{$h->id}}
                    -
                    چاه
                    {{ $h->Name }}
                </option>
            @endforeach

        </select>
        <select wire:loading.class="bg-gray-100" wire:target="piece_id" wire:model="piece_id"
                class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

            <option value="0">همه باغ ها</option>
            @foreach($select_pieces as $p)
                <option value="{{ $p->id }}">
                    باغ
                    {{ $p->Name }}
                </option>
            @endforeach

        </select>
    </div>


    <div class="mt-4">
        <div class="flex flex-wrap">
            @if($hid)
            @foreach($pieces as $piece)
                  <?php
                    $pests=\Kavoshgaran\Services\PestService::getPossibilities($piece,now());
                  ?>
            @if($pests)
                    @foreach( $pests as $key=>$pest)

                <x-tailwind-list.item>

                    <x-slot name="status">
                    </x-slot>

                    <x-slot name="title">
                        {{ $pest['pest']['name'] }}
                        ({{$pest['possibility']*100}}%)

                    </x-slot>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            باغ
                            :
                            {{ $piece->Name }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            چاه
                            :
                            {{ $piece->hole->Name }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            محصول
                            :
                            {{ $piece->product->getFullNameAttribute() }}
                        </x-tailwind-badge.badge>

                    </x-slot>
                    <?php
                        $count_like=0;
                        $data=[
                            'piece_id' => $piece->id,
                            'agricul_id' => $agricul->id,
                            'hole_id' => $piece->hole->id,
                        ];
                        $data2=[
                            'piece_id' => $piece->id,
                            'agricul_id' => null,
                            'hole_id' => $piece->hole->id,
                        ];
                        $like=\App\Models\PestReport::query()
                            ->where('object_type','AGRICUL_REPORT_PIECE')
                            ->where('pest_id',$pest['pest']['id'])
                            ->where('object_details',json_encode($data))
                            ->first();


                        $pestReport = new App\Models\PestReport();
                        $count_like = $pestReport->GetLikeCount(now(), $piece['product_id'], $pest['pest']['id'], $piece);

                        ?>
                    <x-slot name="buttons">
                        <x-tailwind-btn.btn

                                color="white"
                                tooltip='22'
                                class="p-1 mr-auto border-white text-gray-500">
                            @if($like)
                                <x-icons.new-like-done wire:click="remAgriculReport({{$like->id}})" class="w-5 h-5 text-red-600 mx-1"></x-icons.new-like-done>
                            @else
                                <x-icons.new-like wire:click="addAgriculReport({{$pest['pest']['id']}},{{$piece}})" class="w-5 h-5 text-red-600 mx-1"></x-icons.new-like>
                            @endif
                            {{$count_like}}
                        </x-tailwind-btn.btn>

                    </x-slot>



                </x-tailwind-list.item>
                    @endforeach
                @endif
            @endforeach
            @endif
        </div>
    </div>

</div>
