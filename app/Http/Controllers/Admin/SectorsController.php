<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use App\Models\City;
use App\Models\Area;
use App\Models\Sector;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class SectorsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "sectors_list";
        $results = Sector::get();
        return view('admin.sectors.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "sectors_add";
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.sectors.add', compact('dpage_id', 'capital_governorates'));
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
                'page_capital_governorate_id' => 'required',
                // 'page_city_id' => 'required',
                'page_area_id' => 'required',
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'sectors');
              }

              $logo_name = "";
              if ($request->hasFile('page_logo')) {
                  $logo_name = $this->uploadFile($request->file('page_logo'), 'sectors');
              }

              $new_data = new Sector;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            //   $new_data->city_id = $request->page_city_id;
              $new_data->area_id = $request->page_area_id;
            //   $new_data->details_ar = $request->page_details_ar;
            //   $new_data->description_ar = $request->page_description_ar;
            //   $new_data->metatag_ar = $request->page_metatag_ar;
            //   $new_data->logo = $logo_name;
            //   $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.sectors.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\sectors  $sectors
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $area_id)
    {
        $results = Sector::where('area_id', $area_id)->get();
        return view('admin.sectors.show', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\sectors  $sectors
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "sectors_list";
        $result_page = Sector::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::get();
        // $cities = City::where('capital_governorate_id', $result_page->capital_governorate_id)->get();
        $areas = Area::where('capital_governorate_id', $result_page->capital_governorate_id)->get();
        return view('admin.sectors.edit', compact('result_page', 'dpage_id', 'capital_governorates', 'areas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\sectors  $sectors
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                'page_capital_governorate_id' => 'required',
                // 'page_city_id' => 'required',
                'page_area_id' => 'required',
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = Sector::find($id);

              $logo_name= $new_data->logo;
              if($request->hasFile('page_logo')){
                  $logo_name = $this->uploadFile($request->file('page_logo'),'sectors');
                  $folder_path = public_path('/uploads/sectors');
                  @unlink($folder_path.'/'.$new_data->logo);
              }

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'sectors');
                  $folder_path = public_path('/uploads/sectors');
                  @unlink($folder_path.'/'.$new_data->picture);
              }

            $new_data->name_ar = $request->page_name_ar;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            // $new_data->city_id = $request->page_city_id;
            $new_data->area_id = $request->page_area_id;
            // $new_data->details_ar = $request->page_details_ar;
            // $new_data->description_ar = $request->page_description_ar;
            // $new_data->metatag_ar = $request->page_metatag_ar;
            // $new_data->logo = $logo_name;
            // $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.sectors.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\sectors  $sectors
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = Sector::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/sectors');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
