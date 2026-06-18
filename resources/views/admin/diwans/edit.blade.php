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
								<!--begin::Toolbar container-->
								<div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
									<!--begin::Page title-->
									<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
										<!--begin::Title-->
										<h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">تعديل الديوان</h1>
										<!--end::Title-->
										<!--begin::Breadcrumb-->
										<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
											<!--begin::Item-->
											<li class="breadcrumb-item text-muted">
												<a href="{{route('admin.dashboard', app()->getLocale())}}" class="text-muted text-hover-primary">الرئيسية</a>
											</li>
											<!--end::Item-->
											<!--begin::Item-->
											<li class="breadcrumb-item">
												<span class="bullet bg-gray-500 w-5px h-2px"></span>
											</li>
											<!--end::Item-->
											<!--begin::Item-->
											<li class="breadcrumb-item text-muted">الدواوين</li>
											<!--end::Item-->
											<!--begin::Item-->
											<li class="breadcrumb-item">
												<span class="bullet bg-gray-500 w-5px h-2px"></span>
											</li>
											<!--end::Item-->
											<!--begin::Item-->
											<li class="breadcrumb-item text-muted">تعديل الديوان</li>
											<!--end::Item-->
										</ul>
										<!--end::Breadcrumb-->
									</div>
									<!--end::Page title-->
								</div>
								<!--end::Toolbar container-->
							</div>
							<!--end::Toolbar-->


							<!--begin::Content-->
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<!--begin::Content container-->
								<div id="kt_app_content_container" class="app-container container-xxl">
									<!--begin::Form-->
									<form id="kt_ecommerce_edit_order_form" class="form d-flex flex-column flex-lg-row" action="{{ route('admin.diwans.update',[app()->getLocale(), $result_page->id]) }}" method="post" enctype="multipart/form-data">
                                        @method('PUT')
                                        @csrf


                                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
											<!--begin::Thumbnail settings-->
                                            <div class="card card-flush py-4">
                                                <!--begin::Card header-->
                                                <div class="card-header">
                                                    <!--begin::Card title-->
                                                    <div class="card-title">
                                                        <h2>المحافظات</h2>
                                                    </div>
                                                    <!--end::Card title-->
                                                </div>
                                                <!--end::Card header-->
                                                <!--begin::Card body-->
                                                <div class="card-body pt-0">
                                                    <!--begin::Input group-->
                                                    <!--begin::Label-->
                                                    <label class="form-label">اختار محافظة</label>
                                                    <!--end::Label-->
                                                    <!--begin::Select2-->
                                                    <select required class="form-select mb-2" id="page_capital_governorate_id" name="page_capital_governorate_id" data-control="select2" data-placeholder="Select an option" data-allow-clear="true">
                                                        <option></option>
                                                        @if($capital_governorates)
                                                            @foreach($capital_governorates as $capital_governorate)
                                                                <option value="{{$capital_governorate->id}}" {{$capital_governorate->id == $result_page->capital_governorate_id? "selected" : ""}}>{{$capital_governorate->name_ar}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                    <!--end::Select2-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7 mb-7">إضافة الديوان الى المحافظات.</div>
                                                    <!--end::Description-->
                                                    <!--end::Input group-->
                                                </div>
                                                <!--end::Card body-->
                                            </div>
											<!--end::Thumbnail settings-->

                                            <!--begin::Thumbnail settings-->
                                            <?php /*<div class="card card-flush py-4">
                                                <!--begin::Card header-->
                                                <div class="card-header">
                                                    <!--begin::Card title-->
                                                    <div class="card-title">
                                                        <h2>المدن</h2>
                                                    </div>
                                                    <!--end::Card title-->
                                                </div>
                                                <!--end::Card header-->
                                                <!--begin::Card body-->
                                                <div class="card-body pt-0">
                                                    <!--begin::Input group-->
                                                    <!--begin::Label-->
                                                    <label class="form-label">اختار مدينة</label>
                                                    <!--end::Label-->
                                                    <!--begin::Select2-->
                                                    <select required class="form-select mb-2" name="page_city_id" id="page_city_id" data-control="select2" data-placeholder="Select an option" data-allow-clear="true">
                                                        <option></option>
                                                        @if($cities)
                                                            @foreach($cities as $city)
                                                                <option value="{{$city->id}}" {{$city->id == $result_page->city_id? "selected" : ""}}>{{$city->name_ar}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                    <!--end::Select2-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7 mb-7">إضافة الديوان الى الدواوين.</div>
                                                    <!--end::Description-->
                                                    <!--end::Input group-->
                                                </div>
                                                <!--end::Card body-->
                                            </div>*/?>
											<!--end::Thumbnail settings-->

                                            <!--begin::Thumbnail settings-->
                                            <div class="card card-flush py-4">
                                                <!--begin::Card header-->
                                                <div class="card-header">
                                                    <!--begin::Card title-->
                                                    <div class="card-title">
                                                        <h2>الدواوين</h2>
                                                    </div>
                                                    <!--end::Card title-->
                                                </div>
                                                <!--end::Card header-->
                                                <!--begin::Card body-->
                                                <div class="card-body pt-0">
                                                    <!--begin::Input group-->
                                                    <!--begin::Label-->
                                                    <label class="form-label">اختار منطقة</label>
                                                    <!--end::Label-->
                                                    <!--begin::Select2-->
                                                    <select required class="form-select mb-2" name="page_area_id" id="page_area_id" data-control="select2" data-placeholder="Select an option" data-allow-clear="true">
                                                        <option></option>
                                                        @if($areas)
                                                            @foreach($areas as $area)
                                                                <option value="{{$area->id}}" {{$area->id == $result_page->area_id? "selected" : ""}}>{{$area->name_ar}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                    <!--end::Select2-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7 mb-7">إضافة الديوان الى الدواوين.</div>
                                                    <!--end::Description-->
                                                    <!--end::Input group-->
                                                </div>
                                                <!--end::Card body-->
                                            </div>
											<!--end::Thumbnail settings-->

                                            <!--begin::Thumbnail settings-->
                                            <div class="card card-flush py-4">
                                                <!--begin::Card header-->
                                                <div class="card-header">
                                                    <!--begin::Card title-->
                                                    <div class="card-title">
                                                        <h2>الدواوين</h2>
                                                    </div>
                                                    <!--end::Card title-->
                                                </div>
                                                <!--end::Card header-->

                                                <!--begin::Card body-->
                                                <div class="card-body pt-0">
                                                    <!--begin::Input group-->
                                                    <!--begin::Label-->
                                                    <label class="form-label">اختار قطاع</label>
                                                    <!--end::Label-->
                                                    <!--begin::Select2-->
                                                    <select required class="form-select mb-2" name="page_sector_id" id="page_sector_id" data-control="select2" data-placeholder="Select an option" data-allow-clear="true">
                                                        <option></option>
                                                        @if($sectors)
                                                            @foreach($sectors as $sector)
                                                                <option value="{{$sector->id}}" {{$sector->id == $result_page->sector_id? "selected" : ""}}>{{$sector->name_ar}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                    <!--end::Select2-->
                                                    <!--begin::Description-->
                                                    <div class="text-muted fs-7 mb-7">إضافة الديوان الى القطاع.</div>
                                                    <!--end::Description-->
                                                    <!--end::Input group-->
                                                </div>
                                                <!--end::Card body-->
                                            </div>
											<!--end::Thumbnail settings-->

											<!--begin::Status-->
											<div class="card card-flush py-4">
												<!--begin::Card header-->
												<div class="card-header">
													<!--begin::Card title-->
													<div class="card-title">
														<h2>الحالة</h2>
													</div>
													<!--end::Card title-->
													<!--begin::Card toolbar-->
													<div class="card-toolbar">
														<div class="rounded-circle bg-success w-15px h-15px" id="kt_ecommerce_add_product_status"></div>
													</div>
													<!--begin::Card toolbar-->
												</div>
												<!--end::Card header-->
												<!--begin::Card body-->
												<div class="card-body pt-0">
													<!--begin::Select2-->
													<input class="form-check-input" type="checkbox" value="1" id="page_status" name="page_status" {{ $result_page->status == 1 ? 'checked' : '' }} />
													<label class="form-check-label" for="page_status">مفعل</label>
													<!--end::Select2-->
													<!--begin::Description-->
													<div class="text-muted fs-7">ضبط حالة المدينه.</div>
													<!--end::Description-->
												</div>
												<!--end::Card body-->
											</div>
											<!--end::Status-->

                                            <!--begin::Thumbnail settings-->
											<div class="card card-flush py-4">
												<!--begin::Card header-->
												<div class="card-header">
													<!--begin::Card title-->
													<div class="card-title">
														<h2>الصورة</h2>
													</div>
													<!--end::Card title-->
												</div>
												<!--end::Card header-->
												<!--begin::Card body-->
												<div class="card-body text-center pt-0">
													<!--begin::Image input-->
													<!--begin::Image input placeholder-->
                                                    @if($result_page->picture != "")
                                                        <img src="{{asset($result_page->picture)}}" style="width: 100px; height: 100px;"><br><br>
                                                    @endif
                                                    <style>.image-input-placeholder { background-image: url("{{asset('admin/'.app()->getLocale().'/assets/media/svg/files/blank-image.svg')}}"); } [data-bs-theme="dark"] .image-input-placeholder { background-image: url("{{asset('admin/'.app()->getLocale().'/assets/media/svg/files/blank-image-dark.svg')}}"); }</style>
													<!--end::Image input placeholder-->
													<div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3" data-kt-image-input="true">
														<!--begin::Preview existing avatar-->
														<div class="image-input-wrapper w-150px h-150px"></div>
														<!--end::Preview existing avatar-->
														<!--begin::Label-->
														<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
															<i class="ki-duotone ki-pencil fs-7">
																<span class="path1"></span>
																<span class="path2"></span>
															</i>
															<!--begin::Inputs-->
                                                            <input type="file" name="page_picture" accept=".png, .jpg, .jpeg" />
                                                            <input type="hidden" name="avatar_remove" />
															<!--end::Inputs-->
														</label>
														<!--end::Label-->
														<!--begin::Cancel-->
														<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
															<i class="ki-duotone ki-cross fs-2">
																<span class="path1"></span>
																<span class="path2"></span>
															</i>
														</span>
														<!--end::Cancel-->
														<!--begin::Remove-->
														<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
															<i class="ki-duotone ki-cross fs-2">
																<span class="path1"></span>
																<span class="path2"></span>
															</i>
														</span>
														<!--end::Remove-->
													</div>
													<!--end::Image input-->
													<!--begin::Description-->
                                                    <div class="text-muted fs-7">قم بتعيين الصورة المصغرة للفئة. يتم قبول ملفات الصور *.png و*.jpg و*.jpeg فقط</div>
													<!--end::Description-->
												</div>
												<!--end::Card body-->
											</div>
											<!--end::Thumbnail settings-->

										</div>
										<!--end::Aside column-->

										<!--begin::Main column-->
										<div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">

											<!--begin::Order details-->
											<div class="card card-flush py-4">

												<!--begin::Card body-->
												<div class="card-body pt-0">
													<!--begin::Billing address-->
													<div class="d-flex flex-column gap-5 gap-md-7">
														<!--begin::Title-->
														<div class="fs-3 fw-bold mb-n2">تفاصيل الديوان</div>
														<!--end::Title-->

														<!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">رقم الديوانية</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_diwan_num" value="{{$result_page->diwan_num}}" placeholder="رقم الديوانية" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">الاسم بالعربية</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_name_ar" value="{{$result_page->name_ar}}" placeholder="الاسم بالعربية" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">اسم الشهرة</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_nickname_ar" value="{{$result_page->nickname_ar}}" placeholder="اسم الشهرة" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">شارع</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_adress" value="{{$result_page->adress}}" placeholder="شارع" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">جادة</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_lane" value="{{$result_page->lane}}" placeholder="جادة" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">منزل</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_house" value="{{$result_page->house}}" placeholder="منزل" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">معلم معروف</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_landmark" value="{{$result_page->landmark}}" placeholder="معلم معروف" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">يوم</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_days" value="{{$result_page->days}}" placeholder="يوم" required />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="form-label">زمن</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" type="text" name="page_time_from" value="{{$result_page->time_from}}" placeholder="زمن" />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="form-label">رقم الهاتف</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" type="text" name="page_phone" value="{{$result_page->phone}}" placeholder="رقم الهاتف" />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="form-label">البريد الإلكتروني</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" type="text" name="page_email" value="{{$result_page->email}}" placeholder="البريد الإلكتروني" />
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="form-label">تفاصيل بالعربية</label>
																<!--end::Label-->
																<!--begin::Input-->
																<textarea class="form-control" id="editor1" name="page_details_ar" placeholder="تفاصيل بالعربية">{{$result_page->details_ar}}</textarea>
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->


                                                        <!--begin::Input group-->
														<?php /*<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="form-label">الوصف بالعربية</label>
																<!--end::Label-->
																<!--begin::Input-->
																<textsector class="form-control" name="page_description_ar" placeholder="الوصف بالعربية">{{$result_page->description_ar}}</textsector>
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="form-label">الكلمات الدلالية بالعربية</label>
																<!--end::Label-->
																<!--begin::Input-->
																<textsector class="form-control" name="page_metatag_ar" placeholder="الكلمات الدلالية بالعربية">{{$result_page->metatag_ar}}</textsector>
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->

                                                        <div class="d-flex">
                                                            <!--begin::Card body-->
                                                            <div class="card-body text-center pt-0 w-50">
                                                                <!--begin::Image input-->
                                                                <!--begin::Image input placeholder-->
                                                                @if($result_page->logo != "")
                                                                    <img src="{{asset($result_page->logo)}}" style="width: 100px; height: 100px;">
                                                                @endif
                                                                <br><br>
                                                                <style>.image-input-placeholder { background-image: url("{{asset('admin/'.app()->getLocale().'/assets/media/svg/files/blank-image.svg')}}"); } [data-bs-theme="dark"] .image-input-placeholder { background-image: url("{{asset('admin/'.app()->getLocale().'/assets/media/svg/files/blank-image-dark.svg')}}"); }</style>
                                                                <!--end::Image input placeholder-->
                                                                <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3" data-kt-image-input="true">
                                                                    <!--begin::Preview existing avatar-->
                                                                    <div class="image-input-wrapper w-150px h-150px"></div>
                                                                    <!--end::Preview existing avatar-->
                                                                    <!--begin::Label-->
                                                                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                                                        <i class="ki-duotone ki-pencil fs-7">
                                                                            <span class="path1"></span>
                                                                            <span class="path2"></span>
                                                                        </i>
                                                                        <!--begin::Inputs-->
                                                                        <input type="file" name="page_logo" accept=".png, .jpg, .jpeg" />
                                                                        <input type="hidden" name="avatar_remove" />
                                                                        <!--end::Inputs-->
                                                                    </label>
                                                                    <!--end::Label-->
                                                                    <!--begin::Cancel-->
                                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                                                        <i class="ki-duotone ki-cross fs-2">
                                                                            <span class="path1"></span>
                                                                            <span class="path2"></span>
                                                                        </i>
                                                                    </span>
                                                                    <!--end::Cancel-->
                                                                    <!--begin::Remove-->
                                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                                                        <i class="ki-duotone ki-cross fs-2">
                                                                            <span class="path1"></span>
                                                                            <span class="path2"></span>
                                                                        </i>
                                                                    </span>
                                                                    <!--end::Remove-->
                                                                </div>
                                                                <!--end::Image input-->
                                                                <!--begin::Description-->
                                                                <div class="text-muted fs-7">قم بتعيين اللوجو. يتم قبول ملفات الصور *.png و*.jpg و*.jpeg فقط</div>
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Card body-->

                                                            <!--begin::Card body-->
                                                            <div class="card-body text-center pt-0 w-50">
                                                                <!--begin::Image input-->
                                                                <!--begin::Image input placeholder-->
                                                                @if($result_page->picture != "")
                                                                    <img src="{{asset($result_page->picture)}}" style="width: 100px; height: 100px;">
                                                                @endif
                                                                <br><br>
                                                                <style>.image-input-placeholder { background-image: url("{{asset('admin/'.app()->getLocale().'/assets/media/svg/files/blank-image.svg')}}"); } [data-bs-theme="dark"] .image-input-placeholder { background-image: url("{{asset('admin/'.app()->getLocale().'/assets/media/svg/files/blank-image-dark.svg')}}"); }</style>
                                                                <!--end::Image input placeholder-->
                                                                <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3" data-kt-image-input="true">
                                                                    <!--begin::Preview existing avatar-->
                                                                    <div class="image-input-wrapper w-150px h-150px"></div>
                                                                    <!--end::Preview existing avatar-->
                                                                    <!--begin::Label-->
                                                                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                                                        <i class="ki-duotone ki-pencil fs-7">
                                                                            <span class="path1"></span>
                                                                            <span class="path2"></span>
                                                                        </i>
                                                                        <!--begin::Inputs-->
                                                                        <input type="file" name="page_picture" accept=".png, .jpg, .jpeg" />
                                                                        <input type="hidden" name="avatar_remove" />
                                                                        <!--end::Inputs-->
                                                                    </label>
                                                                    <!--end::Label-->
                                                                    <!--begin::Cancel-->
                                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                                                        <i class="ki-duotone ki-cross fs-2">
                                                                            <span class="path1"></span>
                                                                            <span class="path2"></span>
                                                                        </i>
                                                                    </span>
                                                                    <!--end::Cancel-->
                                                                    <!--begin::Remove-->
                                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                                                        <i class="ki-duotone ki-cross fs-2">
                                                                            <span class="path1"></span>
                                                                            <span class="path2"></span>
                                                                        </i>
                                                                    </span>
                                                                    <!--end::Remove-->
                                                                </div>
                                                                <!--end::Image input-->
                                                                <!--begin::Description-->
                                                                <div class="text-muted fs-7">قم بتعيين الصورة المصغرة للفئة. يتم قبول ملفات الصور *.png و*.jpg و*.jpeg فقط</div>
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Card body-->
                                                        </div>*/?>



													</div>
													<!--end::Billing address-->
												</div>
												<!--end::Card body-->
											</div>
											<!--end::Order details-->

											<div class="d-flex justify-content-end">
												<!--begin::Button-->
												<a href="{{route('admin.diwans.index', app()->getLocale())}}" id="kt_ecommerce_edit_order_cancel" class="btn btn-light me-5">الغاء</a>
												<!--end::Button-->
												<!--begin::Button-->
												<button type="submit" id="kt_ecommerce_edit_order_submit" class="btn btn-primary">
                                                    <span class="indicator-label">حفظ التعديلات</span>
													<span class="indicator-progress">Please wait...
													<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
												</button>
												<!--end::Button-->
											</div>
										</div>
										<!--end::Main column-->
									</form>
									<!--end::Form-->
								</div>
								<!--end::Content container-->
							</div>
							<!--end::Content-->
						</div>
						<!--end::Content wrapper-->


					</div>
					<!--end:::Main-->

@endsection

<!-- Load jQuery first -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- Then your script -->
<script>
    $(document).ready(function() {
        $(document).on("change", "#page_capital_governorate_id", function() {
            var capital_governorate_id = $(this).val();
            if (!capital_governorate_id) return;

            var map_url = "{{ route('admin.cities.show', [app()->getLocale(), ':id']) }}";
            map_url = map_url.replace(':id', capital_governorate_id);

            $("#page_area_id").html('<option>Loading...</option>');

            $.get(map_url, function(data) {
                $("#page_area_id").html(data);
            }).fail(function() {
                $("#page_area_id").html('<option>Error loading</option>');
            });
        });

        <?php /*$(document).on("change", "#page_city_id", function() {
            var city_id = $(this).val();
            if (!city_id) return;

            var map_url = "{{ route('admin.areas.show', [app()->getLocale(), ':id']) }}";
            map_url = map_url.replace(':id', city_id);

            $("#page_area_id").html('<option>Loading...</option>');

            $.get(map_url, function(data) {
                $("#page_area_id").html(data);
            }).fail(function() {
                $("#page_area_id").html('<option>Error loading</option>');
            });
        });*/?>

        $(document).on("change", "#page_area_id", function() {
            var area_id = $(this).val();
            if (!area_id) return;

            var map_url = "{{ route('admin.sectors.show', [app()->getLocale(), ':id']) }}";
            map_url = map_url.replace(':id', area_id);

            $("#page_sector_id").html('<option>Loading...</option>');

            $.get(map_url, function(data) {
                $("#page_sector_id").html(data);
            }).fail(function() {
                $("#page_sector_id").html('<option>Error loading</option>');
            });
        });
    });
</script>
