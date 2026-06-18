<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferDepartment;
use App\Models\PhotoContest;
use App\Models\CapitalGovernorate;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class PhotoContestsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "photo_contests_list";
        $results = PhotoContest::get();
        return view('admin.photo_contests.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "photo_contests_add";
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.photo_contests.add', compact('dpage_id', 'capital_governorates'));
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
                'page_name'=>'required',
                // 'page_offer_department_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

            //add gellery
            $gellery_name = "";
            if($request->hasFile('page_gellery')){
                // if(count($request->file('page_gellery')) > 5){
                //     $gellery_errors = "عفوا الحد الاقصى للصور 5  صور فقط";
                //     return redirect()->back()->withErrors($gellery_errors);
                // }

            $gellery = [];
            foreach($request->file('page_gellery') as $pic){
                $gellery_name = $this->uploadFile($pic,'photo_contests');
                array_push($gellery,$gellery_name);
            }
            $gellery_name = implode(',',$gellery);
            }


            $new_data = new PhotoContest;
            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            $new_data->name = $request->page_name;
            $new_data->phone = $request->page_phone;
            $new_data->date = $request->page_date;
        //   $new_data->details_ar = $request->page_details_ar;
        //   $new_data->logo = $logo_name;
            $new_data->picture = $gellery_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();

            return redirect(route('admin.photo_contests.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\photo_contests  $photo_contests
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $offer_department_id)
    {
        $results = PhotoContest::where('offer_department_id', $offer_department_id)->get();
        return view('admin.photo_contests.show', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\photo_contests  $photo_contests
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "photo_contests_list";
        $result_page = PhotoContest::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.photo_contests.edit', compact('result_page', 'dpage_id', 'capital_governorates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\photo_contests  $photo_contests
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name'=>'required',
                // 'page_offer_department_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
            $new_data = PhotoContest::find($id);

            //add gellery
            $gellery_name = $new_data->picture;
            if($request->hasFile('page_gellery')){
                //delete old pictures
                if($gellery_name != ""){
                    $pictures = explode(',',$gellery_name);
                    foreach($pictures as $pic){
                        $folder_path = public_path('/uploads/photo_contests');
                        @unlink($folder_path . '/' . $pic);
                    }
                }

                $gellery = [];
                foreach($request->file('page_gellery') as $pic){
                    $gellery_name = $this->uploadFile($pic,'photo_contests');
                    array_push($gellery,$gellery_name);
                }
                $gellery_name = implode(',',$gellery);
            }

            $new_data->capital_governorate_id = $request->page_capital_governorate_id;
            $new_data->name = $request->page_name;
            $new_data->phone = $request->page_phone;
            $new_data->date = $request->page_date;
            // $new_data->details_ar = $request->page_details_ar;
            $new_data->picture = $gellery_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.photo_contests.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\photo_contests  $photo_contests
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = PhotoContest::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/photo_contests');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
