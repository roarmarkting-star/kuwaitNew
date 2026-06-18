@extends('front.layouts.master')
@section('front_content')

    <section class="channelpage__item bgvid">
        <div class="container">
            <div class="view-video">
                <h1 class="title mb-4">{{ $video_result->name_ar }}</h1>
                <div class="item-video">
                    <iframe src="https://www.youtube.com/embed/{{ $video_result->video_link }}0?rel=0" title="{{ $video_result->name_ar }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen></iframe>
                </div>
                <!-- ENd item-video -->
                <div class="minhead mt-3">
                    <span class="date">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.33333 1.16663V3.49996M4.66667 1.16663V3.49996M1.75 5.83329H12.25M2.91667 2.33329H11.0833C11.7277 2.33329 12.25 2.85563 12.25 3.49996V11.6666C12.25 12.311 11.7277 12.8333 11.0833 12.8333H2.91667C2.27233 12.8333 1.75 12.311 1.75 11.6666V3.49996C1.75 2.85563 2.27233 2.33329 2.91667 2.33329Z" stroke="#FF5E00" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                       {{ $video_result->date }}
                    </span>
                    <nav class="social">
                        <a class="icon-facebook" href="#" target="_blank " title="Facebook">
                            <svg id="Bold " enable-background="new 0 0 24 24 " height="512 " viewBox="0 0 24 24 " width="512 " xmlns="http://www.w3.org/2000/svg ">
                            <path d="m15.997 3.985h2.191v-3.816c-.378-.052-1.678-.169-3.192-.169-3.159 0-5.323 1.987-5.323 5.639v3.361h-3.486v4.266h3.486v10.734h4.274v-10.733h3.345l.531-4.266h-3.877v-2.939c.001-1.233.333-2.077 2.051-2.077z "></path>
                        </svg>
                        </a>
                        <a class="icon-twitter" href="#" target="_blank " title="Twitter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19" viewBox="0 0 20 19">
                       <path d="M0.328568 0.568085L7.64408 10.3494L0.282471 18.3021H1.9394L8.38463 11.3393L13.592 18.3021H19.2302L11.503 7.97074L18.3551 0.568085H16.6982L10.7627 6.98053L5.96679 0.568085H0.328568ZM2.76517 1.78845H5.35533L16.7933 17.0818H14.2031L2.76517 1.78845Z"></path>
                      </svg>
                        </a>
                        <a class="icon-instagram" href="#" target="_blank " title="Instagram">
                            <svg width="20 " height="20 " viewBox="0 0 20 20 " xmlns="http://www.w3.org/2000/svg ">
                        <path d="M14.4805 0H5.51913C2.47588 0 0 2.476 0 5.51924V14.4806C0 17.524 2.47588 19.9999 5.51913 19.9999H14.4805C17.524 19.9999 19.9999 17.5239 19.9999 14.4806V5.51924C20 2.476 17.524 0 14.4805 0ZM18.2255 14.4806C18.2255 16.5455
                            16.5455 18.2254 14.4806 18.2254H5.51913C3.45433 18.2255 1.77449 16.5455 1.77449 14.4806V5.51924C1.77449 3.45445 3.45433 1.77449 5.51913 1.77449H14.4805C16.5454 1.77449 18.2254 3.45445 18.2254 5.51924V14.4806H18.2255Z "></path>
                        <path d="M10.0001 4.84668C7.15848 4.84668 4.84668 7.15848 4.84668 10.0001C4.84668 12.8417 7.15848 15.1534 10.0001 15.1534C12.8418 15.1534 15.1536 12.8417 15.1536 10.0001C15.1536 7.15848 12.8418 4.84668 10.0001 4.84668ZM10.0001
                            13.3788C8.13705 13.3788 6.62117 11.8631 6.62117 10C6.62117 8.13681 8.13693 6.62105 10.0001 6.62105C11.8634 6.62105 13.3791 8.13681 13.3791 10C13.3791 11.8631 11.8632 13.3788 10.0001 13.3788Z "></path>
                        <path d="M15.3696 3.3418C15.0278 3.3418 14.6919 3.48021 14.4505 3.72272C14.2078 3.96405 14.0684 4.30002 14.0684 4.64309C14.0684 4.98509 14.208 5.32094 14.4505 5.56345C14.6918 5.80478 15.0278 5.94438 15.3696 5.94438C15.7127 5.94438
                            16.0475 5.80478 16.29 5.56345C16.5325 5.32094 16.6709 4.98497 16.6709 4.64309C16.6709 4.30002 16.5325 3.96405 16.29 3.72272C16.0487 3.48021 15.7127 3.3418 15.3696 3.3418Z "></path>
                        </svg>
                        </a>
                    </nav>
                    <!-- End social -->
                </div>
                <p class="mt-3">{!! $video_result->details_ar !!}</p>
            </div>
            <!-- ENd view-video -->

        </div>
        <!-- ENd container -->
    </section>
    <!-- End book-articles -->

    @if($video_relateds)
    <section class="channelpage__item">
        <div class="container">
            <h2 class="title text-center"> فيديوهات ذات صلة</h2>
            <div class="rowbox">
                @foreach($video_relateds as $video_related)
                <div class="channelhero-item">
                    <a href="{{ urldecode(route('video-details', [app()->getLocale(), $video_related->id, $video_related->slug])) }}" title="{{ $video_related->name_ar }}" class="photo">
                        <img loading="lazy" title="{{ $video_related->name_ar }}" alt="{{ $video_related->name_ar }}" src="{{$video_related->picture != null ? asset($video_related->picture) : ''}}">
                        <i class="icon-play">
                            <svg width="15" height="21" viewBox="0 0 23 29" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.835352 0.998526C0.479041 1.20118 0.258911 1.57953 0.258911 1.98921V26.9983C0.258911 27.6277 0.769257 28.1379 1.3985 28.1379C2.02774 28.1379 2.53809 27.6277 2.53809 26.9983V3.99394L19.4103 14.0381L7.00319 22.0317C6.47423 22.3727 6.32152 23.0779 6.66245 23.6069C7.00356 24.136 7.70859 24.2887 8.23774 23.9476L22.191 14.9576C22.5227 14.7439 22.7202 14.3739 22.7132 13.9794C22.7061 13.5849 22.4957 13.2221 22.1567 13.0203L1.9814 1.00992C1.62889 0.800427 1.19166 0.795869 0.835352 0.998526Z" fill="#fff"></path>
                            </svg>
                       </i>
                    </a>
                    <!-- End photo -->
                    <a href="{{ urldecode(route('video-details', [app()->getLocale(), $video_related->id, $video_related->slug])) }}" title="{{ $video_related->name_ar }}" class="title"> {{ $video_related->name_ar }}</a>
                </div>
                <!-- End channelhero-item -->
                 @endforeach
            </div>
            <!-- end slider-articles -->
        </div>
        <!-- ENd container -->
    </section>
    @endif
    <!-- End book-articles -->

@endsection
