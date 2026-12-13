@props(['date','name'])
<div
        x-data="{date:'{{$date}}',show:false}"
        class="bg-white p-2 shadow rounded"
>

    @push('head')
        <script src="{{ url('js/jalali-moment.browser.js') }}"></script>
    @endpush

    <button
            class="w-full text-center"
            @click="show=true"
            x-show="!show"
            type="button"
            x-text="moment(date).locale('fa').format('DD MMMM YYYY')"
    ></button>

    <input name="{{ $name }}" type="hidden" :value="date">

    <div
            x-show="show"
            class="flex flex-col text-center"
    >

        <div class="flex mb-2">
            <button
                    type="button"
                    @click="date = moment(date).locale('fa').subtract(1,'month').locale('en').format('YYYY-MM-DD')"
                    class="flex-none shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white"
            >
                <
            </button>
            <button
                    type="button"
                    @click="date = moment(date).locale('fa').subtract(1,'year').locale('en').format('YYYY-MM-DD')"
                    class="flex-none mx-2 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white"
            >
                «
            </button>
            <button
                    type="button"
                    class="flex-1 ml-2 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white"
                    x-text="moment(date).locale('fa').format('MMMM')"
            >
            </button>
            <button
                    type="button"
                    class="flex-1 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white"
                    x-text="moment(date).locale('fa').format('YYYY')"
            >
            </button>
            <button
                    type="button"
                    @click="date = moment(date).locale('fa').add(1,'year').locale('en').format('YYYY-MM-DD')"
                    class="flex-none mx-2 shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white"
            >
                »
            </button>
            <button
                    type="button"
                    @click="date = moment(date).locale('fa').add(1,'month').locale('en').format('YYYY-MM-DD')"
                    class="flex-none shadow p-2 bg-blue-600 w-auto hover:bg-blue-700 rounded text-white"
            >
                >
            </button>
        </div>

        @for($i =1; $i<=5;$i++)
            <div class="flex"
                 @click="show=false">
                @for($j =1; $j<=7;$j++)
                    <button
                            type="button"
                            @click="date = moment(date).locale('fa').date({{$i-1}}*7+{{$j}}).locale('en').format('YYYY-MM-DD')"
                            class="flex-1 bg-white m-1 border bg-gray-200 p-2 rounded w-10"
                            :class="{'border-2 border-red-500' : moment(date).isSame(moment()) , 'bg-blue-500 text-white' : moment(date).locale('fa').date({{$i-1}}*7+{{$j}}).locale('en').isSame(date)}"
                            x-text="moment(date).locale('fa').date({{$i-1}}*7+{{$j}}).format('DD')"
                    >
                    </button>
                @endfor
            </div>
        @endfor
    </div>
</div>
