<?php

namespace App\Http\Controllers\Front;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Slider;


use App\Models\CapitalGovernorate;
use App\Models\Occasion;
use App\Models\News;
use App\Models\Video;
use App\Models\Offer;
use App\Models\Diwan;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\City;
use App\Models\Message;
use App\Models\OfferSubDepartment;
use App\Models\PhotoContest;
use App\Models\PhotoContestVote;
use App\Models\QuranRecitation;
use App\Models\QuranRecitationVote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Traits\FileUploadTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class HomeController extends Controller

{
    use FileUploadTrait;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        try{
            $page_count = 1;
            $capitalGovernorates = CapitalGovernorate::Active()->get();
            $news = News::Active()->where('type', 'news')->latest('date');
            $news_bars = (clone $news)->latest('date')->get();        // all active ordered by latest
            $news_latests = (clone $news)->latest('date')->take(5)->get();  // top 5
            $photo_latests = PhotoContest::Active()->latest('date')->take(2)->get();  // top 5
            $video_latests = Video::Active()->where('type', 2)->latest('date')->take(5)->get();  // top 5
            return view('front.index', compact('page_count','capitalGovernorates', 'photo_latests', 'news_bars', 'news_latests', 'video_latests'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function capital_governorate_details($locale, $id, $slug)
    {
        try{
            $page_count = 2;
            $capital_governorate_result = CapitalGovernorate::Active()->where('id', $id)->first();
            $capital_governorates = CapitalGovernorate::Active()->get();
            $news_latests = News::Active()->where('type', 'news')->where('capital_governorate_id', $id)->latest('date')->take(5)->get();
            $video_latests = Video::Active()->where('type', 2)->where('capital_governorate_id', $id)->latest('date')->take(5)->get();
            return view('front.capital_governorate_details', compact('page_count', 'capital_governorate_result', 'capital_governorates', 'news_latests', 'video_latests'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function capital_governorate_news($locale, $id, $slug)
    {
        try{
            $page_count = 2;
            $new_results = News::Active()->where('type', 'news')->where('capital_governorate_id', $id)->latest('date')->get();
            $capital_governorate = CapitalGovernorate::Active()->where('id', $id)->first();
            $association = null;
            return view('front.news', compact('page_count', 'new_results', 'association', 'capital_governorate'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function capital_governorate_videos($locale, $id, $slug)
    {
        try{
            $page_count = 2;
            $video_results = Video::Active()->where('type', 2)->where('capital_governorate_id', $id)->latest('date')->get();
            $capital_governorate = CapitalGovernorate::Active()->where('id', $id)->first();
            return view('front.videos', compact('page_count', 'video_results', 'capital_governorate'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function photo_contest($locale)
    {
        try{
            $page_count = 5;
            $photo_latests = PhotoContest::Active()->latest('date')->get();
            $capital_governorates = CapitalGovernorate::Active()->get();
            return view('front.photo_contest', compact('page_count', 'photo_latests', 'capital_governorates'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    // New static design sections (placeholder content, no DB yet)
    public function competitions($locale)
    {
        $page_count = 13;
        return view('front.competitions', compact('page_count'));
    }

    public function calendar($locale)
    {
        $page_count = 12;
        return view('front.calendar', compact('page_count'));
    }

    public function events($locale)
    {
        $page_count = 11;
        return view('front.events', compact('page_count'));
    }

    public function projects($locale)
    {
        $page_count = 10;
        return view('front.projects', compact('page_count'));
    }

    public function services($locale)
    {
        $page_count = 14;

        $db = \App\Models\Service::Active()->orderBy('order')->latest('id')->get();

        if ($db->isEmpty()) {
            // قيمة افتراضية إذا لم تُضف خدمات بعد من لوحة التحكم
            $services = [
                ['name' => 'مراكز الخدمة',   'desc' => 'مراكز الخدمة الرئيسية',      'icon' => 'service',  'url' => '#'],
                ['name' => 'المستشفيات',     'desc' => 'المستشفيات والمراكز الصحية', 'icon' => 'hospital', 'url' => '#'],
                ['name' => 'مراكز الشرطة',   'desc' => 'مراكز الشرطة والأمن',        'icon' => 'shield',   'url' => '#'],
                ['name' => 'بلدية الكويت',   'desc' => 'خدمات البلدية الإلكترونية',  'icon' => 'building', 'url' => '#'],
                ['name' => 'وزارة الداخلية', 'desc' => 'الخدمات الإلكترونية',        'icon' => 'gov',      'url' => '#'],
                ['name' => 'وزارة التربية',  'desc' => 'الخدمات التعليمية',          'icon' => 'book',     'url' => '#'],
            ];
        } else {
            $services = $db->map(function ($s) {
                return [
                    'name' => $s->name_ar,
                    'desc' => $s->description_ar,
                    'icon' => $s->icon ?: 'service',
                    'url'  => $s->url ?: '#',
                ];
            })->toArray();
        }

        return view('front.services', compact('page_count', 'services'));
    }

    public function news($locale)
    {
        try{
            $page_count = 6;
            $new_results = News::Active()->where('type', 'news')->latest('date')->get();
            $capital_governorate = null;
            $association = null;
            return view('front.news', compact('page_count', 'new_results', 'association', 'capital_governorate'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function news_details($locale, $id, $slug)
    {
        try{
            $page_count = 6;
            $new_result = News::Active()->where('id',$id)->first();
            $news_relateds = News::Active()->where('type', 'news')->where('id', '!=',$id)->where('type', $new_result->type)->where('offer_sub_department_id', $new_result->offer_sub_department_id)->where('capital_governorate_id', $new_result->capital_governorate_id)->latest('date')->take(4)->get();
            $news_mostviews = News::Active()->where('type', 'news')->where('id', '!=',$id)->where('type', $new_result->type)->where('offer_sub_department_id', $new_result->offer_sub_department_id)->where('capital_governorate_id', $new_result->capital_governorate_id)->inRandomOrder()->take(3)->get();
            $news_populars = News::Active()->where('type', 'news')->where('id', '!=',$id)->where('type', $new_result->type)->where('offer_sub_department_id', $new_result->offer_sub_department_id)->where('capital_governorate_id', $new_result->capital_governorate_id)->inRandomOrder()->take(4)->get();
            return view('front.news_details', compact('page_count', 'new_result', 'news_relateds', 'news_mostviews', 'news_populars'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function videos($locale)
    {
        try{
            $page_count = 7;
            $video_results = Video::Active()->where('type', 2)->latest('date')->get();
            $capital_governorate = null;
            return view('front.videos', compact('page_count', 'video_results', 'capital_governorate'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function video_details($locale, $id, $slug)
    {
        try{
            $page_count = 7;
            $video_result = Video::Active()->where('id',$id)->first();
            $video_relateds = Video::Active()->where('type', 2)->where('id', '!=',$id)->where('capital_governorate_id', $video_result->capital_governorate_id)->inRandomOrder()->take(8)->get();
            return view('front.video_details', compact('page_count', 'video_result', 'video_relateds'));
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function add_vote(Request $request)
    {
        try{
            $photoId = $request->photo_id;
            $ip      = $request->ip();

            $exists = PhotoContestVote::where('photo_contest_id', $photoId)
                ->where('ip_address', $ip)
                ->whereDate('date', now())
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'تم التصويت مسبقًا'
                ], 409);
            }

            PhotoContestVote::create([
                'photo_contest_id' => $photoId,
                'ip_address'       => $ip,
                'date'             => now()->toDateString(),
                'status'           => 1,
            ]);

            $voteCount = PhotoContestVote::where('photo_contest_id', $photoId)->count();

            return response()->json([
                'status' => true,
                'vote_count' => $voteCount
            ]);
        }catch(\Exception $e){
            return redirect()->back()->with('failed_error', 'Sorry, an error occurred, please try again');
        }
    }

    public function add_photo_contest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                   => 'required|string|max:191',
            'phone'                  => 'required|string|max:191',
            'capital_governorate_id' => 'required|exists:capital_governorates,id',
            'picture'                => 'required|image|mimes:jpeg,jpg,png|max:10240',
        ], [
            'name.required'                   => 'الرجاء إدخال اسم المرسل',
            'phone.required'                  => 'الرجاء إدخال رقم الهاتف',
            'capital_governorate_id.required' => 'الرجاء اختيار المحافظة',
            'picture.required'                => 'الرجاء اختيار الصورة',
            'picture.image'                   => 'الملف يجب أن يكون صورة',
            'picture.mimes'                   => 'صيغة الصورة يجب أن تكون JPG أو PNG',
            'picture.max'                     => 'حجم الصورة يجب ألا يتجاوز 10 ميجابايت',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->with('failed_error', $validator->errors()->first());
        }

        try {
            $picture = $this->uploadFile($request->file('picture'), 'photo_contests');

            $photo = new PhotoContest;
            $photo->capital_governorate_id = $request->capital_governorate_id;
            $photo->name    = $request->name;
            $photo->phone   = $request->phone;
            $photo->picture = $picture;
            $photo->date    = now()->toDateString();
            $photo->status  = 0; // pending admin review
            $photo->save();

            return redirect()->back()->with('success_error', 'تم إرسال مشاركتك بنجاح، وستظهر بعد مراجعتها من الإدارة.');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed_error', 'عذراً، حدث خطأ أثناء إرسال المشاركة، حاول مرة أخرى.');
        }
    }

    public function quran_contest($locale)
    {
        $page_count = 13;
        $recitations = QuranRecitation::Active()->withCount('quranRecitationVotes')
            ->orderByDesc('quran_recitation_votes_count')->latest('date')->get();
        return view('front.quran_contest', compact('page_count', 'recitations'));
    }

    public function add_quran_recitation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                   => 'required|string|max:191',
            'phone'                  => 'required|string|max:191',
            'capital_governorate_id' => 'required|exists:capital_governorates,id',
            'age_category'           => 'required|string|max:191',
            'audio'                  => 'required|file|mimes:mp3,mpga,wav,m4a,aac,ogg|max:20480',
        ], [
            'name.required'                   => 'الرجاء إدخال الاسم الكامل',
            'phone.required'                  => 'الرجاء إدخال رقم الهاتف',
            'capital_governorate_id.required' => 'الرجاء اختيار المحافظة',
            'age_category.required'           => 'الرجاء اختيار الفئة العمرية',
            'audio.required'                  => 'الرجاء اختيار التسجيل الصوتي',
            'audio.mimes'                     => 'صيغة الملف يجب أن تكون MP3 أو WAV',
            'audio.max'                       => 'حجم التسجيل يجب ألا يتجاوز 20 ميجابايت',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->with('failed_error', $validator->errors()->first());
        }

        try {
            $audio = $this->uploadFile($request->file('audio'), 'quran_recitations');

            $rec = new QuranRecitation;
            $rec->capital_governorate_id = $request->capital_governorate_id;
            $rec->name         = $request->name;
            $rec->phone        = $request->phone;
            $rec->age_category = $request->age_category;
            $rec->audio        = $audio;
            $rec->date         = now()->toDateString();
            $rec->status       = 0; // pending admin review
            $rec->save();

            return redirect()->back()->with('success_error', 'تم إرسال تسجيلك بنجاح، وسيظهر بعد مراجعته من الإدارة.');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed_error', 'عذراً، حدث خطأ أثناء إرسال التسجيل، حاول مرة أخرى.');
        }
    }

    public function add_quran_vote(Request $request)
    {
        try{
            $recId = $request->recitation_id;
            $ip    = $request->ip();

            $exists = QuranRecitationVote::where('quran_recitation_id', $recId)
                ->where('ip_address', $ip)
                ->whereDate('date', now())
                ->exists();

            if ($exists) {
                return response()->json([
                    'status'  => false,
                    'message' => 'تم التصويت مسبقًا'
                ], 409);
            }

            QuranRecitationVote::create([
                'quran_recitation_id' => $recId,
                'ip_address'          => $ip,
                'date'                => now()->toDateString(),
                'status'              => 1,
            ]);

            $voteCount = QuranRecitationVote::where('quran_recitation_id', $recId)->count();

            return response()->json([
                'status'     => true,
                'vote_count' => $voteCount
            ]);
        }catch(\Exception $e){
            return response()->json(['status' => false, 'message' => 'حصل خطأ'], 500);
        }
    }

    public function add_message(Request $request)
    {
        $validateData = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'details' => 'required|string',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if($validateData->fails()){
            return redirect()->back()->with('failed_error', $validateData->errors()->first());
        }

        $logo_name = "";
        if ($request->hasFile('file')) {
            $logo_name = $this->uploadFile($request->file('file'), 'messages');
        }

        $newData = new Message();
        $newData->name    = $request->name;
        $newData->phone   = $request->phone;
        $newData->subject = $request->subject;
        $newData->details = $request->details;
        $newData->file = $logo_name;
        $newData->save();

        return redirect()->back()->with('success_error', 'تم إرسال الرسالة بنجاح');
    }

}



