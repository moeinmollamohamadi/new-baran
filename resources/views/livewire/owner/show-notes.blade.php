<div>

{{--
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nOwner.add-note') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن کار جدید</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>
--}}
{{--
    <x-select-piece-owner></x-select-piece-owner>
--}}

{{--
    <div class="flex justify-end items-center mt-4">
    <x-tailwind-list.bar-link-btn href="{{ route('nOwner.add-note') }}">
        <x-slot name="icon">عملیات جدید</x-slot>
            <div class="w-5 h-5">
                عملیات جدید
            </div>
--}}
{{--
            <x-icons.plus class="w-5 h-5"/>
--}}{{--


        <x-slot name="title"></x-slot>
    </x-tailwind-list.bar-link-btn>
</div>
--}}
{{--
    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($notes as $note)
                <x-tailwind-list.item>

                    <x-slot name="title">
                        {{ $note->title }}
                    </x-slot>

                    <p class="text-sm py-2">
                        {{ $note->body }}
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            باغ
                            {{ $note->getNamepiece($note->pid) }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            تاریخ ایجاد:
                            {{ verta($note->Created_at)->format('j %B y') }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            تاریخ بروزرسانی:
                            {{ verta($note->Updated_at)->format('j %B y') }}
                        </x-tailwind-badge.badge>

                    </x-slot>
                    <x-tailwind-modal.confirm-delete id="{{ $note->id }}" />
                    <x-slot name="buttons">

                        <x-tailwind-btn.link-btn
                            color="purple"
                            href="{{ route('nOwner.edit-note', $note) }}"
                            class="p-1 mr-auto">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.link-btn
                            x-on:click="showModal('delete-modal-{{ $note->id }}')"
                            color="red"
                            class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.link-btn>

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>
--}}
    <div>
        <a
            wire:ignore
            class="block "
            style="overflow: hidden"
            href="{{ url('/SelectHole') }}">

            <div class="mt-4">
                <x-tailwind-list.list>

                    <x-tailwind-list.item class="bg-green-50" >

                        <x-slot name="status">
                            <p class="text-green-600 text-xs"></p>
                        </x-slot>

                        <x-slot name="title">
                            چاه
                            {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->hole->Name }}
                            -
                            باغ
                            {{ \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId())->Name }}
                        </x-slot>

                        <p class="text-sm">
