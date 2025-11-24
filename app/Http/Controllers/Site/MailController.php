<?php

namespace App\Http\Controllers\Site;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests;
use App\Mail\TestMail;

class MailController extends Controller
{
    public function basic_email() {
       try{

         $subjectTitle  = "Testing Email";
         $adminEmail    = "";
         $customerEmail = "";

         Mail::send('email.enquiry', ['title'=>$subjectTitle], function($message) use ($adminEmail,$customerEmail, $subjectTitle) {
            $message->to($adminEmail)->subject($subjectTitle.' Email');
            if(isset($customerEmail) && !empty($customerEmail) ){
               
               $message->replyTo($customerEmail);
               $message->from($customerEmail,'Customer '.$subjectTitle);
            }
        });
        echo "Basic Email Sent. Check your inbox.";

      //   $data = array('name'=>"Virat Gandhi");
     
      //   Mail::send(['text'=>'mail'], $data, function($message) {
      //      $message->to('abc@gmail.com', 'Tutorials Point')->subject
      //         ('Laravel Basic Testing Mail');
      //      $message->from('xyz@gmail.com','Virat Kohli');
      //   });
      //   echo "Basic Email Sent. Check your inbox.";
       }
       catch (\Exception $e) {
         echo $e->getMessage();

			\Log::error($e->getMessage());
            
         // dd($e->getMessage());
      }

     }

}
