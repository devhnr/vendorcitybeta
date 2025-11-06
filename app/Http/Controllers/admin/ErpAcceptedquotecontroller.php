<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;

class ErpAcceptedquotecontroller extends Controller
{
    public function index()
    {
        $data['erp_enquiry_data'] = DB::table('erp_enquiry')->where('enquiry_level',1)->where('survey_level',1)->where('quote_level',1)->where('accept_quote_level',0)->orderBy('id','desc')->get();

        return view('admin.erp_acceptedquote.list',$data);
    }

    function sendmail($id){

        $accept_inquiry = DB::table('erp_enquiry')->where('id',$id)->first();

        $customerName = $accept_inquiry->client_name;
        $customerEmail = $accept_inquiry->client_email;

        $price = $accept_inquiry->grand_total ?? 0 ;

        $inquiry_id = base64_encode($accept_inquiry->id);

        $payment_url = URL::to('/paymentstripe').'/'.$inquiry_id;

        // echo "<pre>";print_r($payment_url);
        // echo "<pre>";print_r($accept_inquiry);exit;

        

        $html = '<!doctype html> <html>
        
       <head>
           <meta charset="utf-8">
           <title></title>
           <style>
               .logo {
                   text-align: center;
                   width: 100%;
                     }
   
               .wrapper {
                   width: 100%;
                   max-width:500px;
                   margin:auto;               
                   font-size:14px;
                   line-height:24px;
                   font-family:Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;
                   color:#555;
               }
   
               .wrapper div {                
                   height: auto;
                   float: left;
                   margin-bottom: 15px;
                   width:100%;
               }
               .text-center {
                   text-align: center;                
               }
   
               .email-wrapper {
                   padding:5px;
                   border:1px solid #ccc;
                   width:100%;
               }
   
               .big {
   
                   text-align: center;
   
                   font-size: 26px;
   
                   color: #e31e24;
   
                   font-weight: bold;
   
                   margin-bottom: 0 !important;
   
                   text-transform: uppercase;
   
                   line-height: 34px;
               }
   
               .welcome {                
   
                   font-size: 17px;                
   
                   font-weight: bold;
               }
   
               .footer {
   
                   text-align: center;
   
                   color: #999;
   
                   font-size: 13px;
               }
   
           </style>
       </head>     
       <body>
           <div class="wrapper" >
           
               <div class="logo">
                   <img src="'.asset("public/admin/assets/img/logo.png").'" style="width: 30%;" >
               </div>
               <div class="email-wrapper" >
                   <table style="border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="10">          
                       <tr>
                           <td>
                               <table width="100%" border="0" cellspacing="0" cellpadding="5">   
                                   <tr>
                                       <td style="font-size:18px;">Hello ,</td>
                                   </tr>
                                   <tr>
                                       <td style="line-height:20px;">
                                          Please find the below Payment details
                                       </td> 
                                   </tr>
                               </table>
                           </td>
                       </tr>
                       <tr>
                           <td>
                               <table style="border-top:3px solid #333;" bgcolor="#f7f7f7" width="100%" border="0" cellspacing="0" cellpadding="5">   
                                   <tr>
                                       <td width="50%">        
                                           <table width="100%" border="0" cellspacing="0" cellpadding="5">   
                                               <tr>
													<td width="100px">Name: </td><td>'.$customerName.'</td>
												</tr>
                                                <tr>
													<td width="100px">Email: </td><td>'.$customerEmail.'</td>
												</tr>
                                                 <tr>
													<td width="100px">Quotation No: </td><td>'.$accept_inquiry->quote_id.'</td>
												</tr>
                                                <tr>
													
													<td width="100px">Amount: </td><td>'.$price.'</td>
												</tr>
												
												<tr>
													
													<td width="100px">Payment Link: </td><td>'.$payment_url.'</td>
												</tr>
												
												
                                              
                                           </table>
                                       </td>   
                                   </tr>   
                               </table>
                           </td>   
                       </tr>
                   </table>
               </div>
           </div>
       </body>
   </html>';

        $salesmanData = DB::table('users')->where('id', $accept_inquiry->assign_to)->first();
        $salespersonEmail = $salesmanData->email ?? '';

        $subject  = "Payment For - ". $accept_inquiry->description . ' ( '.$accept_inquiry->quote_id.' )' ?? "";
        $ccRecipients = ['devang.hnrtechnologies@gmail.com'];

        if (!empty($salespersonEmail)) {
            $ccRecipients[] = $salespersonEmail;
        }

        $to = $customerEmail;

        if($customerEmail != ''){
                Mail::send([], [], function($message) use($html, $to, $subject, $ccRecipients) {
                $message->to($to);
                $message->subject($subject);
                foreach ($ccRecipients as $ccRecipient) {
                    $message->bcc($ccRecipient);
                }
                $message->html($html);
            });
            return redirect()->route('erp_acceptedquote.lists')->with('success','Mail Send Successfully.');
        }else{
            return redirect()->route('erp_acceptedquote.lists')->with('error','Something Went Wrong');
        }

        
    }
}
