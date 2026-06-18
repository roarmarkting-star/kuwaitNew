<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientOpinion;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class ClientOpinionsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "client_opinions_list";
        $results = ClientOpinion::get();
        return view('admin.client_opinions.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "client_opinions_add";
        return view('admin.client_opinions.add', compact('dpage_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                'page_name_en'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'client_opinions');
              }

              $new_data = new ClientOpinion;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->name_en = $request->page_name_en;
              $new_data->title_ar = $request->page_title_ar;
              $new_data->title_en = $request->page_title_en;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->details_en = $request->page_details_en;
              $new_data->picture = $img_name;
              $new_data->status = 1;
              $new_data->save();

            return redirect(route('admin.client_opinions.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\client_opinions  $client_opinions
     * @return \Illuminate\Http\Response
     */
    public function show(client_opinions $client_opinions)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\client_opinions  $client_opinions
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "client_opinions_list";
        $result_page = ClientOpinion::where('id', $id)->first();
        return view('admin.client_opinions.edit', compact('result_page', 'dpage_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\client_opinions  $client_opinions
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                'page_name_en'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = ClientOpinion::find($id);

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'client_opinions');
                  $folder_path = public_path('/uploads/client_opinions');
                  @unlink($folder_path.'/'.$new_data->picture);
              }

              $new_data->name_ar = $request->page_name_ar;
              $new_data->name_en = $request->page_name_en;
              $new_data->title_ar = $request->page_title_ar;
              $new_data->title_en = $request->page_title_en;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->details_en = $request->page_details_en;
              $new_data->picture = $img_name;
              $new_data->status = 1;
              $new_data->save();
            return redirect(route('admin.client_opinions.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\client_opinions  $client_opinions
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = ClientOpinion::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/client_opinions');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
