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
										<h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">اضف اقسام المناسبات</h1>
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
											<li class="breadcrumb-item text-muted">المناسبات</li>
											<!--end::Item-->
											<!--begin::Item-->
											<li class="breadcrumb-item">
												<span class="bullet bg-gray-500 w-5px h-2px"></span>
											</li>
											<!--end::Item-->
											<!--begin::Item-->
											<li class="breadcrumb-item text-muted">اضف اقسام المناسبات</li>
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
									<form id="kt_ecommerce_edit_order_form" class="form d-flex flex-column flex-lg-row" action="{{ route('admin.occasion_departments.store', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                                    @csrf

                                        <div class="d-flex flex-column gap-7 gap-lg-10 w-100 w-lg-300px mb-7 me-lg-10">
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
													<input class="form-check-input" type="checkbox" value="1" id="page_status" name="page_status" checked />
													<label class="form-check-label" for="page_status">مفعل</label>
													<!--end::Select2-->
													<!--begin::Description-->
													<div class="text-muted fs-7">ضبط حالة اقسام المناسبات.</div>
													<!--end::Description-->
												</div>
												<!--end::Card body-->
											</div>
											<!--end::Status-->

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
														<div class="fs-3 fw-bold mb-n2">تفاصيل اقسام المناسبات</div>
														<!--end::Title-->

														<!--begin::Input group-->
														<div class="d-flex flex-column flex-md-row gap-5">
															<div class="fv-row flex-row-fluid">
																<!--begin::Label-->
																<label class="required form-label">الاسم بالعربية</label>
																<!--end::Label-->
																<!--begin::Input-->
																<input class="form-control" name="page_name_ar" placeholder="الاسم بالعربية" required />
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
																<textarea class="form-control" name="page_description_ar" placeholder="الوصف بالعربية"></textarea>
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
																<textarea class="form-control" name="page_metatag_ar" placeholder="الكلمات الدلالية بالعربية"></textarea>
																<!--end::Input-->
															</div>
														</div>
														<!--end::Input group-->*/?>

														<!--begin::Checkbox-->
														<?php /*<div class="form-check form-check-custom form-check-solid">
															<input class="form-check-input" type="checkbox" value="" id="same_as_billing" checked="checked" />
															<label class="form-check-label" for="same_as_billing">Shipping address is the same as billing address</label>
														</div>*/?>
														<!--end::Checkbox-->

													</div>
													<!--end::Billing address-->
												</div>
												<!--end::Card body-->
											</div>
											<!--end::Order details-->

											<div class="d-flex justify-content-end">
												<!--begin::Button-->
												<a href="{{route('admin.occasion_departments.index', app()->getLocale())}}" id="kt_ecommerce_edit_order_cancel" class="btn btn-light me-5">الغاء</a>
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
