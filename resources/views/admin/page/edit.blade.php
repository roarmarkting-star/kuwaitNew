@extends('admin.layouts.menu')
@section('menu_content')
@endsection

@extends('admin.layouts.master')
@section('back_content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <small>{!! $title !!}</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> الرئيسية</a></li>
        <li class="active">{!! $view_title !!}</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">{!! $view_title !!}</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="{{ route('page.update',$result_page->id) }}" method="post" enctype="multipart/form-data">
              @method('PUT')
              @csrf
              <div class="box-body">

              @if(session('success_error'))
                        <div class="alert alert-success" role="alert">
                        {{session('success_error')}}
                        </div>
                        @endif

                        @if(session('failed_error'))
                        <div class="alert alert-danger" role="alert">
                        {{session('failed_error')}}
                        </div>
                        @endif

                <div class="form-group col-md-6">
                  <label for="exampleInputEmail1">الاسم</label>
                  <input type="text" class="form-control" name="page_name" value="{{$result_page->name}}" placeholder="الاسم" required>
                </div>

                <div class="form-group col-md-6">
                  <label for="exampleInputEmail1">Name</label>
                  <input type="text" class="form-control" name="page_name_en" value="{{$result_page->name_en}}" placeholder="Name">
                </div>
				  
                <div class="form-group col-md-6">
                  <label for="exampleInputPassword1">التفاصيل</label>
                  <textarea id="editor1" class="textarea" name="page_details" placeholder="التفاصيل" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details}}</textarea>
                </div>

                <div class="form-group col-md-6">
                  <label for="exampleInputPassword1">Details</label>
                  <textarea id="editor2" class="textarea" name="page_details_en" placeholder="Details" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details_en}}</textarea>
                </div>

                @if($result_page->id == 2)
                <div class="form-group col-md-12">
                  <label for="exampleInputPassword1">الخريطة</label>
                  <textarea name="page_map" placeholder="الخريطة" style="width: 100%; height: 100px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->map}}</textarea>
                </div>
                @endif

                @if($result_page->id == 8 || $result_page->id == 9)
                <div class="form-group col-md-4">
                  <label for="exampleInputEmail1">{{$result_page->id == 8 ? "عملاء سعداء" : "الرؤية" }}</label>
                  <input type="text" class="form-control" name="page_name2" value="{{$result_page->name2}}" placeholder='{{$result_page->id == 8 ? "عملاء سعداء" : "الرؤية" }}'>
                </div>

                <div class="form-group col-md-4">
                  <label for="exampleInputEmail1">{{$result_page->id == 8 ? "عمال اليد" : "المهمة"}}</label>
                  <input type="text" class="form-control" name="page_name3" value="{{$result_page->name3}}" placeholder='{{$result_page->id == 8 ? "عمال اليد" : "المهمة"}}'>
                </div>

                <div class="form-group col-md-4">
                  <label for="exampleInputEmail1">{{$result_page->id == 8 ? "خبراء نشطون" : "الاهداف"}}</label>
                  <input type="text" class="form-control" name="page_name4" value="{{$result_page->name4}}" placeholder='{{$result_page->id == 8 ? "خبراء نشطون" : "الاهداف"}}'>
                </div>
                @endif

                @if($result_page->id == 9)
                <div class="form-group col-md-4">
                  <label for="exampleInputEmail1">{{$result_page->id == 8 ? "Happy Client" : "Vision"}}</label>
                  <input type="text" class="form-control" name="page_name2_en" value="{{$result_page->name2_en}}" placeholder='{{$result_page->id == 8 ? "Happy Client" : "Vision"}}'>
                </div>

                <div class="form-group col-md-4">
                  <label for="exampleInputEmail1">{{$result_page->id == 8 ? "Hand Workers" : "Mission"}}</label>
                  <input type="text" class="form-control" name="page_name3_en" value="{{$result_page->name3_en}}" placeholder='{{$result_page->id == 8 ? "Hand Workers" : "Mission"}}'>
                </div>

                <div class="form-group col-md-4">
                  <label for="exampleInputEmail1">{{$result_page->id == 8 ? "Active Experts" : " Goals"}}</label>
                  <input type="text" class="form-control" name="page_name4_en" value="{{$result_page->name4_en}}" placeholder='{{$result_page->id == 8 ? "Active Experts" : " Goals"}}'>
                </div>          

                
                

                <div class="form-group col-md-4">
                <label for="exampleInputEmail1">{{$result_page->id == 8 ? "عملاء سعداء" : "الرؤية" }}</label>
                  <textarea id="editor3" class="textarea" name="page_details2" placeholder="التفاصيل" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details2}}</textarea>
                </div>

                <div class="form-group col-md-4">
                <label for="exampleInputEmail1">{{$result_page->id == 8 ? "عمال اليد" : "المهمة"}}</label>
                  <textarea id="editor5" class="textarea" name="page_details3" placeholder="التفاصيل" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details3}}</textarea>
                </div>              

                <div class="form-group col-md-4">
                <label for="exampleInputEmail1">{{$result_page->id == 8 ? "خبراء نشطون" : "الاهداف"}}</label>
                  <textarea id="editor7" class="textarea" name="page_details4" placeholder="التفاصيل" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details4}}</textarea>
                </div>
                
                <div class="form-group col-md-4">
                <label for="exampleInputEmail1">{{$result_page->id == 8 ? "Happy Client" : "Vision"}}</label>
                  <textarea id="editor4" name="page_details2_en" placeholder="Details" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details2_en}}</textarea>
                </div>

                <div class="form-group col-md-4">
                <label for="exampleInputEmail1">{{$result_page->id == 8 ? "Hand Workers" : "Mission"}}</label>
                  <textarea id="editor6" name="page_details3_en" placeholder="Details" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details3_en}}</textarea>
                </div>

                <div class="form-group col-md-4">
                <label for="exampleInputEmail1">{{$result_page->id == 8 ? "Active Experts" : " Goals"}}</label>
                  <textarea id="editor8" name="page_details4_en" placeholder="Details" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->details4_en}}</textarea>
                </div>
                @endif

                @if($result_page->id == 1 || $result_page->id == 2 || $result_page->id == 3 || $result_page->id == 4 || $result_page->id == 5 || $result_page->id == 6 || $result_page->id == 7)
                <div class="form-group col-md-6">
                    <label for="exampleInputPassword1">الكلمات الدلالية</label>
                    <textarea name="page_metatag" placeholder="الكلمات الدلالية" style="width: 100%; height: 100px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->metatag}}</textarea>
                </div>

                <div class="form-group col-md-6">
                    <label for="exampleInputPassword1">Metatag</label>
                    <textarea name="page_metatag_en" placeholder="metatag" style="width: 100%; height: 100px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">{{$result_page->metatag_en}} </textarea>
                </div>

                <div class="form-group col-md-6">
                  <label for="exampleInputPassword1">الوصف</label>
                  <textarea name="page_description" placeholder="الوصف" style="width: 100%; height: 100px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->description}}</textarea>
                </div>

                <div class="form-group col-md-6">
                  <label for="exampleInputPassword1">Descrition</label>
                  <textarea name="page_description_en" placeholder="Description" style="width: 100%; height: 100px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"> {{$result_page->description_en}}</textarea>
                </div>
                @endif

                @if($result_page->id == 1)
                <div class="form-group col-md-6">
                    <label for="exampleInputPassword1">الفيديو</label>
                    <input type="text" class="form-control" name="page_video" value="{{$result_page->video}}" placeholder="الفيديو">
                </div>
                @endif

                @if($result_page->id == 1 || $result_page->id == 9)
                <div class="form-group col-md-4">
                  <label for="exampleInputFile">الصورة</label>
                  <br>
                  @if($result_page->picture != "")
                  <img src="{{url($result_page->picture)}}" style="width: 100px; height: 100px;">
                  @endif
                  <br>
                  <input type="file" name="page_picture" style="float: right">
                </div>
                @endif

                @if($result_page->id == 9)
                <div class="form-group col-md-4">
                  <label for="exampleInputFile">الصورة</label>
                  <br>
                  @if($result_page->picture2 != "")
                  <img src="{{url($result_page->picture2)}}" style="width: 100px; height: 100px;">
                  @endif
                  <br>
                  <input type="file" name="page_picture2" style="float: right">
                </div>

                <div class="form-group col-md-4">
                  <label for="exampleInputFile">الصورة</label>
                  <br>
                  @if($result_page->picture3 != "")
                  <img src="{{url($result_page->picture3)}}" style="width: 100px; height: 100px;">
                  @endif
                  <br>
                  <input type="file" name="page_picture3" style="float: right">
                </div>
                @endif
                
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">حفظ</button>
              </div>
            </form>
          </div>
          <!-- /.box -->

        </div>
        <!--/.col (left) -->

      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

@endsection


