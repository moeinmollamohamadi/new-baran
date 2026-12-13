<div>
    <x-form-section submit="store">
        <x-slot name="title">
            تاریخچه مراحل رشد
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @foreach($piece->level_services ?? [] as $s)
                <div class="col-span-6 sm:col-span-4 border border-gray-200 shadow rounded-md p-2">
                    {{ \App\Models\Piece::getAllAvailableLevelServices()[$s] ?? 'سرویس نامعتبر' }}
                </div>
            @endforeach

            @if(empty($piece->level_services))
                <div class="col-span-6 sm:col-span-4">
                    خالی!
                </div>
            @endif

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="refreshed">
                تازه شد.
            </x-action-message>

            <x-button type="button" wire:click="refreshServices" class="p-2">
                تازه سازی
            </x-button>
        </x-slot>
    </x-form-section>
</div>
