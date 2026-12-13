@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
            integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        function GetPdf() {
            html2pdf(document.getElementById('contnet'))
        }
    </script>
@endsection

@section('body')
    @if(isset($invoice))
        <div x-data="{ openSort: 'false' }" class="my-8 mx-3 gap-6 lg:w-10/12 lg:mx-auto bg-white">
            <div class="flex justify-start ">
                {{--                        <button @click="openSort = !openSort" class="px-2 text-xs shadow cursor-pointer hover:bg-purple-700 py-1 font-bold bg-purple-600 text-purple-100 rounded border border-purple-600">--}}
                {{--                            <span x-show="!openSort">نمایش فاکتور</span>--}}
                {{--                            <span x-show="openSort">نمایش معمولی</span>--}}
                {{--                        </button>--}}

                <button class="px-2 mx-1 text-sm shadow cursor-pointer hover:bg-yellow-700 py-1 font-bold bg-blue-700 text-white rounded border border-blue-600"
                        onclick="GetPdf()">
                    دریافت
                    pdf

                </button>
            </div>

            <h4 class="pt-3 text-center font-bold mt-5 text-xl ">

            </h4>
            <h4 class="text-center mb-3 mt-1 text-sm text-pink-700">

                {{--                جهت پرداخت و دریافت محصول به حسابداری شرکت کاوشگران آب مراجعه نمایید.--}}
            </h4>


            <div x-show="!openSort" class="lg:grid lg:grid-cols-4 gap-4">

                <div class="lg:col-span-3">

                    @foreach($items as $item)

                        <div
                                class="relative mt-2  flex flex-col md:flex-row md:space-x-5 space-y-3 md:space-y-0 rounded-xl shadow-lg p-3  mx-auto border border-white bg-white">
                            <div class="w-full md:w-1/3 bg-white grid place-items-center">
                                <a class="h-full block">
                                    <img src="" alt="tailwind logo" class="rounded-xl h-full w-72"/>
                                </a>
                            </div>
                            <div class="w-full md:w-2/3 bg-white flex flex-col space-y-2 p-3">
                                <h3 class="font-black text-gray-800 md:text-xl text-lg">{{ $item->title  }}</h3>
                                <ol class="md:text-xs text-gray-500 text-base" style="line-height: 2.5">

                                    <li>
                                        <span class="inline-block pb-1">واحد:</span>
                                        <a class="text-gray-800 font-bold">
                                            {{ $item->unit }}
                                        </a>
                                    </li>
                                    <li>
                                        <span class="inline-block pb-1">تعداد:</span>
                                        <a class="text-gray-800 font-bold">
                                            {{ $item->quantity }}

                                        </a>
                                    </li>
                                    <li>
                                        <span class="inline-block pb-1">تخفیف:</span>
                                        <a class="text-red-800 font-bold">
                                            {{ number_format($item->unit_price * $item->quantity * $item->discount) }}
                                            ({{ $item->discount }})%

                                            <span class="font-normal text-red-600 text-base">تومان</span>
                                        </a>
                                    </li>
                                    <li>
                                        <span class="inline-block pb-1">مالیات:</span>
                                        <a class="text-red-800 font-bold">
                                            {{ $item->unit_price * $item->quantity * $item->tax }}
                                            ({{ $item->tax }})%

                                            <span class="font-normal text-red-600 text-base">تومان</span>
                                        </a>
                                    </li>
                                    <li>
                                        <span class="inline-block pb-1">قیمت واحد:</span>

                                        <a class="text-gray-800 font-bold">
                                            <del class="text-xs text-gray-600 px-2">
                                                {{number_format($item->unit_price??'')}}
                                            </del>

                                            <span class="font-normal text-gray-600 text-base">تومان</span>
                                        </a>
                                    </li>
                                    {{--                                    <li>--}}
                                    {{--                                        <span  class="inline-block pb-1">مجموع:</span>--}}

                                    {{--                                        <a class="text-gray-800 font-bold">--}}
                                    {{--                                                <del class="text-xs text-gray-600 px-2">--}}
                                    {{--                                                    {{number_format($item->unit_price * $item->quantity * (1 + $item->tax - $item->discount)??'')}}--}}
                                    {{--                                                </del>--}}

                                    {{--                                            <span class="font-normal text-gray-600 text-base">تومان</span>--}}
                                    {{--                                        </a>--}}
                                    {{--                                    </li>--}}
                                </ol>
                                <hr>

                                <div class="lg:flex lg:justify-between">
                                    <div class="flex justify-start">
                                        <div class="flex h-8 justify-center">

                                        </div>

                                    </div>

                                    <div class="text-xl font-black text-left  text-gray-800">
                                        {{number_format($item->unit_price * $item->quantity * (1 + $item->tax - $item->discount)??'')}}

                                        <span class="font-normal text-gray-600 text-base">تومان</span>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="rounded-xl shadow-lg p-3 mt-2 border border-white bg-white">
                    <h2 class="text-right font-bold mb-4 text-lg">جمع کل</h2>
                    <li class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-gray-500">فروشنده:</div>
                        <div>
                            <span class="text-left text-xs text-blue-500">کاوشگران آب</span>

                        </div>
                    </li>
                    <li class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-gray-500">خریدار:</div>
                        <div>
                            <span class="text-left text-xs text-blue-500">{{ $invoice->user->name }}</span>

                        </div>
                    </li>

                    <div class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-gray-500">قابل پرداخت:</div>
                        <div>
                            <span class="text-left text-sm font-bold">{{number_format($invoice->payable)}}</span>
                            <span class="text-left text-xs text-gray-500">تومان</span>


                        </div>

                    </div>
                    <div class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-gray-500">مجموع:</div>
                        <div>
                            <span class="text-left text-sm font-bold">{{$invoice->sum}}</span>
                            {{--                            <span class="text-left text-xs text-gray-500">عدد</span>--}}


                        </div>

                    </div>

                    <div class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-red-500">تخفیف:</div>
                        <div>
                                    <span class="text-left text-sm font-bold text-red-700">
                                        {{ $invoice->discount }}
                                    </span>
                            <span class="text-left text-xs text-red-500">تومان</span>


                        </div>

                    </div>
                    <li class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-gray-500">تاریخ صدور:</div>
                        <div>
                            <p class="text-gray-500 text-xs" style="direction: ltr;display: inline-block;">
                                {{ verta($invoice->created_at)->formatJalaliDate() }}
                            </p>
                        </div>
                    </li>

                    <hr class="mb-4">
                    <div class="flex mb-4 justify-between">
                        <div class="text-right text-xs text-gray-500">مبلغ کل:</div>
                        <div>
                                    <span class="text-left text-sm font-bold">
                                         {{number_format($invoice->payable)}}
                                    </span>
                            <span class="text-left text-xs text-gray-500">تومان</span>


                        </div>

                    </div>


                </div>

            </div>

            <div x-show="openSort" x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95" class="my-5">
                <div class="p-4 mx-3" id='contnet'>

                    <div class="overflow-x-auto ">
                        @if(count($items))
                            <table class="items-center w-full bg-transparent border-collapse">

                                <thead>
                                <tr>
                                    <th colspan="7"
                                        class="border-r border-l border-b align-middle font-light border border-gray-200 text-md p-6 text-center">

                                        <div class="md:w-3/4 md:mx-auto">
                                            <div>
                                                <h5 class="text-center font-bold">
                                                    {{--                                                            بسمه تعالی--}}
                                                    صورتحساب شماره

                                                    {{ $invoice->id }}

                                                </h5>
                                            </div>
                                            <div class="flex justify-between my-3">
                                                <h5 class="text-right my-3">
                                                    نام و نام خانوادگی

                                                    {{ $invoice->user->name }}
                                                </h5>
                                                <h5 class="text-right my-3">
                                                    شماره تماس
                                                    {{ $invoice->user->mobile }}
                                                </h5>
                                            </div>
                                            <div class="flex justify-between my-3">
                                                <h5 class="text-right my-3">
                                                    شرکت
                                                    کاوشگران آب
                                                </h5>
                                                <h5 class="text-right my-3">
                                                    تاریخ صدور
                                                    {{ verta($invoice->created_at)->formatJalaliDate() }}
                                                </h5>
                                            </div>

                                        </div>
                                    </th>
                                </tr>

                                <tr>
                                    <th class="px-2 border-r border-l border-b  border  border-gray-200 py-3 text-sm  font-bold text-center">
                                        #
                                    </th>
                                    <th class="px-2 border-r border-l border-b  border  border-gray-200 py-3 text-sm font-bold text-center">
                                        نام
                                    </th>
                                    {{--                                            <th class="px-2 border-r border-l border-b  border  border-gray-200 py-3 text-sm font-bold text-center">--}}
                                    {{--                                                 واحد--}}
                                    {{--                                            </th>--}}
                                    <th class="px-2 border-r border-l border-b  border  border-gray-200 py-3 text-sm font-bold text-center">
                                        قیمت واحد
                                    </th>

                                    <th class="px-2  border-r border-l border-b  border  border-gray-200 py-3 text-sm  font-bold text-center">
                                        تعداد
                                    </th>
                                    <th class="px-2 border-r border-l border-b  border border-gray-200 py-3 text-sm font-bold text-center">
                                        تخفیف
                                    </th>
                                    <th class="px-2 border-r border-l border-b  border border-gray-200 py-3 text-sm font-bold text-center">
                                        مالیات
                                    </th>
                                    <th class="px-2 border-r border-l border-b  border border-gray-200 py-3 text-sm font-bold text-center">
                                        مجموع
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($items as $i =>$item)

                                    <tr>
                                        <th class="border-r border-l border-b  border border-gray-200 text-sm px-2 py-4 text-center">
                                            {{$i+1}}
                                        </th>
                                        <td class="border-r border-l border-b  border border-gray-200  text-md  px-2 py-4 text-center">
                                            {{ $item->title  }}
                                        </td>
                                        {{--                                                <td class="border-r border-l border-b  border border-gray-200  text-sm px-2 py-4 text-center">--}}
                                        {{--                                                    {{ $item->unit }}--}}

                                        {{--                                                </td>--}}
                                        <td class="border-r border-l border-b  border border-gray-200 text-sm px-2 py-4 text-center">
                                            {{number_format( $item->unit_price )}}
                                            تومان
                                        </td>
                                        <td class="border-r border-l border-b  border border-gray-200 text-sm text-pink-600 px-2 py-4 text-center">
                                            {{ $item->quantity }}
                                            {{ $item->unit }}
                                        </td>
                                        <td class="border-r border-l border-b  border border-gray-200 text-sm px-2 py-4 text-center">
                                            {{ $item->unit_price * $item->quantity * $item->discount }}
                                            ({{ $item->discount }})%
                                            تومان
                                        </td>
                                        <td class="border-r border-l border-b  border border-gray-200 text-sm px-2 py-4 text-center">
                                            {{ $item->unit_price * $item->quantity * $item->tax }}
                                            ({{ $item->tax }})%
                                            تومان
                                        </td>
                                        <td class="border-r border-l border-b  border border-gray-200 text-sm px-2 py-4 text-center">
                                            {{ $item->unit_price * $item->quantity * (1 + $item->tax - $item->discount) }}
                                            تومان
                                        </td>

                                    </tr>
                                @endforeach
                                <tr>
                                    <th colspan="8"
                                        class="border-r border-l border-b  border border-gray-200 text-md font-bold px-2 py-4 text-center">
                                        قیمت کل:
                                        {{number_format($invoice->payable)}}
                                        تومان

                                        {{--                                                {{num2word($invoice->price??'')}}--}}
                                        {{--                                                تومان--}}
                                    </th>
                                    {{--                                            <th colspan="4" class="border-r border-l border-b  border border-gray-200 text-md font-bold px-2 py-4 text-center">--}}
                                    {{--                                                {{number_format($invoice->payable)}}--}}
                                    {{--                                                تومان--}}

                                    {{--                                            </th>--}}
                                </tr>

                                <tr>
                                    <th colspan="7"
                                        class="align-middle font-light border-r border-l border-b  border border-gray-200 text-sm px-2 py-4 text-right">

                                        ملاحضات:

                                        <br>
                                        <br>
                                        <br>
                                    </th>
                                </tr>
                                </tbody>
                            </table>
                        @else
                            <p class="p-3 text-center font-bold mt-5 text-xl text-pink-700">
                                هنوز هیچ فاکتوری برای شما ثبت نشده است.
                            </p>
                        @endif

                    </div>
                </div>
            </div>

        </div>

    @else
        <p class="p-3 text-center font-bold mt-5 text-xl text-pink-700">
            هنوز هیچ فاکتوری برای شما ثبت نشده است.
        </p>
    @endif
@endsection

