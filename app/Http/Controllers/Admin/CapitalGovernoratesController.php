<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class CapitalGovernoratesController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "capital_governorates_list";
        $results = CapitalGovernorate::get();
        return view('admin.capital_governorates.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "capital_governorates_add";
        return view('admin.capital_governorates.add', compact('dpage_id'));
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
                'page_name_ar'=>'required',
                'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'capital_governorates');
              }

              $logo_name = "";
              if ($request->hasFile('page_logo')) {
                  $logo_name = $this->uploadFile($request->file('page_logo'), 'capital_governorates');
              }

              $new_data = new CapitalGovernorate;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->description_ar = $request->page_description_ar;
              $new_data->metatag_ar = $request->page_metatag_ar;
              $new_data->logo = $logo_name;
              $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.capital_governorates.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\capital_governorates  $capital_governorates
     * @return \Illuminate\Http\Response
     */
    public function show(capital_governorates $capital_governorates)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\capital_governorates  $capital_governorates
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "capital_governorates_list";
        $result_page = CapitalGovernorate::where('id', $id)->first();
        return view('admin.capital_governorates.edit', compact('result_page', 'dpage_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\capital_governorates  $capital_governorates
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = CapitalGovernorate::find($id);

            //   return $request->page_status;

              $logo_name= $new_data->logo;
              if($request->hasFile('page_logo')){
                  $logo_name = $this->uploadFile($request->file('page_logo'),'capital_governorates');
                  $folder_path = public_path('/uploads/capital_governorates');
                  @unlink($folder_path.'/'.$new_data->logo);
              }

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'capital_governorates');
                  $folder_path = public_path('/uploads/capital_governorates');
                  @unlink($folder_path.'/'.$new_data->picture);
              }

            $new_data->name_ar = $request->page_name_ar;
            $new_data->details_ar = $request->page_details_ar;
            $new_data->description_ar = $request->page_description_ar;
            $new_data->metatag_ar = $request->page_metatag_ar;
            $new_data->logo = $logo_name;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.capital_governorates.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\capital_governorates  $capital_governorates
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = CapitalGovernorate::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/capital_governorates');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
