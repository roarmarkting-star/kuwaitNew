<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use App\Models\News;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class NewsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($locale)
    {
        $dpage_id = "news_list";
        $results = News::where('type', 'news')->get();
        $type = "news";
        $id = null;
        return view('admin.news.index', compact('results', 'dpage_id', 'type', 'id'));
    }

    public function offer_index($locale, $id)
    {
        $dpage_id = "news_list";
        $results = News::where('type', 'offer')->where('offer_sub_department_id', $id)->get();
        $type = "offer";
        return view('admin.news.index', compact('results', 'dpage_id', 'type', 'id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($locale)
    {
        $dpage_id = "news_add";
        $type = "news";
        $id = null;
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.news.add', compact('dpage_id', 'capital_governorates', 'type', 'id'));
    }

    public function offer_create($locale, $id)
    {
        $dpage_id = "news_add";
        $type = "offer";
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.news.add', compact('dpage_id', 'capital_governorates', 'id', 'type'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_capital_governorate_id'=>'required',
                'page_name_ar'=>'required',
                'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'news');
              }

              $new_data = new News;
              $new_data->type = $request->type;
              $new_data->offer_sub_department_id = $request->page_offer_sub_department_id;
              $new_data->capital_governorate_id = $request->page_capital_governorate_id;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->description_ar = $request->page_description_ar;
              $new_data->metatag_ar = $request->page_metatag_ar;
              $new_data->date = $request->page_date;
              $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            if($request->type == "news"){
                return redirect(route('admin.news.index', app()->getLocale()))->with('success_error', 'Saved successfully');
            }else{
                return redirect(route('admin.offer-news.index', [app()->getLocale(), $request->page_offer_sub_department_id]))->with('success_error', 'Saved successfully');
            }
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\news  $news
     * @return \Illuminate\Http\Response
     */
    public function show(news $news)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\news  $news
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "news_list";
        $result_page = News::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.news.edit', compact('result_page', 'dpage_id', 'capital_governorates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\news  $news
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_capital_governorate_id'=>'required',
                'page_name_ar'=>'required',
                'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = News::find($id);

            //   return $request->page_status;

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'news');
                  $folder_path = public_path('/uploads/news');
                  @unlink($folder_path.'/'.$new_data->picture);
              }

            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->details_ar = $request->page_details_ar;
            $new_data->description_ar = $request->page_description_ar;
            $new_data->metatag_ar = $request->page_metatag_ar;
            $new_data->date = $request->page_date;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            if($new_data->type == "news"){
                return redirect(route('admin.news.index', app()->getLocale()))->with('success_error', 'Saved successfully');
            }else{
                return redirect(route('admin.offer-news.index', [app()->getLocale(), $new_data->offer_sub_department_id]))->with('success_error', 'Saved successfully');
            }
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\news  $news
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = News::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/news');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
