<div>
    <x-form-section submit="store">
        <x-slot name="title">
            تاریخچه مراحل رشد
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @foreach($grows as $g)
                <div class="col-span-6 sm:col-span-4 border border-gray-200 shadow rounded-md p-2">
                    {{ verta($g->created_at)->formatJalaliDate() }}
                    :
                    {{ $g->level->title??'--' }}
                </div>
            @endforeach

            @if($grows->count()==0)
                <div class="col-span-6 sm:col-span-4">
                    خالی!
                </div>
            @endif

        </x-slot>

        <x-slot name="actions">

            {{--            <x-action-message class="ml-3 p-2" on="saved">--}}
            {{--                ذخیره شد.--}}
            {{--            </x-action-message>--}}

            {{--            <x-button class="p-2">--}}
            {{--                ذخیره--}}
            {{--            </x-button>--}}
        </x-slot>
    </x-form-section>
</div>
