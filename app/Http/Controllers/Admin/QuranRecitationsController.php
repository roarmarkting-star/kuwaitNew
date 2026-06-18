<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuranRecitation;
use Illuminate\Http\Request;

class QuranRecitationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dpage_id = "quran_recitations_list";
        $results = QuranRecitation::withCount('quranRecitationVotes')->latest('id')->get();
        return view('admin.quran_recitations.index', compact('results', 'dpage_id'));
    }

    /**
     * Update the specified resource in storage (approve / reject toggle).
     */
    public function update(Request $request, $locale, $id)
    {
        try{
            $new_data = QuranRecitation::find($id);
            if(!$new_data){
                return redirect()->back()->with('failed_error', 'Record not found');
            }
            $new_data->status = $request->status ?? 0;
            $new_data->save();
            return redirect()->back()->with('success_error', 'تم تحديث حالة المشاركة بنجاح');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, $id)
    {
        try{
            $new_data = QuranRecitation::find($id);
            if($new_data){
                if($new_data->audio != ""){
                    @unlink(public_path($new_data->audio));
                }
                $new_data->delete();
            }
            return redirect()->back()->with('success_error', 'تم حذف المشاركة بنجاح');
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }
}
