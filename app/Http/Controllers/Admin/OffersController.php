<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\CapitalGovernorate;
use App\Models\OfferDepartment;
use App\Models\OfferSubDepartment;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class OffersController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "offers_list";
        $results = Offer::get();
        return view('admin.offers.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "offers_add";
        $capital_governorates = CapitalGovernorate::Active()->get();
        $offer_departments = OfferDepartment::Active()->get();
        return view('admin.offers.add', compact('dpage_id', 'capital_governorates', 'offer_departments'));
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
                'page_details_ar'=>'required',
                'page_capital_governorate_id'=>'required',
                'page_offer_department_id'=>'required',
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'offers');
              }

              $logo_name = "";
              if ($request->hasFile('page_logo')) {
                  $logo_name = $this->uploadFile($request->file('page_logo'), 'offers');
              }

              $capital_governorate_id = $request->page_capital_governorate_id;
              if($request->filled('page_offer_sub_department_id')){
                $offerSubDepartments = OfferSubDepartment::find($request->page_offer_sub_department_id);
                $capital_governorate_id = $offerSubDepartments->capital_governorate_id;
              }

              $new_data = new Offer;
              $new_data->capital_governorate_id = $capital_governorate_id;
              $new_data->offer_department_id = $request->page_offer_department_id;
              $new_data->offer_sub_department_id = $request->page_offer_sub_department_id;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->description_ar = $request->page_description_ar;
              $new_data->metatag_ar = $request->page_metatag_ar;
              $new_data->date = $request->page_date;
              $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.offers.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function show(offer $offer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "offers_list";
        $result_page = Offer::where('id', $id)->first();
        $capital_governorates = CapitalGovernorate::Active()->get();
        $offer_departments = OfferDepartment::Active()->get();
        $offer_sub_departments = OfferSubDepartment::Active()->where('offer_department_id', $result_page->offer_department_id)->get();
        return view('admin.offers.edit', compact('dpage_id', 'result_page', 'capital_governorates', 'offer_departments','offer_sub_departments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                'page_details_ar'=>'required',
                'page_capital_governorate_id'=>'required',
                'page_offer_department_id'=>'required',

            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = Offer::find($id);

            //   return $request->page_status;

              $logo_name= $new_data->logo;
              if($request->hasFile('page_logo')){
                  $logo_name = $this->uploadFile($request->file('page_logo'),'offers');
                  $folder_path = public_path('/uploads/offers');
                  @unlink($folder_path.'/'.$new_data->logo);
              }

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'offers');
                  $folder_path = public_path('/uploads/offers');
                  @unlink($folder_path.'/'.$new_data->picture);
              }


            $capital_governorate_id = $request->page_capital_governorate_id;
            if($request->filled('page_offer_sub_department_id')){
                $offerSubDepartments = OfferSubDepartment::find($request->page_offer_sub_department_id);
                $capital_governorate_id = $offerSubDepartments?->capital_governorate_id ?? $request->page_capital_governorate_id;
            }

            $new_data->capital_governorate_id = $capital_governorate_id;
            $new_data->offer_department_id = $request->page_offer_department_id;
            $new_data->offer_sub_department_id = $request->page_offer_sub_department_id;
            $new_data->name_ar = $request->page_name_ar;
            $new_data->details_ar = $request->page_details_ar;
            $new_data->description_ar = $request->page_description_ar;
            $new_data->metatag_ar = $request->page_metatag_ar;
            $new_data->date = $request->page_date;
            $new_data->picture = $img_name;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.offers.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = Offer::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/offers');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
