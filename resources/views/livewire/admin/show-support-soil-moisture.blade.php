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
            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">همه چاه ها</option>
                @foreach($holes as $hole)
                    <option value="{{ $hole->id }}">
                        {{$hole->id}}
                        -
                        چاه
                        {{ $hole->Name }}
                    </option>
                @endforeach

            </select>

            {{--            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="filter"--}}
            {{--                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">--}}

            {{--                <option value="0">نمایش همه</option>--}}
            {{--                <option value="1">نمایش قطع ارتباط</option>--}}
            {{--                <option value="2">نمایش دستگاه های وصل</option>--}}
            {{--            </select>--}}
        </div>

    </div>
    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif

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
                        <table style="overflow: scroll; box-shadow: 0 0 10px rgba(0, 0, 0, 0.3); border: 5px solid #115ab4; border-collapse: collapse;" class="w-full divide-y divide-gray-200 bg-white rounded-lg">
                            <thead>
                            <tr style="background: #115ab4">
                                <th class="p-2 font-bold text-center text-md text-white">سریال</th>
                                <th class="p-2 font-bold text-center text-md text-white">نام دستگاه</th>
                                <th class="p-2 font-bold text-center text-md text-white">باغ</th>
                                <th class="p-2 font-bold text-center text-md text-white">ایستگاه</th>
                                <th class="p-2 font-bold text-center text-md text-white">موبایل</th>
                                <th class="p-2 font-bold text-center text-md text-white">رطوبت</th>
                                <th class="p-2 font-bold text-center text-md text-white">دما</th>
                                <th class="p-2 font-bold text-center text-md text-white">بروزرسانی</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($devices as $i => $device)

                                @php($device?$Soilmoisture=$device->GetLastSoilmOisture():$Soilmoisture=null)

                                <tr style="border: 2px solid #115ab4; margin: 0px">
                                    <td style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px" class="p-1 text-center">
                                        <p>

                                                {{$device->serial_number}}


                                        </p>

                                    </td>
                                    <td style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px" class="p-1 text-center">
                                        <p> {{ $device->name }}</p>

                                    </td>

                                    <td style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px" class="font-bold p-1 text-center">
                                        <p>
                                            @if($device->Piece())
                                                {{ $device->Piece()->Name }}
                                            @else
                                                بدون باغ
                                            @endif
                                        </p>

                                    </td>
                                    <td style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px" class="font-bold p-1 text-center">
                                        <p>
                                            @if($device->Hole())
                                                {{ $device->Hole()->Name }}
                                            @else
                                                بدون باغ
                                            @endif
                                        </p>

                                    </td>
                                    <td style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px" class="p-1 text-center">
                                        <p> {{ $device->sim_number ?? '--' }}</p>

                                    </td>

                                    <td @if($Soilmoisture) style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px;direction: ltr " @else style="background:#F05454;border: 2px solid #421111; margin: 0px;direction: ltr " @endif  class="p-1 text-left">
                                        <p class="text-sm font-bold">
                                            {{$Soilmoisture?$Soilmoisture->value.'%' : '--'}}

                                        </p>
                                    </td>
                                    <td @if($Soilmoisture) style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px;direction: ltr " @else style="background:#F05454;border: 2px solid #421111; margin: 0px;direction: ltr " @endif  class="p-1 text-left">
                                        <p class="text-sm font-bold">
                                            {{$Soilmoisture ? $Soilmoisture->temp : '--'}}

                                        </p>
                                    </td>
                                    <td @if($Soilmoisture) style="background:rgba(17,90,180,0.15);border: 2px solid #115ab4; margin: 0px;direction: ltr " @else style="background:#F05454;border: 2px solid #421111; margin: 0px;direction: ltr " @endif  class="p-1 text-left">
                                        <p style="direction: ltr">  {{$Soilmoisture?verta($Soilmoisture->updated_at)->format('Y/m/d H:i'):'--'}}</p>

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
