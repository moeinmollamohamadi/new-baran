
<div >
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
            integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        function GetPdf() {
            html2pdf(document.getElementById('contnet'))
        }
    </script>

    <div class="grid lg:grid-cols-3 gap-4 mt-2">
        <div class="relative">
            <div wire:loading.class="bg-gray-100" wire:target="search" class="w-full absolute bottom-0 rounded-lg shadow overflow-hidden bg-white ">
                <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                        <circle cx="10" cy="10" r="7"></circle>
                        <line x1="21" y1="21" x2="15" y2="15"></line>
                    </svg>
                </div>
            </div>
        </div>
        <div class="w-full ">
            <x-label for="state" value="استان"/>
            <select id="state" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                    wire:model="state">
                <option value="0">همه</option>
                @foreach(\App\Models\State::all() as $s)
                    <option value="{{ $s->name }}">{{ $s->name }}</option>
                @endforeach
            </select>
            <x-input-error for="state" class="mt-2"/>
        </div>
        <div class="w-full ">
            <x-label for="township" value="شهرستان "/>
            <select wire:target="state" wire:loading.attr="disabled" id="township"
                    class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                    wire:model="township">
                <option value="0">همه</option>
                @if($townships)
                    @foreach($townships as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                @endif
            </select>
            <x-input-error for="township" class="mt-2"/>
        </div>

    </div>
    @if($state)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه های استان {{ $state }} شهرستان {{ $name_township??'همه' }}
        </div>
    @endif

    <div class="mt-1">
        <button class="px-2 mx-1 text-sm shadow cursor-pointer hover:bg-yellow-700 py-1 font-bold bg-blue-700 text-white rounded border border-blue-600"
                onclick="GetPdf()">
            دریافت
            pdf

        </button>

    </div>
    @if (session()->has('api_status'))
        <div class="my-2 p-3 text-center rounded bg-green-100 text-green-700">
            {{ session('api_status') }}
        </div>
    @endif
    <div class="mt-1">
        <x-tailwind-list.list>
            <div class="lg:grid gap-1 grid-cols-1 w-full">
                <div class="mt-4 mx-4 "  id="contnet">

                    <div class="table-container" style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.6); border-radius: 10px; overflow-x: scroll;">
                        <table style="overflow: scroll; box-shadow: 0 0 10px rgba(0, 0, 0, 0.3); border: 5px solid #114232; border-collapse: collapse;" class="w-full divide-y divide-gray-200 bg-white rounded-lg">
                            <thead>
                            <tr style="background: #114232">
                                <th class="p-2 font-bold text-center text-md text-white">کددستگاه</th>
                                <th class="p-2 font-bold text-center text-md text-white">ایستگاه</th>
                                <th class="p-2 font-bold text-center text-md text-white">موبایل</th>
                                <th class="p-2 font-bold text-center text-md text-white">موقعیت</th>
                                <th class="p-2 font-bold text-center text-md text-white">دما</th>
                                <th class="p-2 font-bold text-center text-md text-white">سرعت باد</th>
                                <th class="p-2 font-bold text-center text-md text-white">رطوبت</th>
                                <th class="p-2 font-bold text-center text-md text-white">api</th>
                                <th class="p-2 font-bold text-center text-md text-white">داده اتوماتیک</th>
                                <th class="p-2 font-bold text-center text-md text-white">کانفیگ</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($holes as $i => $hole)

                                <?php
                                    $holeTempData = $holeTemps->where('hid',  $hole->id);
                                    $temp = $holeTempData->first() ?? null;

                                    $holeWindData = $holeWinds->where('hid',  $hole->id);
                                    $wind = $holeWindData->first() ?? null;

                                    $holeRotobatData = $holeRotobats->where('hid',  $hole->id);
                                    $rotobat = $holeRotobatData->first() ?? null;

