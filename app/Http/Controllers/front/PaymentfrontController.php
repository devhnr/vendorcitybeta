<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Email;
use App\Models\Admin\City;
use App\Models\Admin\Service;
use App\Models\Admin\Subservice;
use App\Models\Admin\UserPermission;
use Illuminate\Support\Facades\Hash;
use App\Models\front\Frontloginregister;
use DB;
use Illuminate\Support\Facades\Response;
use Helper;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Log;
use Str;
use Illuminate\Support\Facades\URL;

use Stripe\Stripe;

class PaymentfrontController extends Controller
{
    
    function paymentstripe($id){

        $inquiry_id_decode = base64_decode($id);
        $accept_inquiry = DB::table('erp_enquiry')->where('id',$inquiry_id_decode)->first();
        // $amount_decode = round($accept_inquiry->grand_total);
        $amount_decode = round($accept_inquiry->grand_total);

        if ($accept_inquiry->payment_status === 'paid') {
            abort(404);
            //return redirect()->route('quotepayment.already')
                //->with('message', 'This inquiry is already paid.');
        }

        $customerName = $accept_inquiry->client_name;
        $customerEmail = $accept_inquiry->client_email;

        Stripe::setApiKey(env('STRIPE_SK'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'aed',
                    'product_data' => [
                        'name' => 'Quotation Payment',
                    ],
                    'unit_amount' => $amount_decode * 100, // amount in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('quotepayment.success') 
               . '?id=' . $id 
               . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('quotepayment.cancel'),
        ]);

        return redirect($session->url);
        //echo $response_url;exit;
    }
    function paymentsuccess(Request $request){
        
        Stripe::setApiKey(env('STRIPE_SK'));

        $inquiry_id_decode = base64_decode($request->get('id'));

        $session = \Stripe\Checkout\Session::retrieve($request->get('session_id'));
        $paymentIntentId = $session->payment_intent;

        $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

         DB::table('erp_enquiry')
            ->where('id', $inquiry_id_decode)
            ->update([
                'payment_status' => 'paid',
                'stripe_session_id' => $session->id,
                'stripe_payment_intent' => $paymentIntentId,
                'amount' => $paymentIntent->amount_received / 100,
                'currency' => $paymentIntent->currency,
                'status' => $paymentIntent->status,
            ]);

        return view('front.quotepayment.success', compact('session'));
    }

    function paymentcancel(){
        return view('front.quotepayment.cancel');
    }
    function paymentalready(){
        return view('front.quotepayment.success');
    }
    
}