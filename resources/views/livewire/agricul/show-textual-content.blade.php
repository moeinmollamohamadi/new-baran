<div>
    @push('head')
        <style>
            .pre {
                position: relative;
            }

            .copy-button {
                margin-top: 10px;
                position: absolute;
                top: 2px;
                right: 10px;
                cursor: pointer;
                color: #fff;
                background: gray;
                border-radius: 0.2em;
                padding: 2px 7px;
            }

            .copy-button:hover{
                margin-top: 10px;
                color: #000;
            }
        </style>
    @endpush
    @push('scripts')
    <script>
        const preTag = document.getElementById("myPreTag");

        // Create a copy button element
        const copyButton = document.createElement("span");
        copyButton.innerText = "Copy";
        copyButton.classList.add("copy-button");

        // Append the copy button to the <pre> tag
        preTag.appendChild(copyButton);

        // Add click event listener to the copy button
        copyButton.addEventListener("click", () => {
            // Hide the copy button temporarily
            copyButton.style.display = "none";

            // Create a range and select the text inside the <pre> tag
            const range = document.createRange();
            range.selectNode(preTag);
            window.getSelection().removeAllRanges();
            window.getSelection().addRange(range);

            try {
                // Copy the selected text to the clipboard
                document.execCommand("copy");

                // Alert the user that the text has been copied
                copyButton.innerText = "Copied!";
                setTimeout(function(){
                    copyButton.innerText = "Copy";
                }, 2000);
            } catch (err) {
                console.error("Unable to copy text:", err);
            } finally {
                // Show the copy button again
                copyButton.style.display = "inline";

                // Deselect the text
                window.getSelection().removeAllRanges();
            }
        });
    </script>

    @endpush

