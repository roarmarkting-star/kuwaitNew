<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;


use Auth;

class MessagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $dpage_id = "messages_list";
		$results = Message::orderBy('id','desc')->get();
		return view('admin.messages.index',compact('results' ,'dpage_id'));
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
        $dpage_id = "messages_list";
        $result_page = Message::where('id',$id)->first();
		return view('admin.messages.edit',compact('result_page','dpage_id'));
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
			'page_link'=>'required'
		]);

        $new_data = Message::find($id);
		$new_data->link = $request->page_link;
		$new_data->save();
		return redirect(route('messages.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        $new_data = Message::find($id);
		$new_data->delete();
		return redirect(route('messages.index'));
    }

    public function send_message(Request $request)
    {
        try{
            $validateDate = $request->validate([
                'page_message_id'=>'required',
                'page_name'=>'required',
                'page_details'=>'required'
            ]);

            $new_data = Message::find($request->page_message_id);
            $new_data->replay_subject = $request->page_name;
            $new_data->replay_message = $request->page_details;
            $new_data->replay_date = date('Y-m-d');
            $new_data->save();

            //send email
            $message_details = Message::find($request->page_message_id);

            $site_setting = Setting::find(1);
            $mailTo = $message_details->email;
            $subject = $message_details->replay_subject;
            $mail_table = '
            <!DOCTYPE html>
            <html lang="en">
            <head>
            <meta charset="utf-8">
            <meta name="description" content="Lorem PugJs">
            <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
            <meta name="keywords" content="">
            <title>'.$site_setting->title.'</title>
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&amp;display=swap" rel="stylesheet">
            <link rel="icon" href="https://pointestore.net/front/en/images/favicon.png" type="image/png">
            </head>
            <body style="direction: ltr;text-align: left;background: #f2f3f4;margin: 0px;padding: 0px;border: 0px;text-decoration: none;list-style: none;font-size: 14px;color: #979797;font-family: "Cairo", sans-serif;text-transform: capitalize;">
            <div class="content" style="margin: 50px auto 0px auto;width: 800px;background: #fff;border: 1px solid #000;padding: 15px;">
            <h3 class="title" style="width: 100%;font-size: 30px;color: #f8931f;text-transform: uppercase;text-align: center;font-weight: 300;    margin: 0px;padding: 0px;border: 0px;text-decoration: none;list-style: none;">مرحبا '.$message_details->name.', <br> شكرا لك للتواصل معنا </h3>
            <div class="pecipt" style="width: 100%;margin-top: 30px;">
                <div class="item" style="display: flex;margin-top: 4px;">
                <p style="min-width: 150px;color: #000; margin: 0px;padding: 0px;border: 0px;text-decoration: none;list-style: none;font-size: 20px;font-family: "Cairo", sans-serif;text-transform: capitalize;">هذه رسالة بريد إلكتروني آلية ، لذا يُرجى عدم الرد عليها. في هذا الوقت</p>
                </div>
                <div class="item" style="display: flex;margin-top: 4px;">
                <p style="min-width: 150px;color: #000; margin: 0px;padding: 0px;border: 0px;text-decoration: none;list-style: none;font-size: 20px;font-family: "Cairo", sans-serif;text-transform: capitalize;">'.$message_details->replay_messages.'</p>
                </div>
            </div>
            </div>
            <footer class="footer" style="width: 100%;box-sizing: border-box;padding: 10px 15px;text-align: center;">
            <p> Rights All, '.$site_setting->title.' 2021©</p>
            </footer>
            </body>
            </html>';

            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

            // More headers
            $headers .= 'From: <'.$site_setting->message_email.'>' . "\r\n";
            //$headers .= 'Cc: myboss@example.com' . "\r\n";
            $status = mail($mailTo,$subject,$mail_table,$headers);
            //end of send email

            if($status)
                {
                    $arr = array('msg' => 'تم ارسال الرسالة بنجاح', 'status' => true);
                } else {
                    $arr = array('msg' => 'عفوا حدث خطا, الرجاء المحاولة مرة اخرى', 'status' => false);
                }
            return Response()->json($arr);
          }catch(\Exception $e){
            $arr = array('msg' => 'عفوا حدث خطا, الرجاء المحاولة مرة اخرى', 'status' => false);
            return Response()->json($arr);
          }
    }
}
