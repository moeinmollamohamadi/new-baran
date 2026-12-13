<div>


    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{route('nAdmin.add-tasks-schedule-system')}}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن عملیات جدید</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>


    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($tasks as $task)
                <x-tailwind-list.item>

                    <x-slot name="status">

                    </x-slot>

                    <x-slot name="rslot">
                        <div class="">
                            {{$task->title}}
                        </div>
                        <p class="text-xs">
                            {{$task->description}}
                        </p>
                    </x-slot>

                    <x-slot name="title">

                    </x-slot>


                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            تاریخ  سیستم قدیم:
                            @if($task->due_start_at)
                            {{ verta($task->due_start_at)->format('Y/m/d') }}
                            @endif
                            -
                            @if($task->due_start_at)
                                {{ verta($task->due_end_at)->format('Y/m/d') }}
                            @endif

                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            تاریخ شروع:
                            {{ $task->day_start }}
                            {{  $task->jalaliMonthName($task->month_start) }}

                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            تاریخ پایان:
                            {{ $task->day_end }}
                            {{  $task->jalaliMonthName($task->month_end) }}

                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            تکرار:
                            {{ $task->repetition }}
                             روز
                        </x-tailwind-badge.badge>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{route('nAdmin.add-products-tasks-schedule-system',[$task])}}"
                                    tooltip=" محصولات"
                                    color="blue"
                                    class="p-1 mr-2">
                                <x-icons.request class="w-4 h-4"></x-icons.request>
                                <span class="text-xs font-weight-normal">
                                    محصولات
                                </span>

                            </x-tailwind-btn.link-btn>
                            <x-tailwind-btn.link-btn
                                    href="{{route('nAdmin.edit-tasks-schedule-system',[$task])}}"
                                    tooltip=" ویرایش"
                                    color="purple"
                                    class="p-1 mr-2">

                                <x-icons.edit class="w-4 h-4"></x-icons.edit>
                                <span class="text-xs font-weight-normal">
                                    ویرایش
                                </span>

                            </x-tailwind-btn.link-btn>

                        </x-slot>

                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $tasks->links() }}</div>


</div>
