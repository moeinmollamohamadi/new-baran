<div>
    @push('head')
        <link rel="stylesheet" href="{{url('persianDatepicker/persian-datepicker.min.css')}}">
        {{--        <link rel="stylesheet" href="{{url('calendar/style.css')}}">--}}
        <link rel="stylesheet" href="{{url('calendar/plugins.css')}}">

        <style>
            .card {
                position: relative;
                display: -ms-flexbox;
                display: flex;
                -ms-flex-direction: column;
                flex-direction: column;
                min-width: 0;
                word-wrap: break-word;
                background-color: #fff;
                border: inherit !important;
                background-clip: border-box;
                border-radius: 7px;
                box-shadow: 0 4px 25px 0 rgba(168, 180, 208, 0.1);
            }

            .card-body {
                -ms-flex: 1 1 auto;
                flex: 1 1 auto;
                padding: 25px;
                margin: 0;
                position: relative;
            }

            .card-body {
                flex: 1 1 auto;
                padding: var(--bs-card-spacer-y) var(--bs-card-spacer-x);
                color: var(--bs-card-color);
            }

            .card {
                --bs-card-spacer-y: 1rem;
                --bs-card-spacer-x: 1rem;
                --bs-card-title-spacer-y: 0.5rem;
                --bs-card-border-width: 1px;
                --bs-card-border-radius: 0.375rem;
                --bs-card-inner-border-radius: calc(0.375rem - 1px);
                --bs-card-cap-padding-y: 0.5rem;
                --bs-card-cap-padding-x: 1rem;
                --bs-card-cap-bg: rgba(0, 0, 0, 0.03);
                --bs-card-bg: #fff;
                --bs-card-img-overlay-padding: 1rem;
                --bs-card-group-margin: 0.75rem;
                position: relative;
                display: flex;
                flex-direction: column;
                min-width: 0;
                word-wrap: break-word;
                background-color: var(--bs-card-bg);
                background-clip: border-box;
                border: var(--bs-card-border-width) solid var(--bs-card-border-color);
                border-radius: var(--bs-card-border-radius);
            }

            .cal1 .clndr .clndr-table .header-days .header-day {
                vertical-align: middle;
                text-align: center;
                color: #282f53;
                font-size: 14px;
                font-weight: 600;
            }

            .cal1 .clndr .clndr-table .header-days .header-day {
                border-inline-start: 1px solid #e9edf4;
                border-block-start: 1px solid #e9edf4;
                border-inline-end: 1px solid #e9edf4;
            }

            .cal1 .clndr .clndr-table tr .day.today,
            .cal1 .clndr .clndr-table tr .day.my-today {
                background: var(--primary-bg-color);
                color: #fff;
            }

            .cal1 .clndr .clndr-table tr .day.today:hover,
            .cal1 .clndr .clndr-table tr .day.my-today:hover {
                background: var(--primary-bg-color);
            }

            .cal1 .clndr .clndr-table tr .day {
                border-inline-start: 1px solid #e9edf4;
                border-block-start: 1px solid #e9edf4;
            }


            .cal1 .clndr .clndr-table tr .day.my-event {
                background: #fafafb !important;
            }

            .cal1 .clndr .clndr-table tr .day.event {
                background: #e0ffe0 !important;
            }

            .cal1 .clndr .clndr-table tr .day:last-child {
                border-inline-end: 1px solid #e9edf4;
            }

            /*.cal1 .clndr .clndr-table tr .day:hover {*/
            /*    background: #f6f6fb;*/
            /*}*/

            .cal1 .clndr .clndr-controls .clndr-control-button .clndr-previous-button,
            .cal1 .clndr .clndr-controls .clndr-control-button .clndr-next-button {
                color: #fff;
            }

            .fc-unthemed .fc-content,
            .fc-unthemed .fc-divider,
            .fc-unthemed .fc-list-heading td,
            .fc-unthemed .fc-list-view,
            .fc-unthemed .fc-popover,
            .fc-unthemed .fc-row,
            .fc-unthemed tbody,
            .fc-unthemed td,
            .fc-unthemed th,
            .fc-unthemed thead {
                border-color: #e9edf4;
            }

            .fc-event,
            .fc-event-dot {
                color: #e9edf4 !important;
            }

            .fc-unthemed .fc-divider,
            .fc-unthemed .fc-list-heading td,
            .fc-unthemed .fc-popover .fc-header {
                background: #e9edf4;
            }

            .fc-toolbar .fc-state-active,
            .fc-toolbar .ui-state-active {
                background: #b4b4b4;
            }

            .fc-today-button fc-button fc-state-default fc-corner-left fc-corner-right fc-state-disabled:focus {
                border: none !important;
                box-shadow: none !important;
            }

            .fc-unthemed .fc-list-item:hover td {
                background-color: #eeeeee;
            }

            .cal1 .clndr .clndr-table tr .empty:hover,
            .cal1 .clndr .clndr-table tr .adjacent-month:hover,
            .cal1 .clndr .clndr-table tr .my-empty:hover,
            .cal1 .clndr .clndr-table tr .my-adjacent-month:hover {
                background: #fff;
            }

            .error-page {
                position: relative;
            }

            .error-page .display-1 {
                font-size: 8.5rem;
                margin-block-start: 0px;
            }

            @media (max-width: 480px) {
                .cal1 .clndr .clndr-controls {
                    display: grid !important;
                }

                .cal1 .clndr .clndr-controls .month {
                    width: 100% !important;
                    text-align: start !important;
                }

                .cal1 .clndr .clndr-controls .clndr-control-button.rightalign {
                    text-align: start !important;
                }
            }

            .alert-inner--icon {
                display: inline-flex !important;
            }

            .card {
                position: relative;
                display: -ms-flexbox;
                display: flex;
                -ms-flex-direction: column;
                flex-direction: column;
                min-width: 0;
                word-wrap: break-word;
                background-color: #fff;
                border: inherit !important;
                background-clip: border-box;
                border-radius: 7px;
                box-shadow: 0 4px 25px 0 rgba(168, 180, 208, 0.1);
            }

            .cal1 .clndr .clndr-controls .clndr-control-button .clndr-next-button {
                color: #fff;
                background: var(--primary-bg-color);
                border-radius: 5px;
            }

            .cal1 .clndr .clndr-controls .clndr-control-button .clndr-previous-button {
                color: #fff;
                background: var(--primary-bg-color);
                border-radius: 5px;
            }

            .last-month {
                background: #fafafb !important
            }

            .next-month {
                background: #fafafb !important
            }

            .last-month {
                background: #fafafb !important
            }
        </style>

    @endpush
    @push('scripts')
        <script src="{{url('persianDatepicker/jquery-3.6.0.min.js')}}"></script>
        <script src="{{url('persianDatepicker/persian-date.min.js')}}"></script>
        <script src="{{url('persianDatepicker/persian-datepicker.min.js')}}"></script>

        <script src="{{url('calendar/underscore-min.js')}}"></script>
        <script src="{{url('calendar/moment.js')}}"></script>
        <script src="{{url('calendar/calendar.js')}}"></script>
        {{--            <script src="{{url('calendar/defaultcalendar.js')}}"></script>--}}


        <script>
            $(document).ready(function () {
                $('#date').pDatepicker({
                    inline: true,
                });
            });
        </script>
        <script>
            // Call this from the developer console and you can control both instances
            var calendars = {};

            $(function () {
                // console.info(
                //     'Welcome to the CLNDR demo. Click around on the calendars and' +
                //     'the console will log different events that fire.');

                // Assuming you've got the appropriate language files,
                // clndr will respect whatever moment's language is set to.
                moment.locale('fa');

                // Here's some magic to make sure the dates are happening this month.
                var thisMonth = moment().format('YYYY-MM');
                // Events to load into calendar

                var eventArray = [

                    {
                        title: 'نوبت آبیاری قعلی شما',
                        me: true,
                        endDate: '{{verta($abs[1]['DateAbfeli'])->format('Y-m-d')}}',
                        startDate: '{{verta($abs[1]['DateAbfeli'])->format('Y-m-d')}}',
                    },
                    {
                        title: 'نوبت آبیاری قبلی شما',
                        me: true,
                        endDate: '{{verta($abs[0]['DateAbGhabli'])->format('Y-m-d')}}',
                        startDate: '{{verta($abs[0]['DateAbGhabli'])->format('Y-m-d')}}',
                    },
                    {
                        title: 'نوبت آبیاری بعدی شما',
                        me: true,
                        endDate: '{{verta($abs[2]['DateAbBadi'])->format('Y-m-d')}}',
                        startDate: '{{verta($abs[2]['DateAbBadi'])->format('Y-m-d')}}',
                    },
                        @foreach($ab_oder_pices as $key => $ab_oder_pice)
                        @if($ab_oder_pice->date)
                            <?php
                            $title = 'نوبت آبیاری ';
                            $title .= $ab_oder_pice->getOwnerName();
                            ?>
                    {
                        title: '{{$title}}',
                        me: true,
                        endDate: '{{ verta($ab_oder_pice->date)->format('Y-m-d') }}',
                        startDate: '{{ verta($ab_oder_pice->date)->format('Y-m-d') }}',
                    },
                    @endif
                    @endforeach

                ];

                // The order of the click handlers is predictable. Direct click action
                // callbacks come first: click, nextMonth, previousMonth, nextYear,
                // previousYear, nextInterval, previousInterval, or today. Then
                // onMonthChange (if the month changed), inIntervalChange if the interval
                // has changed, and finally onYearChange (if the year changed).
                calendars.clndr1 = $('.cal1').clndr({
                    events: eventArray,
                    clickEvents: {
                        click: function (target) {
                            if (target.events[0])
                                console.log('رویداد', target.events[0].title);
                        },
                        // today: function () {
                        //     console.log('Cal-1 today');
                        // },
                        // nextMonth: function () {
                        //     console.log('Cal-1 next month');
                        // },
                        // previousMonth: function () {
                        //     console.log('Cal-1 previous month');
                        // },
                        // onMonthChange: function () {
                        //     console.log('Cal-1 month changed');
                        // },
                        // nextYear: function () {
                        //     console.log('Cal-1 next year');
                        // },
                        // previousYear: function () {
                        //     console.log('Cal-1 previous year');
                        // },
                        // onYearChange: function () {
                        //     console.log('Cal-1 year changed');
                        // },
                        // nextInterval: function () {
                        //     console.log('Cal-1 next interval');
                        // },
                        // previousInterval: function () {
                        //     console.log('Cal-1 previous interval');
                        // },
                        // onIntervalChange: function () {
                        //     console.log('Cal-1 interval changed');
                        // }
                    },
                    multiDayEvents: {
                        singleDay: 'date',
                        endDate: 'endDate',
                        startDate: 'startDate'
                    },
                    showAdjacentMonths: true,
                    adjacentDaysChangeMonth: false
                });


            });
        </script>
    @endpush


    <div class="container mx-auto">
        <div class="grid grid-cols-7 gap-4 my-10">
            <div class="md:col-span-3 col-span-7">
                <div class="p-3 bg-white">
                    <x-tailwind-list.list>


                        <x-tailwind-list.item class="bg-blue-100">
                            <x-slot name="rslot">
                            </x-slot>

                            <x-slot name="title">
                            </x-slot>

                            <p class="text-center text-blue-600">رویدادهای تقویم</p>

                        </x-tailwind-list.item>

                        <div class="w-full flex-shrink mb-2 ">

                            <div class="w-full text-right px-2 py-2  rounded-md bg-white ">

                                <div class="flex items-center">

                                    <div class="mx-0 flex-grow grid gap-1">

                                        <div class="flex justify-center">

                                            <div class=" mb-2">
                                                <svg class="w-12 h-12 mt-3 hidden md:block text-green-700"
                                                     xmlns="http://www.w3.org/2000/svg"
                                                     aria-hidden="true"
                                                     focusable="false" width="1em" height="1em"
                                                     style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 128 128">
                                                    <path d="M6.81 35.5v75.03c0 3.12 2.9 5.21 6.32 7.61c3.53 2.48 5.48 2.25 7.17 2.25l95.86.62c3.77 0 5.03-2.57 5.03-5.34V35.5H6.81z"
                                                          fill="#bdbdbd"/>
                                                    <linearGradient id="IconifyId-17b100df8ff-960185-4"
                                                                    gradientUnits="userSpaceOnUse" x1="117.05"
                                                                    y1="68.631" x2="117.05" y2="111.352">
                                                        <stop offset=".337" stop-color="#616161"/>
                                                        <stop offset="1" stop-color="#616161" stop-opacity="0"/>
                                                    </linearGradient>
                                                    <path opacity=".29" fill="url(#IconifyId-17b100df8ff-960185-4)"
                                                          d="M121.19 115.66l-8.28-8.51V35.5l8.28 5.02z"/>
                                                    <path d="M121.19 41.22l-6.46-4.05L104.62 14h5.44c9.65 0 11.13 5.57 11.13 7.47v19.75z"
                                                          fill="#c62828"/>
                                                    <path d="M9.75 36.33v72.13c0 2.7 2.19 4.88 4.88 4.88h94.85c2.7 0 5.22-2.01 5.22-4.71v-72.3H9.75z"
                                                          fill="#fafafa"/>
                                                    <path d="M114.73 37.17H6.81V18.55c0-2.51 2.57-4.55 5.75-4.55h96.59c3.19 0 5.77 2.05 5.75 4.58l-.17 18.59z"
                                                          fill="#f44336"/>
                                                    <path d="M103.71 116.62c-3.18.39-6.36.55-9.54.83c-3.18.2-6.36.38-9.54.49c-3.18.16-6.36.19-9.54.28l-9.54.09l-9.54-.09c-3.18-.09-6.36-.13-9.54-.28c-3.18-.11-6.36-.29-9.54-.49c-3.18-.28-6.36-.45-9.54-.83v-.2l38.15-.1l38.15.1v.2z"
                                                          fill="#757575"/>
                                                    <path fill="#b3e5fc"
                                                          d="M42.46 45.08V57.2h-26.3v49.25h52.15V94.18h38.74v-49.1z"/>
                                                    <ellipse cx="19.11" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M20.48 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S15.33 8.52 15.33 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M30.35 14c0-3.35-1.27-6.31-3.19-8.11c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.48z"
                                                          fill="#2f7889"/>
                                                    <ellipse cx="35.59" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M36.96 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S31.81 8.52 31.81 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M43.64 5.89c.02.06.57 1.49-.21 2.86C42.64 10.14 41 9.93 41 9.93c.81.9 1.35 2.4 1.35 4.07h4.49c0-3.35-1.28-6.31-3.2-8.11z"
                                                          fill="#2f7889"/>
                                                    <ellipse cx="52.06" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M53.44 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S48.29 8.52 48.29 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M60.11 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.51c.01-3.35-1.29-6.31-3.22-8.11z"
                                                          fill="#2f7889"/>
                                                    <g>
                                                        <ellipse cx="68.54" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M69.92 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S64.77 8.52 64.77 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.19-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M76.59 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.52c.01-3.35-1.3-6.31-3.23-8.11z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g>
                                                        <ellipse cx="85.02" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M86.39 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S81.24 8.52 81.24 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M93.07 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.54c0-3.35-1.33-6.31-3.25-8.11z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g>
                                                        <ellipse cx="101.5" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M102.87 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S97.72 8.52 97.72 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M112.8 14.18c-.15-4.02-1.45-6.6-3.26-8.28c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.21 2.4 1.21 4.07h1.53c1.27-.02 3.16.17 3.16.17z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g fill="none" stroke="#1e88e5" stroke-linecap="square"
                                                       stroke-miterlimit="10">
                                                        <path d="M16.66 45.12v61.33"/>
                                                        <path d="M29.57 45.12v61.33"/>
                                                        <path d="M42.48 45.12v61.33"/>
                                                        <path d="M55.4 45.12v61.33"/>
                                                        <path d="M68.31 45.12v61.33"/>
                                                        <path d="M81.22 45.12v61.33"/>
                                                        <path d="M94.14 45.12v61.33"/>
                                                        <path d="M107.05 45.12v61.33"/>
                                                        <g>
                                                            <path d="M16.66 106.45h90.39"/>
                                                            <path d="M16.66 94.18h90.39"/>
                                                            <path d="M16.66 81.92h90.39"/>
                                                            <path d="M16.66 69.65h90.39"/>
                                                            <path d="M16.66 57.39h90.39"/>
                                                            <path d="M16.66 45.12h90.39"/>
                                                        </g>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="48.12" r="1.26"/>
                                                        <circle cx="90.7" cy="48.12" r="1.26"/>
                                                        <circle cx="77.72" cy="48.12" r="1.26"/>
                                                        <circle cx="64.73" cy="48.12" r="1.26"/>
                                                        <circle cx="51.75" cy="48.12" r="1.26"/>
                                                        <circle cx="38.77" cy="48.12" r="1.26"/>
                                                        <circle cx="25.79" cy="48.12" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="60.39" r="1.26"/>
                                                        <circle cx="90.7" cy="60.39" r="1.26"/>
                                                        <circle cx="77.72" cy="60.39" r="1.26"/>
                                                        <circle cx="64.73" cy="60.39" r="1.26"/>
                                                        <circle cx="51.75" cy="60.39" r="1.26"/>
                                                        <circle cx="38.77" cy="60.39" r="1.26"/>
                                                        <circle cx="25.79" cy="60.39" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="72.65" r="1.26"/>
                                                        <circle cx="90.7" cy="72.65" r="1.26"/>
                                                        <circle cx="77.72" cy="72.65" r="1.26"/>
                                                        <circle cx="64.73" cy="72.65" r="1.26"/>
                                                        <circle cx="51.75" cy="72.65" r="1.26"/>
                                                        <circle cx="38.77" cy="72.65" r="1.26"/>
                                                        <circle cx="25.79" cy="72.65" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="97.18" r="1.26"/>
                                                        <circle cx="90.7" cy="97.18" r="1.26"/>
                                                        <circle cx="77.72" cy="97.18" r="1.26"/>
                                                        <circle cx="64.73" cy="97.18" r="1.26"/>
                                                        <circle cx="51.75" cy="97.18" r="1.26"/>
                                                        <circle cx="38.77" cy="97.18" r="1.26"/>
                                                        <circle cx="25.79" cy="97.18" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="84.92" r="1.26"/>
                                                        <circle cx="90.7" cy="84.92" r="1.26"/>
                                                        <circle cx="77.72" cy="84.92" r="1.26"/>
                                                        <circle cx="64.73" cy="84.92" r="1.26"/>
                                                        <circle cx="51.75" cy="84.92" r="1.26"/>
                                                        <circle cx="38.77" cy="84.92" r="1.26"/>
                                                        <circle cx="25.79" cy="84.92" r="1.26"/>
                                                    </g>
                                                    <rect x="0" y="0" width="128" height="128" fill="rgba(0, 0, 0, 0)"/>
                                                </svg>
                                            </div>

                                            <h3 class="w-full my-auto font-bold text-right">
                                                دوره آبیاری قبلی
                                            </h3>


                                        </div>
                                        <div class="text-xs">
                                            کشاورز محترم
                                            {{ \Illuminate\Support\Facades\Auth::user()->name }}

                                            زمان آبیاری قبلی شما در تاریخ
                                            وساعت
                                            <p style="direction: ltr;display: inline-block">{{verta($abs[0]['DateAbGhabli'])->formatDatetime()}}</p>
                                            بوده است.
                                        </div>


                                    </div>
                                </div>

                                <div class="w-full text-xs flex mt-2 flex-wrap items-center justify-right">


                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="pink">
                                        زمان:
                                        <p class="text-xs"
                                           style="direction: ltr;display: inline-block">{{verta($abs[0]['DateAbGhabli'])->formatDatetime()}}</p>
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="blue">
                                        قیمت :
                                        {{$this->HoleAtribPrint()['UnitPrice']}}
                                        تومان
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="yellow">
                                        مدت آبیاری:
                                        {{$abs[0]['SumHour']}}

                                        ساعت
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="red">
                                        حجم آبیاری:
                                        {{$abs[0]['SumHour']*3600*$this->HoleAtribPrint()['AbdehiParvaneh']}}
                                        لیتر
                                    </x-tailwind-badge.badge>


                                    <div class="w-full h-2 md:hidden"></div>


                                    {{--                                    <x-global.modal id="view-modal-2" class="w-auto sm:w-1/2 lg:w-1/3 m-4">--}}
                                    {{--                                        <div class="grid gap-4">--}}
                                    {{--                                            <h3 class="text-1xl font-bold">تایید فروش</h3>--}}
                                    {{--                                            <p>آیا نسبت به فروش این آب مطمئنید؟</p>--}}
                                    {{--                                            <div>--}}
                                    {{--                                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
                                    {{--                                                        @click="hideModal('view-modal-2')">انصراف--}}
                                    {{--                                                </button>--}}
                                    {{--                                                <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"--}}
                                    {{--                                                        @click="hideModal('view-modal-2')"--}}
                                    {{--                                                        wire:click="SellWater('{{$abs[0]['DateAbGhabli']}}')">فروش--}}
                                    {{--                                                </button>--}}
                                    {{--                                            </div>--}}
                                    {{--                                        </div>--}}
                                    {{--                                    </x-global.modal>--}}

                                    <div class="mr-auto flex-row-reverse">

                                    </div>
                                </div>

                            </div>
                            <hr>
                        </div>


                        <div class="w-full flex-shrink mb-2 ">

                            <div class="w-full text-right px-2 py-2  rounded-md bg-white ">

                                <div class="flex items-center">

                                    <div class="mx-0 flex-grow grid gap-1">

                                        <div class="flex justify-center">

                                            <div class=" mb-2">
                                                <svg class="w-12 h-12 mt-3 hidden md:block text-green-700"
                                                     xmlns="http://www.w3.org/2000/svg"
                                                     aria-hidden="true"
                                                     focusable="false" width="1em" height="1em"
                                                     style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 128 128">
                                                    <path d="M6.81 35.5v75.03c0 3.12 2.9 5.21 6.32 7.61c3.53 2.48 5.48 2.25 7.17 2.25l95.86.62c3.77 0 5.03-2.57 5.03-5.34V35.5H6.81z"
                                                          fill="#bdbdbd"/>
                                                    <linearGradient id="IconifyId-17b100df8ff-960185-4"
                                                                    gradientUnits="userSpaceOnUse" x1="117.05"
                                                                    y1="68.631" x2="117.05" y2="111.352">
                                                        <stop offset=".337" stop-color="#616161"/>
                                                        <stop offset="1" stop-color="#616161" stop-opacity="0"/>
                                                    </linearGradient>
                                                    <path opacity=".29" fill="url(#IconifyId-17b100df8ff-960185-4)"
                                                          d="M121.19 115.66l-8.28-8.51V35.5l8.28 5.02z"/>
                                                    <path d="M121.19 41.22l-6.46-4.05L104.62 14h5.44c9.65 0 11.13 5.57 11.13 7.47v19.75z"
                                                          fill="#c62828"/>
                                                    <path d="M9.75 36.33v72.13c0 2.7 2.19 4.88 4.88 4.88h94.85c2.7 0 5.22-2.01 5.22-4.71v-72.3H9.75z"
                                                          fill="#fafafa"/>
                                                    <path d="M114.73 37.17H6.81V18.55c0-2.51 2.57-4.55 5.75-4.55h96.59c3.19 0 5.77 2.05 5.75 4.58l-.17 18.59z"
                                                          fill="#f44336"/>
                                                    <path d="M103.71 116.62c-3.18.39-6.36.55-9.54.83c-3.18.2-6.36.38-9.54.49c-3.18.16-6.36.19-9.54.28l-9.54.09l-9.54-.09c-3.18-.09-6.36-.13-9.54-.28c-3.18-.11-6.36-.29-9.54-.49c-3.18-.28-6.36-.45-9.54-.83v-.2l38.15-.1l38.15.1v.2z"
                                                          fill="#757575"/>
                                                    <path fill="#b3e5fc"
                                                          d="M42.46 45.08V57.2h-26.3v49.25h52.15V94.18h38.74v-49.1z"/>
                                                    <ellipse cx="19.11" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M20.48 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S15.33 8.52 15.33 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M30.35 14c0-3.35-1.27-6.31-3.19-8.11c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.48z"
                                                          fill="#2f7889"/>
                                                    <ellipse cx="35.59" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M36.96 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S31.81 8.52 31.81 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M43.64 5.89c.02.06.57 1.49-.21 2.86C42.64 10.14 41 9.93 41 9.93c.81.9 1.35 2.4 1.35 4.07h4.49c0-3.35-1.28-6.31-3.2-8.11z"
                                                          fill="#2f7889"/>
                                                    <ellipse cx="52.06" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M53.44 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S48.29 8.52 48.29 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M60.11 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.51c.01-3.35-1.29-6.31-3.22-8.11z"
                                                          fill="#2f7889"/>
                                                    <g>
                                                        <ellipse cx="68.54" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M69.92 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S64.77 8.52 64.77 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.19-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M76.59 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.52c.01-3.35-1.3-6.31-3.23-8.11z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g>
                                                        <ellipse cx="85.02" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M86.39 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S81.24 8.52 81.24 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M93.07 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.54c0-3.35-1.33-6.31-3.25-8.11z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g>
                                                        <ellipse cx="101.5" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M102.87 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S97.72 8.52 97.72 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M112.8 14.18c-.15-4.02-1.45-6.6-3.26-8.28c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.21 2.4 1.21 4.07h1.53c1.27-.02 3.16.17 3.16.17z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g fill="none" stroke="#1e88e5" stroke-linecap="square"
                                                       stroke-miterlimit="10">
                                                        <path d="M16.66 45.12v61.33"/>
                                                        <path d="M29.57 45.12v61.33"/>
                                                        <path d="M42.48 45.12v61.33"/>
                                                        <path d="M55.4 45.12v61.33"/>
                                                        <path d="M68.31 45.12v61.33"/>
                                                        <path d="M81.22 45.12v61.33"/>
                                                        <path d="M94.14 45.12v61.33"/>
                                                        <path d="M107.05 45.12v61.33"/>
                                                        <g>
                                                            <path d="M16.66 106.45h90.39"/>
                                                            <path d="M16.66 94.18h90.39"/>
                                                            <path d="M16.66 81.92h90.39"/>
                                                            <path d="M16.66 69.65h90.39"/>
                                                            <path d="M16.66 57.39h90.39"/>
                                                            <path d="M16.66 45.12h90.39"/>
                                                        </g>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="48.12" r="1.26"/>
                                                        <circle cx="90.7" cy="48.12" r="1.26"/>
                                                        <circle cx="77.72" cy="48.12" r="1.26"/>
                                                        <circle cx="64.73" cy="48.12" r="1.26"/>
                                                        <circle cx="51.75" cy="48.12" r="1.26"/>
                                                        <circle cx="38.77" cy="48.12" r="1.26"/>
                                                        <circle cx="25.79" cy="48.12" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="60.39" r="1.26"/>
                                                        <circle cx="90.7" cy="60.39" r="1.26"/>
                                                        <circle cx="77.72" cy="60.39" r="1.26"/>
                                                        <circle cx="64.73" cy="60.39" r="1.26"/>
                                                        <circle cx="51.75" cy="60.39" r="1.26"/>
                                                        <circle cx="38.77" cy="60.39" r="1.26"/>
                                                        <circle cx="25.79" cy="60.39" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="72.65" r="1.26"/>
                                                        <circle cx="90.7" cy="72.65" r="1.26"/>
                                                        <circle cx="77.72" cy="72.65" r="1.26"/>
                                                        <circle cx="64.73" cy="72.65" r="1.26"/>
                                                        <circle cx="51.75" cy="72.65" r="1.26"/>
                                                        <circle cx="38.77" cy="72.65" r="1.26"/>
                                                        <circle cx="25.79" cy="72.65" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="97.18" r="1.26"/>
                                                        <circle cx="90.7" cy="97.18" r="1.26"/>
                                                        <circle cx="77.72" cy="97.18" r="1.26"/>
                                                        <circle cx="64.73" cy="97.18" r="1.26"/>
                                                        <circle cx="51.75" cy="97.18" r="1.26"/>
                                                        <circle cx="38.77" cy="97.18" r="1.26"/>
                                                        <circle cx="25.79" cy="97.18" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="84.92" r="1.26"/>
                                                        <circle cx="90.7" cy="84.92" r="1.26"/>
                                                        <circle cx="77.72" cy="84.92" r="1.26"/>
                                                        <circle cx="64.73" cy="84.92" r="1.26"/>
                                                        <circle cx="51.75" cy="84.92" r="1.26"/>
                                                        <circle cx="38.77" cy="84.92" r="1.26"/>
                                                        <circle cx="25.79" cy="84.92" r="1.26"/>
                                                    </g>
                                                    <rect x="0" y="0" width="128" height="128" fill="rgba(0, 0, 0, 0)"/>
                                                </svg>
                                            </div>

                                            <h3 class="w-full my-auto font-bold text-right">
                                                دوره آبیاری فعلی
                                            </h3>


                                        </div>
                                        <div class="text-xs">
                                            کشاورز محترم
                                            {{ \Illuminate\Support\Facades\Auth::user()->name }}

                                            زمان آبیاری فعلی شما در تاریخ
                                            وساعت
                                            <p style="direction: ltr;display: inline-block">{{verta($abs[1]['DateAbfeli'])->formatDatetime()}}</p>
                                            میباشد.
                                        </div>


                                    </div>
                                </div>

                                <div class="w-full text-xs flex mt-2 flex-wrap items-center justify-right">


                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="pink">
                                        زمان:
                                        <p class="text-xs"
                                           style="direction: ltr;display: inline-block">{{verta($abs[1]['DateAbfeli'])->formatDatetime()}}</p>
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="blue">
                                        قیمت :
                                        {{$this->HoleAtribPrint()['UnitPrice']}}
                                        تومان
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="yellow">
                                        مدت آبیاری:
                                        {{$abs[1]['SumHour']}}
                                        ساعت
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="red">
                                        حجم آبیاری:
                                        {{$abs[1]['SumHour']*3600*$this->HoleAtribPrint()['AbdehiParvaneh']}}
                                        لیتر
                                    </x-tailwind-badge.badge>


                                    <div class="w-full h-2 md:hidden"></div>


                                    <x-global.modal id="view-modal-1" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                                        <div class="grid gap-4">
                                            <h3 class="text-1xl font-bold">تایید فروش</h3>
                                            <p>آیا نسبت به فروش این آب مطمئنید؟</p>
                                            <div>
                                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                        @click="hideModal('view-modal-1')">انصراف
                                                </button>
                                                <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                        @click="hideModal('view-modal-1')"
                                                        wire:click="SellWater('{{$abs[1]['DateAbfeli']}}')">فروش
                                                </button>
                                            </div>
                                        </div>
                                    </x-global.modal>

                                    <div class="mr-auto flex-row-reverse">

                                        <button
                                                class="inline-flex items-center justify-center border border-green-600 bg-green-600 rounded-md font-bold text-sm text-green-100 uppercase shadow-lg   transition ease-in-out duration-150 py-1 px-2 mr-auto"
                                                x-on:click="showModal('view-modal-1')"
                                        >
                                            میفروشم
                                        </button>
                                        {{--                                            <x-tailwind-btn.btn--}}
                                        {{--                                                color="green"--}}
                                        {{--                                                x-on:click="showModal('view-modal-1')"--}}
                                        {{--                                                class="p-1 mr-auto">--}}
                                        {{--                                                میفروشم--}}
                                        {{--                                            </x-tailwind-btn.btn>--}}

                                    </div>
                                </div>

                            </div>
                            <hr>
                        </div>

                        <div class="w-full flex-shrink mb-2 ">

                            <div class="w-full text-right px-2 py-2  rounded-md bg-white ">

                                <div class="flex items-center">

                                    <div class="mx-0 flex-grow grid gap-1">

                                        <div class="flex justify-center">

                                            <div class=" mb-2">
                                                <svg class="w-12 h-12 mt-3 hidden md:block text-green-700"
                                                     xmlns="http://www.w3.org/2000/svg"
                                                     aria-hidden="true"
                                                     focusable="false" width="1em" height="1em"
                                                     style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 128 128">
                                                    <path d="M6.81 35.5v75.03c0 3.12 2.9 5.21 6.32 7.61c3.53 2.48 5.48 2.25 7.17 2.25l95.86.62c3.77 0 5.03-2.57 5.03-5.34V35.5H6.81z"
                                                          fill="#bdbdbd"/>
                                                    <linearGradient id="IconifyId-17b100df8ff-960185-4"
                                                                    gradientUnits="userSpaceOnUse" x1="117.05"
                                                                    y1="68.631" x2="117.05" y2="111.352">
                                                        <stop offset=".337" stop-color="#616161"/>
                                                        <stop offset="1" stop-color="#616161" stop-opacity="0"/>
                                                    </linearGradient>
                                                    <path opacity=".29" fill="url(#IconifyId-17b100df8ff-960185-4)"
                                                          d="M121.19 115.66l-8.28-8.51V35.5l8.28 5.02z"/>
                                                    <path d="M121.19 41.22l-6.46-4.05L104.62 14h5.44c9.65 0 11.13 5.57 11.13 7.47v19.75z"
                                                          fill="#c62828"/>
                                                    <path d="M9.75 36.33v72.13c0 2.7 2.19 4.88 4.88 4.88h94.85c2.7 0 5.22-2.01 5.22-4.71v-72.3H9.75z"
                                                          fill="#fafafa"/>
                                                    <path d="M114.73 37.17H6.81V18.55c0-2.51 2.57-4.55 5.75-4.55h96.59c3.19 0 5.77 2.05 5.75 4.58l-.17 18.59z"
                                                          fill="#f44336"/>
                                                    <path d="M103.71 116.62c-3.18.39-6.36.55-9.54.83c-3.18.2-6.36.38-9.54.49c-3.18.16-6.36.19-9.54.28l-9.54.09l-9.54-.09c-3.18-.09-6.36-.13-9.54-.28c-3.18-.11-6.36-.29-9.54-.49c-3.18-.28-6.36-.45-9.54-.83v-.2l38.15-.1l38.15.1v.2z"
                                                          fill="#757575"/>
                                                    <path fill="#b3e5fc"
                                                          d="M42.46 45.08V57.2h-26.3v49.25h52.15V94.18h38.74v-49.1z"/>
                                                    <ellipse cx="19.11" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M20.48 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S15.33 8.52 15.33 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M30.35 14c0-3.35-1.27-6.31-3.19-8.11c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.48z"
                                                          fill="#2f7889"/>
                                                    <ellipse cx="35.59" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M36.96 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S31.81 8.52 31.81 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M43.64 5.89c.02.06.57 1.49-.21 2.86C42.64 10.14 41 9.93 41 9.93c.81.9 1.35 2.4 1.35 4.07h4.49c0-3.35-1.28-6.31-3.2-8.11z"
                                                          fill="#2f7889"/>
                                                    <ellipse cx="52.06" cy="19.8" rx="2.96" ry="3.3" fill="#af1e1e"/>
                                                    <path d="M53.44 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S48.29 8.52 48.29 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                          fill="#94d1e0"/>
                                                    <path d="M60.11 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.51c.01-3.35-1.29-6.31-3.22-8.11z"
                                                          fill="#2f7889"/>
                                                    <g>
                                                        <ellipse cx="68.54" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M69.92 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S64.77 8.52 64.77 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.19-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M76.59 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.52c.01-3.35-1.3-6.31-3.23-8.11z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g>
                                                        <ellipse cx="85.02" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M86.39 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93s3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S81.24 8.52 81.24 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M93.07 5.89c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.35 2.4 1.35 4.07h4.54c0-3.35-1.33-6.31-3.25-8.11z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g>
                                                        <ellipse cx="101.5" cy="19.8" rx="2.96" ry="3.3"
                                                                 fill="#af1e1e"/>
                                                        <path d="M102.87 17.08c-.41-.86-.69-1.93-.69-3.08c0-2.67 1.39-4.93 3.04-4.93c1.65 0 3.04 2.26 3.04 4.93h4.48c0-5.47-3.37-9.93-7.51-9.93S97.72 8.52 97.72 14c0 1.95.43 3.76 1.16 5.3c.67 1.39 2.1 2.01 3.37 1.34c1.06-.58 1.2-2.36.62-3.56z"
                                                              fill="#94d1e0"/>
                                                        <path d="M112.8 14.18c-.15-4.02-1.45-6.6-3.26-8.28c.02.06.57 1.49-.21 2.86c-.79 1.4-2.43 1.18-2.43 1.18c.81.9 1.21 2.4 1.21 4.07h1.53c1.27-.02 3.16.17 3.16.17z"
                                                              fill="#2f7889"/>
                                                    </g>
                                                    <g fill="none" stroke="#1e88e5" stroke-linecap="square"
                                                       stroke-miterlimit="10">
                                                        <path d="M16.66 45.12v61.33"/>
                                                        <path d="M29.57 45.12v61.33"/>
                                                        <path d="M42.48 45.12v61.33"/>
                                                        <path d="M55.4 45.12v61.33"/>
                                                        <path d="M68.31 45.12v61.33"/>
                                                        <path d="M81.22 45.12v61.33"/>
                                                        <path d="M94.14 45.12v61.33"/>
                                                        <path d="M107.05 45.12v61.33"/>
                                                        <g>
                                                            <path d="M16.66 106.45h90.39"/>
                                                            <path d="M16.66 94.18h90.39"/>
                                                            <path d="M16.66 81.92h90.39"/>
                                                            <path d="M16.66 69.65h90.39"/>
                                                            <path d="M16.66 57.39h90.39"/>
                                                            <path d="M16.66 45.12h90.39"/>
                                                        </g>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="48.12" r="1.26"/>
                                                        <circle cx="90.7" cy="48.12" r="1.26"/>
                                                        <circle cx="77.72" cy="48.12" r="1.26"/>
                                                        <circle cx="64.73" cy="48.12" r="1.26"/>
                                                        <circle cx="51.75" cy="48.12" r="1.26"/>
                                                        <circle cx="38.77" cy="48.12" r="1.26"/>
                                                        <circle cx="25.79" cy="48.12" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="60.39" r="1.26"/>
                                                        <circle cx="90.7" cy="60.39" r="1.26"/>
                                                        <circle cx="77.72" cy="60.39" r="1.26"/>
                                                        <circle cx="64.73" cy="60.39" r="1.26"/>
                                                        <circle cx="51.75" cy="60.39" r="1.26"/>
                                                        <circle cx="38.77" cy="60.39" r="1.26"/>
                                                        <circle cx="25.79" cy="60.39" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="72.65" r="1.26"/>
                                                        <circle cx="90.7" cy="72.65" r="1.26"/>
                                                        <circle cx="77.72" cy="72.65" r="1.26"/>
                                                        <circle cx="64.73" cy="72.65" r="1.26"/>
                                                        <circle cx="51.75" cy="72.65" r="1.26"/>
                                                        <circle cx="38.77" cy="72.65" r="1.26"/>
                                                        <circle cx="25.79" cy="72.65" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="97.18" r="1.26"/>
                                                        <circle cx="90.7" cy="97.18" r="1.26"/>
                                                        <circle cx="77.72" cy="97.18" r="1.26"/>
                                                        <circle cx="64.73" cy="97.18" r="1.26"/>
                                                        <circle cx="51.75" cy="97.18" r="1.26"/>
                                                        <circle cx="38.77" cy="97.18" r="1.26"/>
                                                        <circle cx="25.79" cy="97.18" r="1.26"/>
                                                    </g>
                                                    <g fill="#1e88e5">
                                                        <circle cx="103.68" cy="84.92" r="1.26"/>
                                                        <circle cx="90.7" cy="84.92" r="1.26"/>
                                                        <circle cx="77.72" cy="84.92" r="1.26"/>
                                                        <circle cx="64.73" cy="84.92" r="1.26"/>
                                                        <circle cx="51.75" cy="84.92" r="1.26"/>
                                                        <circle cx="38.77" cy="84.92" r="1.26"/>
                                                        <circle cx="25.79" cy="84.92" r="1.26"/>
                                                    </g>
                                                    <rect x="0" y="0" width="128" height="128" fill="rgba(0, 0, 0, 0)"/>
                                                </svg>
                                            </div>

                                            <h3 class="w-full my-auto font-bold text-right">
                                                دوره آبیاری بعدی
                                            </h3>


                                        </div>
                                        <div class="text-xs">
                                            کشاورز محترم
                                            {{ \Illuminate\Support\Facades\Auth::user()->name }}

                                            دوره دوم آبیاری شما در تاریخ
                                            وساعت
                                            <p style="direction: ltr;display: inline-block">{{verta($abs[2]['DateAbBadi'])->formatDatetime()}}</p>
                                            میباشد.
                                        </div>


                                    </div>
                                </div>

                                <div class="w-full text-xs flex mt-2 flex-wrap items-center justify-right">


                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="pink">
                                        زمان:
                                        <p class="text-xs"
                                           style="direction: ltr;display: inline-block">{{verta($abs[2]['DateAbBadi'])->formatDatetime()}}</p>

                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="blue">
                                        قیمت :
                                        {{$this->HoleAtribPrint()['UnitPrice']}}
                                        تومان
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="yellow">
                                        مدت آبیاری:
                                        {{$abs[2]['SumHour']}}
                                        ساعت
                                    </x-tailwind-badge.badge>
                                    <x-tailwind-badge.badge class="m-1 p-1 text-xs" color="red">
                                        حجم آبیاری:
                                        {{$abs[2]['SumHour']*3600*$this->HoleAtribPrint()['AbdehiParvaneh']}}
                                        لیتر
                                    </x-tailwind-badge.badge>


                                    <div class="w-full h-2 md:hidden"></div>


                                    <x-global.modal id="view-modal-2" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                                        <div class="grid gap-4">
                                            <h3 class="text-1xl font-bold">تایید فروش</h3>
                                            <p>آیا نسبت به فروش این آب مطمئنید؟</p>
                                            <div>
                                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                        @click="hideModal('view-modal-2')">انصراف
                                                </button>
                                                <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                        @click="hideModal('view-modal-2')"
                                                        wire:click="SellWater('{{$abs[2]['DateAbBadi']}}')">فروش
                                                </button>
                                            </div>
                                        </div>
                                    </x-global.modal>

                                    <div class="mr-auto flex-row-reverse">
                                        <button
                                                class="inline-flex items-center justify-center border border-green-600 bg-green-600 rounded-md font-bold text-sm text-green-100 uppercase shadow-lg   transition ease-in-out duration-150 py-1 px-2 mr-auto"
                                                x-on:click="showModal('view-modal-2')"
                                        >
                                            میفروشم
                                        </button>


                                        {{--                                            <x-tailwind-btn.btn--}}
                                        {{--                                                color="green"--}}
                                        {{--                                                x-on:click="showModal('view-modal-2')"--}}
                                        {{--                                                class="p-1 mr-auto">--}}
                                        {{--                                                میفروشم--}}
                                        {{--                                            </x-tailwind-btn.btn>--}}

                                    </div>
                                </div>

                            </div>
                        </div>

                    </x-tailwind-list.list>
                </div>
            </div>

            <div class="md:col-span-4 col-span-7">
                {{--                    <div class="col-span-6 sm:col-span-4">--}}
                {{--                        <x-input-date-event date="2022/07/23" event="" />--}}
                {{--                    </div>--}}

                {{--                    <div data-date="{{$abs[1]['DateAbfeli']}}" id="date" class="w-100 "></div>--}}
                <div class="">
                    <div class="card ">
                        <div class="card-body">
                            <div class="cal1"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
