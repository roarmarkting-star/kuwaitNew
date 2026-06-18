<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use App\Models\Video;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class VideosController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "videos_list";
        $results = Video::get();
        return view('admin.videos.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "videos_add";
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.videos.add', compact('dpage_id', 'capital_governorates'));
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
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'videos');
              }

              parse_str(parse_url($request->page_video_link, PHP_URL_QUERY), $params);
              $video_id = $params['v'] ?? null;


              $new_data = new Video;
              $new_data->type = $request->page_type;
              $new_data->capital_governorate_id = $request->page_capital_governorate_id;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->description_ar = $request->page_description_ar;
              $new_data->metatag_ar = $request->page_metatag_ar;
              $new_data->video_link = $request->video_id;
              $new_data->date = $request->page_date;
              $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.videos.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\videos  $videos
     * @return \Illuminate\Http\Response
     */
    public function show(videos $videos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\videos  $videos
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "videos_list";
        $result_page = Video::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.videos.edit', compact('result_page', 'dpage_id', 'capital_governorates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\videos  $videos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_capital_governorate_id'=>'required',
                'page_name_ar'=>'required',
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = Video::find($id);

            //   return $request->page_status;

            $img_name= $new_data->picture;
            if($request->hasFile('page_picture')){
                $img_name = $this->uploadFile($request->file('page_picture'),'videos');
                $folder_path = public_path('/uploads/videos');
                @unlink($folder_path.'/'.$new_data->picture);
            }

            parse_str(parse_url($request->page_video_link, PHP_URL_QUERY), $params);
            $video_id = $params['v'] ?? null;

            $new_data->type = $request->page_type;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->details_ar = $request->page_details_ar;
            $new_data->description_ar = $request->page_description_ar;
            $new_data->metatag_ar = $request->page_metatag_ar;
            $new_data->date = $request->page_date;
            $new_data->video_link = $video_id;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.videos.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\videos  $videos
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = Video::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/videos');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
