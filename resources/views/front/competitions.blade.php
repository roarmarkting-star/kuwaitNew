@extends('front.layouts.master')
@section('front_content')

    <section class="newpage competitions-page">
        <div class="container">
            <div class="newpage__head">
                <h1 class="title">المسابقات</h1>
                <p>شارك في مسابقات محافظات الكويت واربح الجوائز</p>
            </div>
            <!-- End head -->

            @php
                $competitions = [
                    [
                        'name'   => 'مسابقة أجمل صورة',
                        'desc'   => 'شارك بأجمل صورة من محافظتك وأبدع في التي تعكس جمال الكويت وتنوعها.',
                        'img'    => 'g-1.jpg',
                        'icon'   => 'camera',
                        'open'   => true,
                        'url'    => route('photo-contest', app()->getLocale()),
                    ],
                    [
                        'name'   => 'مسابقة ترتيل القرآن',
                        'desc'   => 'مسابقة لتلاوة القرآن الكريم بأجمل ترتيل وصوت جميل، بمشاركة أبناء الكويت من جميع المحافظات.',
                        'img'    => 'g-2.jpg',
                        'icon'   => 'mic',
                        'open'   => true,
                        'url'    => route('quran-contest', app()->getLocale()),
                    ],
                ];
            @endphp

            <div class="competitions-grid">
                @foreach ($competitions as $comp)
                <div class="competition-card">
                    <div class="competition-thumb">
                        <img loading="lazy" src="{{ asset('front/'.app()->getLocale().'/images/'.$comp['img']) }}" alt="{{ $comp['name'] }}" title="{{ $comp['name'] }}">
                        <span class="competition-icon">
                            @if ($comp['icon'] === 'camera')
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 8.5C3 7.4 3.9 6.5 5 6.5h1.6l.9-1.6c.2-.3.5-.5.9-.5h7.2c.4 0 .7.2.9.5l.9 1.6H19c1.1 0 2 .9 2 2V18c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2V8.5Z" stroke="#fff" stroke-width="1.6"/>
                                <circle cx="12" cy="13" r="3.2" stroke="#fff" stroke-width="1.6"/>
                            </svg>
                            @else
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="9" y="3" width="6" height="11" rx="3" stroke="#fff" stroke-width="1.6"/>
                                <path d="M5 11a7 7 0 0 0 14 0M12 18v3" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                            @endif
                        </span>
                        @if ($comp['open'])
                            <span class="competition-badge open">مفتوحة الآن</span>
                        @else
                            <span class="competition-badge soon">قريباً</span>
                        @endif
                    </div>
                    <div class="competition-body">
                        <h3 class="competition-name">{{ $comp['name'] }}</h3>
                        <p class="competition-desc">{{ $comp['desc'] }}</p>
                        @if ($comp['open'])
                            <a href="{{ $comp['url'] }}" class="competition-btn">شارك الآن</a>
                        @else
                            <span class="competition-btn disabled">قريباً</span>
                        @endif
                    </div>
                </div>
                <!-- End competition-card -->
                @endforeach
            </div>
            <!-- End competitions-grid -->
        </div>
    </section>

@endsection
