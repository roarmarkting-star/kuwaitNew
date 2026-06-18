@extends('front.layouts.master')
@section('front_content')

    <section class="add-photos__item">
        <div class="container">
            <div class="minhead">
                <h2 class="title"> مسابقة أجمل صورة</h2>
                <a href="photo-contest.html" class="bottom">
                      شاهد المزيد
                    <svg width="26" height="26" viewBox="0 0 26 26"  xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.7 13L16.6833 17.9833L15.1667 19.5L8.66666 13L15.1667 6.5L16.6833 8.01667L11.7 13Z"   fill-opacity="0.87"/>
                    </svg>
                </a>
            </div>
            <!-- End minhead -->
            <div class="rowbox">
                <div class="newshero-item">
                    <a href="photo-contest..html" class="photo">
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
                <div class="item">
                    <div class="photo"> <img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/g-1.jpg')}}" alt=""></div>
                    <h3 class="title">فاطمة</h3>
                    <p>محافظة العاصمة</p>
                    <span class="number">123</span> <a class="bottom vote-btn">تصويت</a>
                </div>
                <!-- End item -->

                <div class="item">
                    <div class="photo"> <img loading="lazy" src="{{asset('front/'.app()->getLocale().'/images/g-2.jpg')}}" alt=""></div>
                    <h3 class="title">محمد</h3>
                    <p> محافظة حولى</p>
                    <span class="number">50</span> <a class="bottom vote-btn">تصويت</a>
                </div>
                <!-- End item -->
            </div>
            <!-- ENd rowbox -->
        </div>
    </section>
    <!-- End slider-news__item -->

    <section class="capital-governorate">
        <div class="container">
            <div class="item">
                <div class="icon">
                    <img loading="lazy" title="{{ $capital_governorate_result->name_ar ?? '' }}" alt="{{ $capital_governorate_result->name_ar ?? '' }}" src="{{$capital_governorate_result->logo != null ? asset($capital_governorate_result->logo) : ''}}">
                    <p>{{ $capital_governorate_result->name_ar }}</p>
                </div>
                <!-- ENd icon -->
                <div class="minhead">
                    <h2 class="title"> نبذة عن المحافظة</h2>
                    <nav class="social">
                        <a class="icon-facebook" href="#" target="_blank " title="Facebook">
                            <svg id="Bold " enable-background="new 0 0 24 24 " height="512 " viewBox="0 0 24 24 " width="512 " xmlns="http://www.w3.org/2000/svg ">
                            <path d="m15.997 3.985h2.191v-3.816c-.378-.052-1.678-.169-3.192-.169-3.159 0-5.323 1.987-5.323 5.639v3.361h-3.486v4.266h3.486v10.734h4.274v-10.733h3.345l.531-4.266h-3.877v-2.939c.001-1.233.333-2.077 2.051-2.077z "></path>
                        </svg>
                        </a>
                        <a class="icon-twitter" href="#" target="_blank " title="Twitter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19" viewBox="0 0 20 19">
                       <path d="M0.328568 0.568085L7.64408 10.3494L0.282471 18.3021H1.9394L8.38463 11.3393L13.592 18.3021H19.2302L11.503 7.97074L18.3551 0.568085H16.6982L10.7627 6.98053L5.96679 0.568085H0.328568ZM2.76517 1.78845H5.35533L16.7933 17.0818H14.2031L2.76517 1.78845Z"/>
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
                        <a class="icon-youtube" href="#" target="_blank " title="Youtube">
                            <svg id="Layer_1 " enable-background="new 0 0 511.982 511.982 " height="512 " viewBox="0 0 511.982 511.982 " width="512 " xmlns="http://www.w3.org/2000/svg ">
                            <path d="m341.885 238.36-130-74c-6.188-3.524-13.787-3.488-19.946.091-6.158 3.581-9.947 10.167-9.947 17.29v148c0 7.123 3.789 13.709 9.947 17.29 6.159 3.58 13.757 3.616 19.946.091l130-74c13.396-7.478 13.392-27.287 0-34.762zm-119.894
                            56.984v-79.205l69.571 39.603zm282.306-145.855c-6.503-45.918-43.306-81.146-89.5-85.668-36.489-3.572-93.661-7.83-158.806-7.83s-122.316 4.258-158.806 7.83c-46.194 4.521-82.997 39.75-89.5 85.667-10.247 72.73-10.247 140.276 0 213.005
                            6.503 45.918 43.306 81.146 89.5 85.668 36.489 3.572 93.661 7.83 158.806 7.83s122.316-4.258 158.806-7.83c46.194-4.521 82.997-39.75 89.5-85.667 10.247-72.73 10.247-140.276 0-213.005zm-39.606 207.397c-3.906 27.584-26.025 48.747-53.791
                            51.465-35.604 3.486-91.379 7.641-154.909 7.641s-119.306-4.154-154.909-7.641c-27.766-2.718-49.885-23.881-53.791-51.466-4.844-34.203-7.3-68.148-7.3-100.894s2.456-66.69 7.3-100.895c3.906-27.584 26.025-48.747 53.791-51.465 35.604-3.486
                            91.379-7.641 154.909-7.641s119.306 4.154 154.909 7.641c27.766 2.718 49.885 23.881 53.791 51.466 9.722 69.018 9.722 132.771 0 201.789z "></path>
                        </svg>
                        </a>
                        <a class="icon-whatsapp" href="#" target="_blank " title="Whatsapp">
                            <svg width="20 " height="20 " viewBox="0 0 20 20 " xmlns="http://www.w3.org/2000/svg ">
                            <path fill-rule="evenodd " clip-rule="evenodd " d="M16.6319 3.34007C14.8778 1.58386 12.5449 0.616264 10.0596 0.615234C4.93836 0.615234 0.770424 4.78306 0.768364 9.90566C0.767677 11.5432 1.19546 13.1417 2.00856 14.5507L0.69043
                            19.3652L5.61585 18.0732C6.97301 18.8135 8.50091 19.2036 10.0558 19.2041H10.0597C15.1804 19.2041 19.3488 15.0359 19.3507 9.9131C19.3517 7.43042 18.3862 5.09617 16.6319 3.34007ZM10.0596 17.635H10.0564C8.67074 17.6344 7.31175 17.262
                            6.12592 16.5586L5.84405 16.3911L2.92123 17.1579L3.70137 14.3082L3.51769 14.016C2.74464 12.7865 2.33643 11.3654 2.33712 9.90623C2.33872 5.64846 5.80308 2.18445 10.0627 2.18445C12.1254 2.18513 14.0643 2.98943 15.5223 4.44912C16.9803
                            5.90881 17.7828 7.84904 17.7821 9.91253C17.7802 14.1706 14.3161 17.635 10.0596 17.635ZM14.2955 11.8513C14.0634 11.735 12.922 11.1736 12.7091 11.096C12.4965 11.0185 12.3415 10.9799 12.1869 11.2122C12.0321 11.4445 11.5873 11.9675
                            11.4518 12.1224C11.3163 12.2773 11.181 12.2968 10.9488 12.1805C10.7166 12.0644 9.96861 11.8191 9.08181 11.0282C8.39173 10.4126 7.92584 9.6524 7.79034 9.42009C7.65508 9.18754 7.7892 9.07402 7.8922 8.9463C8.14351 8.63422 8.39516
                            8.30704 8.47253 8.1522C8.55 7.99724 8.51121 7.86163 8.45307 7.74547C8.39516 7.62932 7.93088 6.48662 7.73747 6.02165C7.54887 5.56915 7.35764 5.63026 7.21505 5.62317C7.07978 5.61642 6.92494 5.61504 6.7701 5.61504C6.61538 5.61504
                            6.36384 5.67306 6.15098 5.90561C5.93823 6.13804 5.33856 6.6996 5.33856 7.84229C5.33856 8.98498 6.17043 10.0889 6.28648 10.2438C6.40252 10.3988 7.92355 12.7437 10.2523 13.7492C10.8062 13.9886 11.2386 14.1313 11.5758 14.2383C12.132
                            14.415 12.6379 14.39 13.038 14.3303C13.4841 14.2636 14.4114 13.7686 14.6051 13.2264C14.7985 12.6841 14.7985 12.2193 14.7403 12.1224C14.6824 12.0256 14.5276 11.9675 14.2955 11.8513Z "></path>
                        </svg>
                        </a>
                    </nav>
                    <!-- End social -->
                </div>
                <!-- ENd minhead -->
                <div class="photo">
                    <img loading="lazy" title="{{ $capital_governorate_result->name_ar ?? '' }}" alt="{{ $capital_governorate_result->name_ar ?? '' }}" src="{{$capital_governorate_result->picture != null ? asset($capital_governorate_result->picture) : ''}}">
                </div>
                <!-- ENd photo -->
                <p class="mt-3">{!! $capital_governorate_result->details_ar !!}</p>
            </div>

            @if($capital_governorates)
            <!-- End item -->
            <div class="item bg">
                <h2 class="title">أخبار المحافظات</h2>
                <nav>
                    @foreach ($capital_governorates as $capital_governorate)
                    <a href="{{ urldecode(route('capital-governorate-details', [app()->getLocale(), $capital_governorate->id, $capital_governorate->slug])) }}" title="{{ $capital_governorate->name_ar }}">
                        <img loading="lazy" title="{{ $capital_governorate->name_ar ?? '' }}" alt="{{ $capital_governorate->name_ar ?? '' }}" src="{{$capital_governorate->logo != null ? asset($capital_governorate->logo) : ''}}">
                        <p>{{ $capital_governorate->name_ar }}</p>
                    </a>
                    @endforeach
                </nav>
            </div>
            <!-- End item -->
            @endif
        </div>
    </section>
    <!-- End capital-governorate -->

    @if(count($news_latests) > 0)
    <section class="slider-news__item">
        <div class="container">
            <div class="minhead">
                <h2 class="title">أخبار المحافظات</h2>
                <a href="{{ urldecode(route('capital-governorate-news', [app()->getLocale(), $capital_governorate_result->id, $capital_governorate_result->slug])) }}" class="bottom">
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


    @if(count($video_latests) > 0)
    <section class="channel__item">
        <div class="container">
            <div class="minhead">
                <h2 class="title"> قناة أخبار المحافظة</h2>
                <a href="{{ urldecode(route('capital-governorate-videos', [app()->getLocale(), $capital_governorate_result->id, $capital_governorate_result->slug])) }}" class="bottom">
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

@endsection

