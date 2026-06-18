<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Traits\FileUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = " الصفحات";
        $view_title = "عرض الصفحات";
        $dpage_id = 9;
        $result = Page::where('active', '1')->get();
        return view('admin.page.index', compact('result', 'title', 'view_title', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $title = " الصفحات";
        $view_title = "اضافة صفحة";
        $dpage_id = 9;
        return view('admin.page.add', compact('title', 'view_title', 'dpage_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $title = " الصفحات";
        $view_title = "تعديل  صفحة";
        $dpage_id = 9;
        $result_page = Page::where('id', $id)->first();
        return view('admin.page.edit', compact('result_page', 'title', 'view_title', 'dpage_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try{
            //validation
            $validateDate = $request->validate([
                'page_name'=>'required',
                'page_picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'page_picture2' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'page_picture3' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
              ]);

              $new_data = Page::find($id);

              $img_name = $new_data->picture;
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'page');
                  $folder_path = public_path($new_data->picture);
                  @unlink($folder_path);
              }

              $img_name2 = $new_data->picture2;
              if ($request->hasFile('page_picture2')) {
                  $img_name2 = $this->uploadFile($request->file('page_picture2'), 'page');
                  $folder_path2 = public_path($new_data->picture2);
                  @unlink($folder_path2);
              }

              $img_name3 = $new_data->picture3;
              if ($request->hasFile('page_picture3')) {
                  $img_name3 = $this->uploadFile($request->file('page_picture3'), 'page');
                  $folder_path3 = public_path($new_data->picture3);
                  @unlink($folder_path3);
              }

              $new_data->name = $request->page_name;
              $new_data->name_en = $request->page_name_en;
              $new_data->name2 = $request->page_name2;
              $new_data->name2_en = $request->page_name2_en;
              $new_data->name3 = $request->page_name3;
              $new_data->name3_en = $request->page_name3_en;
              $new_data->name4 = $request->page_name4;
              $new_data->name4_en = $request->page_name4_en;
              $new_data->details = $request->page_details;
              $new_data->details_en = $request->page_details_en;
              $new_data->details2 = $request->page_details2;
              $new_data->details2_en = $request->page_details2_en;
              $new_data->details3 = $request->page_details3;
              $new_data->details3_en = $request->page_details3_en;
              $new_data->details4 = $request->page_details4;
              $new_data->details4_en = $request->page_details4_en;
              $new_data->metatag = $request->page_metatag;
              $new_data->metatag_en = $request->page_metatag_en;
              $new_data->description = $request->page_description;
              $new_data->description_en = $request->page_description_en;
              $new_data->map = $request->page_map;              
              $new_data->video = $request->page_video;              
              $new_data->picture = $img_name;
              $new_data->picture2 = $img_name2;
              $new_data->picture3 = $img_name3;
              $new_data->active = '1';
              $new_data->save();
          return redirect(route('page.index'))->with('success_error', 'تم الحفظ بنجاح');
        }catch(\Exception $e){
          return redirect()->back()->with('failed_error', 'عفوا حدث خطا, الرجاء المحاولة مرة اخرى');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{
            $new_data = Page::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/page');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'تم الحذف بنجاح');
          }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'عفوا حدث خطا, الرجاء المحاولة مرة اخرى');
          }
    }

    public function active($id)
    {
        try{
            $new_data = Page::find($id);
            $statusActive = '1';
            if($new_data->active == '1'){$statusActive = '0';}
            $new_data->active = $statusActive;
            $new_data->save();
            return redirect()->back()->with('success_error', 'تم التفعيل بنجاح');
          }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'عفوا حدث خطا, الرجاء المحاولة مرة اخرى');
          }
    }

}
