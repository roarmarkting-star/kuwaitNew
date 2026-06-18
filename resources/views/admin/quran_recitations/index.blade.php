@extends('admin.layouts.menu')
@section('menu_content')

@endsection



@extends('admin.layouts.master')
@section('admin_content')


<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">

        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">مسابقة ترتيل القرآن</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{route('admin.dashboard', app()->getLocale())}}" class="text-muted text-hover-primary">الرئيسية</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">قائمة مشاركات ترتيل القرآن</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

         <!--begin::Content-->
         <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card card-flush">
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                        <div class="card-title">
                            <h3 class="fw-bold">المشاركات ({{ count($results) }})</h3>
                        </div>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <table class="table align-middle table-row-dashed fs-6 gy-5">
                            <thead>
                                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                    <th class="min-w-150px">المشارك</th>
                                    <th class="min-w-125px">المحافظة</th>
                                    <th class="min-w-125px">الفئة العمرية</th>
                                    <th class="min-w-100px">الهاتف</th>
                                    <th class="min-w-200px">التسجيل</th>
                                    <th class="min-w-70px">الأصوات</th>
                                    <th class="min-w-90px">الحالة</th>
                                    <th class="text-end min-w-150px">الأوامر</th>
                                </tr>
                            </thead>
                            <tbody class="fw-semibold text-gray-600">
                                @forelse($results as $result_page)
                                    <tr>
                                        <td><span class="text-gray-800 fw-bold">{{ $result_page->name }}</span></td>
                                        <td>{{ $result_page->capitalGovernorates?->name_ar ?? '-' }}</td>
                                        <td>{{ $result_page->age_category ?? '-' }}</td>
                                        <td>{{ $result_page->phone ?? '-' }}</td>
                                        <td>
                                            @if($result_page->audio)
                                                <audio controls preload="none" style="height:36px;max-width:220px;" src="{{ asset($result_page->audio) }}"></audio>
                                            @else
                                                <span class="text-muted">لا يوجد</span>
                                            @endif
                                        </td>
                                        <td><span class="fw-bold">{{ $result_page->quran_recitation_votes_count }}</span></td>
                                        <td>
                                            @if($result_page->status == 1)
                                                <span class="badge badge-light-success">معتمدة</span>
                                            @else
                                                <span class="badge badge-light-warning">بانتظار المراجعة</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($result_page->status == 1)
                                                <button onclick="document.getElementById('reject-form-{{$result_page->id}}').submit();" class="btn btn-sm btn-light-warning">إلغاء الاعتماد</button>
                                                <form id="reject-form-{{$result_page->id}}" method="post" action="{{ route('admin.quran_recitations.update',[app()->getLocale(), $result_page->id]) }}" class="d-none">
                                                    @method('PUT') @csrf
                                                    <input type="hidden" name="status" value="0">
                                                </form>
                                            @else
                                                <button onclick="document.getElementById('approve-form-{{$result_page->id}}').submit();" class="btn btn-sm btn-light-success">اعتماد</button>
                                                <form id="approve-form-{{$result_page->id}}" method="post" action="{{ route('admin.quran_recitations.update',[app()->getLocale(), $result_page->id]) }}" class="d-none">
                                                    @method('PUT') @csrf
                                                    <input type="hidden" name="status" value="1">
                                                </form>
                                            @endif

                                            <button onclick="if(confirm('هل أنت متأكد من الحذف؟')){document.getElementById('delete-form-{{$result_page->id}}').submit();}" class="btn btn-sm btn-light-danger">حذف</button>
                                            <form id="delete-form-{{$result_page->id}}" method="post" action="{{ route('admin.quran_recitations.destroy',[app()->getLocale(), $result_page->id]) }}" class="d-none">
                                                @method('DELETE') @csrf
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted py-10">لا توجد مشاركات بعد</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!--end::Card body-->
                </div>
            </div>
        </div>
        <!--end::Content-->

    </div>
</div>
<!--end:::Main-->


@endsection
