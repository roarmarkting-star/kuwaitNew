@extends('front.layouts.master')
@section('front_content')

<meta name="csrf-token" content="{{ csrf_token() }}">

    @if(session('success_error'))
    <div class="container"><div class="flash-alert flash-success">{{ session('success_error') }}</div></div>
    @endif
    @if(session('failed_error'))
    <div class="container"><div class="flash-alert flash-error">{{ session('failed_error') }}</div></div>
    @endif

    <section class="newpage quran-page">
        <div class="container">
            <div class="newpage__head">
                <h1 class="title">مسابقة ترتيل القرآن</h1>
                <p>مسابقة لتلاوة القرآن الكريم بأجمل ترتيل وصوت جميل، بمشاركة أبناء الكويت من جميع المحافظات.</p>
            </div>

            <div class="quran-actions">
                <a data-bs-toggle="modal" data-bs-target="#quranModal" class="newpage__more">شارك بتسجيلك الآن</a>
            </div>

            {{-- Age categories --}}
            <div class="quran-categories">
                <span class="qcat">أطفال<small>6 - 12 سنة</small></span>
                <span class="qcat">ناشئين<small>13 - 17 سنة</small></span>
                <span class="qcat active">شباب<small>18 - 25 سنة</small></span>
                <span class="qcat">عام<small>+25 سنة</small></span>
            </div>

            {{-- Recitations list with audio + voting --}}
            <h2 class="quran-list-title">المشاركات</h2>
            <div class="recitations-list">
                @forelse ($recitations as $rec)
                <div class="recitation-card">
                    <div class="recitation-info">
                        <h3 class="recitation-name">{{ $rec->name }}</h3>
                        <span class="recitation-gov">{{ optional($rec->capitalGovernorates)->name_ar }} @if($rec->age_category) · {{ $rec->age_category }} @endif</span>
                        @if($rec->audio)
                        <audio class="recitation-audio" controls preload="none" src="{{ asset($rec->audio) }}"></audio>
                        @endif
                    </div>
                    <div class="recitation-vote">
                        <span class="vote-count" id="qvote-{{ $rec->id }}">{{ $rec->vote_count }}</span>
                        <span class="vote-label">صوت</span>
                        <button class="vote-btn add_quran_vote" data-id="{{ $rec->id }}">تصويت</button>
                    </div>
                </div>
                @empty
                <div class="recitation-empty">لا توجد مشاركات بعد. كن أول المشاركين!</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Upload modal --}}
    <div class="modal fade" id="quranModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-cus">
            <form action="{{ route('add-quran-recitation', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="title">إرسال تسجيل جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="field">
                            <input class="form-control" type="text" name="name" value="{{ old('name') }}" placeholder="الاسم الكامل*" required>
                        </div>
                        <div class="field">
                            <input class="form-control" type="text" name="phone" value="{{ old('phone') }}" placeholder="رقم الهاتف*" required>
                        </div>
                        <div class="field">
                            <select name="capital_governorate_id" class="form-control" required>
                                <option value="">اختر المحافظة*</option>
                                @foreach($all_capital_governorates as $capital_governorate_menu)
                                <option value="{{ $capital_governorate_menu->id }}" {{ old('capital_governorate_id') == $capital_governorate_menu->id ? 'selected' : '' }}>{{ $capital_governorate_menu->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <select name="age_category" class="form-control" required>
                                <option value="">اختر الفئة العمرية*</option>
                                <option value="أطفال (6 - 12 سنة)" {{ old('age_category') == 'أطفال (6 - 12 سنة)' ? 'selected' : '' }}>أطفال (6 - 12 سنة)</option>
                                <option value="ناشئين (13 - 17 سنة)" {{ old('age_category') == 'ناشئين (13 - 17 سنة)' ? 'selected' : '' }}>ناشئين (13 - 17 سنة)</option>
                                <option value="شباب (18 - 25 سنة)" {{ old('age_category') == 'شباب (18 - 25 سنة)' ? 'selected' : '' }}>شباب (18 - 25 سنة)</option>
                                <option value="عام (+25 سنة)" {{ old('age_category') == 'عام (+25 سنة)' ? 'selected' : '' }}>عام (+25 سنة)</option>
                            </select>
                        </div>
                        <div class="field">
                            <input class="form-control" type="file" name="audio" accept="audio/*" required>
                            <small class="text-muted">MP3 أو WAV حتى 20 ميجابايت</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="bottom btncus" type="submit">إرسال التسجيل</button>
                        <button type="button" class="bottom" data-bs-dismiss="modal">الغاء</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->

@endsection

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    $(document).on('click', '.add_quran_vote', function (e) {
        e.preventDefault();
        let button = $(this);
        let recId  = button.data('id');

        $.ajax({
            url: "{{ route('add-quran-vote', app()->getLocale()) }}",
            type: "POST",
            data: { recitation_id: recId },
            success: function (res) {
                $('#qvote-' + recId).text(res.vote_count);
                button.text('تم التصويت').prop('disabled', true);
            },
            error: function (xhr) {
                if (xhr.status === 409) { alert('تم التصويت مسبقًا'); }
                else { alert('حصل خطأ'); }
            }
        });
    });
});
</script>

@if(session('failed_error') && (old('name') || old('phone')))
<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.getElementById('quranModal');
    if (el && window.bootstrap) { new bootstrap.Modal(el).show(); }
});
</script>
@endif
