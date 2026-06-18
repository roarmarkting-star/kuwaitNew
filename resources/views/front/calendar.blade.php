@extends('front.layouts.master')
@section('front_content')

    <section class="newpage calendar-page">
        <div class="container">
            <div class="newpage__head">
                <h1 class="title">التقويم</h1>
                <p>تقويم الفعاليات والمناسبات</p>
            </div>
            <!-- End head -->

            <div class="calendar-card">
                <div class="calendar-head">
                    <button class="cal-nav" aria-label="السابق">&#8250;</button>
                    <span class="cal-month">مايو 2024</span>
                    <button class="cal-nav" aria-label="التالي">&#8249;</button>
                </div>

                <div class="calendar-grid calendar-weekdays">
                    @foreach (['أحد','إثنين','ثلاثاء','أربعاء','خميس','جمعة','سبت'] as $wd)
                        <span class="cal-weekday">{{ $wd }}</span>
                    @endforeach
                </div>

                @php
                    // May 2024 starts on Wednesday (index 3, week starting Sunday); 31 days.
                    $startOffset = 3; $daysInMonth = 31; $activeDay = 23;
                @endphp
                <div class="calendar-grid calendar-days">
                    @for ($i = 0; $i < $startOffset; $i++)
                        <span class="cal-day empty"></span>
                    @endfor
                    @for ($d = 1; $d <= $daysInMonth; $d++)
                        <span class="cal-day {{ $d == $activeDay ? 'active' : '' }}">{{ $d }}</span>
                    @endfor
                </div>
            </div>
            <!-- End calendar-card -->

            <h2 class="calendar-events-title">الأحداث في 23 مايو 2024</h2>

            @php
                $dayEvents = [
                    ['name' => 'افتتاح معرض الكتاب', 'time' => '10:00 صباحاً', 'img' => 'g-1.jpg'],
                    ['name' => 'ورشة عمل الشباب',    'time' => '01:00 ظهراً',  'img' => 'g-2.jpg'],
                    ['name' => 'حملة تنظيف الشاطئ',  'time' => '04:00 مساءً',  'img' => 'g-3.png'],
                ];
            @endphp
            <div class="cal-events-list">
                @foreach ($dayEvents as $ev)
                <div class="cal-event">
                    <div class="cal-event-thumb">
                        <img loading="lazy" src="{{ asset('front/'.app()->getLocale().'/images/'.$ev['img']) }}" alt="{{ $ev['name'] }}">
                    </div>
                    <div class="cal-event-info">
                        <h3>{{ $ev['name'] }}</h3>
                        <span class="cal-event-time">{{ $ev['time'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center">
                <a href="{{ route('events', app()->getLocale()) }}" class="newpage__more">عرض جميع الفعاليات</a>
            </div>
        </div>
    </section>

@endsection
