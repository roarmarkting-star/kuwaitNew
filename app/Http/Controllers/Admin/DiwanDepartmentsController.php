<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiwanDepartment;
use Illuminate\Http\Request;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class DiwanDepartmentsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "diwan_departments_list";
        $results = DiwanDepartment::get();
        return view('admin.diwan_departments.index', compact('results', 'dpage_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dpage_id = "diwan_departments_add";
        return view('admin.diwan_departments.add', compact('dpage_id'));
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
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }

              $new_data = new DiwanDepartment;
              $new_data->name_ar = $request->page_name_ar;
              $new_data->status = $request->page_status ?? 0;
              $new_data->save();

            return redirect(route('admin.diwan_departments.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        // }catch(\Exception $e){
        //     return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\diwan_departments  $diwan_departments
     * @return \Illuminate\Http\Response
     */
    public function show(diwan_departments $diwan_departments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\diwan_departments  $diwan_departments
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "diwan_departments_list";
        $result_page = DiwanDepartment::where('id', $id)->first();
        return view('admin.diwan_departments.edit', compact('result_page', 'dpage_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\diwan_departments  $diwan_departments
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            //validation
            $validateData = Validator::make($request->all(), [
                'page_name_ar'=>'required',
            ]);

            if($validateData->fails()){
                return redirect()->back()->with('failed_error', $validateData->errors()->first());
            }
              $new_data = DiwanDepartment::find($id);

            $new_data->name_ar = $request->page_name_ar;
            $new_data->status = $request->page_status ?? 0;
            $new_data->save();
            return redirect(route('admin.diwan_departments.index', app()->getLocale()))->with('success_error', 'Saved successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\diwan_departments  $diwan_departments
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = DiwanDepartment::find($id);
            if ($new_data->picture != "") {
                $folder_path = public_path('/uploads/diwan_departments');
                @unlink($folder_path . '/' . $new_data->picture);
            }
            $new_data->delete();
            return redirect()->back()->with('success_error', 'Deleted successfully');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
