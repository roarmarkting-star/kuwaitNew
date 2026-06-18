@extends('front.layouts.master')
@section('front_content')

    <section class="channelpage__item">
        <div class="container">
            <h1 class="title text-center">  أخبار {{ $association != null ? $association->name_ar : ($capital_governorate != null ? $capital_governorate->name_ar : "المحافظات") }}</h1>
            <div class="rowbox">
                @if($new_results)
                @foreach($new_results as $new_result)
                <div class="channelhero-item">
                    <a href="{{ urldecode(route('news-details', [app()->getLocale(), $new_result->id, $new_result->slug])) }}" title="{{ $new_result->name_ar }}" class="photo">
                        <img loading="lazy" title="{{ $new_result->name_ar }}" alt="{{ $new_result->name_ar }}" src="{{$new_result->picture != null ? asset($new_result->picture) : ''}}">
                        <div class="contant">
                            <span class="tagtext">{{ $new_result->capitalGovernorates->name_ar ?? "" }}</span>
                            <h2 class="title">{{ $new_result->name_ar }}</h2>
                            <span class="date">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.33333 1.16663V3.49996M4.66667 1.16663V3.49996M1.75 5.83329H12.25M2.91667 2.33329H11.0833C11.7277 2.33329 12.25 2.85563 12.25 3.49996V11.6666C12.25 12.311 11.7277 12.8333 11.0833 12.8333H2.91667C2.27233 12.8333 1.75 12.311 1.75 11.6666V3.49996C1.75 2.85563 2.27233 2.33329 2.91667 2.33329Z" stroke="#FF5E00" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>{{ $new_result->date }}
                            </span>
                        </div>
                    </a>
                    <!-- End photo -->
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
