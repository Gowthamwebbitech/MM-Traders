<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Models\Coupon;
use App\Models\Address;
use App\Models\Upload;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Services\SmsService;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Mail;
use PDF;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;


class PaymentController extends Controller
{
    
    public function paymentProcess(Request $request, SmsService $smsService)
    {
        // print_r($request->all()); exit();
        $shipping_address = json_decode($request->shipping_address);
        
        
        date_default_timezone_set('Asia/Kolkata');
        
        $invoiceNumber = str_pad(Order::count() + 1, 5, '0', STR_PAD_LEFT); 
        $date = now()->format('dmY');
        $time = now()->format('His');
        $invoiceNumber = $invoiceNumber . '-' . $date . '-' . $time;
        
        
        $cartProducts = session()->get('cart', []);
        // print_r($cartProducts); exit();
        
        $payment_method   = $request->payment_method;
        $total_amount     = $request->total_amount;
        $shipping_cost    = $request->shipping_cost;
        $gst              = $request->gst;
        $coupon_discount  = $request->coupon_discount;
       
       
        if($payment_method == 'cod')
        {
            $order                    = new Order();
            $order->user_id           = auth()->user()->id;
            $order->payment_method	  = $payment_method;
            $order->total_amount      = $total_amount;
            $order->shipping_address  = $shipping_address->id;
            $order->gst               = $gst;
            $order->shipping_cost     = $shipping_cost;
            $order->coupon_discount   = $coupon_discount;
            $order->payment_order_id  = $invoiceNumber;
            $order->save();
            
            if ($order) 
            {
                foreach ($cartProducts as $productId => $productDetails) 
                {
                    $product_details                = ProductDetail::where('id',$productDetails['id'])->first();
                // $product_details->quantity      -= $productDetails['quantity'];
                    $product_details->save();
                    
                    $product                        = Product::where('id',$product_details->product_id)->first();

                    $ProductDiscountedPrice         = $product_details->price - ($product_details->price * ($product->discount / 100));
                    
                    $orderDetail                    = new OrderDetail();
                    $orderDetail->user_id           = auth()->user()->id;
                    $orderDetail->order_id          = $order->id;
                    $orderDetail->product_id        = $product->id;
                    $orderDetail->quantity          = $productDetails['quantity'];
                    $orderDetail->productname       = $product->product_name;
                    $orderDetail->size              = $productDetails['size'];
                    $orderDetail->color             = $productDetails['color'];
                    $orderDetail->offer_price       = $ProductDiscountedPrice;
                    $orderDetail->product_gst       = $product->gst;
                    $orderDetail->product_discount  = $product->discount;
                    
                    $orderDetail->save();
                }
            }
            
            
            
            $order_details    = OrderDetail::where('order_id',$order->id)->get();
    
            
            $shipping_address_id = $order->shipping_address;
            $user_id             = $order->user_id;
            
            $shipping_address = Address::where('user_id', $user_id)
                                       ->where('id', $shipping_address_id)
                                       ->first();
                                       
                                       
            $cart = $request->session()->get('cart', []);
            $total_gst = 0;
            foreach ($cart as $product) {
                $gst_amount_per_unit = ($product['offer_price'] * $product['gst']) / 100;
                $gst_amount_total = $gst_amount_per_unit * $product['quantity'];
                $total_gst += $gst_amount_total;
            }
            
            
            $invoiceNumber = $order->payment_order_id;
        
        
    
            $data = [
                'shipping_address' => $shipping_address,
                'order'            => $order,
                'order_details'    => $order_details,
                'total_gst'        => $order->gst,
                'invoiceNumber'    => $invoiceNumber,
            ];
            // SMS SEND
            $user = User::find($user_id);

            $mobile = $user->phone;
            if (!str_starts_with($mobile, '91')) {
                $mobile = '91' . $mobile;
            }

            // Send ORDER confirmation SMS
            $smsSent = $smsService->send(
                $mobile,
                'order_sms',
                [$invoiceNumber]
            );

            Log::info('ORDER SMS STATUS', [
                'mobile' => $mobile,
                'status' => $smsSent
            ]);

            $pdf = PDF::loadView('frontend.product.invoice', $data); 
            
            $data["email"] = auth()->user()->email;
            $data["title"] = "Invoice - PDF";
            
            Mail::raw('', function($message) use ($data, $pdf) {
                $message->to(auth()->user()->email)
                    ->subject('Invoice'); 
            
                $message->attachData($pdf->output(), 'invoice.pdf');
            });
            
            Mail::raw('', function($message) use ($data, $pdf) {
                $message->to("orders@myblende.com")
                    ->subject('Invoice'); 
            
                $message->attachData($pdf->output(), 'invoice.pdf');
            });
                        
            session()->forget('cart');
            session()->forget('coupon');
        
           return view('frontend.product.thankyou',compact('order','shipping_address')); 
        }
        else if ($payment_method == 'razorpay') {
            $total_amount = str_replace(',', '', $total_amount);
            $amount = $total_amount * 100; // Razorpay expects amount in paise
        
            $key_id = env('RAZORPAY_KEY');
            $key_secret = env('RAZORPAY_SECRET');
        
            $curl = curl_init();
        
            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.razorpay.com/v1/orders",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode([
                    'receipt' => $invoiceNumber,
                    'amount' => $amount,
                    'currency' => 'INR',
                    'payment_capture' => 1
                ]),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Basic " . base64_encode($key_id . ":" . $key_secret),
                    "Content-Type: application/json"
                ],
            ]);
        
            $response = curl_exec($curl);
            $err = curl_error($curl);
        
            curl_close($curl);
        
            if ($err) {
                // Handle cURL error
                return back()->with('error', 'Razorpay Order creation failed. Please try again.');
            }
        
            $razorpayOrder = json_decode($response);
            $razorpayOrderId = $razorpayOrder->id;

            // Save order details in the database before redirecting
            $order = new Order();
            $order->user_id = auth()->user()->id;
            $order->payment_method = $payment_method;
            $order->total_amount = $total_amount;
            $order->shipping_address = $shipping_address->id;
            $order->gst = $gst;
            $order->shipping_cost = $shipping_cost;
            $order->coupon_discount = $coupon_discount;
            $order->payment_order_id = $invoiceNumber;
            $order->razorpay_order_id = $razorpayOrderId;
            $order->save();
            
            if ($order) 
            {
                foreach ($cartProducts as $productId => $productDetails) 
                {
                    
                    $product_detail    = ProductDetail::where('id',$productDetails['id'])->first();
                    $product = Product::where('id',$product_detail['product_id'])->first();
                    // $product->quantity = $productDetails['quantity'];
                    $product->save();

                    $orderDetail                    = new OrderDetail();
                    $orderDetail->user_id           = auth()->user()->id;
                    $orderDetail->order_id          = $order->id;
                    $orderDetail->product_id        = $productDetails['id'];
                    $orderDetail->quantity          = $productDetails['quantity'];
                    $orderDetail->productname       = $product->product_name;
                    $orderDetail->offer_price       = $product->offer_price;
                    $orderDetail->product_gst       = $product->gst;
                    $orderDetail->product_discount  = $product->discount;
                    
                    $orderDetail->save();
                }
            }
        
            return view('frontend.product.razorpay_payment', compact('razorpayOrderId', 'total_amount', 'order'));
        }
        
    }
    
    public function paymentSuccess(Request $request)
    {
        $razorpayPaymentId = $request->razorpay_payment_id;
        $razorpayOrderId   = $request->razorpay_order_id;
        $razorpaySignature = $request->razorpay_signature;
    
        if (!$razorpayPaymentId || !$razorpayOrderId || !$razorpaySignature) {
            return redirect()->route('cart')->with('error', 'Invalid payment response.');
        }
    
        $generatedSignature = hash_hmac(
            'sha256',
            $razorpayOrderId . "|" . $razorpayPaymentId,
            config('services.razorpay.secret')
        );
    
        if ($generatedSignature !== $razorpaySignature) {
            return redirect()->route('cart')->with('error', 'Payment verification failed.');
        }
    
        $order = Order::where('razorpay_order_id', $razorpayOrderId)->first();
    
        if (!$order) {
            return redirect()->route('cart')->with('error', 'Order not found.');
        }
    
        $order->update([
            'payment_status' => 'Paid',
            'razorpay_payment_id' => $razorpayPaymentId,
        ]);
        $shipping_address_id = $order->shipping_address;
        $user_id             = $order->user_id;
        $shipping_address = Address::where('user_id', $user_id)
            ->where('id', $shipping_address_id)
            ->first();
        session()->forget('cart');
        session()->forget('coupon');
        return view('frontend.product.thank_you_online',compact('order','shipping_address'));
    }

    
    public function invoice(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        $order            = json_decode($request->order);
        $order_details    = OrderDetail::with('orderProductDetail','product')->where('order_id',$order->id)->get();

        
        $shipping_address_id = $order->shipping_address;
        $user_id = $order->user_id;
        
        $shipping_address = Address::where('user_id', $user_id)
                                   ->where('id', $shipping_address_id)
                                   ->first();
                                   
                                   
        $cart = $request->session()->get('cart', []);
        $total_gst = 0;
        foreach ($cart as $product) {
            $gst_amount_per_unit = ($product['offer_price'] * $product['gst']) / 100;
            $gst_amount_total = $gst_amount_per_unit * $product['quantity'];
            $total_gst += $gst_amount_total;
        }
        
        
        $invoiceNumber = $order->payment_order_id;
    
    

        $data = [
            'shipping_address' => $shipping_address,
            'order'            => $order,
            'order_details'    => $order_details,
            'total_gst'        => $total_gst,
            'invoiceNumber'    => $invoiceNumber,
        ];
        

        $pdf = PDF::loadView('frontend.product.invoice', $data); 
        
        $data["email"] = auth()->user()->email;
        $data["title"] = "Invoice - PDF";
        
        Mail::raw('', function($message) use ($data, $pdf) {
            $message->to(auth()->user()->email)
                ->subject('Invoice'); 
        
            $message->attachData($pdf->output(), 'invoice.pdf');
        });
    
        /*$dompdf = new Dompdf();
        $html = view('frontend.product.invoice', $data)->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdfContent = $dompdf->output();
        return response($pdfContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="users.pdf"');*/
                
        
        return redirect()->route('user.order.history');
    }
    
    
    
    
    
    
    
}