</p>


                    </x-tailwind-list.item>

                </x-tailwind-list.list>
            </div>

        </a>

    </div>

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.button index="2">تعمیرات انجام شده </x-tailwind-tab.button>
            <x-tailwind-tab.button index="1">پیشنهادات سیستمی</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4">پیشنهادات کاربران</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">عملیات جدید</x-tailwind-tab.button>
        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="{{--lg:grid lg:grid-cols-2 gap-4 --}}">

                    @foreach($tasks_system as $task_s)
                            <x-tailwind-list.item >
                                <x-slot name="rslot">

                                    <div class="lg:flex justify-start items-center ">
                                        <div class="mx-1">
                                            <p class="font-bold text-lg">
                                                <a href="{{ route('nOwner.add-note' , ['task_id'=>$task_s->id]) }}" >
                                                    <svg style="cursor: pointer;"  class="inline w-10 h-10 hover:bg-blue-200 p-2 rounded text-blue-500" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                                        <path d="M0 0h24v24H0z" fill="none" />
                                                        <path fill="currentColor" d="M18 19H6c-.55 0-1-.45-1-1V6c0-.55.45-1 1-1h12c.55 0 1 .45 1 1v12c0 .55-.45 1-1 1m1-16H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2" />
                                                    </svg>

                                                </a>
                                                {{$task_s->title}}
                                            </p>
                                            <p  style="font-size: 10px;color: #2f2f2f;">
                                                {{$task_s->description}}

                                            </p>
                                        </div>

                                    </div>

                                </x-slot>

                                <x-slot name="status"></x-slot>

                                <x-slot name="title"></x-slot>


                                <x-slot name="badges">
                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                        بازه زمانی:
                                        {{ $task_s->day_start }}
                                        {{  $task_s->jalaliMonthName($task_s->month_start) }}
                                        @if($task_s->repetition==30) هرماه @endif
                                        تا
                                        {{ $task_s->day_end }}
                                        {{  $task_s->jalaliMonthName($task_s->month_end) }}
                                        @if($task_s->repetition==30) هرماه @endif

                                    </x-tailwind-badge.badge>

                                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                        تکرار:
                                        {{ $task_s->repetition }}
                                        روز

                                    </x-tailwind-badge.badge>

                                </x-slot>

                            </x-tailwind-list.item>

                        @endforeach

                    </div>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="4">
                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="{{--lg:grid lg:grid-cols-2 gap-4 --}}">
                        @if (session()->has('error'))
                            <div class="col-span-6 sm:col-span-6">

                                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                                    {{ session('error') }}
                                </div>

                            </div>
                        @endif
                        @if (session()->has('success'))
                            <div class="col-span-6 sm:col-span-6">


                                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                                    {{ session('success') }}
                                </div>


                            </div>
                        @endif

                        <x-tailwind-list.list>
                            @foreach($tasks_user as $task_u)
                                <x-tailwind-list.item class="{{ $task_u->is_active ? 'bg-white' : 'bg-gray-200' }}">
                                    <x-slot name="rslot">
                                        <div class="lg:flex justify-start items-center ">
                                            <div>
                                                @if($task_u->is_active)
                                                <x-tailwind-modal.javascript-modal id="done_task_user-{{ $task_u->id }}">
                                                    <div class="grid gap-4">
                                                        <h3 class="text-1xl font-bold">تایید
                                                            انجام تسک
                                                        </h3>
                                                        <p>آیا از  انجام
                                                            تسک
                                                            {{$task_u->title}}
                                                            دربازه زمانی امروز
                                                            مطمعن هستید؟</p>
                                                        <div>
                                                            <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                                    @click="hideModal('done_task_user-{{ $task_u->id }}')">انصراف
                                                            </button>
                                                            <button
                                                                    class="inline text-green-500 hover:bg-green-200 text-center rounded p-2"
                                                                    @click="hideModal(done_task_user-{{ $task_u->id }})"
                                                                    wire:click="done_task_user({{ $task_u->id }})">
                                                                تایید
                                                            </button>
                                                        </div>
                                                    </div>
                                                </x-tailwind-modal.javascript-modal>

                                                <span>
                                                    <svg style="cursor: pointer;" onclick="showModal('done_task_user-{{ $task_u->id }}')" class="w-10 h-10 hover:bg-green-200 p-2 rounded text-green-500" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                                        <path d="M0 0h24v24H0z" fill="none" />
                                                        <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                            <path fill="currentColor" fill-opacity=".3" d="M4 12v-7c0 -0.55 0.45 -1 1 -1h14c0.55 0 1 0.45 1 1v14c0 0.55 -0.45 1 -1 1h-14c-0.55 0 -1 -0.45 -1 -1Z">
                                                                <animate fill="freeze" attributeName="fill-opacity" dur="0.2s" values="0;0.3" />
                                                            </path>
                                                            <path fill="none" stroke-dasharray="14" d="M8 12l3 3l5 -5">
                                                                <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.2s" dur="0.2s" values="0;14" />
                                                            </path>
                                                        </g>
                                                    </svg>

                                                </span>
                                                @endif
                                            </div>

                                            <div class="mx-1">
                                                <p class="font-bold text-lg">
                                                    {{$task_u->title}}
                                                </p>
                                                <p  style="font-size: 10px;color: #2f2f2f;">
                                                    {{$task_u->description}}

                                                </p>
                                            </div>

                                        </div>

                                    </x-slot>

                                    <x-slot name="status">
                                        @if($task_u->is_active)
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
                                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                            بازه زمانی:
                                            {{ $task_u->day_start }}
                                            {{  $task_u->jalaliMonthName($task_u->month_start) }}
                                            @if($task_u->repetition==30) هرماه @endif
                                            تا
                                            {{ $task_u->day_end }}
                                            {{  $task_u->jalaliMonthName($task_u->month_end) }}
                                            @if($task_u->repetition==30) هرماه @endif

                                        </x-tailwind-badge.badge>

                                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                            نوع:
                                            {{$task_u->getType($task_u->task_type_id)}}
                                            /
                                            {{$task_u->getItem($task_u->task_item_id)}}
                                        </x-tailwind-badge.badge>
                                        @if($task_u->time_water)
                                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                                مدت زمان آبیاری:
                                                {{$task_u->time_water}}
                                                ساعت

                                            </x-tailwind-badge.badge>
                                        @endif

                                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                            مصرف نهاده:
                                            {{$task_u->consumption_amount}}
                                            (کیلوگرم یا لیتر)
                                        </x-tailwind-badge.badge>
                                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                            قیمت واحد:
                                            {{number_format($task_u->unit_price)}}
                                            تومان
                                        </x-tailwind-badge.badge>
                                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                            قیمت کل:
                                            {{number_format($task_u->total_price)}}
                                            تومان
                                        </x-tailwind-badge.badge>

                                    </x-slot>

                                    <x-tailwind-modal.javascript-modal id="delete-task-schedule-{{ $task_u->id }}">
                                        <div class="grid gap-4">
                                            <h3 class="text-1xl font-bold">تایید
                                                حذف تسک ثبت شده
                                            </h3>
                                            <p>آیا از  حذف
                                                تسک
                                                {{$task_u->title}}
                                                مطمعن هستید؟</p>
                                            <div>
                                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                        @click="hideModal('delete-task-schedule-{{ $task_u->id }}')">انصراف
                                                </button>
                                                <button
                                                        class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                                                        @click="hideModal('delete-task-schedule-{{ $task_u->id }}')"
                                                        wire:click="delete_task_schedule({{ $task_u->id }})">
                                                    تایید
                                                </button>
                                            </div>
                                        </div>
                                    </x-tailwind-modal.javascript-modal>

                                    <x-tailwind-modal.javascript-modal id="toggleTask{{ $task_u->id }}">
                                        <div class="grid gap-4">
                                            <h3 class="text-xl font-bold">
                                                تأیید تغییر وضعیت فعالیت
                                            </h3>

                                            <p class="mt-2">
                                                آیا از
                                                {{ $task_u->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                                                تسک «{{ $task_u->title }}» مطمئن هستید؟
                                            </p>
                                            <div>
                                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                        @click="hideModal('toggleTask{{ $task_u->id }}')">انصراف
                                                </button>
                                                <button
                                                        class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                                                        @click="hideModal('toggleTask{{ $task_u->id }}')"
                                                        wire:click="toggle_Task_user({{ $task_u->id }})">
                                                    تایید
                                                </button>
                                            </div>
                                        </div>
                                    </x-tailwind-modal.javascript-modal>

                                    <x-slot name="buttons">
                                        @if( $task_u->is_active)
                                        <x-tailwind-btn.btn

                                                color="red"
                                                tooltip="حذف تسک"
                                                class="mr-2 p-1"
                                                onclick="showModal('delete-task-schedule-{{ $task_u->id }}')">
                                            <x-icons.delete class="w-4 h-4"></x-icons.delete>

                                        </x-tailwind-btn.btn>
                                        <x-tailwind-btn.link-btn
                                                href="{{ route('nOwner.add-note' , ['task_u_id'=>$task_u->id]) }}"
                                                color="purple"
                                                tooltip="ویرایش "
                                                class="p-1 mr-2">
                                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                                        </x-tailwind-btn.link-btn>
                                         <x-tailwind-btn.btn
                                                    color="blue"
                                                    tooltip="انتشار برای سایر کشاورزان "
                                                    class="p-1 mr-2">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                                                    <path d="M0 0h16v16H0z" fill="none" />
                                                    <path fill="currentColor" d="M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.5 2.5 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5" />
                                                </svg>
                                            </x-tailwind-btn.btn>
                                        @endif
                                        <x-tailwind-btn.btn
                                                color="{{ $task_u->is_active ? 'gray' : 'green' }}"
                                                tooltip="{{ $task_u->is_active ? 'غیرفعال کردن تسک' : 'فعال کردن تسک' }}"
                                                class="mr-2 p-1"
                                                onclick="showModal('toggleTask{{ $task_u->id }}')">

                                            @if($task_u->is_active)
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                                    <path d="M0 0h24v24H0z" fill="none" />
                                                    <path fill="currentColor" d="M16 15.5a3.496 3.496 0 0 0 3.464-3.868A3.496 3.496 0 0 0 16 8.5a3.496 3.496 0 0 0-3.464 3.868A3.496 3.496 0 0 0 16 15.5" />
                                                    <path fill="currentColor" fill-rule="evenodd" d="M15.926 18.75H8.074a6.75 6.75 0 0 1 0-13.5h7.852a6.75 6.75 0 0 1 0 13.5m0-1.5a5.25 5.25 0 1 0 0-10.5H8.074a5.25 5.25 0 0 0 0 10.5z" clip-rule="evenodd" />
                                                </svg>

                                            @else
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                                    <path d="M0 0h24v24H0z" fill="none" />
                                                    <path fill="currentColor" fill-rule="evenodd" d="M22.346 13.014a6.5 6.5 0 0 1-6.42 5.486H8.074a6.5 6.5 0 1 1 0-13h7.852a6.5 6.5 0 0 1 6.42 7.514M8 15.5a3.496 3.496 0 0 1-3.464-3.868A3.496 3.496 0 0 1 8 8.5a3.496 3.496 0 0 1 3.464 3.868A3.496 3.496 0 0 1 8 15.5" clip-rule="evenodd" />
                                                </svg>

                                            @endif

                                        </x-tailwind-btn.btn>



                                    </x-slot>
                                </x-tailwind-list.item>
                            @endforeach
                        </x-tailwind-list.list>

                    </div>
                </div>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="{{--lg:grid lg:grid-cols-2 gap-4 --}}">
                        @if (session()->has('error_delete_task_user'))
                            <div class="col-span-6 sm:col-span-6">

                                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                                    {{ session('error_delete_task_user') }}
                                </div>

                            </div>
                        @endif
                        @if (session()->has('success_delete_task_user'))
                            <div class="col-span-6 sm:col-span-6">


                                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                                    {{ session('success_delete_task_user') }}
                                </div>


                            </div>
                        @endif

                    @foreach($tasks_done_user as $task_done_user)
                            <?php $task=$task_done_user->GetTask($task_done_user->task_id)  ?>

                            <x-tailwind-list.item>
                                <x-slot name="rslot">
                                    <div class="lg:flex justify-start items-center">
                                        <div>
                                            <x-tailwind-modal.javascript-modal id="delete_task_user-{{ $task_done_user->id }}">
                                                <div class="grid gap-4">
                                                    <h3 class="text-1xl font-bold">تایید
                                                        حذف فعالیت انجام شده
                                                    </h3>
                                                    <p>آیا از  حذف
                                                        تسک
                                                        {{$task->title}}
                                                        مطمعن هستید؟</p>
                                                    <div>
                                                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                                @click="hideModal('delete_task_user-{{ $task_done_user->id }}')">انصراف
                                                        </button>
                                                        <button
                                                                class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                                                                @click="hideModal('delete_task_user-{{ $task_done_user->id }}')"
                                                                wire:click="delete_task_user({{ $task_done_user->id }})">
                                                            تایید
                                                        </button>
                                                    </div>
                                                </div>
                                            </x-tailwind-modal.javascript-modal>

                                            <svg style="cursor: pointer;" onclick="showModal('delete_task_user-{{ $task_done_user->id }}')" class="w-10 h-10 hover:bg-red-200 p-2 rounded text-red-500" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 64 64">
                                                <path d="M0 0h64v64H0z" fill="none" />
                                                <path fill="currentColor" d="M14.632 30.707H9.368l14.737 23.925L62 2h-5.264L24.105 37.884z" />
                                                <path fill="currentColor" d="M52.526 54.632c0 .581-.471 1.052-1.053 1.052H9.368a1.053 1.053 0 0 1-1.053-1.052V12.526c0-.582.472-1.053 1.053-1.053h28.794l5.744-6.316H4.105A2.11 2.11 0 0 0 2 7.263v52.631C2 61.059 2.943 62 4.105 62h52.631a2.103 2.103 0 0 0 2.105-2.105V18.996l-6.315 8.773z" />
                                            </svg>

{{--                                            <x-icons.delete style="cursor: pointer;" onclick="showModal('delete_task_user-{{ $task_done_user->id }}')" class="w-10 h-10 hover:bg-red-200 p-2 rounded text-red-500"></x-icons.delete>--}}

                                        </div>

                                        <div class="mx-1">
                                            <p class="font-bold text-lg">
                                                {{$task->title}}
                                            </p>
                                            <p  style="font-size: 10px;color: #2f2f2f;">
                                                {{$task->description}}

                                            </p>
                                        </div>

                                    </div>

                                </x-slot>

                                <x-slot name="status">
                                        <x-tailwind-status.status color="green">
                                                                                    انجام شده در:
                                        {{ verta($task_done_user->created_at)->format('H:i Y/m/d ') }}

                                 </x-tailwind-status.status>


                                </x-slot>

                                <x-slot name="title">
                                </x-slot>


                                <x-slot name="badges">
                                    <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                         زمان قابل انجام:
                                        {{ $task->day_start }}
                                        {{  $task->jalaliMonthName($task->month_start) }}
                                        @if($task->repetition==30) هرماه @endif
                                        تا
                                        {{ $task->day_end }}
                                        {{  $task->jalaliMonthName($task->month_end) }}
                                        @if($task->repetition==30) هرماه @endif

                                    </x-tailwind-badge.badge>

                                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                        نوع:
                                        {{$task->getType($task->task_type_id)}}
                                        /
                                        {{$task->getItem($task->task_item_id)}}
                                    </x-tailwind-badge.badge>
                                    @if($task->time_water)
                                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                            مدت زمان آبیاری:
                                            {{$task->time_water}}
                                            ساعت

                                        </x-tailwind-badge.badge>
                                    @endif

                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                        مصرف نهاده:
                                        {{$task->consumption_amount}}
                                        (کیلوگرم یا لیتر)
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                        قیمت واحد:
                                        {{number_format($task->unit_price)}}
                                        تومان
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                        قیمت کل:
                                        {{number_format($task->total_price)}}
                                        تومان
                                    </x-tailwind-badge.badge>

                                </x-slot>

                            </x-tailwind-list.item>

                        @endforeach
                    </div>
                </div>
            </x-tailwind-tab.content>
            <x-tailwind-tab.content index="3">
                <div class="w-full   text-right px-3 py-5 shadow rounded-md bg-white border">
                    <div class="justify-center text-center flex">
                        <div class="my-5 lg:text-lg text-sm">

                            <a class="px-3 mx-1 shadow-lg py-2 text-center bg-purple-600 text-white rounded-lg lg:text-sm text-xs" href="{{ route('nOwner.add-note') }}">
                                ایجاد کارجدید
                                <x-icons.plus class="inline w-25"></x-icons.plus>
                            </a>

                        </div>
                    </div>
                </div>
            </x-tailwind-tab.content>


        </x-tailwind-tab.contents>
    </x-tailwind-tab.tab>


    {{--
        <div class="mt-4">{{ $notes->links() }}</div>
    --}}

</div>
