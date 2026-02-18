<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Models\Address;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Review;
use App\Services\SmsService;
use Carbon\Carbon;

class MemberController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        return view('frontend.user.dashboard',compact('user'));
    }
    
    
    
    public function editProfile(Request $request)
    {
        return view('frontend.user.edit_profile');
    }
    
    
    public function updateProfile(Request $request)
    { 
        // print_r($request->all()); exit();
        $user_id = $request->user_id;
        $user                 = User::where('id',$user_id)->first();
        $user->name           = $request->name;
        $user->last_name      = $request->last_name;
        $user->phone          = $request->phone;
        $user->email          = $request->email;
        $user->door_no_street = $request->door_no_street;
        $user->landmark       = $request->landmark;
        $user->city           = $request->city;
        $user->state          = $request->state;
        $user->pincode        = $request->pincode;
        $user->save();
        
        return redirect()->route('user.dashboard')->with('success', 'Profile has been updated successfully!');
    }
    
    
    public function changePassword (Request $request)
    {
        return view('frontend.user.change_password');
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'The current password is incorrect.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Password changed successfully.');
    }
    
    
    public function userAddress (Request $request)
    {
        $countries = Country::all();
        $userAddress = \App\Models\Address::where('user_id',auth()->user()->id)->get();
        return view('frontend.user.address',compact('countries','userAddress'));
    }
    
    
    public function deleteAddress($id) 
    {
        $address = Address::find($id);
        if($address)
        {
            $address->delete();
        }

        return redirect()->back()->with('error', 'Address has been deleted successfully.');
    }
    
    
    public function orderHistory(Request $request)
    {
        $order_type = $request->order_type;
        $order_date = $request->order_date;
        
        if($order_type != 0 && $order_date != 0)
        {
            if($order_date == 'last_days')
            {
                $startDate = Carbon::now()->subDays(30);
                $endDate = Carbon::now(); 
                
                $orders = Order::where('user_id', auth()->user()->id)
                               ->where('shipping_status', $order_type)
                               ->whereBetween('created_at', [$startDate, $endDate])
                               ->get();
            }
            else if($order_date == 'last_three_month')
            {
                $currentDate = Carbon::now();
                $threeMonthsAgo = $currentDate->subMonths(3);
                
                $orders = Order::where('user_id', auth()->user()->id)
                               ->where('shipping_status', $order_type)
                               ->where('created_at', '>=', $threeMonthsAgo)
                               ->get();
            }
            else if($order_date == 'year')
            {
                $currentYear = Carbon::now()->year;

                $orders = Order::where('user_id', auth()->user()->id)
                               ->where('shipping_status', $order_type)
                               ->whereYear('created_at', $currentYear)
                               ->get();
            }
            else
            {
                $orders      = Order::where('user_id',auth()->user()->id)->where('shipping_status',$order_type)->get();
            }
        }
        
        else if($order_type !=0 && $order_date == 0)
        {
            
                $orders      = Order::where('user_id',auth()->user()->id)->where('shipping_status',$order_type)->get();
            
        }
        
        else if($order_type == 0 && $order_date != 0)
        {
            if($order_date == 'last_days')
            {
                $startDate = Carbon::now()->subDays(30);
                $endDate = Carbon::now(); 
                
                $orders = Order::where('user_id', auth()->user()->id)
                               ->whereBetween('created_at', [$startDate, $endDate])
                               ->get();
            }
            else if($order_date == 'last_three_month')
            {
                $currentDate = Carbon::now();
                $threeMonthsAgo = $currentDate->subMonths(3);
                
                $orders = Order::where('user_id', auth()->user()->id)
                               ->where('created_at', '>=', $threeMonthsAgo)
                               ->get();
            }
            else if($order_date == 'year')
            {
                $currentYear = Carbon::now()->year;

                $orders = Order::where('user_id', auth()->user()->id)
                               ->whereYear('created_at', $currentYear)
                               ->get();
            }
            else
            {
                $orders      = Order::where('user_id',auth()->user()->id)->where('shipping_status',$order_type)->latest()->get();
            }
        }
        else
        {
            $orders      = Order::where('user_id',auth()->user()->id)->latest()->get();
        }

        
        return view('frontend.user.order_history',compact('orders'));
    }


    public function fetchProducts(Request $request)
    {
        // Fetch products based on the order ID passed in the request
        $orderId = $request->input('order_id');
        $orderDetails = OrderDetail::where('order_id', $orderId)->get();

        // Assuming products are associated with order details
        $products = $orderDetails->map(function ($orderDetail) {
            return $orderDetail->product;
        });

        // Return the products as JSON response
        return response()->json($products);
    }
    
    
    public function userOrderDetails($id)
    {
        $orders            = Order::where('id',$id)->first();
        $orders_details    = OrderDetail::where('order_id',$id)->get();
        $orderDetailsCount = OrderDetail::where('order_id', $id)->count();
        $shippingAddress   = Address::where('user_id',auth()->user()->id)->where('id',$orders->shipping_address)->first();
        
        $totalSubtotal = $orders_details->sum(function($item) {
            return $item->offer_price * $item->quantity;
        });

        return view('frontend.user.order_details',compact('orders_details','orders','orderDetailsCount','shippingAddress','totalSubtotal'));
        
    }
    
    public function addReview(Request $request)
    {
        $rate       = $request->rate_value;
        $comment    = $request->comment;
        $order_id   = $request->order_id;
        $user_id    = auth()->user()->id;
        
        $product    = OrderDetail::where('id',$order_id)->first();
        
        $review              = new Review();
        $review->user_id     = $user_id;
        $review->product_id  = $product->product_id;
        $review->order_id    = $product->order_id;
        $review->star_count	 = $rate;
        $review->command     = $comment;
        $review->save();
        if($review)
        {
            return redirect()->back()->with('success', 'Thankyou for your review.');
        }
        
    }
    
    
    
    public function updateProfileImg(Request $request)
    {
        // print_r($request->all()); exit();
        $user_id = auth()->user()->id;
        $user = User::where('id', $user_id)->first();
        $image = $request->file('image');
            if($image)
            {
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('profile_images'), $imageName);
                $user->image_name = $imageName;
                $user->image_path = 'profile_images/' . $imageName; 
                
                $user->save();
            
            return redirect()->back()->with('success', 'profile image has been updated successfully!');
            }
            
            return redirect()->back()->with('danger', 'please upload your profile image!');
        

    }
    
    
    
    
    
    
    

    
}