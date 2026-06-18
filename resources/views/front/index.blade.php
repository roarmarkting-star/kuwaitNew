@extends('front.layouts.master')
@section('front_content')

<meta name="csrf-token" content="{{ csrf_token() }}">

    @if(count($news_bars) > 0)
    <section class="newsTicker ">
        <div class="container">
            <h1 class="title"> آخـر الأخـبـار</h1>
            <div class="ticker-wrapper">
                <ul class="ticker-content">
                    @foreach($news_bars as $news_bar)
                        <li class="ticker-item"><a href="{{urldecode(route('news-details', [app()->getLocale(), $news_bar->id, $news_bar->slug]))}}" title="{{$news_bar->name_ar}}">{{$news_bar->name_ar}}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <!-- ENd container -->
    </section>
    @endif
    <!-- End newsTicker -->

    @if(count($capitalGovernorates) > 0)
    <section class="governorates__item">
        <div class="container">
            <nav>
                @foreach($capitalGovernorates as $capitalGovernorate)
                <a href="{{ urldecode(route('capital-governorate-details', [app()->getLocale(), $capitalGovernorate->id, $capitalGovernorate->slug])) }}" title="{{ $capitalGovernorate->name_ar }}"> <img loading="lazy" title="{{ $capitalGovernorate->name_ar }}" alt="{{ $capitalGovernorate->name_ar }}" src="{{$capitalGovernorate->logo != null ? asset($capitalGovernorate->logo) : ''}}">
                    <p>{{ $capitalGovernorate->name_ar }}</p>
                </a>
                @endforeach
            </nav>
        </div>
    </section>
    @endif
    <!-- ENd governorates__item -->

    @if(count($news_latests) > 0)
    <section class="slider-news__item">
        <div class="container">
            <div class="minhead">
                <h2 class="title">أخبار المحافظات</h2>
                <a href="{{ urldecode(route('news', app()->getLocale())) }}" class="bottom">
                    شاهد المزيد
                    <svg width="26" height="26" viewBox="0 0 26 26"  xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.7 13L16.6833 17.9833L15.1667 19.5L8.66666 13L15.1667 6.5L16.6833 8.01667L11.7 13Z"   fill-opacity="0.87"/>
                    </svg>
                </a>
            </div>
            <!-- End minhead -->
            <div class="rowbox">
                @php($x_news_latest = 0)
                @foreach($news_latests as $k_news_latest => $news_latest)
                    @if($x_news_latest == 0 && $k_news_latest > 0)<div class="item">@endif
                    <div class="newshero-item">
                        <a href="{{ urldecode(route('news-details', [app()->getLocale(), $news_latest->id, $news_latest->slug])) }}" title="{{ $news_latest->name_ar }}" class="photo">
                            <img loading="lazy" title="{{ $news_latest->name_ar }}" alt="{{ $news_latest->name_ar }}" src="{{$news_latest->picture != null ? asset($news_latest->picture) : ''}}">
                            @if($k_news_latest == 0)
                            <div class="contant">
                                <span class="tagtext">{{ $news_latest->capitalGovernorates->name_ar ?? "" }}</span>
                                <h2 class="title">{{ $news_latest->name_ar }}</h2>
                                <span class="date">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.33333 1.16663V3.49996M4.66667 1.16663V3.49996M1.75 5.83329H12.25M2.91667 2.33329H11.0833C11.7277 2.33329 12.25 2.85563 12.25 3.49996V11.6666C12.25 12.311 11.7277 12.8333 11.0833 12.8333H2.91667C2.27233 12.8333 1.75 12.311 1.75 11.6666V3.49996C1.75 2.85563 2.27233 2.33329 2.91667 2.33329Z" stroke="#FF5E00" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>{{ $news_latest->date }}
                                </span>
                            </div>
                            @endif
                            @if($k_news_latest > 0)
                                @php($x_news_latest++)
                                <a href="{{ urldecode(route('news-details', [app()->getLocale(), $news_latest->id, $news_latest->slug])) }}" class="title"> {{ $news_latest->name_ar }} </a>
                            @endif
                        </a>
                        <!-- End photo -->
                    </div>
                    <!-- End newshero-item -->
                    @if($x_news_latest == 2)</div> <div class="item"> @php($x_news_latest = 0) @endif
                @endforeach
            </div>
            <!-- ENd rowbox -->
        </div>
    </section>
    <!-- End slider-news__item -->
    @endif

    @if($photo_latests)
    <section class="add-photos__item">
        <div class="container">
            <div class="minhead">
                <h2 class="title"> مسابقة أجمل صورة</h2>
                <a href="{{ urldecode(route('photo-contest', app()->getLocale())) }}" class="bottom">
                      شاهد المزيد
                    <svg width="26" height="26" viewBox="0 0 26 26"  xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.7 13L16.6833 17.9833L15.1667 19.5L8.66666 13L15.1667 6.5L16.6833 8.01667L11.7 13Z"   fill-opacity="0.87"/>
                    </svg>
                </a>
            </div>
            <!-- End minhead -->
            <div class="rowbox">
                <div class="newshero-item">
                    <a href="{{ urldecode(route('photo-contest', app()->getLocale())) }}" class="photo">
                        <img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/race.jpg')}}" alt="">
                        <div class="contant">
                            <img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/cup.png')}}" alt="">
                            <h2 class="title">مسابقة أجمل صورة<br> فى محافظتى </h2>
                        </div>
                        <div class="sponsored">
                            <img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/bank.png')}}" alt=""> برعاية البنك التجارى
                        </div>
                        <!-- ENd sponsored -->
                    </a>
                    <!-- End photo -->
                </div>
                <!-- End newshero-item -->
                @foreach ($photo_latests as $photo_latest)
                    <div class="item">
                        <div class="photo"> <img loading="lazy" src="{{$photo_latest->photo != null ? asset($photo_latest->photo) : ''}}" alt="{{ $photo_latest->name }}" title="{{ $photo_latest->name }}"></div>
                        <h3 class="title">{{ $photo_latest->name }}</h3>
                        <p>محافظة العاصمة</p>
                        <span class="number" id="vote-count-{{ $photo_latest->id }}">{{ $photo_latest->vote_count }}</span>
                        <a class="bottom vote-btn add_vote" data-id="{{ $photo_latest->id }}" data-vote-count="{{ $photo_latest->vote_count }}">تصويت</a>
                    </div>
                    <!-- End item -->
                @endforeach
            </div>
            <!-- ENd rowbox -->
        </div>
    </section>
    <!-- End slider-news__item -->
    @endif

    @if(count($video_latests) > 0)
    <section class="channel__item">
        <div class="container">
            <div class="minhead">
                <h2 class="title"> قناة أخبار المحافظات</h2>
                <a href="{{ urldecode(route('videos', app()->getLocale())) }}" class="bottom">
                    شاهد المزيد
                    <svg width="26" height="26" viewBox="0 0 26 26"  xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.7 13L16.6833 17.9833L15.1667 19.5L8.66666 13L15.1667 6.5L16.6833 8.01667L11.7 13Z"   fill-opacity="0.87"/>
                    </svg>
                </a>
            </div>
            <!-- End minhead -->
            <div class="rowbox">
                @php($x_video_latest = 0)
                @foreach($video_latests as $k_video_latest => $video_latest)
                    @if($x_video_latest == 0 && $k_video_latest > 0)<div class="item">@endif
                    @if($k_video_latest > 0) @php($x_video_latest++) @endif
                    <div class="newshero-item">
                        <a href="{{ urldecode(route('video-details', [app()->getLocale(), $video_latest->id, $video_latest->slug])) }}" title="{{ $video_latest->name_ar }}" class="photo">
                            <img loading="lazy" title="{{ $video_latest->name_ar }}" alt="{{ $video_latest->name_ar }}" src="{{$video_latest->picture != null ? asset($video_latest->picture) : ''}}">
                            <i class="icon-play">
                                <svg width="15" height="21" viewBox="0 0 23 29" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.835352 0.998526C0.479041 1.20118 0.258911 1.57953 0.258911 1.98921V26.9983C0.258911 27.6277 0.769257 28.1379 1.3985 28.1379C2.02774 28.1379 2.53809 27.6277 2.53809 26.9983V3.99394L19.4103 14.0381L7.00319 22.0317C6.47423 22.3727 6.32152 23.0779 6.66245 23.6069C7.00356 24.136 7.70859 24.2887 8.23774 23.9476L22.191 14.9576C22.5227 14.7439 22.7202 14.3739 22.7132 13.9794C22.7061 13.5849 22.4957 13.2221 22.1567 13.0203L1.9814 1.00992C1.62889 0.800427 1.19166 0.795869 0.835352 0.998526Z" fill="#fff"></path>
                                </svg>
                        </i>
                        </a>
                        <!-- End photo -->
                    </div>
                    @if($x_video_latest == 2)</div> <div class="item"> @php($x_video_latest = 0) @endif
                <!-- End newshero-item -->
                @endforeach
            </div>
            <!-- ENd rowbox -->
        </div>
    </section>
    @endif
    <!-- End slider-news__item -->

    <section class="application-item">
        <div class="container">
            <div class="download">
                <h3 class="title">يمكنك تقديم الخدمات الخاصة بأخبار المحافظات <br>عن طريق التطبيق <br><span>حمل التطبيق مجانا</span> </h3>
                <nav class="app-icons">
                    <a href="#"><img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/app-11.png')}}" alt="اخبار المحافظات" title="اخبار المحافظات"></a>
                    <a href="#"><img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/app-22.png')}}" alt="اخبار المحافظات" title="اخبار المحافظات"></a>
                </nav>
            </div>
            <div class="photo"><img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/mobile.png')}}" alt="اخبار المحافظات" title="اخبار المحافظات"></div>
        </div>
    </section>
    <!-- End application-item -->




@endsection

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.add_vote', function (e) {
        e.preventDefault();

        let button  = $(this);
        let photoId = button.data('id');

        $.ajax({
            url: "{{ route('add_vote', app()->getLocale()) }}",
            type: "POST",
            data: {
                photo_id: photoId
            },
            success: function (res) {

                $('#vote-count-' + photoId).text(res.vote_count);

                button.text('تم التصويت').prop('disabled', true);
            },
            error: function (xhr) {
                if (xhr.status === 409) {
                    alert('تم التصويت مسبقًا');
                } else {
                    alert('حصل خطأ');
                }
            }
        });
    });

});

</script>

