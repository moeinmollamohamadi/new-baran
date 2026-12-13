<div>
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
        @if(isset($watertest))
                <div class="flex justify-start mx-auto lg:w-2/3 mt-2">

                    <button class="px-2 mx-1 text-sm shadow cursor-pointer hover:bg-yellow-700 py-1 font-bold bg-blue-700 text-white rounded border border-blue-600"
                            onclick="GetPdf()">
                        دریافت
                        pdf

                    </button>
                </div>

                <div  class="my-2 mx-auto lg:w-2/3  bg-white">

                    <div class="p-3" id="contnet">
                        <div class="my-2 ">
                            <div  class="text-center  font-bold " style="padding-right: 30px;">
                                <img x-show="full" src="{{ url('img/logo23.png') }}" style="height: 7vh;" alt="کاوشگران">
                            </div>

                            <h3 class="text-center font-bold text-md py-2">
                                بسمه تعالی
                            </h3>
                        </div>
                        <div>
                            <h3 class="text-center my-2 font-bold text-sm py-2">
                                آزمایش آب چاه
                                شرکت کاوشگران آب و پایشگران هوا

                            </h3>
                        </div>

                        <div class="my-3">
                            <table class="min-w-full">
                                <thead class="bg-gray-200 border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        نام چاه
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        نام متصدی
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        تلفن همراه متصدی
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        محصول
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        عمق چاه
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="border">
                                <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{$hole->Name}}
                                        <br>
                                        <span class="text-xs text-gray-300">
                                            {{ $hole->township->standard_name }}


                                        </span>
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        @php($agent=\App\Models\Agenthole::query()->where('hole_id',$hole->id)->first())
                                        {{$agent? $agent->agent->Name_Lname : '--' }}

                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{$agent? $agent->agent->Mobile : '--' }}
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{ $hole->Type_Product }}
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{ $hole->HoleDepth }}
                                        متر
                                    </td>

                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div>
                            <table class="min-w-full">
                                <thead class="bg-gray-200 border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        آزمایش
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        نتیجه
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                                        تاریخ
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="border">
                                <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        1
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        ec
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{$water_test->ec}}

                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{verta($water_test->created_at)->format('Y/m/d')}}


                                    </td>

                                </tr>
                                <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        2
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        nacl
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{$water_test->nacl}}

                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{verta($water_test->created_at)->format('Y/m/d')}}


                                    </td>
                                </tr>
                                <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        3
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        tdh
                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{$water_test->tdh}}

                                    </td>
                                    <td class="text-sm text-gray-900 font-bold px-6 py-4">
                                        {{verta($water_test->created_at)->format('Y/m/d')}}


                                    </td>
                                </tr>
                                <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                                    <td colspan="3" class="text-xs text-gray-900 px-6 py-4">
                                        سایر
                                        توضیحات:
                                        {{$water_test->description}}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-12 font-bold text-sm">
                            :
                            آدرس
                        </div>
                        <div class="mt-2  text-sm">
                            کرمان،رفسنجان ،خیابان آذر نبش کوچه 15 آذر،شرکت دانش بنیاین کاوشگران آب و پایشگران هوا


                        </div>
                        <div class="mt-2  text-sm">
                            کرمان،رفسنجان ،دانشگاه ولیعصر مرکز رشد واحدهای فناور،شرکت دانش بنیاین کاوشگران آب و پایشگران هوا


                        </div>

                    </div>

                </div>

            @else
                <p class="p-3 text-center font-bold mt-5 text-xl text-pink-700">
                    یافت نشد.
                </p>
            @endif
        @endsection

</div>
