@extends('front.layouts.master')
@section('front_content')

    <section class="newpage events-page">
        <div class="container">
            <div class="newpage__head">
                <h1 class="title">الفعاليات</h1>
                <p>الفعاليات والمناسبات القادمة في المحافظات</p>
            </div>
            <!-- End head -->

            <div class="seg-tabs" role="tablist">
                <button class="seg-tab active" data-tab="upcoming">القادمة</button>
                <button class="seg-tab" data-tab="past">السابقة</button>
            </div>

            @php
                $events = [
                    ['day' => '25', 'month' => 'مايو',  'name' => 'معرض الكتاب الكويتي', 'gov' => 'محافظة العاصمة', 'time' => '10:00 صباحاً'],
                    ['day' => '28', 'month' => 'مايو',  'name' => 'حملة تنظيف الشواطئ', 'gov' => 'محافظة الأحمدي', 'time' => '06:00 صباحاً'],
                    ['day' => '05', 'month' => 'يونيو', 'name' => 'مهرجان التسوق',     'gov' => 'محافظة حولي',   'time' => '04:00 مساءً'],
                    ['day' => '12', 'month' => 'يونيو', 'name' => 'ملتقى الشباب التطوعي', 'gov' => 'محافظة الجهراء', 'time' => '05:00 مساءً'],
                ];
            @endphp

            <div class="events-list">
                @foreach ($events as $event)
                <div class="event-card">
                    <div class="event-date">
                        <span class="event-day">{{ $event['day'] }}</span>
                        <span class="event-month">{{ $event['month'] }}</span>
                    </div>
                    <div class="event-info">
                        <h3 class="event-name">{{ $event['name'] }}</h3>
                        <div class="event-meta">
                            <span class="event-gov">{{ $event['gov'] }}</span>
                            <span class="event-time">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="7" cy="7" r="6" stroke="#FF6700" stroke-width="1.2"/>
                                    <path d="M7 3.8V7l2 1.2" stroke="#FF6700" stroke-width="1.2" stroke-linecap="round"/>
                                </svg>
                                {{ $event['time'] }}
                            </span>
                        </div>
                    </div>
                </div>
                <!-- End event-card -->
                @endforeach
            </div>
            <!-- End events-list -->

            <div class="text-center">
                <a href="#" class="newpage__more">عرض جميع الفعاليات</a>
            </div>
        </div>
    </section>

@endsection
