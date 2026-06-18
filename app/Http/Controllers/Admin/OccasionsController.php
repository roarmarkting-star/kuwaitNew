<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalGovernorate;
use App\Models\OccasionDepartment;
use App\Models\Occasion;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class OccasionsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "occasions_list";
        $results = Occasion::get();
        return view('admin.occasions.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "occasions_add";
        $occasion_departments = OccasionDepartment::get();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.occasions.add', compact('dpage_id', 'occasion_departments', 'capital_governorates'));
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
                // 'page_occasion_department_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $img_name = "";
              if ($request->hasFile('page_picture')) {
                  $img_name = $this->uploadFile($request->file('page_picture'), 'occasions');
              }

              $new_data = new Occasion;
              $new_data->type = $request->page_type;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->occasion_department_id = $request->page_occasion_department_id;
              $new_data->capital_governorate_id = $request->page_capital_governorate_id;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->address = $request->page_address;
              $new_data->date = $request->page_date;
              $new_data->phone = $request->page_phone;
              $new_data->sender_name = $request->page_sender_name;
              $new_data->sender_phone = $request->page_sender_phone;
              $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.occasions.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\occasions  $occasions
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $occasion_department_id)
    {
        $results = Occasion::where('occasion_department_id', $occasion_department_id)->get();
        return view('admin.occasions.show', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\occasions  $occasions
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "occasions_list";
        $result_page = Occasion::where('id', $id)->first();
        $occasion_departments = OccasionDepartment::get();
        $capital_governorates = CapitalGovernorate::get();
        return view('admin.occasions.edit', compact('result_page', 'dpage_id', 'occasion_departments', 'capital_governorates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\occasions  $occasions
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
                // 'page_occasion_department_id' => 'required'
                // 'page_details_ar'=>'required'
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = Occasion::find($id);

              $img_name= $new_data->picture;
              if($request->hasFile('page_picture')){
                  $img_name = $this->uploadFile($request->file('page_picture'),'occasions');
                  $folder_path = public_path('/uploads/occasions');
                  @unlink($folder_path.'/'.$new_data->picture);
              }
              
              $new_data->type = $request->page_type;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->occasion_department_id = $request->page_occasion_department_id;
              $new_data->capital_governorate_id = $request->page_capital_governorate_id;
              $new_data->details_ar = $request->page_details_ar;
              $new_data->address = $request->page_address;
              $new_data->date = $request->page_date;
              $new_data->phone = $request->page_phone;
              $new_data->sender_name = $request->page_sender_name;
              $new_data->sender_phone = $request->page_sender_phone;
              $new_data->picture = $img_name;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.occasions.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\occasions  $occasions
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = Occasion::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/occasions');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
