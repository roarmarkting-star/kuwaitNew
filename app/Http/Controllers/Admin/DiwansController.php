<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use App\Models\City;
use App\Models\Area;
use App\Models\Sector;
use App\Models\Diwan;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class DiwansController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "diwans_list";
        $results = Diwan::get();
        return view('admin.diwans.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "diwans_add";
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.diwans.add', compact('dpage_id', 'capital_governorates'));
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
                $img_name = $this->uploadFile($request->file('page_picture'), 'diwans');
            }

            $logo_name = "";
            if ($request->hasFile('page_logo')) {
                $logo_name = $this->uploadFile($request->file('page_logo'), 'diwans');
            }

            $new_data = new Diwan;
            $new_data->diwan_num = $request->page_diwan_num;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            // $new_data->city_id = $request->page_city_id;
            $new_data->area_id = $request->page_area_id;
            $new_data->sector_id = $request->page_sector_id;
            $new_data->details_ar = $request->page_details_ar;
            $new_data->nickname_ar = $request->page_nickname_ar;
            $new_data->adress = $request->page_adress;
            $new_data->lane = $request->page_lane;
            $new_data->house = $request->page_house;
            $new_data->landmark = $request->page_landmark;
            $new_data->days = $request->page_days;
            $new_data->time_from = $request->page_time_from;
            $new_data->phone = $request->page_phone;
            $new_data->email = $request->page_email;
            $new_data->date = date('Y-m-d');

            // $new_data->description_ar = $request->page_description_ar;
            // $new_data->metatag_ar = $request->page_metatag_ar;
            // $new_data->logo = $logo_name;
            $new_data->picture = $img_name;
            $new_data->save();

            return redirect(route('admin.diwans.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\diwans  $diwans
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $area_id)
    {
        $results = Diwan::where('area_id', $area_id)->get();
        return view('admin.diwans.show', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\diwans  $diwans
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "diwans_list";
        $result_page = Diwan::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::get();
        // $cities = City::where('capital_governorate_id', $result_page->capital_governorate_id)->get();
        $areas = Area::where('capital_governorate_id', $result_page->capital_governorate_id)->get();
        $sectors = Sector::where('area_id', $result_page->area_id)->get();
        return view('admin.diwans.edit', compact('result_page', 'dpage_id', 'capital_governorates', 'areas', 'sectors'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\diwans  $diwans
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

            $new_data = Diwan::find($id);

            $logo_name= $new_data->logo;
            if($request->hasFile('page_logo')){
                $logo_name = $this->uploadFile($request->file('page_logo'),'diwans');
                $folder_path = public_path('/uploads/diwans');
                @unlink($folder_path.'/'.$new_data->logo);
            }

            $img_name= $new_data->picture;
            if($request->hasFile('page_picture')){
                $img_name = $this->uploadFile($request->file('page_picture'),'diwans');
                $folder_path = public_path('/uploads/diwans');
                @unlink($folder_path.'/'.$new_data->picture);
            }

            $new_data->diwan_num = $request->page_diwan_num;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            // $new_data->city_id = $request->page_city_id;
            $new_data->area_id = $request->page_area_id;
            $new_data->sector_id = $request->page_sector_id;
            $new_data->details_ar = $request->page_details_ar;
            $new_data->nickname_ar = $request->page_nickname_ar;
            $new_data->adress = $request->page_adress;
            $new_data->lane = $request->page_lane;
            $new_data->house = $request->page_house;
            $new_data->landmark = $request->page_landmark;
            $new_data->days = $request->page_days;
            $new_data->time_from = $request->page_time_from;
            $new_data->phone = $request->page_phone;
            $new_data->email = $request->page_email;
            $new_data->date = date('Y-m-d');

            // $new_data->description_ar = $request->page_description_ar;
            // $new_data->metatag_ar = $request->page_metatag_ar;
            // $new_data->logo = $logo_name;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.diwans.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\diwans  $diwans
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = Diwan::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/diwans');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