{{--        <div class="mt-4 p-2 text-center text-bold bg-purple-200 rounded text-purple-500">--}}
{{--            توجه داشته باشید که کمترین دما بعد از ساعت 3 بامداد و بیشترین دما بعد از ساعت 17 عصر محاسبه میشود.--}}
{{--        </div>--}}

        <div class="mt-4  flex justify-center">


            <div id="myPreTag" class="pre pt-3 lg:w-9/12 text-center text-sm inline-block px-2 py-6 shadow rounded-md bg-white border border-gray">
                <p>🗓تاریخ بروزرسانی
                    {{verta()->format('Y/m/d')}}
                </p>
                <p>🌷🌷🌷🌷🌷🌷</p>
                <p>ایستگاه های هوشمند آب و هواشناسی کشاورزی شرکت دانش بنیان کاوشگران آب و پایش گران هوا،</p>
                <p> اطلاعات زیر را برای کمینه و بیشینه دما و  پدیده غالب جوی </p>
                <p>از ساعت
                    {{ verta()->format('H:00')  }}
                    امروز
                    {{ verta()->format('d %B ')  }}
                    تا ۲۴ ساعت گذشته ارائه می‌دهد:
                </p>

                <p>➖➖➖➖➖➖➖</p>
                <?php

                $text = "🗓تاریخ بروزرسانی" . verta()->format('Y/m/d') .
                    "%0D%0A"
                    . "🌷🌷🌷🌷🌷🌷🌷🌷🌷🌷🌷🌷" .
                    "%0D%0A"
                    . "ایستگاه های هوشمند آب و هواشناسی کشاورزی شرکت دانش بنیان" .
                    "%0D%0A"
                    . "کاوشگران آب و پایش گران هوا،" .
                    "%0D%0A"
                    . "  اطلاعات زیر را برای کمینه و بیشینه دما و  پدیده غالب جوی " .
                    "%0D%0A"
                    . "از ساعت "
                    .  verta()->format('H:00')
                    . "امروز"
                    .verta()->format('d %B ')
                    . " تا ۲۴ ساعت گذشته ارائه می‌دهد:" .
                    "%0D%0A"
                    . "➖➖➖➖➖➖➖" .
                    "%0D%0A"
                ?>
                @if(isset($holes))
                        <?php
                        $min = 99999;
                        $max = -99999;
                        $max_hole = '';
                        $min_hole = '';
                        ?>
                    @foreach($holes as $hole)
                        @php(

                                $temp_min = $temps_max->where('hid', $hole->id)->pluck('temp')->min()

                            )

                        @php(
                                $temp_max = $temps_min->where('hid', $hole->id)->pluck('temp')->max()
                            )

                            <?php

                            $padideh=$hole->GetPadideGhaleb();
                            if(isset($temp_min)) {
                                if ($min > $temp_min) {
                                    $min = $temp_min;
                                    $min_hole = $hole->Name;
                                }
                            }


                            if(isset($temp_max)){
                                if ($max < $temp_max)
                                {
                                    $max = $temp_max;
                                    $max_hole = $hole->Name;
                                }
                            }
                            ?>
                        @if(isset($temp_min) && isset($temp_max))


                            <p>✅
                                {{ $hole->Name }}
                                <br>

                                {{ $hole->township->standard_name??'' }}
                            </p>
                            <p style="direction: ltr;">
                                🔹
                                {{ $temp_min }}
                                🔺
                                {{ $temp_max }}
                            </p>
                            @if($padideh)
                                <p class="text-pink-700 font-bold"
                                >
                                    پدیده غالب:

                                    {{ $padideh }}
                                    <br>
                                </p>
                            @endif

                                <?php
                                $text .= "✅" . $hole->Name .
                                    "%0D%0A"
                                    . $hole->township->standard_name .
                                    "%0D%0A".
                                    " 🔹 " . $temp_min . " 🔺 " . $temp_max .
                                    "%0D%0A";
                                ?>
                            @if(isNimeAvvalSaleJalali())
                                {{--
                                                        <p>
                                                            نیاز گرمایی تامین شده :
                                                            {{ App\Repository\TempRepository::sumHighTempEmsalInHours($hole->id) }}
                                                            ساعت
                                                        </p>
                                --}}
                            @else
                                <p>
                                    نیاز سرمایی تامین شده :
                                    {{ App\Repository\TempRepository::sumNiazSarmaieTempInHours($hole->id) }}
                                    ساعت
                                </p>
                                    <?php
                                    $text .= "نیاز سرمایی تامین شده :" . App\Repository\TempRepository::sumNiazSarmaieTempInHours($hole->id) . "ساعت"
                                        . "%0D%0A";
                                    ?>

                            @endif

                            <p>➖➖➖➖➖➖➖</p>
                                <?php
                                $text .= "➖➖➖➖➖➖➖➖➖➖" . "%0D%0A";
                                ?>
                        @endif

                    @endforeach


                    <div>ایستگاه
                        {{$min_hole}}
                        با دمای
                        @if($min!=99999)
                            <p style="direction: ltr;display: inline-block">
                                (
                                {{$min}}
                                )
                            </p>
                        @endif
                        ، سردترین 🥶
                    </div>
                        <?php
                        $text .= " ایستگاه " . $min_hole . "با دمای ";
                        if ($min != 99999) $text .= $min . '، سردترین 🥶' . "%0D%0A"; ?>

                    <div>ایستگاه
                        {{$max_hole}}
                        با دما

                        @if($max!=-99999)
                            <p style="direction: ltr;display: inline-block">
                                (
                                {{$max}}
                                )
                            </p>
                        @endif


                        ، گرمترین 🥵
                    </div>
                        <?php
                        $text .= " ایستگاه " . $max_hole . " با دمای ";
                        if ($max != 99999) $text .= $max . '، گرمترین 🥵' . "%0D%0A"; ?>


                    <p>
                        <br>
                        تلفن پشتیبانی و فروش ایستگاه اختصاصی برای چاه و باغات شما
                    </p>
                        <?php
                        $text .= "ایستگاه ها بوده اند.
                    تلفن پشتیبانی و فروش ایستگاه اختصاصی برای چاه و باغات شما" .
                            "%0D%0A" . "034 34220560" . "%0D%0A" .
                            "آدرس:رفسنجان-مرکز رشد دانشکاه ولی عصر(عج)-دفتر کاوشگران آب" .
                            "%0D%0A"
                            . "www.kavoshgaran.org";
                        ;
                        ; ?>
                    <p>
                        03434220560
                        <br>
                        آدرس:رفسنجان-مرکز رشد دانشکاه ولی عصر(عج)-
                        دفتر کاوشگران آب
                    </p>

                    <a class="text-pink-600" href="www.kavoshgaran.org">
                        www.kavoshgaran.org
                    </a>
                @endif
            </div>

        </div>

        <!-- component -->
        <!-- This is an example component -->
        <div class='flex items-center justify-center mt-4  '>
            <div class="rounded-xl border p-5 shadow-md lg:w-9/12 bg-white">
                <div class="flex w-full items-center justify-between border-b pb-3">
                    <div class="flex items-center space-x-3">
                        <div class="text-lg font-bold text-slate-700">
                            <svg class="inline-block mx-1 w-8 h-8" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                 role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                                 viewBox="0 0 16 16">
                                <path fill="currentColor"
                                      d="M11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.499 2.499 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5z"/>
                            </svg>
                            اشتراک گذاری متن
                        </div>
                    </div>
                </div>

                <div class="mt-4 mb-6">
                    <div class="inline-block m-2 text-sm">
                        <a class="flex items-center justify-center rounded-circle w-24 h-50"
                           href="whatsapp://send?text={{$text}}" rel="nofollow" tabindex="0">
                            <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 display="block">
                                <rect width="56" height="56" rx="28" fill="#25D366"></rect>
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M39.206 16.65A15.75 15.75 0 0 0 27.99 12c-8.74 0-15.854 7.113-15.857 15.855a15.821 15.821 0 0 0 2.117 7.927L12 44l8.406-2.205a15.837 15.837 0 0 0 7.577 1.93h.007c8.74 0 15.853-7.114 15.856-15.857a15.76 15.76 0 0 0-4.64-11.218ZM27.99 41.047h-.005c-2.365 0-4.684-.636-6.708-1.837l-.482-.286-4.988 1.309 1.331-4.864-.313-.499a13.146 13.146 0 0 1-2.015-7.014c.003-7.266 5.915-13.178 13.185-13.178a13.09 13.09 0 0 1 9.318 3.865 13.098 13.098 0 0 1 3.856 9.324c-.003 7.267-5.915 13.18-13.179 13.18Zm7.23-9.871c-.397-.199-2.345-1.157-2.708-1.289-.364-.132-.628-.198-.891.198-.264.397-1.024 1.29-1.255 1.554-.231.264-.462.297-.858.099-.396-.199-1.673-.617-3.187-1.966-1.178-1.051-1.973-2.348-2.204-2.745-.231-.397-.024-.611.173-.808.178-.178.397-.463.595-.695.198-.23.264-.396.396-.66.132-.265.066-.496-.033-.695-.098-.198-.89-2.148-1.221-2.941-.322-.773-.649-.668-.892-.68a16.01 16.01 0 0 0-.759-.014c-.264 0-.693.099-1.057.495-.363.397-1.387 1.356-1.387 3.305 0 1.95 1.42 3.835 1.618 4.1.199.264 2.794 4.265 6.769 5.982.945.409 1.683.653 2.259.835.948.302 1.812.26 2.495.157.76-.114 2.344-.958 2.674-1.884.33-.925.33-1.719.23-1.884-.098-.166-.362-.266-.758-.464Z"
                                      fill="#fff"></path>
                            </svg>

                        </a>
                        <p class="text-sm text-center">whatsapp</p>
                    </div>
                    <div class="inline-block m-2 text-sm">
                        <a class="flex items-center justify-center rounded-circle w-24 h-50"
                           href="https://web.whatsapp.com/send?text={{$text}}" rel="nofollow" tabindex="0">
                            <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 display="block">
                                <rect width="56" height="56" rx="28" fill="#25D366"></rect>
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M39.206 16.65A15.75 15.75 0 0 0 27.99 12c-8.74 0-15.854 7.113-15.857 15.855a15.821 15.821 0 0 0 2.117 7.927L12 44l8.406-2.205a15.837 15.837 0 0 0 7.577 1.93h.007c8.74 0 15.853-7.114 15.856-15.857a15.76 15.76 0 0 0-4.64-11.218ZM27.99 41.047h-.005c-2.365 0-4.684-.636-6.708-1.837l-.482-.286-4.988 1.309 1.331-4.864-.313-.499a13.146 13.146 0 0 1-2.015-7.014c.003-7.266 5.915-13.178 13.185-13.178a13.09 13.09 0 0 1 9.318 3.865 13.098 13.098 0 0 1 3.856 9.324c-.003 7.267-5.915 13.18-13.179 13.18Zm7.23-9.871c-.397-.199-2.345-1.157-2.708-1.289-.364-.132-.628-.198-.891.198-.264.397-1.024 1.29-1.255 1.554-.231.264-.462.297-.858.099-.396-.199-1.673-.617-3.187-1.966-1.178-1.051-1.973-2.348-2.204-2.745-.231-.397-.024-.611.173-.808.178-.178.397-.463.595-.695.198-.23.264-.396.396-.66.132-.265.066-.496-.033-.695-.098-.198-.89-2.148-1.221-2.941-.322-.773-.649-.668-.892-.68a16.01 16.01 0 0 0-.759-.014c-.264 0-.693.099-1.057.495-.363.397-1.387 1.356-1.387 3.305 0 1.95 1.42 3.835 1.618 4.1.199.264 2.794 4.265 6.769 5.982.945.409 1.683.653 2.259.835.948.302 1.812.26 2.495.157.76-.114 2.344-.958 2.674-1.884.33-.925.33-1.719.23-1.884-.098-.166-.362-.266-.758-.464Z"
                                      fill="#fff"></path>
                            </svg>

                        </a>
                        <p class="text-sm text-center">whatsapp-web</p>
                    </div>

                    <div class="inline-block m-2 text-sm">
                        <a class="flex items-center justify-center rounded-circle w-24 h-50"
                           href="mailto:?subject={{$text}}" rel="nofollow" tabindex="0">
                            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" width="56" height="56"
                                 preserveAspectRatio="xMidYMid meet" viewBox="0 0 256 193">
                                <path fill="#4285F4"
                                      d="M58.182 192.05V93.14L27.507 65.077L0 49.504v125.091c0 9.658 7.825 17.455 17.455 17.455h40.727Z"/>
                                <path fill="#34A853"
                                      d="M197.818 192.05h40.727c9.659 0 17.455-7.826 17.455-17.455V49.505l-31.156 17.837l-27.026 25.798v98.91Z"/>
                                <path fill="#EA4335"
                                      d="m58.182 93.14l-4.174-38.647l4.174-36.989L128 69.868l69.818-52.364l4.669 34.992l-4.669 40.644L128 145.504z"/>
                                <path fill="#FBBC04"
                                      d="M197.818 17.504V93.14L256 49.504V26.231c0-21.585-24.64-33.89-41.89-20.945l-16.292 12.218Z"/>
                                <path fill="#C5221F"
                                      d="m0 49.504l26.759 20.07L58.182 93.14V17.504L41.89 5.286C24.61-7.66 0 4.646 0 26.23v23.273Z"/>
                            </svg>
                        </a>
                        <p class="text-sm text-center">Email</p>
                    </div>
                    <div class="inline-block m-2 text-sm">
                        <a class="flex items-center justify-center rounded-circle w-24 h-50" href="#" rel="nofollow"
                           tabindex="0">
                            <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 display="block">
                                <path d="M56 28C56 12.536 43.464 0 28 0S0 12.536 0 28c0 13.975 10.24 25.56 23.625 27.66V36.094h-7.11V28h7.11v-6.169c0-7.017 4.18-10.893 10.576-10.893 3.064 0 6.268.546 6.268.546v6.891h-3.53c-3.479 0-4.564 2.159-4.564 4.373V28h7.766l-1.242 8.094h-6.524V55.66C45.761 53.56 56 41.975 56 28Z"
                                      fill="#1877F2"></path>
                                <path d="M38.9 36.094 40.14 28h-7.765v-5.252c0-2.215 1.085-4.373 4.563-4.373h3.53v-6.89s-3.203-.547-6.267-.547c-6.396 0-10.576 3.876-10.576 10.893V28h-7.11v8.094h7.11V55.66a28.206 28.206 0 0 0 8.75 0V36.094h6.524Z"
                                      fill="#fff"></path>
                            </svg>
                        </a>
                        <p class="text-sm text-center">Facebook</p>
                    </div>
                    <div class="inline-block m-2 text-sm">
                        <a class="flex items-center justify-center rounded-circle w-24 h-50"
                           href="https://twitter.com/intent/tweet?via={{$text}}" rel="nofollow" tabindex="0">
                            <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 display="block">
                                <rect width="56" height="56" rx="28" fill="#1DA1F2"></rect>
                                <path d="M24.34 42c11.37 0 17.591-9.429 17.591-17.591 0-.265 0-.53-.012-.796a12.596 12.596 0 0 0 3.087-3.207c-1.11.494-2.303.82-3.557.976a6.22 6.22 0 0 0 2.725-3.424 12.299 12.299 0 0 1-3.93 1.495 6.17 6.17 0 0 0-4.51-1.953 6.19 6.19 0 0 0-6.186 6.185c0 .483.06.953.157 1.411-5.136-.253-9.694-2.725-12.744-6.463a6.184 6.184 0 0 0-.832 3.111 6.2 6.2 0 0 0 2.749 5.148 6.254 6.254 0 0 1-2.797-.771v.084a6.196 6.196 0 0 0 4.955 6.065 6.028 6.028 0 0 1-1.628.217c-.397 0-.783-.036-1.157-.109a6.182 6.182 0 0 0 5.775 4.293 12.4 12.4 0 0 1-7.68 2.652c-.494 0-.989-.024-1.471-.084A17.587 17.587 0 0 0 24.34 42Z"
                                      fill="#fff"></path>
                            </svg>
                        </a>
                        <p class="text-sm text-center">Twitter</p>

                    </div>
                </div>

            </div>
        </div>

</div>
