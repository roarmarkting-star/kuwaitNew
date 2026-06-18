<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use App\Models\City;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class CitiesController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "cities_list";
        $results = City::get();
        return view('admin.cities.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "cities_add";
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.cities.add', compact('dpage_id', 'capital_governorates'));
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
                'page_capital_governorate_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'cities');
              }

              $logo_name = "";
              if ($request->hasFile('page_logo')) {
                  $logo_name = $this->uploadFile($request->file('page_logo'), 'cities');
              }

              $new_data = new City;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            //   $new_data->details_ar = $request->page_details_ar;
            //   $new_data->description_ar = $request->page_description_ar;
            //   $new_data->metatag_ar = $request->page_metatag_ar;
            //   $new_data->logo = $logo_name;
            //   $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.cities.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $capital_governorate_id)
    {
        $results = City::where('capital_governorate_id', $capital_governorate_id)->get();
        return view('admin.cities.show', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "cities_list";
        $result_page = City::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.cities.edit', compact('result_page', 'dpage_id', 'capital_governorates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                'page_capital_governorate_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = City::find($id);

              $logo_name= $new_data->logo;
              if($request->hasFile('page_logo')){
                  $logo_name = $this->uploadFile($request->file('page_logo'),'cities');
                  $folder_path = public_path('/uploads/cities');
                  @unlink($folder_path.'/'.$new_data->logo);
              }

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'cities');
                  $folder_path = public_path('/uploads/cities');
                  @unlink($folder_path.'/'.$new_data->picture);
              }

            $new_data->name_ar = $request->page_name_ar;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            // $new_data->details_ar = $request->page_details_ar;
            // $new_data->description_ar = $request->page_description_ar;
            // $new_data->metatag_ar = $request->page_metatag_ar;
            // $new_data->logo = $logo_name;
            // $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.cities.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\cities  $cities
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = City::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/cities');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
