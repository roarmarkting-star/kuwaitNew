@extends('front.layouts.master')
@section('front_content')

    <section class="newpage projects-page">
        <div class="container">
            <div class="newpage__head">
                <h1 class="title">المشاريع</h1>
                <p>أبرز المشاريع التنموية في محافظات الكويت</p>
            </div>
            <!-- End head -->

            @php
                $projects = [
                    ['name' => 'مشروع تطوير الطرق',      'gov' => 'محافظة العاصمة', 'progress' => 75, 'img' => 'g-1.jpg'],
                    ['name' => 'مبنى البلدية الجديد',     'gov' => 'محافظة حولي',   'progress' => 40, 'img' => 'g-2.jpg'],
                    ['name' => 'حديقة الخيران العامة',    'gov' => 'محافظة الأحمدي', 'progress' => 90, 'img' => 'g-3.png'],
                    ['name' => 'مشروع الصرف الصحي',       'gov' => 'محافظة الجهراء', 'progress' => 60, 'img' => 'g-4.png'],
                    ['name' => 'تطوير الواجهة البحرية',   'gov' => 'محافظة العاصمة', 'progress' => 30, 'img' => 'g-5.png'],
                    ['name' => 'مركز الشباب الرياضي',     'gov' => 'محافظة مبارك الكبير', 'progress' => 85, 'img' => 'g-6.png'],
                ];
            @endphp

            <div class="projects-list">
                @foreach ($projects as $project)
                <div class="project-card">
                    <div class="project-thumb">
                        <img loading="lazy" src="{{ asset('front/'.app()->getLocale().'/images/'.$project['img']) }}" alt="{{ $project['name'] }}" title="{{ $project['name'] }}">
                    </div>
                    <div class="project-info">
                        <h3 class="project-name">{{ $project['name'] }}</h3>
                        <span class="project-gov">{{ $project['gov'] }}</span>
                        <div class="project-progress">
                            <div class="progress-track">
                                <span class="progress-fill" style="width: {{ $project['progress'] }}%"></span>
                            </div>
                            <span class="progress-label">{{ $project['progress'] }}%</span>
                        </div>
                    </div>
                </div>
                <!-- End project-card -->
                @endforeach
            </div>
            <!-- End projects-list -->

            <div class="text-center">
                <a href="#" class="newpage__more">عرض جميع المشاريع</a>
            </div>
        </div>
    </section>

@endsection
