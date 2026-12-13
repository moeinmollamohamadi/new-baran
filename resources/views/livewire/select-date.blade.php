<div>
    <h3 class="text-gray-700 text-2xl font-medium">انتخاب تاریخ</h3>

    <x-global.button wire:click="select" class="bg-blue-600 mt-2 w-full hover:bg-blue-700 rounded text-white"
                     @click="hideModal('{{$modal}}')" text="تایید"/>

    <div class="w-full mt-4" style="overflow-y: auto">

        <div class="flex flex-col text-center">

            <div class="flex mb-2">
                <button wire:click="$set('m',{{ $m-1 }})"
                        class="flex-none shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white">
                    <
                </button>
                <button wire:click="$set('y',{{ $y-1 }})"
                        class="flex-none mx-2 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white">
                    «
                </button>
                <button class="flex-1 ml-2 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white">
                    {{ $this->b }}
                </button>
                <button class="flex-1 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white">
                    {{ $this->y }}
                </button>
                <button wire:click="$set('y',{{ $y+1 }})"
                        class="flex-none mx-2 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white">
                    »
                </button>
                <button wire:click="$set('m',{{ $m+1 }})"
                        class="flex-none shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white">
                    >
                </button>
            </div>

            @for($i =1; $i<=5;$i++)
                <div class="flex">
                    @for($j =1; $j<=7;$j++)
                        <button wire:click="setDate({{ $this->getCurrentMonthWeekDay($i,$j)->month }},{{ $this->getCurrentMonthWeekDay($i,$j)->day }})"
                                class="flex-1 m-1 shadow p-2 rounded w-10 @if($this->isToday($this->getCurrentMonthWeekDay($i,$j)->month, $this->getCurrentMonthWeekDay($i,$j)->day)) border-2 border-blue-700 @else border @endif @if($this->isSelected($this->getCurrentMonthWeekDay($i,$j)->month, $this->getCurrentMonthWeekDay($i,$j)->day)) bg-blue-500 text-white @endif">
                            {{ $this->getCurrentMonthWeekDay($i,$j)->day }}
                        </button>
                    @endfor
                </div>
            @endfor
        </div>

    </div>
</div>
