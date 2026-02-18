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
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Product;
use App\Services\SmsService;

class AddressController extends Controller
{
    
    public function addNewAddress(Request $request)
    {
        // print_r($request->all()); exit();
        $user        = Auth::user();
        $address = new Address();
        $address->user_id = Auth::id();
        $address->shipping_name      = $request->fname.' '.$request->lname;
        $address->shipping_email     = $request->email;
        $address->shipping_phone     = $request->phone;
        $address->shipping_address   = $request->address;
        $address->city               = $request->city;
        $address->pincode            = $request->pincode;
        if($request->make_default)
        {
            $old_address = Address::where('user_id', $user->id)->get();

            foreach ($old_address as $old) {
                $old->make_default = 0;
                $old->save();
            }
            
            $address->make_default       = $request->make_default;
        }
        $address->save();
        
        return redirect()->back()->with('addsuccess', 'Address has been added successfully!');
    }
    
    public function setDefault(Request $request)
    {
        $user        = Auth::user();
        
        $addresses = Address::where('user_id', $user->id)->get();

        foreach ($addresses as $address) {
            $address->make_default = 0;
            $address->save();
        }

        
        $change_address               = Address::where('user_id',$user->id)->where('id',$request->address)->first();
        $change_address->make_default = 1;
        $change_address->save();
        
        return redirect()->back()->with('addsuccess', 'Address has been Changed successfully!');
        
    }
    
    public function orderConfirm(Request $request)
    {
        $authUserId = Auth::id();
        $address = Address::where('user_id', $authUserId)->where('make_default', 1)->first();
    
        if (is_null($address)) {
            return redirect()->back()->with('error', 'Please select a default shipping address before proceeding.');
        }

        $amount          = $request->total_amount;
        $shipping_cost   = $request->shipping_cost;
        $gst             = $request->gst;
        $coupon_discount = $request->coupon_discount;
        
        
        return view('frontend.product.payment',compact('amount','address','shipping_cost','gst','coupon_discount'));
    }

    
}    