<div>
    @if(!empty($pests))
        <div class="mt-4">
{{--            <p class="my-2 p-2 text-sm text-center text-blue-500 border border-blue-500 bg-blue-100 rounded">--}}
{{--                کشاورز محترم در صورت مشاهده هر کدام از آفات زیر در محدوده باغ خود میتوانید با فشردن دکمه مشاهده مارا از--}}
{{--                دیدگاه خو مطلع سازید.--}}
{{--                (این دکمه فعلا در دست تدوین میباشد.)--}}
{{--            </p>--}}

            <div class="flex flex-wrap">

                @foreach( $pests as $key=>$pest)

                    <x-tailwind-list.item class="">

                        <x-slot name="title">

                        </x-slot>

                        <div class="w-full mb-2 md:flex justify-start items-center">
                            <svg class="w-8 h-8 mx-2 hidden md:block text-gray-700" xmlns="http://www.w3.org/2000/svg"
                                 aria-hidden="true" focusable="false"
                                 width="1em" height="1em"
                                 style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                 preserveAspectRatio="xMidYMid meet" viewBox="0 0 16 16">
                                <g fill="currentColor">
                                    <path d="M4.355.522a.5.5 0 0 1 .623.333l.291.956A4.979 4.979 0 0 1 8 1c1.007 0 1.946.298 2.731.811l.29-.956a.5.5 0 1 1 .957.29l-.41 1.352A4.985 4.985 0 0 1 13 6h.5a.5.5 0 0 0 .5-.5V5a.5.5 0 0 1 1 0v.5A1.5 1.5 0 0 1 13.5 7H13v1h1.5a.5.5 0 0 1 0 1H13v1h.5a1.5 1.5 0 0 1 1.5 1.5v.5a.5.5 0 1 1-1 0v-.5a.5.5 0 0 0-.5-.5H13a5 5 0 0 1-10 0h-.5a.5.5 0 0 0-.5.5v.5a.5.5 0 1 1-1 0v-.5A1.5 1.5 0 0 1 2.5 10H3V9H1.5a.5.5 0 0 1 0-1H3V7h-.5A1.5 1.5 0 0 1 1 5.5V5a.5.5 0 0 1 1 0v.5a.5.5 0 0 0 .5.5H3c0-1.364.547-2.601 1.432-3.503l-.41-1.352a.5.5 0 0 1 .333-.623zM4 7v4a4 4 0 0 0 3.5 3.97V7H4zm4.5 0v7.97A4 4 0 0 0 12 11V7H8.5zM12 6a3.989 3.989 0 0 0-1.334-2.982A3.983 3.983 0 0 0 8 2a3.983 3.983 0 0 0-2.667 1.018A3.989 3.989 0 0 0 4 6h8z"></path>
                                </g>
                            </svg>
                            <h2 class="font-bold text-lg">
                                آفت
                                {{ $pest['pest']['name'] }}
                                ({{$pest['possibility']*100}}%)
                            </h2>

                        </div>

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

                            {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
                            {{--                            زمان شروع اندازه گیری:--}}
                            {{--                            <p style="direction: ltr;display: inline-block;">--}}
                            {{--                                {{ verta($pest->census_start)->format('Y/m/d') }}--}}
                            {{--                            </p>--}}
                            {{--                        </x-tailwind-badge.badge>--}}
                            {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}
                            {{--                            زمان پایان اندازه گیری:--}}
                            {{--                            <p style="direction: ltr;display: inline-block;">--}}
                            {{--                                {{ verta($pest->census_end)->format('Y/m/d') }}--}}
                            {{--                            </p>--}}
                            {{--                        </x-tailwind-badge.badge>--}}

                            {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">--}}
                            {{--                            دمای پایه--}}
                            {{--                            {{$pest->gdd_temp_base}}--}}
                            {{--                        </x-tailwind-badge.badge>--}}
                            {{--                        <div class="w-full text-xs flex mt-2 flex-wrap items-center justify-right">--}}
                            {{--                            @foreach( $names=$this->getNamePeice($pest->product_id) as $Name)--}}
                            {{--                                <x-tailwind-badge.badge class="m-1 p-1" color="gray">--}}
                            {{--                                    آفت باغ:--}}
                            {{--                                    {{ $Name }}--}}
                            {{--                                </x-tailwind-badge.badge>--}}
                            {{--                            @endforeach--}}

                            {{--                        </div>--}}
                        </x-slot>


                        <x-slot name="status">
                            <x-tailwind-status.status color="green">
                                {{--                            تاریخ بروزرسانی:--}}
                                {{--                            <p style="direction: ltr;display: inline-block;">--}}
                                {{--                                --}}{{--                                    {{ verta($drop->created_at) }}--}}
                                {{--                            </p>--}}
                            </x-tailwind-status.status>

                        </x-slot>

                        <x-slot name="buttons">
                                <?php
                                $count_like=0;
                                $data=[
                                    'piece_id' => $piece->id,
                                    'owner_id' => $owner->id,
                                    'hole_id' => $piece->hole->id,
                                ];

                                $like=\App\Models\PestReport::query()
                                    ->where('object_type','OWNER_REPORT_PIECE')
                                    ->where('pest_id',$pest['pest']['id'])
                                    ->where('object_details',json_encode($data))
                                    ->first();

                                $pestReport = new App\Models\PestReport();
                                $count_like = $pestReport->GetLikeCount(now(), $piece['product_id'], $pest['pest']['id'], $piece);

                                ?>


                            <x-tailwind-btn.btn

                                color="white"
                                tooltip='22'
                                class="p-1 mr-auto border-white text-gray-500">
                                @if($like)

                                    {{-- آفت قبلاً تأیید شده --}}
                                    <button
                                            type="button"
                                            wire:click="remOwnerReport({{$like->id}})"
                                            class="flex items-center gap-2 px-3 py-2 mr-auto
               rounded-lg border-2 border-green-500
               bg-green-50 text-green-700
               hover:bg-green-100 transition">

        <span class="flex items-center justify-center
                     w-8 h-8 rounded-full bg-green-500 text-white">

            <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="3">

                <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 12l4 4L19 7"/>
            </svg>

        </span>

                                        <span class="font-bold">
            تأیید شده
        </span>

                                        <span class="font-bold">
            {{$count_like}}
        </span>

                                    </button>

                                @else

                                    {{-- آفت هنوز تأیید نشده --}}
                                    <button
                                            type="button"
                                            wire:click="addOwnerReport({{$pest['pest']['id']}},{{$piece}})"
                                            class="flex items-center gap-2 px-3 py-2 mr-auto
               rounded-lg border-2 border-gray-300
               bg-white text-gray-600
               hover:border-green-400
               hover:bg-green-50
               hover:text-green-700
               transition">

        <span class="flex items-center justify-center
                     w-8 h-8 rounded-full bg-gray-100">

            <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5">

                <circle
                        cx="12"
                        cy="12"
                        r="9"/>

                <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12l2 2 4-4"/>

            </svg>

        </span>

                                        <span class="font-bold">
            تأیید آفت
        </span>

                                        <span class="font-bold">
            {{$count_like}}
        </span>

                                    </button>

                                @endif
                        </x-tailwind-btn.btn>
                        </x-slot>

                        {{--                        <x-slot name="buttons">--}}

                        {{--                            @if($drop->ownerAccepted() == true)--}}
                        {{--                                <x-tailwind-btn.btn--}}
                        {{--                                    color="white"--}}
                        {{--                                    class="p-1 mr-auto border-white text-gray-500">--}}
                        {{--                                    <x-icons.like-done wire:click="$emit( 'Dis_like_hole_drops', {{$drop->id}}  )"  class="w-5 h-5 text-red-600 mx-1"></x-icons.like-done>--}}
                        {{--                                </x-tailwind-btn.btn>--}}
                        {{--                            @else--}}
                        {{--                                <x-tailwind-btn.btn--}}
                        {{--                                    color="white"--}}
                        {{--                                    class="p-1 mr-auto border-white text-gray-500">--}}

                        {{--                                    <x-icons.like wire:click="$emit( 'like_hole_drops' , {{$drop->id}} )" class="w-5 h-5 text-red-600 mx-1"></x-icons.like>--}}
                        {{--                                </x-tailwind-btn.btn>--}}
                        {{--                            @endif--}}
                        {{--                        </x-slot>--}}


                    </x-tailwind-list.item>

                @endforeach

            </div>
        </div>
    @else
        <h6 class="text-center">آفتی ثبت نشده</h6>

    @endif
</div>


{{--<div>--}}
{{--    <x-select-piece-owner></x-select-piece-owner>--}}

{{--@if(!empty($weekdrop)&& !empty($weekdropPublic)&& !empty($dropsHistory))--}}
{{--        <div class="mt-4">--}}
{{--            <div class="flex flex-wrap">--}}

{{--                @php($active = true)--}}

{{--                @foreach( $weekdrop as $key=>$drop)--}}

{{--                            <x-tailwind-list.item class="">--}}


{{--                                <x-slot name="badges">--}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}
{{--                                        تاریخ ثبت:--}}
{{--                                        <p style="direction: ltr;display: inline-block;">--}}
{{--                                            {{ verta($drop->created_at) }}--}}
{{--                                        </p>--}}
{{--                                    </x-tailwind-badge.badge>--}}

{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="gray">--}}
{{--                                        آفت چاه--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
{{--                                        درصد:--}}
{{--                                        %--}}
{{--                                        {{ $drop->dropProb() }}--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{--                                </x-slot>--}}


{{--                                <x-slot name="title">--}}
{{--                                    آفت--}}
{{--                                    {{ $drop->DropName }}--}}
{{--                                </x-slot>--}}

{{--                                <x-slot name="status">--}}
{{--                                    <x-tailwind-status.status color="green">--}}
{{--                                        تاریخ بروزرسانی:--}}
{{--                                        <p style="direction: ltr;display: inline-block;">--}}
{{--                                            {{ verta($drop->created_at) }}--}}
{{--                                        </p>--}}
{{--                                    </x-tailwind-status.status>--}}

{{--                                </x-slot>--}}


{{--                                <x-slot name="buttons">--}}

{{--                                    @if($drop->ownerAccepted() == true)--}}
{{--                                        <x-tailwind-btn.btn--}}
{{--                                            color="white"--}}
{{--                                            class="p-1 mr-auto border-white text-gray-500">--}}
{{--                                            <x-icons.like-done wire:click="$emit( 'Dis_like_hole_drops', {{$drop->id}}  )"  class="w-5 h-5 text-red-600 mx-1"></x-icons.like-done>--}}
{{--                                        </x-tailwind-btn.btn>--}}
{{--                                    @else--}}
{{--                                        <x-tailwind-btn.btn--}}
{{--                                            color="white"--}}
{{--                                            class="p-1 mr-auto border-white text-gray-500">--}}

{{--                                            <x-icons.like wire:click="$emit( 'like_hole_drops' , {{$drop->id}} )" class="w-5 h-5 text-red-600 mx-1"></x-icons.like>--}}
{{--                                        </x-tailwind-btn.btn>--}}
{{--                                    @endif--}}
{{--                                </x-slot>--}}


{{--                            </x-tailwind-list.item>--}}


{{--                @endforeach--}}

{{--                @foreach( $weekdropPublic as $drop_id=>$drop)--}}


{{--                            <x-tailwind-list.item class="">--}}

{{--                                <x-slot name="badges">--}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}
{{--                                        تاریخ ثبت:--}}
{{--                                        <p style="direction: ltr;display: inline-block;">--}}
{{--                                            {{ verta($drop->created_at) }}--}}
{{--                                        </p>--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">--}}
{{--                                        آفت عمومی--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
{{--                                        درصد :--}}
{{--                                        %--}}
{{--                                        {{ $drop->dropProb() }}--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">--}}
{{--                                        ناحیه:--}}
{{--                                        {{$drop->District }}--}}

{{--                                    </x-tailwind-badge.badge>--}}
{{--                                </x-slot>--}}

{{--                                <x-slot name="status">--}}
{{--                                    <x-tailwind-status.status color="green">--}}
{{--                                        تاریخ بروزرسانی:--}}
{{--                                        <p style="direction: ltr;display: inline-block;">--}}
{{--                                            {{ verta($drop->updated_at) }}--}}
{{--                                        </p>--}}
{{--                                    </x-tailwind-status.status>--}}

{{--                                </x-slot>--}}


{{--                                <x-slot name="title">--}}
{{--                                    آفت--}}
{{--                                    {{ $drop->DropName }}--}}
{{--                                </x-slot>--}}


{{--                                <x-slot name="buttons">--}}

{{--                                    @if($drop->ownerAccepted())--}}
{{--                                        <x-tailwind-btn.btn--}}
{{--                                            color="white"--}}
{{--                                            class="p-1 mr-auto border-white text-gray-500">--}}
{{--                                            <x-icons.like-done wire:click="$emit( 'Dis_like_public_drops', {{$drop->id}}  )"  class="w-5 h-5 text-red-600 mx-1"></x-icons.like-done>--}}
{{--                                        </x-tailwind-btn.btn>--}}
{{--                                    @else--}}
{{--                                        <x-tailwind-btn.btn--}}
{{--                                            color="white"--}}
{{--                                            class="p-1 mr-auto border-white text-gray-500">--}}

{{--                                            <x-icons.like wire:click="$emit( 'like_public_drops' , {{$drop->id}} )" class="w-5 h-5 text-red-600 mx-1"></x-icons.like>--}}
{{--                                        </x-tailwind-btn.btn>--}}
{{--                                    @endif--}}

{{--                                </x-slot>--}}


{{--                            </x-tailwind-list.item>--}}

{{--                @endforeach--}}

{{--                @foreach( $dropsHistory as $drop_id=>$prob)--}}
{{--                            @php($drop = \App\Models\Drop::query()->find($drop_id))--}}

{{--                            <x-tailwind-list.item class="">--}}

{{--                                <x-slot name="badges">--}}
{{--                                    <x-tailwind-badge.badge class="m-1 text-xs p-1" color="yellow">--}}

{{--                                        آفت سابقه دار--}}

{{--                                    </x-tailwind-badge.badge>--}}
{{--                                    <x-tailwind-badge.badge class="m-1 text-xs p-1" color="blue">--}}

{{--                                        محصول:--}}
{{--                                        {{$drop->product}}--}}

{{--                                    </x-tailwind-badge.badge>--}}
{{----}}
{{--                                    <x-tailwind-badge.badge class="m-1 text-xs p-1" color="gray">--}}
{{--                                        نوع سم:--}}
{{--                                        {{$drop->PoisonName}}--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{----}}
{{--                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
{{--                                        %{{ $prob }}--}}
{{--                                    </x-tailwind-badge.badge>--}}
{{--                                </x-slot>--}}


{{--                                <x-slot name="status">--}}
{{--                                    <x-tailwind-status.status color="green">--}}
{{--                                        تاریخ بروزرسانی:--}}
{{--                                        <p style="direction: ltr;display: inline-block;">--}}
{{--                                        {{ verta($drop->updated_at) }}--}}
{{--                                        </p>--}}
{{--                                    </x-tailwind-status.status>--}}

{{--                                </x-slot>--}}


{{--                                <x-slot name="title">--}}
{{--                                    آفت--}}
{{--                                    {{ $drop->DropName }}--}}
{{--                                </x-slot>--}}
{{--                                <p class="text-sm">--}}
{{--                                    علائم حمله:--}}
{{--                                    {{$drop->AttackSymptoms}}--}}
{{--                                </p>--}}

{{--                                <x-slot name="buttons">--}}

{{--                                    @if(\App\tbasoft\DBFunction::Can_Accept_Other($drop->id))--}}
{{--                                        @if (\App\tbasoft\DBFunction::Is_Accept_This_User_Drop_This_Year($drop->id,\Kavoshgaran\Session\SessionManager::getOwnerId()))--}}
{{--                                            <x-tailwind-btn.btn--}}
{{--                                                color="white"--}}
{{--                                                class="p-1 mr-auto border-white text-gray-500">--}}
{{--                                                <x-icons.like wire:click="$emit( 'Dis_like_special_drops' , {{$drop->id}} )" class="w-5 h-5 text-red-600 mx-1"></x-icons.like>--}}
{{--                                            </x-tailwind-btn.btn>--}}

{{--                                        @else--}}
{{--                                            <x-tailwind-btn.btn--}}
{{--                                                color="white"--}}
{{--                                                class="p-1 mr-auto border-white text-gray-500">--}}
{{--                                                <x-icons.like-done wire:click="$emit( 'like_special_drops', {{$drop->id}}  )"  class="w-5 h-5 text-red-600 mx-1"></x-icons.like-done>--}}
{{--                                            </x-tailwind-btn.btn>--}}

{{--                                        @endif--}}
{{--                                    @else--}}
{{--                                        <x-tailwind-btn.btn--}}
{{--                                            color="white"--}}
{{--                                            class="p-1 mr-auto border-white text-gray-500">--}}
{{--                                            <x-icons.like wire:click="$emit( 'Dis_like_special_drops' , {{$drop->id}} )" class="w-5 h-5 text-red-600 mx-1"></x-icons.like>--}}
{{--                                        </x-tailwind-btn.btn>--}}
{{--                                    @endif--}}

{{--                                </x-slot>--}}

{{--                            </x-tailwind-list.item>--}}

{{--                @endforeach--}}
{{--           </div>--}}
{{--       </div>--}}
{{--    @else--}}
{{--        <h6 class="text-center">آفتی ثبت نشده</h6>--}}


{{--    @endif--}}
{{--</div>--}}



