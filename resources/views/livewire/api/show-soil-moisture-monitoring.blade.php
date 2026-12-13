<div>
    {{-- پیام‌های بروزرسانی --}}
    @if (session()->has('soil_success'))
        <div class="p-3 mb-3 text-center text-green-700 bg-green-100 rounded-lg">
            {{ session('soil_success') }}
        </div>
    @endif

    @if (session()->has('soil_error'))
        <div class="p-3 mb-3 text-center text-red-700 bg-red-100 rounded-lg">
            {{ session('soil_error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">

        @forelse($soils as $soil)

            @php
                $Soilmoisture = $soil->GetLastSoilmOisture();

                $moistureValue = (
                    $Soilmoisture &&
                    is_numeric($Soilmoisture->value)
                )
                    ? max(0, min(100, (float) $Soilmoisture->value))
                    : 0;

                $tempValue = (
                    $Soilmoisture &&
                    is_numeric($Soilmoisture->temp)
                )
                    ? (float) $Soilmoisture->temp
                    : null;

                $tempPercent = $tempValue !== null
                    ? max(0, min(100, (($tempValue + 10) / 60) * 100))
                    : null;

                $lastUpdateMinutes = (
                    $Soilmoisture &&
                    $Soilmoisture->updated_at
                )
                    ? verta($Soilmoisture->updated_at)->diffMinutes()
                    : null;
            @endphp

            <div
                    wire:key="soil-card-{{ $soil->id }}"
                    class="shadow-lg border-2 border-blue-500 bg-white rounded-lg mt-2 overflow-hidden"
            >

                {{-- سربرگ کارت --}}
                <div class="flex items-center justify-between p-3 text-white bg-blue-600 rounded-t-lg">

                    <h3 class="text-lg md:text-xl font-bold flex-1 text-center">
                        پایش رطوبت خاک شماره
                        {{ $soil->serial_number ?? '--' }}
                    </h3>

                    <img
                            src="{{ url('img/logo_kav.png') }}"
                            width="40"
                            height="40"
                            class="mr-3 object-contain"
                            alt="لوگو"
                    >

                </div>

                <div class="p-3">

                    {{-- زمان آخرین بروزرسانی و دکمه بروزرسانی --}}
                    <div class="flex flex-col md:flex-row justify-between items-center gap-3 mb-4">

                        <div class="text-sm text-right font-bold update-text">

                            <span>بروزرسانی:</span>

                            <span style="direction:ltr;display:inline-block">
                                {{ $Soilmoisture && $Soilmoisture->updated_at
                                    ? verta($Soilmoisture->updated_at)->format('Y/m/d H:i')
                                    : '--' }}
                            </span>

                        </div>

                        <div class="text-center">

                            @if(
                                $lastUpdateMinutes !== null &&
                                $lastUpdateMinutes >= 0 &&
                                $lastUpdateMinutes <= 5
                            )

                                <p class="text-sm text-red-700 font-bold">

                                    اطلاعات به‌تازگی بروزرسانی شده است.

                                    {{ max(0, 5 - $lastUpdateMinutes) }}

                                    دقیقه تا بروزرسانی مجدد

                                </p>

                            @else

                                <form wire:submit.prevent="refreshSoil({{ $soil->id }})">

                                    <button
                                            type="submit"
                                            wire:loading.attr="disabled"
                                            wire:target="refreshSoil"
                                            style="
        background: linear-gradient(135deg, #2563eb, #4f46e5) !important;
        background-color: #2563eb !important;
        color: #ffffff !important;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
    "
                                    >
                                        {{-- آیکون بروزرسانی --}}
                                        <svg
                                                wire:loading.remove
                                                wire:target="refreshSoil"
                                                style="width:20px;height:20px;flex-shrink:0;"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2"
                                        >
                                            <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M4 4v5h5M20 20v-5h-5
               M5.64 18.36A8 8 0 0 0 19.07 15
               M18.36 5.64A8 8 0 0 0 4.93 9"
                                            />
                                        </svg>

                                        {{-- آیکون چرخان هنگام بروزرسانی --}}
                                        <span
                                                wire:loading
                                                wire:target="refreshSoil"
                                                class="animate-spin"
                                                style="display:none;"
                                        >
        ⟳
    </span>

                                        <span wire:loading.remove wire:target="refreshSoil">
        بروزرسانی
    </span>

                                        <span wire:loading wire:target="refreshSoil">
        در حال بروزرسانی...
    </span>
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                    {{-- محدوده رنگی پشت گیج‌ها --}}
                    <div
                            class="soil-gauges-stage rounded-lg p-2"
                            data-moisture="{{ $moistureValue }}"
                            data-temperature="{{ $tempValue !== null ? $tempValue : '' }}"
                            style="
                            background:linear-gradient(
                                135deg,
                                rgba(42,245,152,1),
                                rgba(0,158,253,1) 50%,
                                rgba(42,245,152,1)
                            );
                            box-shadow:
                                rgba(14,30,37,0.12) 0 2px 4px 0,
                                rgba(14,30,37,0.32) 0 2px 16px 0;
                        "
                    >

                        <div
                                class="bg-white rounded-lg p-3 w-full"
                                style="
                                box-shadow:
                                    rgb(204,219,232) 3px 3px 6px 0 inset,
                                    rgba(255,255,255,0.5) -3px -3px 6px 1px inset;
                            "
                        >

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">

                                {{-- ===================================== --}}
                                {{-- گیج دایره‌ای رطوبت خاک --}}
                                {{-- ===================================== --}}

                                <div class="w-full flex flex-col items-center justify-center">

                                    <div class="font-bold text-gray-700 text-center text-sm mb-3">
                                        رطوبت خاک
                                    </div>

                                    <div class="flex flex-wrap items-center justify-center gap-2">

                                        {{-- راهنمای رنگ‌ها --}}
                                        <div class="flex flex-col items-start gap-2">

                                            <div class="flex items-center gap-2">
                                                <span
                                                        class="w-3 h-3 rounded-full flex-shrink-0"
                                                        style="background:rgba(255,0,0,1)"
                                                ></span>
                                                <span class="text-xs font-bold">
                                                    نیاز آبی بسیار زیاد
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span
                                                        class="w-3 h-3 rounded-full flex-shrink-0"
                                                        style="background:rgba(255,0,0,.6)"
                                                ></span>
                                                <span class="text-xs font-bold">
                                                    نیاز آبی زیاد
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span
                                                        class="w-3 h-3 rounded-full flex-shrink-0"
                                                        style="background:rgba(255,100,100,.4)"
                                                ></span>
                                                <span class="text-xs font-bold">
                                                    نیاز آبی متوسط
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span
                                                        class="w-3 h-3 rounded-full flex-shrink-0"
                                                        style="background:rgba(100,100,255,.3)"
                                                ></span>
                                                <span class="text-xs font-bold">
                                                    نیاز آبی کم
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span
                                                        class="w-3 h-3 rounded-full flex-shrink-0"
                                                        style="background:rgba(0,0,255,.5)"
                                                ></span>
                                                <span class="text-xs font-bold">
                                                    نیاز آبی بسیار کم
                                                </span>
                                            </div>

                                        </div>

                                        {{-- Canvas گیج دایره‌ای --}}
                                        <canvas
                                                wire:ignore
                                                class="soil-radial-canvas"
                                                width="230"
                                                height="190"
                                                style="
                                                display:block;
                                                width:230px;
                                                height:190px;
                                                max-width:100%;
                                            "
                                                aria-label="گیج رطوبت خاک"
                                        ></canvas>

                                    </div>

                                    <div class="font-bold text-center text-sm mt-2">
                                        رطوبت:

                                        %{{ $Soilmoisture && is_numeric($Soilmoisture->value)
                                            ? $Soilmoisture->value
                                            : '--' }}
                                    </div>

                                </div>

                                {{-- ===================================== --}}
                                {{-- گیج خطی دمای خاک --}}
                                {{-- ===================================== --}}

                                <div class="w-full flex flex-col items-center justify-center">

                                    <div class="font-bold text-gray-700 text-center text-sm mb-3">
                                        دمای خاک
                                    </div>

                                    <canvas
                                            wire:ignore
                                            class="soil-linear-canvas"
                                            width="145"
                                            height="230"
                                            style="
                                            display:block;
                                            width:145px;
                                            height:230px;
                                            max-width:100%;
                                        "
                                            aria-label="گیج دمای خاک"
                                    ></canvas>

                                    <div class="font-bold text-center text-sm mt-2">
                                        دمای خاک:

                                        {{ $tempValue !== null ? $tempValue : '--' }}°C
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ===================================== --}}
                    {{-- دکمه‌های پایین کارت --}}
                    {{-- ===================================== --}}

{{--                    <div class="w-full flex flex-wrap gap-2 items-center justify-center mt-4">--}}

{{--                        <a--}}
{{--                                href="{{ route('nOwner.alert-sarmazadegi') }}"--}}
{{--                                class="button-25 inline-block"--}}
{{--                        >--}}
{{--                            هشدار سرمازدگی--}}
{{--                        </a>--}}

{{--                        <a--}}
{{--                                href="{{ route('nOwner.export') }}"--}}
{{--                                class="button-25 inline-block"--}}
{{--                                style="--}}
{{--                                background-color:initial;--}}
{{--                                background-image:linear-gradient(-180deg,#FF7E31,#E62C03);--}}
{{--                            "--}}
{{--                        >--}}
{{--                            <svg--}}
{{--                                    class="h-4 w-4 inline-block"--}}
{{--                                    xmlns="http://www.w3.org/2000/svg"--}}
{{--                                    width="1em"--}}
{{--                                    height="1em"--}}
{{--                                    viewBox="0 0 20 20"--}}
{{--                                    aria-hidden="true"--}}
{{--                            >--}}
{{--                                <path--}}
{{--                                        fill="currentColor"--}}
{{--                                        d="M9 6c0-1.6.8-3 2-4h-1c-3.9 0-7 .9-7 2c0 1 2.6 1.8 6 2m1 9c-3.9 0-7-.9-7-2v3c0 1.1 3.1 2 7 2s7-.9 7-2v-3c0 1.1-3.1 2-7 2m2.8-4.2c-.9.1-1.9.2-2.8.2c-3.9 0-7-.9-7-2v3c0 1.1 3.1 2 7 2s7-.9 7-2v-2c-.9.7-1.9 1-3 1c-.4 0-.8-.1-1.2-.2M10 10h1c-1-.7-1.7-1.8-1.9-3C5.7 6.9 3 6 3 5v3c0 1.1 3.1 2 7 2m4 0c2.2 0 4-1.8 4-4s-1.8-4-4-4s-4 1.8-4 4s1.8 4 4 4m0-7l3 3h-2v3h-2V6h-2z"--}}
{{--                                />--}}
{{--                            </svg>--}}

{{--                            دریافت گزارش--}}
{{--                        </a>--}}

{{--                        <a--}}
{{--                                href="{{ route('nOwner.alert-cold-demand') }}"--}}
{{--                                class="button-25 inline-block"--}}
{{--                                style="--}}
{{--                                background-color:initial;--}}
{{--                                background-image:radial-gradient(--}}
{{--                                    100% 100% at 100% 0,--}}
{{--                                    #5adaff 0,--}}
{{--                                    #5468ff 100%--}}
{{--                                );--}}
{{--                            "--}}
{{--                        >--}}
{{--                            هشدار رطوبت خاک--}}
{{--                        </a>--}}

{{--                    </div>--}}

                </div>

            </div>

        @empty

            <div class="col-span-full p-6 text-center text-gray-600 bg-white rounded-lg shadow">
                هیچ سنسور رطوبت خاکی برای نمایش وجود ندارد.
            </div>

        @endforelse

    </div>
</div>


{{-- ================================================ --}}
{{-- اسکریپت‌های فعلی پروژه --}}
{{-- ================================================ --}}

@push('scripts')

    <script src="{{ url('leaflet/leaflet.js') }}"></script>
    <script src="{{ url('leaflet/lottie-player.js') }}"></script>
    <script src="{{ url('swiper/package/swiper-bundle.min.js') }}"></script>

    <script src="{{ url('gauge/gauge.js') }}"></script>
    <script src="{{ url('gauge/gauge.min.js') }}"></script>

    <script>
        (function () {
            'use strict';

            /*
             * گیج‌ها مستقیماً روی Canvas ترسیم می‌شوند.
             * به RadialGauge و LinearGauge وابسته نیستند.
             */

            const moistureZones = [
                { from: 0,  to: 12,  color: 'rgba(255,0,0,1)' },
                { from: 12, to: 33,  color: 'rgba(255,0,0,.6)' },
                { from: 33, to: 50,  color: 'rgba(255,100,100,.4)' },
                { from: 50, to: 75,  color: 'rgba(100,100,255,.3)' },
                { from: 75, to: 100, color: 'rgba(0,0,255,.5)' }
            ];

            // =========================================
            // ترسیم گیج دایره‌ای رطوبت
            // =========================================

            function drawRadialGauge(canvas, value) {
                const ctx = canvas.getContext('2d');

                const w = canvas.width;
                const h = canvas.height;

                ctx.clearRect(0, 0, w, h);

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, w, h);

                const cx = w / 2;
                const cy = 91;
                const radius = 63;

                // شروع و پایان قوس
                const startAngle = 135 * Math.PI / 180;
                const sweepAngle = 270 * Math.PI / 180;

                function angleFor(v) {
                    return startAngle + (v / 100) * sweepAngle;
                }

                function point(r, angle) {
                    return {
                        x: cx + Math.cos(angle) * r,
                        y: cy + Math.sin(angle) * r
                    };
                }

                // نوارهای رنگی سطح رطوبت
                ctx.lineWidth = 11;
                ctx.lineCap = 'butt';

                moistureZones.forEach(function (zone) {
                    ctx.beginPath();
                    ctx.strokeStyle = zone.color;

                    ctx.arc(
                        cx,
                        cy,
                        radius,
                        angleFor(zone.from),
                        angleFor(zone.to),
                        false
                    );

                    ctx.stroke();
                });

                // درجه‌های اصلی و فرعی
                for (let v = 0; v <= 100; v += 2) {
                    const angle = angleFor(v);
                    const major = v % 10 === 0;

                    const outer = point(radius - 8, angle);

                    const inner = point(
                        major ? radius - 20 : radius - 13,
                        angle
                    );

                    ctx.beginPath();

                    ctx.strokeStyle = major ? '#555555' : '#999999';
                    ctx.lineWidth = major ? 1.4 : 0.7;

                    ctx.moveTo(outer.x, outer.y);
                    ctx.lineTo(inner.x, inner.y);

                    ctx.stroke();

                    // اعداد صفر تا صد
                    if (major) {
                        const p = point(radius - 31, angle);

                        ctx.fillStyle = '#333333';
                        ctx.font = '10px Arial';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        ctx.fillText(String(v), p.x, p.y);
                    }
                }

                // عنوان داخل گیج
                ctx.fillStyle = '#222222';
                ctx.font = 'bold 12px Arial';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                // ctx.fillText('رطوبت خاک', cx, 39);

                // عقربه
                const needleAngle = angleFor(value);

                const needleEnd = point(39, needleAngle);
                const needleBack = point(-7, needleAngle);

                ctx.save();

                ctx.shadowColor = 'rgba(0,0,0,.20)';
                ctx.shadowBlur = 2;

                ctx.beginPath();
                ctx.moveTo(needleBack.x, needleBack.y);
                ctx.lineTo(needleEnd.x, needleEnd.y);

                ctx.strokeStyle = 'rgba(200,50,50,.9)';
                ctx.lineWidth = 3;

                ctx.stroke();
                ctx.restore();

                // محور عقربه
                ctx.beginPath();
                ctx.arc(cx, cy, 6, 0, 2 * Math.PI);

                ctx.fillStyle = '#dedede';
                ctx.fill();

                ctx.beginPath();
                ctx.arc(cx, cy, 3, 0, 2 * Math.PI);

                ctx.fillStyle = '#b83232';
                ctx.fill();

                // مقدار عددی رطوبت
                ctx.fillStyle = '#111111';
                ctx.font = 'bold 16px Arial';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                const displayValue = Number(value)
                    .toFixed(1)
                    .replace(/\.0$/, '');

                ctx.fillText(displayValue + '%', cx, 151);
            }

            // =========================================
            // ترسیم گیج خطی دما
            // محدوده: منفی ۱۰ تا مثبت ۵۰ درجه
            // =========================================

            function drawLinearGauge(canvas, value) {
                const ctx = canvas.getContext('2d');

                const w = canvas.width;
                const h = canvas.height;

                ctx.clearRect(0, 0, w, h);

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, w, h);

                const minValue = -10;
                const maxValue = 50;

                const top = 31;
                const bottom = 191;

                const trackX = 80;
                const trackW = 18;
                const trackH = bottom - top;

                function yFor(v) {
                    return bottom -
                        ((v - minValue) / (maxValue - minValue)) * trackH;
                }

                // عنوان
                ctx.fillStyle = '#444444';
                ctx.font = 'bold 12px Arial';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                ctx.fillText('دمای خاک °C', w / 2, 14);

                // پس‌زمینه نوار
                ctx.fillStyle = '#f0f0f0';

                ctx.fillRect(
                    trackX,
                    top,
                    trackW,
                    trackH
                );

                ctx.strokeStyle = '#bfc4ca';
                ctx.lineWidth = 1;

                ctx.strokeRect(
                    trackX,
                    top,
                    trackW,
                    trackH
                );

                // نوار رنگی از مقدار منفی تا مثبت
                if (value !== null && Number.isFinite(value)) {
                    const clampedValue = Math.max(
                        minValue,
                        Math.min(maxValue, value)
                    );

                    const currentY = yFor(clampedValue);

                    const gradient = ctx.createLinearGradient(
                        0,
                        bottom,
                        0,
                        top
                    );

                    gradient.addColorStop(0, '#3b82f6');
                    gradient.addColorStop(0.5, '#22c55e');
                    gradient.addColorStop(1, '#ef4444');

                    ctx.fillStyle = gradient;

                    ctx.fillRect(
                        trackX + 2,
                        currentY,
                        trackW - 4,
                        bottom - currentY
                    );
                }

                // درجه‌بندی اصلی و فرعی
                for (let v = minValue; v <= maxValue; v += 2) {
                    const y = yFor(v);
                    const major = v % 10 === 0;

                    ctx.beginPath();

                    ctx.strokeStyle = major ? '#555555' : '#999999';
                    ctx.lineWidth = major ? 1.2 : 0.6;

                    ctx.moveTo(major ? 59 : 65, y);
                    ctx.lineTo(trackX, y);

                    ctx.stroke();

                    if (major) {
                        ctx.fillStyle = '#555555';
                        ctx.font = '11px Arial';
                        ctx.textAlign = 'right';
                        ctx.textBaseline = 'middle';

                        ctx.fillText(String(v), 53, y);
                    }
                }

                // نشانگر مقدار فعلی دما
                if (value !== null && Number.isFinite(value)) {
                    const clampedValue = Math.max(
                        minValue,
                        Math.min(maxValue, value)
                    );

                    const currentY = yFor(clampedValue);

                    ctx.beginPath();

                    ctx.strokeStyle = '#dc3545';
                    ctx.lineWidth = 3;

                    ctx.moveTo(56, currentY);
                    ctx.lineTo(trackX + trackW + 12, currentY);

                    ctx.stroke();

                    ctx.beginPath();

                    ctx.arc(
                        trackX + trackW / 2,
                        currentY,
                        3,
                        0,
                        2 * Math.PI
                    );

                    ctx.fillStyle = '#dc3545';
                    ctx.fill();
                } else {
                    ctx.fillStyle = '#666666';
                    ctx.font = 'bold 12px Arial';
                    ctx.textAlign = 'center';

                    ctx.fillText(
                        '--',
                        trackX + trackW / 2,
                        (top + bottom) / 2
                    );
                }
            }

            // =========================================
            // راه‌اندازی همه کارت‌ها
            // =========================================

            function renderAllGauges() {
                document
                    .querySelectorAll('.soil-gauges-stage')
                    .forEach(function (stage) {

                        const moistureCanvas = stage.querySelector(
                            '.soil-radial-canvas'
                        );

                        const temperatureCanvas = stage.querySelector(
                            '.soil-linear-canvas'
                        );

                        const rawMoisture = Number(stage.dataset.moisture);

                        const moisture = Number.isFinite(rawMoisture)
                            ? Math.max(0, Math.min(100, rawMoisture))
                            : 0;

                        const rawTemperature = stage.dataset.temperature;

                        const temperature = rawTemperature === ''
                            ? null
                            : Number(rawTemperature);

                        if (moistureCanvas) {
                            drawRadialGauge(
                                moistureCanvas,
                                moisture
                            );
                        }

                        if (temperatureCanvas) {
                            drawLinearGauge(
                                temperatureCanvas,
                                Number.isFinite(temperature)
                                    ? temperature
                                    : null
                            );
                        }
                    });
            }

            // جلوگیری از اجرای رندرهای تکراری در یک فریم
            let renderQueued = false;

            function scheduleRender() {
                if (renderQueued) {
                    return;
                }

                renderQueued = true;

                requestAnimationFrame(function () {
                    renderQueued = false;
                    renderAllGauges();
                });
            }

            // اجرای اولیه
            if (document.readyState === 'loading') {
                document.addEventListener(
                    'DOMContentLoaded',
                    scheduleRender
                );
            } else {
                scheduleRender();
            }

            // بروزرسانی گیج‌ها پس از تغییر DOM و تغییر داده‌های Livewire
            if (document.body) {
                const observer = new MutationObserver(function (mutations) {
                    const shouldRender = mutations.some(function (mutation) {
                        return (
                            mutation.type === 'childList' ||
                            mutation.attributeName === 'data-moisture' ||
                            mutation.attributeName === 'data-temperature'
                        );
                    });

                    if (shouldRender) {
                        scheduleRender();
                    }
                });

                observer.observe(document.body, {
                    subtree: true,
                    childList: true,
                    attributes: true,
                    attributeFilter: [
                        'data-moisture',
                        'data-temperature'
                    ]
                });
            }

            window.addEventListener('load', scheduleRender);

        })();
    </script>

@endpush