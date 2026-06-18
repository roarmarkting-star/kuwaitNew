<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferDepartment;
use App\Models\OfferSubDepartment;
use App\Models\CapitalGovernorate;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class OfferSubDepartmentsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "offer_sub_departments_list";
        $results = OfferSubDepartment::get();
        return view('admin.offer_sub_departments.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "offer_sub_departments_add";
        $offer_departments = OfferDepartment::get();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.offer_sub_departments.add', compact('dpage_id', 'offer_departments', 'capital_governorates'));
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
                // 'page_offer_department_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

            $img_name = "";
            if ($request->hasFile('page_picture')) {
                $img_name = $this->uploadFile($request->file('page_picture'), 'offer_sub_departments');
            }

            $logo_name = "";
            if ($request->hasFile('page_logo')) {
                $logo_name = $this->uploadFile($request->file('page_logo'), 'offer_sub_departments');
            }

            $new_data = new OfferSubDepartment;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->offer_department_id = 1;
        //   $new_data->details_ar = $request->page_details_ar;
            $new_data->description_ar = $request->page_description_ar;
            $new_data->metatag_ar = $request->page_metatag_ar;
        //   $new_data->logo = $logo_name;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();

            return redirect(route('admin.offer_sub_departments.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\offer_sub_departments  $offer_sub_departments
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $offer_department_id)
    {
        $results = OfferSubDepartment::where('offer_department_id', $offer_department_id)->get();
        return view('admin.offer_sub_departments.show', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\offer_sub_departments  $offer_sub_departments
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "offer_sub_departments_list";
        $result_page = OfferSubDepartment::where('id', $id)->first();
        $offer_departments = OfferDepartment::get();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.offer_sub_departments.edit', compact('result_page', 'dpage_id', 'offer_departments', 'capital_governorates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\offer_sub_departments  $offer_sub_departments
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                // 'page_offer_department_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
            $new_data = OfferSubDepartment::find($id);

            $logo_name= $new_data->logo;
            if($request->hasFile('page_logo')){
                $logo_name = $this->uploadFile($request->file('page_logo'),'offer_sub_departments');
                $folder_path = public_path('/uploads/offer_sub_departments');
                @unlink($folder_path.'/'.$new_data->logo);
            }

            $img_name= $new_data->picture;
            if($request->hasFile('page_picture')){
                $img_name = $this->uploadFile($request->file('page_picture'),'offer_sub_departments');
                $folder_path = public_path('/uploads/offer_sub_departments');
                @unlink($folder_path.'/'.$new_data->picture);
            }

            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->offer_department_id = 1;
            // $new_data->details_ar = $request->page_details_ar;
            $new_data->description_ar = $request->page_description_ar;
            $new_data->metatag_ar = $request->page_metatag_ar;
            // $new_data->logo = $logo_name;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.offer_sub_departments.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\offer_sub_departments  $offer_sub_departments
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = OfferSubDepartment::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/offer_sub_departments');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
