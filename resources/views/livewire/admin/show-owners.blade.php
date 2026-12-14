<div>
    <?php
    $count_note_owners=0;
    ?>


    <x-tailwind-list.bar class="mt-4">
        @if($hid)
            <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-owner', $hid) }}">
                <x-slot name="icon">
                    <x-icons.plus class="w-5 h-5"/>
                </x-slot>
                <x-slot name="title">افزودن کشاورز</x-slot>
            </x-tailwind-list.bar-link-btn>
        @endif
            <div class="relative inline-flex">
            <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.show-notes-owners') }}">
                <x-slot name="icon">
                    <svg  class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M17 16q-1.25 0-2.125-.875T14 13t.875-2.125T17 10t2.125.875T20 13t-.875 2.125T17 16m-6 7v-4.275q1.05-.6 2.15-1t2.3-.6L17 19l1.55-1.875q1.2.15 2.3.575t2.15 1V23zm-2-2H3V3h18v7q-.775-.975-1.75-1.487T17 8V7H7v2h7q-.5.4-.9.9t-.675 1.1H7v2h5q0 .525.113 1.025t.312.975H7v2h2z"/></svg>
                </x-slot>
                <x-slot name="title">مدیریت یادداشت ها</x-slot>
            </x-tailwind-list.bar-link-btn>
                <div class="absolute top-0 left-0 -mt-2 -ml-1 px-1.5 bg-red-500 text-white text-xs font-bold rounded-full shadow-md z-10 flex items-center justify-center" style="min-width: 15px; height: 17px; font-size: 0.65rem;">
                    <?php

                    $count_note_owners=$notes=\App\Models\Notes::query()->whereNotNull('owner_id')->get()->count();


                    ?>
                    {{ $count_note_owners }}
                </div>
            </div>

    </x-tailwind-list.bar>




    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه چاه ها</option>
            @foreach(\App\Models\Hole::cursor() as $hole)
                <option value="{{ $hole->id }}">
                    {{$hole->id}}
                    -
                    چاه
                    {{ $hole->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($owners as $key => $owner)
                    <?php
                    $AbPieces=\App\Models\ab_histoty::
                    query()->where('oid', $owner->id)
                        ->orderBy('Created_at', 'desc')->first()
                    ?>


                    <?php
                        $count_note_owner=0;
                    $user = \App\Models\User::query()->where('mobile', $owner->Mobile1)->first();
                    if (isset($owner->user->photo_id))
                        $photo_url = \App\Models\File::query()->find($owner->user->photo_id);
                    else
                        $photo_url = null;

                    ?>
                <x-tailwind-list.item>
                    <x-slot name="rslot">
                        <div class="lg:flex justify-start items-center">
                            <div>

                                @if($photo_url)
                                <img title="{{ $owner->full_name }}" src="{{url($photo_url?$photo_url->address:'images/profile.png') }}"
                                     class="rounded-full w-16 h-16 border border-gray-500"/>

                                @else
                                    <x-icons.farmer class="w-16 h-16"/>
                                @endif

                            </div>

                            <div class="mx-1">
                                <p class="font-bold text-lg">
                                    {{$key+1}}- {{ $owner->full_name }}
                                </p>
                                <p  style="font-size: 10px;color: #1fb100;">
                                    نصب شده
                                    {{ verta($owner->created_at)->formatDifference() }}

                                </p>
                                @if(!$AbPieces)

                                <p class="font-bold" style="font-size: 10px;color: #b10000;">
                                    <u>
                                        سابقه آبیاری ثبت نشده
                                        لطفا آن را ایجاد کنید.
                                    </u>

                                </p>
                                @endif
                            </div>

                        </div>



                        {{-- <x-icons.farmer class="w-12 h-12 hidden md:block"/>--}}
                    </x-slot>

                    <x-slot name="status">
                        @if($owner->IsActive)
                            <x-tailwind-status.status color="green">
                                فعال
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                غیرفعال
                            </x-tailwind-status.status>
                        @endif


                    </x-slot>

                    <x-slot name="title">
                    </x-slot>


<x-slot name="badges">
<x-tailwind-badge.badge class="m-1 p-1" color="purple">
    {{ $owner->Mobile1 }}
</x-tailwind-badge.badge>
<x-tailwind-badge.badge class="m-1 p-1" color="red">
    نصب:
    {{ verta($owner->created_at)->format('Y/m/d') }}
</x-tailwind-badge.badge>

<x-tailwind-badge.badge class="m-1 p-1" color="blue">
    {{ isset($owner->hole->Name)?$owner->hole->Name:'--' }}
</x-tailwind-badge.badge>
<x-tailwind-badge.badge class="m-1 p-1" color="yellow">
    تعداد باغات:
    {{ $owner->pieces()->count() }}
</x-tailwind-badge.badge>
<x-tailwind-badge.badge class="m-1 p-1" color="green">
    {{ isset($owner->hole->township->standard_name) ?$owner->hole->township->standard_name:'--' }}
</x-tailwind-badge.badge>
<x-tailwind-badge.badge class="m-1 p-1" color="purple">
    شروع
    آبیاری بعدی
    <p class="inline-block font-bold" style="direction: ltr;">
    {{ isset($owner->DateAbBadi) ?verta($owner->DateAbBadi)->format('Y/m/d H:i'):'--' }}
    </p>
</x-tailwind-badge.badge>
<x-tailwind-badge.badge class="m-1 p-1" color="blue">
    پایان
    آبیاری بعدی
    :
    <p class="inline-block font-bold" style="direction: ltr;">

        {{ $owner->DateAbBadi ? verta($owner->DateAbBadi)->addHours($owner->HourSum)->format('Y/m/d H:i ') : '--' }}
    </p>
</x-tailwind-badge.badge>
<x-tailwind-badge.badge class="m-1 p-1" color="pink">
    آخرین ورود
    :
    <p class="inline-block font-bold" style="direction: ltr;">
        {{ $owner->lastLogin() ? verta($owner->lastLogin())->format('Y/m/d H:i') : 'ثبت نشده'}}
    </p>

</x-tailwind-badge.badge>

</x-slot>

<x-tailwind-modal.confirm-delete id="{{ $owner->id }}"/>

<x-slot name="buttons">

    @if(!$AbPieces)

    <x-tailwind-btn.link-btn
            href="{{ route('nAdmin.add-date-ab-owner',  $owner) }}"
            tooltip=" تقسیم آبیاری"
            color="blue"
            class="p-1 mr-2">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 512 512">
            <path d="M0 0h512v512H0z" fill="none" />
            <path fill="currentColor" d="M255.988 31.375c-6.982 0-12.117 5.154-12.117 11.324s5.135 11.322 12.117 11.322s12.12-5.152 12.12-11.322s-5.137-11.324-12.12-11.324m-29.71 6.52c-35.014 5.168-60.463 15.37-78.493 29.45c5.212 2.128 9.722 5.65 12.994 10.098c15.216-10.926 36.743-19.218 67.326-23.697a28.3 28.3 0 0 1-2.234-11.047c0-1.638.139-3.242.406-4.804zM265 70.66a30.5 30.5 0 0 1-9.012 1.361A30.5 30.5 0 0 1 247 70.668V119h18zM136.266 83.086c-6.983 0-12.12 5.154-12.12 11.324s5.137 11.322 12.12 11.322s12.117-5.152 12.117-11.322s-5.135-11.324-12.117-11.324m26.945 24.375c-2.807 5.437-7.3 9.904-12.762 12.773l34.686 29.575l-2.586-25.86zm-48.14 7.707c-8.413 26.745-7.183 57.018-4.553 87.209c3.439 39.481 9.365 79.42 3.044 111.687c-6.32 32.268-23.047 57.116-69.396 71.141l4.635 15.315c50.645-15.326 73.327-46.954 80.463-83.381s.568-77.404-2.807-116.15c-2.476-28.422-3.184-55.321 3.086-78.005a30.56 30.56 0 0 1-14.473-7.816zM201.944 137l14.2 142h79.71l14.2-142zm119.8 64l-3 30H368c19.144 0 42.13 13.646 55.734 38.566l24.5-16.56c-7.724-15.04-15.357-26.666-24.326-34.809c-10.26-9.316-22.374-14.9-40.64-17.197zM233 297v126h46V297zm215 7c-16 16-32 48-32 64c0 32 64 32 64 0c0-16-16-48-32-64M226.725 441L185 468.816V487h142v-18.184L285.275 441z" />
        </svg>
    </x-tailwind-btn.link-btn>
    @endif

    <x-tailwind-btn.link-btn
            href="{{ route('nAdmin.export-date-ab-owner',  $owner) }}"
            tooltip="خروجی نوبت های آبیاری"
            color="green"
            class="p-1 mr-2">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20">
            <path d="M0 0h20v20H0z" fill="none" />
            <path fill="currentColor" d="M18 17V3H2v14zM16 7H4V5h12zm-7 4H4V9h5zm7 0h-5V9h5zm-7 4H4v-2h5zm7 0h-5v-2h5z" />
        </svg>
    </x-tailwind-btn.link-btn>


    {{--                        <x-tailwind-btn.link-btn--}}
{{--                            href="{{ route('nAdmin.show-owner', $owner) }}"--}}
{{--                            color="pink"--}}
{{--                            tooltip="گفتوگو"--}}
{{--                            class="p-1 mr-auto">--}}
{{--                            <x-icons.conversation class="w-4 h-4"></x-icons.conversation>--}}
{{--                        </x-tailwind-btn.link-btn>--}}

    <x-tailwind-btn.link-btn
            href="{{route('nAdmin.ai-weather')}}"
            tooltip="پیش بینی هواشناسی با هوش مصنوعی"
            color="gray"
            class="p-1 mr-2">
        <svg  class="w-4 h-4"  xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"><path fill="currentColor" d="m8.875.375l-.063.031A.6.6 0 0 0 8.406 1v2.656a.6.6 0 0 0 .094.375a4.9 4.9 0 0 0-1.531.438a.6.6 0 0 0-.125-.375L5.53 1.78l-.03-.06l-.031-.032l-.032-.062l-.062-.031a.6.6 0 0 0-.188-.125a.6.6 0 0 0-.25-.032a1 1 0 0 0-.093.032a.6.6 0 0 0-.375.906l1.343 2.313a.6.6 0 0 0 .22.28c-.402.297-.734.695-1.032 1.095a.6.6 0 0 0-.313-.25L2.376 4.468a.6.6 0 0 0-.094-.063a.6.6 0 0 0-.25-.031a.6.6 0 0 0-.125.031a.6.6 0 0 0-.125 1.125l2.313 1.313a.6.6 0 0 0 .343.125c-.213.468-.316.969-.375 1.5a1 1 0 0 0-.093-.031a.6.6 0 0 0-.313-.032H1a.6.6 0 0 0-.125 0H.812A.601.601 0 0 0 1 9.594h2.656a.6.6 0 0 0 .25 0a.6.6 0 0 0 .125-.094q.083.813.407 1.531h-.063a1 1 0 0 0-.094.031a.6.6 0 0 0-.187.094L1.78 12.47a.609.609 0 1 0 .594 1.062l2.313-1.344a.6.6 0 0 0 .406-.53l1.437-.97A2.987 2.987 0 0 1 9 6a3 3 0 0 1 2.625 1.532l1.438-.812a.6.6 0 0 0 .687.218a.6.6 0 0 0 .156-.093L16.22 5.53a.604.604 0 0 0 .156-1.062a.6.6 0 0 0-.156-.094a.6.6 0 0 0-.344 0a1 1 0 0 0-.094.031a.6.6 0 0 0-.156.063l-2.313 1.343a.6.6 0 0 0-.28.22a5 5 0 0 0-1.063-1.063a.6.6 0 0 0 .125-.125l.031-.063l.031-.031l.031-.063l1.344-2.312a.6.6 0 0 0 .031-.625a.6.6 0 0 0-.312-.281a.6.6 0 0 0-.25-.032a.6.6 0 0 0-.125.032a.6.6 0 0 0-.406.312l-1.313 2.313l-.031.062a.6.6 0 0 0-.094.313A5.1 5.1 0 0 0 9.5 4.062c.01.001.022-.032.031-.03a.6.6 0 0 0 .031-.126a.6.6 0 0 0 .032-.156a1 1 0 0 0 0-.094V1a.6.6 0 0 0-.031-.188A1 1 0 0 0 9.53.72a.6.6 0 0 0-.06-.126L9.439.563a.6.6 0 0 0-.25-.157a.6.6 0 0 0-.313-.031zM17 7c-2.262 0-4.17 1.3-5.188 3.156C11.54 10.105 11.299 10 11 10c-2.407 0-4.345 1.757-4.813 4.031C6.12 14.027 6.07 14 6 14c-2.197 0-4 1.803-4 4s1.803 4 4 4h15c2.75 0 5-2.25 5-5c0-2.06-1.305-3.77-3.094-4.531C22.626 9.423 20.116 7 17 7m0 2c2.222 0 4 1.778 4 4c0-.137.005-.095 0 .125l-.031.781l.781.188A2.985 2.985 0 0 1 24 17c0 1.668-1.332 3-3 3H6c-1.115 0-2-.885-2-2a1.987 1.987 0 0 1 2.688-1.875l1.437.531l-.094-1.531C8.027 15.061 8.005 15.03 8 15c0-.026-.002-.023 0-.031v-.031A2.987 2.987 0 0 1 11 12c.334 0 .662.068 1 .188l.938.312l.343-.906C13.851 10.078 15.28 9 17 9"/></svg>
    </x-tailwind-btn.link-btn>
{{--<x-tailwind-btn.link-btn--}}
{{--        href="{{url(route('nAdmin.notes-owner', ['owner_id'=>$owner->id]))}}"--}}
{{--        tooltip="یادداشت ها"--}}
{{--        color="pink"--}}
{{--        class="p-1 mr-2">--}}
{{--    <svg  class="w-4 h-4"  xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36"><path fill="currentColor" d="m33 6.4l-3.7-3.7a1.71 1.71 0 0 0-2.36 0L23.65 6H6a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2h22a2 2 0 0 0 2-2V11.76l3-3a1.67 1.67 0 0 0 0-2.36M18.83 20.13l-4.19.93l1-4.15l9.55-9.57l3.23 3.23ZM29.5 9.43L26.27 6.2l1.85-1.85l3.23 3.23Z" class="clr-i-solid clr-i-solid-path-1"/><path fill="none" d="M0 0h36v36H0z"/></svg>--}}
{{--</x-tailwind-btn.link-btn>--}}


    <div class="relative inline-flex">
        <x-tailwind-btn.link-btn
                href="{{url(route('nAdmin.notes-owner', ['owner_id'=>$owner->id]))}}"
                tooltip="یادداشت ها"
                color="pink"
                class="p-1 mr-2">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36"><path fill="currentColor" d="m33 6.4l-3.7-3.7a1.71 1.71 0 0 0-2.36 0L23.65 6H6a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2h22a2 2 0 0 0 2-2V11.76l3-3a1.67 1.67 0 0 0 0-2.36M18.83 20.13l-4.19.93l1-4.15l9.55-9.57l3.23 3.23ZM29.5 9.43L26.27 6.2l1.85-1.85l3.23 3.23Z" class="clr-i-solid clr-i-solid-path-1"/><path fill="none" d="M0 0h36v36H0z"/></svg>
        </x-tailwind-btn.link-btn>


        <div class="absolute top-0 right-0 -mt-1 -mr-1 px-1.5 bg-red-500 text-white text-xs font-bold rounded-full shadow-md z-10 flex items-center justify-center" style="min-width: 15px; height: 17px; font-size: 0.65rem;">
<?php

                $count_note_owner=$notes=\App\Models\Notes::query()->where('owner_id',$owner->id)->get()->count();


?>
            {{ $count_note_owner }}

        </div>


        
    </div>

<x-tailwind-btn.link-btn
        href="{{ route('nAdmin.requests',  ['owner_id'=>$owner->id]) }}"
        tooltip=" درخواست ها"
        color="yellow"
        class="p-1 mr-2">
    <x-icons.request class="w-4 h-4"></x-icons.request>
</x-tailwind-btn.link-btn>

<x-tailwind-btn.link-btn
        href="{{ route('nAdmin.general-inform', ['owner_id'=>$owner->id]) }}"
        tooltip=" پیامک"
        color="blue"
        class="p-1 mr-2">
    <x-icons.sms class="w-4 h-4"></x-icons.sms>
</x-tailwind-btn.link-btn>

<x-tailwind-btn.link-btn
        href="{{ route('nAdmin.show-cart-owner', ['owner'=>$owner]) }}"
        tooltip=" کارت شناسایی"
        target="_blank"
        color="green"
        class="p-1 mr-2">
    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
         width="1.13em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 576 512">
        <path fill="currentColor"
              d="M528 64H384v96H192V64H48C21.5 64 0 85.5 0 112v352c0 26.5 21.5 48 48 48h480c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48zM288 224c35.3 0 64 28.7 64 64s-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64zm93.3 224H194.7c-10.4 0-18.8-10-15.6-19.8c8.3-25.6 32.4-44.2 60.9-44.2h8.2c12.3 5.1 25.7 8 39.8 8s27.6-2.9 39.8-8h8.2c28.4 0 52.5 18.5 60.9 44.2c3.2 9.8-5.2 19.8-15.6 19.8zM352 32c0-17.7-14.3-32-32-32h-64c-17.7 0-32 14.3-32 32v96h128V32z"/>
    </svg>
</x-tailwind-btn.link-btn>

<x-tailwind-btn.link-btn
        href="{{ route('nAdmin.show-owner', $owner) }}"
        color="purple"
        tooltip="ویرایش مشخصات"
        class="p-1 mr-2">
    <x-icons.edit class="w-4 h-4"></x-icons.edit>
</x-tailwind-btn.link-btn>

<x-tailwind-btn.btn

        color="red"
        tooltip="حذف کاربر"
        class="mr-2 p-1"
        onclick="showModal('delete-modal-{{ $owner->id }}')">
    <x-icons.delete class="w-4 h-4"></x-icons.delete>
    {{--                                    <span class="mr-2 ml-auto">حذف</span>--}}
</x-tailwind-btn.btn>




</x-slot>
</x-tailwind-list.item>
@endforeach
</x-tailwind-list.list>
</div>

<div class="mt-2">{{ $owners->links() }}</div>

</div>
