
<div>


    @push('head')

        <title>ردیاب تراکتور</title>

        <!-- Tailwind -->
        <script src="https://cdn.tailwindcss.com"></script>


        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">

        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


            <style>
                #map { height: 60vh; }
            </style>
        @endpush

    @push('scripts')


                <script>
                    document.addEventListener('DOMContentLoaded', function() {

                    const datePickerBtn = document.getElementById('datePickerBtn');
                    const btnText = document.getElementById('btnText');
                    const dateInput = document.getElementById('selected_date'); // مطمئن شوید این input مخفی را در HTML دارید

                    if (datePickerBtn) {

                    $(datePickerBtn).pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValue: true,
                    autoClose: true,

                    onSelect: function (unix) {

                    const selectedDate = $(this).val();
                    if(btnText) btnText.innerText = selectedDate;


                    if(dateInput) dateInput.value = selectedDate;


                }
                });
                }
                });
            </script>


        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>

            const rawMessages = [
                `mob:09922511940 res:110*004.85*75*N30.404698*E56.009176*1*0*1542.271*40*GPS send_date:2025-12-16 send_time:09:44 Secuirty_code:1251166 majid2`,
                `mob:09922511940 res:110*033.58*76*N30.403584*E56.012513*1*0*1545.193*60*GPS send_date:2025-12-16 send_time:09:42 Secuirty_code:1251166 majid2`,
                `mob:09922511940 res:110*023.32*75*N30.403747*E56.016880*1*0*1540.685*90*GPS send_date:2025-12-16 send_time:09:41 Secuirty_code:1251166 majid2`,
                `mob:09922511940 res:110*021.28*75*N30.403718*E56.019951*1*0*1534.726*90*GPS send_date:2025-12-16 send_time:09:40 Secuirty_code:1251166 majid2`
            ];


            function parseMessage(msg){
                const resMatch = msg.match(/res:([^\s]+)/)[1];
                const time = msg.match(/send_time:([0-9:]+)/)[1];

                const p = resMatch.split("*");

                return {
                    time: time,
                    speed: parseFloat(p[1]),
                    battery: parseInt(p[2]),
                    lat: parseFloat(p[3].replace("N","")),
                    lng: parseFloat(p[4].replace("E","")),
                    engine: p[6] === "1",
                    altitude: parseFloat(p[7]),
                    signal: parseInt(p[8])
                };
            }

            const points = rawMessages.map(m => parseMessage(m)).reverse();


            const map = L.map("map").setView(
                [points[0].lat, points[0].lng], 14
            );

            L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                attribution: "© OpenStreetMap"
            }).addTo(map);


            const latlngs = points.map(p => [p.lat, p.lng]);
            L.polyline(latlngs, {
                color: "#dc2626",
                weight: 5
            }).addTo(map);

            /* =================================================
               TRACTOR ICON
            ================================================= */
            const tractorSVG = `
<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">
  <path fill="#b8331e" d="M28.2 38.6H5.1v6.5l9.1 7.5h33.7v-14z"/>
  <path fill="#3e4347" d="M52.6 17H29.2l-2.8 21.4H5.1V40h21.1l4.4 6.4h7.1l17.8-7.8zm-4.7 19.7V24.3c-5.2 0-2.3 4.5-4.2 7.3c-2.6 3.7-7.4.4-7.4 5h-7.1l1.9-17.8h1.2v1.8c-.5.3-.8.8-.8 1.4v6.3c0 .9.8 1.7 1.7 1.7s1.7-.8 1.7-1.7V22c0-.9-.8-1.7-1.7-1.7v-1.5h17.6l1.9 17.8z"/>
  <path fill="#f14e3a" d="M54 17c0 .7-.2 1-.9 1H28.9c-.7 0-.9-.3-.9-1v-2c0-.7.2-1 .9-1h24.2c.7 0 .9.3.9 1zM6.9 33.3L28.2 30v8.4H4.3s1.7-4.1 2.6-5.1m30.4 11.8c2-4.3 6-7.3 10.7-7.3c4.6 0 8.5 2.8 10.6 7l3.4-1.6c-2.5-5.8-7.8-9.4-14-9.4c-6.3 0-11.6 3.4-14.1 9.4z"/>
  <circle cx="47.9" cy="49.8" r="12.2" fill="#3e4347"/>
  <path fill="#ffd45c" d="M54.5 49.8c0 3.6-2.9 6.6-6.6 6.6c-3.6 0-6.6-2.9-6.6-6.6c0-3.6 2.9-6.6 6.6-6.6s6.6 3 6.6 6.6"/>
  <circle cx="47.9" cy="49.8" r="2.8" fill="#3e4347"/>
  <path fill="#f14e3a" d="M15.3 43.6c-2.3-1.1-4.8-1.5-7.1-.9c-.7-1.7-2.4-2.9-4.3-2.9V28.4H2v14.1h1.9v-.9c1.1 0 2.1.7 2.5 1.6c-.7.3-1.5.7-2.1 1.2H2v2.9h3l13.6 6.6h2.7c.2-4.5-2-8.4-6-10.3"/>
  <circle cx="10.4" cy="53.6" r="8.4" fill="#3e4347"/>
  <path fill="#ffd45c" d="M15.1 53.6c0 2.6-2.1 4.7-4.7 4.7s-4.7-2.1-4.7-4.7s2.1-4.7 4.7-4.7s4.7 2.1 4.7 4.7"/>
  <circle cx="10.4" cy="53.6" r="1.9" fill="#3e4347"/>
</svg>
`;

            const tractorIcon = L.icon({
                iconUrl: "data:image/svg+xml;base64," + btoa(tractorSVG),
                iconSize: [48,48],
                iconAnchor: [24,24]
            });




            function tractorPopup(p){
                return `
    <div>

       زمان: <b>${p.time}</b><br>
       سرعت: <b>${p.speed} km/h</b><br>
      ارتفاع: <b>${p.altitude} متر</b>
    </div>
  `;
            }


            let marker = L.marker(
                [points[0].lat, points[0].lng],
                { icon: tractorIcon }
            ).addTo(map);

            marker.bindPopup(tractorPopup(points[0]));


            function update(index){
                const p = points[index];

                marker.setLatLng([p.lat, p.lng]);
                marker.setPopupContent(tractorPopup(p));
                map.panTo([p.lat, p.lng]);

                const badge = document.getElementById("engineBadge");
                if(p.engine){
                    badge.innerText = "موتور روشن";
                    badge.className =
                        "px-3 py-1 rounded-full bg-green-100 text-green-700";
                } else {
                    badge.innerText = "موتور خاموش";
                    badge.className =
                        "px-3 py-1 rounded-full bg-red-100 text-red-700";
                }
            }


            let i = 0;
            setInterval(() => {
                update(i);
                i++;
                if(i >= points.length) i = 0;
            }, 2000);

            update(0);
        </script>

            <script>
                // متغیرهای کنترل انیمیشن
                let currentIndex = 0;
                let isPlaying = false;
                let animationInterval;
                let playbackSpeed = 1000; // سرعت پیش‌فرض (۱ ثانیه)

                // دریافت عناصر HTML
                const slider = document.getElementById("timelineSlider");
                const playBtn = document.getElementById("playBtn");
                const speedBtn = document.getElementById("speedBtn");
                const timeDisplay = document.getElementById("currentTimeDisplay");

                // تابع به‌روزرسانی موقعیت مارکر و اطلاعات
                function updateAnimation(index) {
                    const p = points[index];

                    // حرکت دادن مارکر روی نقشه
                    marker.setLatLng([p.lat, p.lng]);

                    // باز شدن پاپ‌آپ با اطلاعات جدید
                    marker.bindPopup(`
            <div>
               زمان: <b>${p.time}</b><br>
               سرعت: <b>${p.speed} km/h</b>
            </div>
        `).openPopup();

                    // حرکت دادن مرکز نقشه به همراه مارکر
                    map.panTo([p.lat, p.lng]);

                    // به‌روزرسانی اسلایدر و متن زمان
                    slider.value = index;
                    timeDisplay.innerText = p.time;
                }

                // تابع شروع پخش
                function playAnimation() {
                    if (isPlaying) return;
                    isPlaying = true;

                    // تغییر ظاهر دکمه به "توقف"
                    playBtn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>
            توقف
        `;

                    // تنظیم تایمر برای حرکت
                    animationInterval = setInterval(() => {
                        if (currentIndex >= points.length - 1) {
                            pauseAnimation(); // توقف در انتهای مسیر
                        } else {
                            currentIndex++;
                            updateAnimation(currentIndex);
                        }
                    }, playbackSpeed);
                }

                // تابع توقف پخش

                function pauseAnimation() {
                    isPlaying = false;
                    clearInterval(animationInterval);

                    // تغییر ظاهر دکمه به "پخش"
                    playBtn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
            پخش
        `;
                }

                // مدیریت کلیک دکمه پخش/توقف
                function togglePlay() {
                    if (isPlaying) {
                        pauseAnimation();
                    } else {
                        // اگر در انتهای مسیر است، از اول شروع کن
                        if (currentIndex >= points.length - 1) {
                            currentIndex = 0;
                        }
                        playAnimation();
                    }
                }

                // رویدادها (Events)
                playBtn.addEventListener("click", togglePlay);

                // وقتی اسلایدر را جابجا می‌کنیم
                slider.addEventListener("input", (e) => {
                    pauseAnimation(); // پخش را متوقف کن
                    currentIndex = parseInt(e.target.value); // ایندکس را از اسلایدر بگیر
                    updateAnimation(currentIndex); // مارکر را ببر
                });

                // تغییر سرعت پخش
                speedBtn.addEventListener("click", () => {
                    if (playbackSpeed === 1000) {
                        playbackSpeed = 500; // ۲ برابر سریعتر
                        speedBtn.innerText = "۲x";
                    } else if (playbackSpeed === 500) {
                        playbackSpeed = 200; // ۵ برابر سریعتر
                        speedBtn.innerText = "۵x";
                    } else {
                        playbackSpeed = 1000; // سرعت عادی
                        speedBtn.innerText = "۱x";
                    }


                    if (isPlaying) {
                        clearInterval(animationInterval);
                        animationInterval = setInterval(() => {
                            if (currentIndex >= points.length - 1) {
                                pauseAnimation();
                            } else {
                                currentIndex++;
                                updateAnimation(currentIndex);
                            }
                        }, playbackSpeed);
                    }
                });

                // تنظیمات اولیه اسلایدر
                slider.max = points.length - 1;
                updateAnimation(0); // نمایش اولین نقطه

            </script>


    @endpush

    <div class="bg-gray-100 p-4">


    <div   style="border: 5px solid #c0c5c1;" class="  bg-white rounded-xl shadow p-4 flex justify-between mb-4">
        <div class="flex items-center gap-2">

        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path fill="currentColor" d="M15 6a2 2 0 0 0-1.01 3.727L10.467 15H10v-1.501c0-.28-.22-.499-.5-.499s-.5.22-.5.499V15H5c-1.076 0-2.068.528-2.772 1.237C1.523 16.947 1 17.945 1 19.03v5.974A3.003 3.003 0 0 0 3.998 28h.354a3.5 3.5 0 0 0 6.336 0h9.56A5.5 5.5 0 0 0 29 21.347v-2.911q.001-.226-.025-.436h.536a.5.5 0 1 0 0-1h-.814a3.5 3.5 0 0 0-.832-1.141a3.7 3.7 0 0 0-.864-.592V8a2 2 0 0 0-2-2zm12 12.436v1.174A5.5 5.5 0 0 0 19.204 26h-6.192v-.473l-.002-.002v-.015a4.5 4.5 0 0 0-4.5-4.5H6.02a.5.5 0 0 0 0 1h2.49a3.5 3.5 0 0 1 3.5 3.456l-.006.007V26h-1.02a3.5 3.5 0 0 0-6.927 0h-.059C3.451 26 3 25.55 3 25.004V24h.507c.276 0 .493-.23.493-.5c0-.28-.217-.5-.493-.5H3v-1h.507c.276 0 .493-.23.493-.5c0-.28-.217-.5-.493-.5H3v-1h.507c.276 0 .493-.22.493-.5s-.217-.5-.493-.5H3q.002-.07.01-.14c.05-.402.27-.844.637-1.214C4.068 17.222 4.576 17 5 17h18.99A6.99 6.99 0 0 0 17 24a.5.5 0 0 0 1 0c0-3.315 2.677-6 5.99-6h2.943q.066.207.067.436m-.003 5.93L27 24.5a2.5 2.5 0 1 1-.003-.133M8.915 26q.084.236.085.5a1.5 1.5 0 1 1-.085-.5m3.288-10l4.68-7H17v7zM18 16V9h6v7z"/></svg>
        <h1 class="font-bold text-lg">ردیاب تراکتور </h1>
    </div>
        <span id="engineBadge"
              class="px-3 py-1 rounded-full bg-red-100 text-red-700">
        موتور خاموش
  </span>
    </div>

    <!-- نقشه -->
    <div id="map" class="rounded-xl shadow h-[50vh] mb-4 relative">
        <!-- انیمیشن  -->
        <div class="absolute bottom-0 left-0  bg-white/90 backdrop-blur rounded-lg shadow-lg p-4 z-[1000]  w-full  border border-gray-200">
            <div class="flex flex-col gap-2">
            <div class="flex justify-between items-center text-sm text-gray-600 font-bold">
                    <span>شروع مسیر</span>
                    <span id="currentTimeDisplay">---</span>
                    <span>پایان مسیر</span>
                </div>


                <!-- اسلایدر زمان -->
                <input type="range" id="timelineSlider" min="0" max="10" value="0" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">

                <div class="flex justify-between items-center mt-2">
                    <!-- دکمه پخش/توقف -->
                    <button id="playBtn" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                        <span>پخش</span>
                    </button>

                    <div class="flex items-center gap-2">
                        <button type="button" id="datePickerBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition shadow flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <span id="btnText">انتخاب تاریخ</span>
                        </button>


                        <button id="speedBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-2 rounded-lg font-bold transition">
                            ۱x
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>


        <!-- باکس ها پایین نقشه  -->
        

        <div id="infoBox" class="bg-white p-4 rounded-xl shadow w-full  mx-auto gap-4 font-sans text-sm  grid grid-cols-2 lg:grid-cols-4 border-2 border-gray-300">


            <div  style="background-color: #aeb5b133;border: 5px dotted #4e514f;" class="text-center h-32 border border-gray-300 rounded-lg p-3 flex flex-col justify-center items-center">
               <b>مصرف سوخت</b><br>
                <span id="fuel">--- لیتر</span>
            </div>


            <div  style="background-color: #aeb5b133;border: 5px dotted #4e514f;" class="text-center h-32 border border-gray-300 rounded-lg p-3 flex flex-col justify-center items-center">
               <b>هشدار روغن</b><br>
                <span id="oil"> --- لیتر</span>
            </div>


            <div  style="background-color: #aeb5b133;border: 5px dotted #4e514f;" class="text-center h-32 border border-gray-300 rounded-lg p-3 flex flex-col justify-center items-center">
                 <b>ساعت کارکرد</b><br>
                <span id="hours">--- ساعت</span>
                <div class="w-full text-left pl-2 p-1" >
                    <button  style="background-color: #323433b8;" class="font-bold text-xs p-2 rounded-lg shadow text-white">صفرکردن</button>
                </div>
            </div>

            <div  style="background-color: #aeb5b133;border: 5px dotted #4e514f;" class="text-center h-32 border border-gray-300 rounded-lg p-3 flex flex-col justify-center items-center">
                 <b>سرعت تراکتور</b><br>
                <span id="hours">--- کیلومتر</span>

            </div>




        </div>



    </div>
</div>


    
</div>
