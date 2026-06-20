@extends('front.layouts.master')
@section('front_content')

    <section class="newpage services-page">
        <div class="container">
            <div class="newpage__head">
                <h1 class="title">الخدمات الحكومية</h1>
                <p>دليل أبرز الخدمات والجهات الحكومية في محافظات الكويت</p>
            </div>
            <!-- End head -->

            {{-- الخدمات تأتي من لوحة التحكم (قاعدة البيانات) عبر HomeController::services --}}
            <div class="services-grid">
                @foreach ($services as $service)
                <a href="{{ $service['url'] }}" class="service-card" title="{{ $service['name'] }}">
                    <span class="service-icon">
                        @switch($service['icon'])
                            @case('service')
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="M5 19c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>
                                @break
                            @case('hospital')
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="5" y="4" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="M12 9v6M9 12h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>
                                @break
                            @case('shield')
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 3l7 3v5c0 4.4-3 8-7 10-4-2-7-5.6-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                    <path d="M9.2 12l2 2 3.6-3.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                @break
                            @case('building')
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="6" y="4" width="12" height="16" rx="1.5" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="M9.5 8h1.5M13 8h1.5M9.5 11.5h1.5M13 11.5h1.5M9.5 15h5v5h-5z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                                </svg>
                                @break
                            @case('gov')
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 9l8-5 8 5M5 9v9M19 9v9M3 20h18M8 12v4M12 12v4M16 12v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                @break
                            @default
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 5.5C4 4.7 4.7 4 5.5 4H11v15.5H5.5c-.8 0-1.5-.7-1.5-1.5v-12.5ZM20 5.5C20 4.7 19.3 4 18.5 4H13v15.5h5.5c.8 0 1.5-.7 1.5-1.5v-12.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                </svg>
                        @endswitch
                    </span>
                    <h3 class="service-name">{{ $service['name'] }}</h3>
                    <span class="service-desc">{{ $service['desc'] }}</span>
                </a>
                <!-- End service-card -->
                @endforeach
            </div>
            <!-- End services-grid -->

            <div class="text-center">
                <a href="#" class="newpage__more">عرض جميع الخدمات</a>
            </div>
        </div>
    </section>

@endsection