//                                    $temp=\App\Models\HoleTemp::where('hid', $hole->id)
//                                        ->whereDate('Date', date('Y-m-d'))
//                                        ->orderby('id','desc')
//                                        ->first();
//                                    $rotobat=\App\Models\HoleRotobat::where('hid', $hole->id)
//                                        ->whereDate('Date', date('Y-m-d'))
//                                        ->orderby('id','desc')
//                                        ->first();
//                                    $wind=\App\Models\HoleWind::where('hid', $hole->id)
//                                        ->whereDate('Date', date('Y-m-d'))
//                                        ->orderby('id','desc')
//                                        ->first();
                                    ?>

                                <tr style="border: 2px solid #114232; margin: 0px">
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="p-1 text-center">
                                        <p>
                                            @php($data_loger=$hole->get_data_loger())
                                            @if($data_loger)
                                                    {{$data_loger->code}}
                                            @endif

                                        </p>

                                    </td>
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="font-bold p-1 text-center">
                                        <p>{{ $hole->Name }}</p>

                                    </td>
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="p-1 text-center">
                                        <p>{{ $hole->HoleMobile }}</p>

                                    </td>
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="font-bold p-1 text-center">
                                        <p class="text-xs ">
                                            {{ $hole->township->standard_name??'' }}
                                        </p>

                                    </td>

                                    <td @if($temp)
                                        @if($temp->is_api)  style="background:rgba(157,110,237,0.58);border: 2px solid #610072; margin: 0px;direction: ltr "
                                        @else style="background:#DDF7E3;border: 2px solid #114232; margin: 0px;direction: ltr "
                                        @endif
                                        @else style="background:#F05454;border: 2px solid #421111; margin: 0px;direction: ltr " @endif  class="p-1 text-left">
                                        <p class="text-sm font-bold">{{$temp? $temp->temp.'c' : '--'}}</p>
                                        <p class="text-xs font-bold">{{$temp? verta($temp->Date)->format('Y/m/d').' '.verta($temp->Time)->format('H:i')	: '--' }}</p>


                                    </td>
                                    <td @if($wind)
                                            @if($wind->is_api)  style="background:rgba(157,110,237,0.58);border: 2px solid #610072; margin: 0px;direction: ltr "
                                        @else style="background:#DDF7E3;border: 2px solid #114232; margin: 0px;direction: ltr "
                                        @endif
                                        @else style="background:#F05454;border: 2px solid #421111; margin: 0px;direction: ltr " @endif  class="p-1 text-left">
                                        <p class="text-sm font-bold">{{$wind? $wind->windspeed.'km/h'	: '--' }}</p>
                                        <p class="text-xs font-bold">{{$wind? verta($wind->Date)->format('Y/m/d').' '.verta($wind->Time)->format('H:i')	: '--' }}</p>


                                    </td>
                                    <td @if($rotobat)
                                            @if($rotobat->is_api)  style="background:rgba(157,110,237,0.58);border: 2px solid #610072; margin: 0px;direction: ltr "
                                        @else style="background:#DDF7E3;border: 2px solid #114232; margin: 0px;direction: ltr "
                                        @endif
                                        @else style="background:#F05454;border: 2px solid #421111; margin: 0px;direction: ltr " @endif  class="p-1 text-left">
                                        <p class="text-sm font-bold">{{$rotobat? $rotobat->rotobat.'%'	: '--' }}</p>
                                        <p class="text-xs font-bold">{{$rotobat? verta($rotobat->Date)->format('Y/m/d').' '.verta($rotobat->Time)->format('H:i')	: '--' }}</p>

                                    </td>
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="p-1 text-center">

                                        <a href="{{ route('nAdmin.add-data-api-hole',$hole) }}"
                                           class="px-2 mx-1 text-xs shadow cursor-pointer hover:bg-blue-700 py-1 font-bold bg-blue-500 text-blue-200 rounded border border-blue-600"
                                        >
                                            دریافت
                                            داده

                                        </a>


                                    </td>
                                    <x-tailwind-modal.javascript-modal id="Active-Api-{{$hole->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div class="bg-white rounded-xl p-1 border border-dashed w-full max-w-md mx-auto text-center space-y-5 relative">

                                            {{-- دکمه بستن --}}
                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-gray-400 hover:text-gray-700 transition"
                                                        @click="hideModal('Active-Api-{{$hole->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex justify-center pt-1">
                                                <div class="w-14 h-14 rounded-full {{ $hole->get_api == 1 ? 'bg-red-100' : 'bg-blue-100' }} flex items-center justify-center">
                                                    <svg class="w-7 h-7 {{ $hole->get_api == 1 ? 'text-red-600' : 'text-blue-600' }}"
                                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M12 8v4m0 4h.01M5.07 19h13.86a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.34 16a2 2 0 001.73 3z"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                <h3 class="text-lg font-bold text-gray-800">
                                                    {{ $hole->get_api == 1 ? 'تأیید غیرفعال‌سازی' : 'تأیید فعال‌سازی' }}
                                                </h3>

                                                <p class="text-sm leading-7 text-gray-600">
                                                    آیا از
                                                    <span class="font-bold">
                                                        {{ $hole->get_api == 1 ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}
                                                    </span>
                                                    دریافت خودکار داده‌های هواشناسی ایستگاه
                                                    <u class="font-bold">{{ $hole->Name }}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-5 pt-2">

                                                <button
                                                        type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('Active-Api-{{$hole->id}}')">
                                                    انصراف
                                                </button>

                                                <button
                                                        type="button"
                                                        class="px-5 mr-2 py-2 rounded-lg text-sm text-white {{ $hole->get_api == 1 ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700' }} transition"
                                                        @click="hideModal('Active-Api-{{$hole->id}}')"
                                                        wire:click="ActiveApi({{$hole}})">
                                                    {{ $hole->get_api == 1 ? 'بله، غیرفعال شود' : 'بله، فعال شود' }}
                                                </button>

                                            </div>
                                        </div>

                                    </x-tailwind-modal.javascript-modal>
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="p-1 text-center">

                                        @if($hole->get_api)
                                            <button @click="showModal('Active-Api-{{$hole->id}}')"
                                                    class="px-2 mx-1 text-xs shadow cursor-pointer hover:bg-yellow-700 py-1 font-bold bg-yellow-500 text-yellow-200 rounded border border-yellow-600">
                                                غیرفعال‌سازی

                                            </button>

                                        @else
                                            <button @click="showModal('Active-Api-{{$hole->id}}')"
                                                    class="px-2 mx-1 text-xs shadow cursor-pointer hover:bg-green-700 py-1 font-bold bg-green-500 text-green-200 rounded border border-green-600">

                                                فعال‌سازی

                                            </button>
                                        @endif

                                    </td>
                                    <td style="background:#DDF7E3;border: 2px solid #114232; margin: 0px" class="p-1 text-center">



                                            <a  href="{{ route('nAdmin.edit-device-operation',$hole->device) }}"
                                                    class="px-2 mx-1 text-xs shadow cursor-pointer hover:bg-gray-700 py-1 font-bold bg-gray-500 text-gray-200 rounded border border-gray-600">

                                                کانفیگ

                                            </a>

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
