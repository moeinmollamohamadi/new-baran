<div >
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
            integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        function GetPdf() {
            html2pdf(document.getElementById('contnet'))
        }
    </script>

    <div class="w-full text-right px-2 py-2">


        <div class="lg:flex justify-content-start gap-4">
            <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled"
                   class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium"
                   placeholder="جست و جو ..">
        </div>

    </div>

    <div class="mt-1">
        <button class="px-2 mx-1 text-sm shadow cursor-pointer hover:bg-yellow-700 py-1 font-bold bg-blue-700 text-white rounded border border-blue-600"
                onclick="GetPdf()">
            دریافت
            pdf

        </button>

    </div>

    <div class="mt-1">
        <x-tailwind-list.list>
            <div class="lg:grid gap-1 grid-cols-1 w-full">
                <div class="mt-4 mx-4 "  id="contnet">

                    <div class="table-container" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.6); border-radius: 10px; overflow-x: scroll;">
                        <table style="overflow: scroll; box-shadow: 0 0 10px rgba(180,90,17,0.28); border: 5px solid #b45a11; border-collapse: collapse;" class="w-full divide-y divide-gray-200 bg-white rounded-lg">
                            <thead>
                            <tr style="background: #b45a11">
                                <th class="p-2 font-bold text-center text-md text-white">#</th>
                                <th class="p-2 font-bold text-center text-md text-white">نام دستگاه</th>
                                <th class="p-2 font-bold text-center text-md text-white">سریال</th>
                                <th class="p-2 font-bold text-center text-md text-white">موبایل</th>
                                <th class="p-2 font-bold text-center text-md text-white">کاربر</th>
                                <th class="p-2 font-bold text-center text-md text-white">وضعیت</th>
                                <th class="p-2 font-bold text-center text-md text-white">بروزرسانی</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($devices as $i => $device)


                                <tr style="border: 2px solid #b45a11; margin: 0px">
                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="p-1 text-center">
                                        <p>

                                            {{$device->id}}


                                        </p>

                                    </td>
                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="p-1 text-center">
                                        <p> {{ $device->name }}</p>

                                    </td>

                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="font-bold p-1 text-center">
                                        <p>
                                            {{$device->serial_number}}
                                        </p>

                                    </td>
                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="font-bold p-1 text-center">
                                        <p>
                                            {{$device->mobile}}
                                        </p>

                                    </td>
                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="font-bold p-1 text-center">
                                        <p>
                                            @if($device->GetUserName())
                                                {{ $device->GetUserName() }}
                                            @else
                                                بدون کاربر
                                            @endif
                                        </p>

                                    </td>
                                    @php($device?$device_date=$device->GetLastStatus():$device_date=null)

                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="p-1 text-center">

                                        @if($device_date)
                                            <span class="font-bold">
                                                {{$device_date->status?'روشن':'خاموش'}}
                                            </span>

                                        @else
                                            --

                                        @endif

                                    </td>

                                    <td style="background:rgba(180,90,17,0.28);border: 2px solid #b45a11; margin: 0px" class="p-1 text-center">

                                        @if($device_date)
                                            <p class="inline-block" style="direction: ltr;">
                                                {{verta($device_date->created_at)->format('Y/m/d H:i')}}
                                            </p>
                                        @else
                                            --
                                        @endif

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
    {{-- Stop trying to control. --}}
</div>
