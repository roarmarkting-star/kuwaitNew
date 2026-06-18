<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;
use Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		//
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
		//
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $dpage_id = "settings_list";
        $result_page_setting = Setting::where('id',$id)->first();
        $result_page = Admin::where('id',$id)->first();
		return view('admin.settings.edit',compact('result_page','result_page_setting', 'dpage_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale, $id)
    {
        $validateDate = $request->validate([
          'page_email'=>'required',
                'page_password' => 'required',
        ]);

        $new_data = Setting::find($id);
		    $new_data->title = $request->page_title;
        $new_data->title_en = $request->page_title_en;
  		  $new_data->message_email = $request->page_message_email;
        $new_data->metatag = $request->page_metatag;
        $new_data->metatag_en = $request->page_metatag_en;
        $new_data->description = $request->page_description;
        $new_data->description_en = $request->page_description_en;
        $new_data->save();

        $new_data = Admin::find($id);
        $new_data->email = $request->page_email;
        $new_data->password = Hash::make($request->page_password);
        $new_data->save();
        return redirect(route('settings.edit',1));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
