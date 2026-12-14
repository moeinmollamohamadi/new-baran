<div >
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
            integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        function GetPdf() {
            html2pdf(document.getElementById('contnet'))
        }
    </script>


    <div class="mt-1">
        <button class="px-2 mx-1 text-sm shadow cursor-pointer hover:bg-green-700 py-1 font-bold bg-green-700 text-white rounded border border-green-600"
                onclick="GetPdf()">
            دریافت
            pdf

        </button>

        <x-tailwind-list.list>
            <div class="lg:grid gap-1 grid-cols-1 w-full">
                <div class="mt-4 mx-4 "  id="contnet">
                    <div class="flex flex-wrap">
                        <x-tailwind-list.item class="" style="border:5px solid #008821;">

                            <x-slot name="title">
                                <div class="flex justify-center">

                                    <div class="">
                                        <svg class="w-12 h-12  hidden md:block text-green-700" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 36 36">
                                            <path d="M0 0h36v36H0z" fill="none" />
                                            <path fill="currentColor" d="M17 22a1 1 0 0 1 1-1h8V6a2 2 0 0 0-2-2H10.87L4 10.86V30a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2v-7h-8a1 1 0 0 1-1-1m-5-10H6v-.32L11.69 6H12Z" class="clr-i-solid clr-i-solid-path-1" />
                                            <path fill="currentColor" d="M29.32 16.35a1 1 0 0 0-1.41 1.41L31.16 21H26v2h5.19l-3.28 3.28a1 1 0 1 0 1.41 1.41L35 22Z" class="clr-i-solid clr-i-solid-path-2" />
                                            <path fill="none" d="M0 0h36v36H0z" />
                                        </svg>

                                    </div>

                                    <h3 class="w-full my-auto font-bold text-right">
                                        خروجی
                                        دوره های
                                        <u class="text-blue-700">
                                            {{ $owner->PriodDay }}
                                            روزه
                                        </u>
                                        آبیاری
                                        کشاورز
                                        <u class="text-blue-700">
                                            {{$owner->getFullNameAttribute()}}
                                        </u>
                                        از ایستگاه
                                        {{$hole->Name}}
                                        <p class="font-bold my-2 text-sm  text-yellow-700">
                                            از تاریخ
                                            <u class="text-blue-700">
                                                {{verta($startDate)->format('Y/m/d')  }}
                                            </u>
{{--                                            تا--}}
{{--                                            <u class="text-blue-700">--}}
{{--                                                {{verta($endDate)->format('Y/m/d')  }}--}}
{{--                                            </u>--}}

                                        </p>

                                    </h3>


                                </div>


                            </x-slot>

                            <x-slot name="buttons">

                            </x-slot>

                        </x-tailwind-list.item>
                    </div>

                    <div class="table-container"
                         style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.6); border-radius: 10px; overflow-x: auto;">

                        <table class="w-full divide-y divide-gray-200 bg-white rounded-lg"
                               style="border: 2px solid #11b419; border-collapse: collapse; min-width: 700px;">

                            <thead>
                            <tr style="background: #1cb411">

                                <th class="p-2 font-bold text-center text-white"
                                    style="border: 1px solid #fff;">
                                    دوره
                                </th>

                                <th class="p-2 font-bold text-center text-white"
                                    style="border: 1px solid #fff;">
                                    تاریخ آبیاری
                                </th>

                                @foreach($pieces as $piece)
                                    <th class="p-2 font-bold text-center text-white"
                                        style="border: 1px solid #fff;">
                                        {{ $piece->Name }}
                                    </th>
                                @endforeach
                                <th class="p-2 font-bold text-center text-white"
                                    style="border: 1px solid #fff;">
                                    مجموع
                                </th>


                            </tr>
                            </thead>

                            <tbody>

                            @foreach($ab_histories as $i => $ab_historie)

                                <tr style="border: 1px solid #11b419;">

                                    <td class="p-2 text-center"
                                        style="background: rgba(17,180,50,0.15); border: 1px solid #11b419;">
                                        {{ $i+1 }}
                                    </td>

                                    <td class="p-2 text-center"
                                        style="background: rgba(17,180,50,0.15); border: 1px solid #11b419; direction: ltr;">
                                        {{ verta($ab_historie->Created_at)->format('Y/m/d H:i') }}
                                    </td>

                                    @foreach($pieces as $piece)

                                        @php
                                            $AbPiece = $ab_historie->abPieces
                                                ->firstWhere('piece_id', $piece->id);
                                        @endphp

                                        <td class="p-2 text-center"
                                            style="background: rgba(17,180,50,0.15); border: 1px solid #11b419;">

                                            @if($AbPiece)
                                                {{ $AbPiece->decimalToHoursMinutes() }} ساعت
                                            @else
                                                -
                                            @endif

                                        </td>

                                    @endforeach
                                    <td class="p-2 text-center"
                                        style="background: rgba(17,180,50,0.15); border: 1px solid #11b419; direction: ltr;">

                                        {{$this->decimalToHoursMinutes($HourSum)  }}
                                    </td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>
                    </div>

                </div>

            </div>
        </x-tailwind-list.list>
    </div>

    {{--    <div class="mt-2">{{ $holes->links() }}</div>--}}

</div>


<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
</div>
