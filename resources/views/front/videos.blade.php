@extends('front.layouts.master')
@section('front_content')

    <section class="channelpage__item">
        <div class="container">
            <h1 class="title text-center">  قناة أخبار {{ $capital_governorate != null ? $capital_governorate->name_ar : "المحافظات" }}</h1>
            <div class="rowbox">
                @if($video_results)
                @foreach($video_results as $video_result)
                <div class="channelhero-item">
                    <a href="{{ urldecode(route('video-details', [app()->getLocale(), $video_result->id, $video_result->slug])) }}" title="{{ $video_result->name_ar }}" class="photo">
                        <img loading="lazy" title="{{ $video_result->name_ar }}" alt="{{ $video_result->name_ar }}" src="{{$video_result->picture != null ? asset($video_result->picture) : ''}}">
                        <i class="icon-play">
                            <svg width="15" height="21" viewBox="0 0 23 29" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.835352 0.998526C0.479041 1.20118 0.258911 1.57953 0.258911 1.98921V26.9983C0.258911 27.6277 0.769257 28.1379 1.3985 28.1379C2.02774 28.1379 2.53809 27.6277 2.53809 26.9983V3.99394L19.4103 14.0381L7.00319 22.0317C6.47423 22.3727 6.32152 23.0779 6.66245 23.6069C7.00356 24.136 7.70859 24.2887 8.23774 23.9476L22.191 14.9576C22.5227 14.7439 22.7202 14.3739 22.7132 13.9794C22.7061 13.5849 22.4957 13.2221 22.1567 13.0203L1.9814 1.00992C1.62889 0.800427 1.19166 0.795869 0.835352 0.998526Z" fill="#fff"></path>
                            </svg>
                       </i>
                    </a>
                    <!-- End photo -->
                    <a href="{{ urldecode(route('video-details', [app()->getLocale(), $video_result->id, $video_result->slug])) }}" title="{{ $video_result->name_ar }}" class="title"> {{ $video_result->name_ar }} </a>
                </div>
                <!-- End channelhero-item -->
                @endforeach
                @endif
            </div>
            <!-- end slider-articles -->
        </div>
        <!-- ENd container -->
    </section>
    <!-- End book-articles -->


@endsection
