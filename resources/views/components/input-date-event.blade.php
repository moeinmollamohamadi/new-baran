@props(['date','event'])
<div
        x-data="{date:'{{$date}}'}"
        class="bg-white pt-2"
>

    @push('head')
        <script src="{{ url('js/jalali-moment.browser.js') }}"></script>
    @endpush

    <div
            class="flex flex-col text-center"
    >

        <div class="flex mb-2">
            <button
                    wire:loading.attr="disabled"
                    type="button"
                    @click="Livewire.emit('{{$event}}',date = moment(date).locale('fa').subtract(1,'month').locale('en').format('YYYY-MM-DD'))"
                    class="flex-none shadow p-2 bg-blue-500 w-auto hover:bg-blue-700 rounded text-white"
            >
                <
            </button>
            <button
                    wire:loading.attr="disabled"
                    type="button"
                    @click="Livewire.emit('{{$event}}',date = moment(date).locale('fa').subtract(1,'year').locale('en').format('YYYY-MM-DD'))"
                    class="flex-none mx-2 shadow p-2 bg-blue-500 w-auto hover:bg-blue-700 rounded text-white"
            >
                «
            </button>
            <button
                    wire:loading.attr="disabled"
                    type="button"
                    class="flex-1 ml-2 shadow p-2 bg-blue-500 w-auto hover:bg-blue-700 rounded text-white"
                    x-text="moment(date).locale('fa').format('MMMM')"
            >
            </button>
            <button
                    wire:loading.attr="disabled"
                    type="button"
                    class="flex-1 shadow p-2 bg-blue-500 w-auto hover:bg-blue-700 rounded text-white"
                    x-text="moment(date).locale('fa').format('YYYY')"
            >
            </button>
            <button
                    wire:loading.attr="disabled"
                    type="button"
                    @click="Livewire.emit('{{$event}}',date = moment(date).locale('fa').add(1,'year').locale('en').format('YYYY-MM-DD'))"
                    class="flex-none mx-2 shadow p-2 bg-blue-500 w-auto hover:bg-blue-700 rounded text-white"
            >
                »
            </button>
            <button
                    wire:loading.attr="disabled"
                    type="button"
                    @click="Livewire.emit('{{$event}}',date = moment(date).locale('fa').add(1,'month').locale('en').format('YYYY-MM-DD'))"
                    class="flex-none shadow p-2 bg-blue-500 w-auto hover:bg-blue-700 rounded text-white"
            >
                >
            </button>
        </div>

        @for($i =1; $i<=5;$i++)
            <div class="flex">
                @for($j = 1; $j<=7;$j++)
                    <button
                            wire:loading.attr="disabled"
                            type="button"
                            @click="Livewire.emit('{{$event}}',date = moment(date).locale('fa').date({{$i-1}}*7+({{$j}})).locale('en').format('YYYY-MM-DD'))"
                            class="flex-1 bg-white m-1 shadow bg-gray-200 p-2 rounded w-10"
                            :class="{'border-2 border-red-500' : moment(date).locale('fa').locale('fa').date({{$i-1}}*7+({{$j}})).isSame(moment(),'day') , 'bg-blue-500 text-white' : moment(date).locale('fa').locale('fa').date({{$i-1}}*7+({{$j}})).locale('en').isSame(date), 'bg-white text-gray-200' : moment(date).locale('fa').locale('fa').date({{$i-1}}*7+({{$j}})).month() != moment(date).locale('fa').month()}"
                            x-text="moment(date).locale('fa').locale('fa').date({{$i-1}}*7+({{$j}})).format('DD')"
                    >
                    </button>
                @endfor
            </div>
        @endfor
    </div>
</div>
