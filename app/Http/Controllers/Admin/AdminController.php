<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Section;
use App\Models\ProductSubCategory;
use App\Models\ProductCategory;
use App\Models\BannerImages;
use Illuminate\Support\Facades\Response;
use Dompdf\Dompdf;
use Mail;
use PDF;

class AdminController extends Controller
{
    
    public function index(Request $request)
    { 
        // print_r(Auth::user()->user_type); exit();
        if (Auth::user() != null && (Auth::user()->user_type == 'admin')) {
            return view("admin.dashboard");
        } else {
           return redirect()->route('admin');
        }
    }
    
    
    public function admin_login(Request $request)
    { 
        $email    = $request->email;
        $password = $request->password;
        
        $admin          = User::where('email',$email)->where('user_type','admin')->first();

        if($admin)
        {
            $hashedPassword = $admin->password;
            if (Hash::check($password, $hashedPassword)) {
                Auth::login($admin);
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('admin')->with('error', 'Invalid password.');
            }
        }
        else
        {
           return redirect()->route('admin')->with('error', 'User not Found');
        }
  
    }
    
    
    
    public function adminProfile(Request $request)
    {
        $user = User::where('user_type','admin')->where('id','1')->first();
        return view('admin.profile',compact('user'));
    }
    

    public function adminProfileUpdate(Request $request)
    {
        $user = User::where('user_type','admin')->where('id','1')->first();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images'), $fileName);
            $user->image_name = $fileName;
        }
    
        $user->save();
        if($user)
        {
            return redirect()->route('admin.profile')->with('success', 'Profile has been updated successfully')->with('refresh', true);
        }

    }
    
    
    
    public function adminHomeSection(Request $request)
    {
        $section1 = Section::where('id','1')->first();
        $section2 = Section::where('id','2')->first();
        
        
        $categories = ProductCategory::get();
        $subcategories = ProductSubCategory::where('category_id', $section1->category)->get();
        
        return view('admin.home_section',compact('section1','section2','categories','subcategories'));
    }
    

    public function adminHomeSectionUpdate(Request $request)
    {
        
        // print_r($request->all()); exit();
        
        if($request->category_id || $request->subcategory || $request->hasFile('image'))
        {
            $Section1               = Section::where('id','1')->first();
            $Section1->category     = $request->category_id;
            $Section1->sub_category = $request->subcategory;
            
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $fileName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $fileName);
                $Section1->image_name = $fileName;
            }
            
            $Section1->save();
        }
        
        if($request->category_id2 || $request->subcategory2 || $request->hasFile('image2'))
        {
            $section2               = Section::where('id','2')->first();
            $section2->category     = $request->category_id2;
            $section2->sub_category = $request->subcategory2;
            
            if ($request->hasFile('image2')) {
                $image = $request->file('image2');
                $fileName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $fileName);
                $section2->image_name = $fileName;
            }
            
            $section2->save();
        }
        
        
    
        if($Section1 || $section2)
        {
            return redirect()->route('admin.home.section')->with('success', 'Section has been updated successfully')->with('refresh', true);
        }

    }


    public function admin_logout(Request $request)
    {
        Auth::logout(); 

        return redirect()->route('admin')->with('success', 'You have been logged out.');
    }
    
    
    
        public function bannerImage(Request $request)
    {
        $banner_images = BannerImages::latest()->get();

        return view('admin.banner.index',compact('banner_images'));
    }
    
    
    public function bannerImageDelete($id)
    {
        $banner = BannerImages::findOrFail($id);
        
        $banner->delete();
    
        return redirect()->back()->with('danger', 'Banner image deleted successfully.');
    }
    
    
    public function bannerImageAdd(Request $request)
    {
        $banner_images = new BannerImages();
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('banner_images'), $fileName);
            $banner_images->image = $fileName;
        } else {
            return response()->json(['message' => 'Please upload an image.']);
        }
    
        $banner_images->banner_link = $request->banner_link;
        $banner_images->save();
    
        if ($banner_images) {
            return response()->json(['message' => 'Banner image has been added successfully']);
        } else {
            return response()->json(['message' => 'Failed to add banner image.']);
        }
    }

    
    public function bannerImageUpdate(Request $request)
    {
        $banner_images = BannerImages::where('id','1')->first();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('banner_images'), $fileName);
            $banner_images->image = $fileName;
        }
    
        $banner_images->save();
        if($banner_images)
        {
            return redirect()->route('admin.banner.show')->with('success', 'Banner image has been updated successfully')->with('refresh', true);
        }
    }
    
    
    
    
    public function regUsers(Request $request)
    {
        $users = User::where('user_type','user')->get(); 
        return view('admin.user.index',compact('users'));
    }
    
    
    public function regUserPreview($id)
    {
        $user = User::where('user_type','user')->where('id',$id)->first(); 
        return view('admin.user.view',compact('user'));
    }
    
    
    public function regUserDelete($id)
    {
        // print_r($request->all()); exit();
        $upload = User::find($id);
    
        if ($upload) {
            $upload->delete();
    
            return redirect()->back()->with('success', 'User Deleted successfully')->with('refresh', true);
        }
        else
        {
            return redirect()->back()->with('success', 'Something Wrong')->with('refresh', true);
        }
    }



}
