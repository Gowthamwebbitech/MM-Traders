<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Upload;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\Coupon;
use App\Models\Color;
use App\Models\Size;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Response;
use Dompdf\Dompdf;
use Mail;
use PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    
    //category
    
    public function productCategory(Request $request)
    {
        $category = ProductCategory::latest()->get();
        return view('admin.product.category.index',compact('category'));
    }
    
    public function productCategoryAdd(Request $request)
    {
        return view('admin.product.category.add');
    }
    
    public function productCategoryStore(Request $request)
    {
        $category                 = new ProductCategory();
        $category->name           = $request->name;
        $category->category_image = $request->filetext2;
        $category->status         = $request->status;
        $category->save();
        if($category)
        {
            return redirect()->route('admin.product.category')->with('success', 'Product category has been added successfully');
        }
    }
    
    public function productCategoryEdit($id)
    {
        $category = ProductCategory::findOrFail($id);
        return view('admin.product.category.edit',compact('category'));
    }
    
    
    public function productCategoryUpdate(Request $request)
    {
        $category                 = ProductCategory::where('id',$request->product_id)->first();
        $category->name           = $request->name;
        
        if($request->filetext2 != '' && $request->filetext2 != null)
        {
            $category->category_image = $request->filetext2;
        }
        $category->status         = $request->status;
        $category->save();
        if($category)
        {
            return redirect()->route('admin.product.category')->with('success', 'Product category has been updated successfully');
        }
    }
    
    public function productCategoryImgDelete($id,$name)
    {
        $category_image = ProductCategory::where('id',$id)->where('category_image',$name)->first();
        if($category_image)
        {
            if($category_image)
            {
                $category_image->category_image = null;
                $category_image->save();
            }
            
        }
        
        $imagePath = public_path('product_images/category_images/' . $name);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    
        return redirect()->back();
    }
    
    
     //sub-category
    
    public function productSubCategory(Request $request)
    {
        $category = ProductSubCategory::latest()->get();
        return view('admin.product.subcategory.index',compact('category'));
    }
    
    public function productSubCategoryAdd(Request $request)
    {
        return view('admin.product.subcategory.add');
    }
    
    public function productSubCategoryStore(Request $request)
    {
        $subcategory                 = new ProductSubCategory();
        $subcategory->name           = $request->name;
        $subcategory->category_id    = $request->category_id;
        $subcategory->subcategory_image = $request->filetext2;
        $subcategory->status         = $request->status;
        $subcategory->save();
        if($subcategory)
        {
            return redirect()->route('admin.product.subcategory')->with('success', 'Product subcategory has been added successfully');
        }
    }
    
    public function productSubCategoryEdit($id)
    {
        $subcategory = ProductSubCategory::findOrFail($id);
        return view('admin.product.subcategory.edit',compact('subcategory'));
    }
    
    public function productSubCategoryImgDelete($id,$name)
    {
        $subcategory_images = ProductSubCategory::where('id',$id)->where('subcategory_image',$name)->first();
        if($subcategory_images)
        {
            if($subcategory_images)
            {
                $subcategory_images->subcategory_image = null;
                $subcategory_images->save();
            }
            
        }
        
        
        $imagePath = public_path('product_images/subcategory_images/' . $name);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    
        return redirect()->back();
    }
    
    public function productSubCategoryUpdate(Request $request)
    {
        $category                 = ProductSubCategory::where('id',$request->subcategory_id)->first();
        $category->category_id    = $request->category_id;
        $category->name           = $request->name;
        
        
        if($request->filetext2 != '' && $request->filetext2 != null)
        {
            $category->subcategory_image = $request->filetext2;
        }
        $category->status         = $request->status;
        $category->save();
        if($category)
        {
            return redirect()->route('admin.product.subcategory')->with('success', 'Product subcategory has been updated successfully');
        }
    }
    
    
    
    //product
    
    public function product(Request $request)
    {
        $product = Product::where('deleted',0)->latest()->get();
        return view('admin.product.index',compact('product'));
    }
    
    public function productAdd(Request $request)
    {
        $product = Product::where('deleted',0)->latest()->get();
        return view('admin.product.add',compact('product'));
    }
    
    public function getSubcategories($id)
    {
        $subcategories = ProductSubCategory::where("category_id", $id)->pluck("name", "id");
        return response()->json($subcategories);
    }
    
    
    public function sizeCondition(Request $request)
    {
        $data['condition_types'] = Size::get();
        return response()->json($data);
    }
    
    
    public function colorCondition(Request $request)
    {
        $data['color_condition'] = Color::get();
        return response()->json($data);
    }
    
    
   public function productStoreold(Request $request)
    {
        Validator::extend('max_files', function ($attribute, $value, $parameters, $validator) {
            return count($value) == $parameters[0];
        });
    
        // Validation rules
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:product_categories,id',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'actual_price' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0|max:100',
            'offer_price' => 'required|numeric|min:0',
            // 'gst' => 'required|numeric|min:0|max:100',
            'file1' => 'required|image',
            'file2' => 'required|max_files:4', 
            'description' => 'required|string',
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }
    
        date_default_timezone_set('Asia/Kolkata');
        $galleryImages      = $request->file('file2');
        $category_id        = $request->category_id;
        $subcategory        = $request->subcategory;
        $product_name       = $request->product_name;
        $quantity           = $request->quantity;
        $orginal_rate       = $request->actual_price;
        $description        = $request->description;
        $discount           = $request->discount;
        $offer_price        = $request->offer_price;
        // $gst                = $request->gst;
        // $status             = $request->status; 
    
        $product                = new Product();
        $product->category_id   = $category_id;
        $product->subcategory   = $subcategory;
        $product->product_name  = $product_name;
        $product->quantity      = $quantity;
        $product->orginal_rate  = $orginal_rate;
        $product->description   = $description;
        $product->discount      = $discount;
        $product->offer_price   = $offer_price;
        // $product->gst           = $gst;
        // $product->status        = $status;
        
        if($request->best_sellers)
        {
            $product->best_sellers  = $request->best_sellers;
        }
        
        if($request->new_arrival)
        {
            $product->new_arrival   = $request->new_arrival;
        }
        
        if($request->on_sale)
        {
            $product->on_sale       = $request->on_sale;
        }
        
        if($request->featured)
        {
            $product->featured      = $request->featured;
        }
        
        
        
        
        
    
        if ($request->hasFile('file1')) {
            $product_image = $request->file('file1');
            $fileName = Carbon::now()->format('YmdHis') . '.' . $product_image->getClientOriginalExtension();
            $product_image->move(public_path('product_images'), $fileName);
            $product->product_img = $fileName;
        }
    
        $product->save();
    // print_r($galleryImages); exit();
        if ($galleryImages) {
            foreach ($galleryImages as $key => $value) {
                if (isset($value) && $value) {
                    $imageName1 = time().$key.'.'.$value->extension();
                    $value->move(public_path('gallery_images'), $imageName1);
                    
                    $imageModel = new GalleryImage();
    
                    $imageModel->image       = $imageName1;
    
                    $imageModel->gallery_id = $product->id;
                    $imageModel->save();
                    
                    $imageIds[] = $imageModel->id;
                }
                // $multiple_image[] = $imageName1;
            }
        }
        
        return redirect()->route('admin.product')->with('success', 'Product has been added successfully');
        
        
    }
    
    
   public function productStore(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }
    
        date_default_timezone_set('Asia/Kolkata');
        
        $galleryImages      = $request->file('file2');
        $category_id        = $request->category_id;
        $subcategory        = $request->subcategory;
        $product_name       = $request->product_name;
        $description        = $request->description;
        $discount           = $request->discount;
        // $gst                = $request->gst;
        $original_rate = $request->addmore[0]['actual_price'] ?? null;

        $product                = new Product();
        $product->category_id   = $category_id;
        $product->subcategory   = $subcategory;
        $product->product_name  = $product_name;
        $product->orginal_rate  = $original_rate;
        $product->description   = $description;
        $product->discount      = $discount;
        // $product->gst           = $gst;
        $product->is_color      = $request->is_color;

    
        if ($request->hasFile('file1')) {
            $product_image = $request->file('file1');
            $fileName = Carbon::now()->format('YmdHis') . '.' . $product_image->extension();
            $product_image->move(public_path('product_images'), $fileName);
            $product->product_img = $fileName;
        }
        
        
        if($request->best_sellers)
        {
            $product->best_sellers  = $request->best_sellers;
        }
        
        if($request->new_arrival)
        {
            $product->new_arrival   = $request->new_arrival;
        }
        
        if($request->trending_tshirt)
        {
            $product->trending_tshirt       = $request->trending_tshirt;
        }
        
        if($request->trending_this_week)
        {
            $product->trending_this_week      = $request->trending_this_week;
        }
    
        // print_r($request->is_color); exit();

        $product->save();
        
        // dd($request->all());
        
        if($request->is_color == 0)
        {
            if ($galleryImages) {
                foreach ($galleryImages as $key => $value) {
                    if (isset($value) && $value) {
                        $imageName1 = time().$key.'.'.$value->extension();
                        $value->move(public_path('product_images'), $imageName1);
                        
                        $imageModel             = new Upload();
                        $imageModel->name       = $imageName1;
                        $imageModel->path       = 'product_images/' . $imageName1;
                        $imageModel->product_id = $product->id;
                        $imageModel->save();
                        
                        $imageIds[] = $imageModel->id;
                    }
                }
            }
        
            if($request->addmore)     
            {
                foreach($request->addmore as $key => $admm)
                {
                    // dd($admm);
                    $multiple_image = [];
                    if($admm['actual_price']){
                        $product_details               = New ProductDetail;
                        $product_details->product_id   = $product->id;
                        // $product_details->size         = $admm['sizecondition'];
                        $product_details->price        = $admm['actual_price'];
                        $product_details->quantity     = $admm['quantity'];
                        $product_details->save();
                    }
                }
            }
        }
        else if($request->is_color == 1)
        {
            if($request->addmore1)     
            {
                foreach($request->addmore1 as $key => $admm)
                {
                    // dd($admm);
                    $multiple_image = [];
                    if($admm['actual_price']){
                        $product_details               = New ProductDetail;
                        $product_details->product_id   = $product->id;
                        // $product_details->size         = $admm['sizecondition'];
                        // $product_details->color        = $admm['colorcondition'];
                        $product_details->price        = $admm['actual_price'];
                        $product_details->quantity     = $admm['quantity'];
                        
                        if ($admm['images']) {
                            foreach ($admm['images'] as $key => $value) {
                                if (isset($value) && $value) {
                                    $imageName1 = time().''.uniqid().''.$key.'.'.$value->extension();
                                    $value->move(public_path('product_images'), $imageName1);
                                }
                                $multiple_image[] = $imageName1;
                            }
                        }
                        $product_details->images = json_encode($multiple_image);
                        
                        $product_details->save();
                    }
                }
            }
        }
        else
        {
            //False
        }
        
        
        
        
        
        return redirect()->route('admin.product')->with('success', 'Product has been added successfully');
        
        
    }
    
    
        
    public function productEdit($id)
    {
        $product = Product::findOrFail($id);
        // Assuming you also need to get the categories and subcategories here
        $categories = ProductCategory::get();
        $subcategories = ProductSubCategory::where('category_id', $product->category_id)->get();
    
        return view('admin.product.edit', compact('product', 'categories', 'subcategories'));
    }
    
    public function deleteImage(Request $request)
    {
        // print_r($request->all()); exit();
        $upload = Upload::find($request->id);
    
        if ($upload) {
            // Construct the full image path
            $imagePath = public_path('product_images/' . $upload->name);
    
            // Check if the file exists before attempting to delete it
            if (file_exists($imagePath)) {
                unlink($imagePath); // Delete the image file from the server
            }
    
            // Delete the image record from the database
            $upload->delete();
    
            return response()->json(['success' => true]);
        } else {
            return response()->json(['error' => 'Image not found.'], 404);
        }
    }
    

    public function adminProductUpdate(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
        ]);
        
        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }
    
        $id = $request->product_id;
        date_default_timezone_set('Asia/Kolkata');
    
        $galleryImages  = $request->file('file2');
        $category_id    = $request->category_id;
        $subcategory    = $request->subcategory;
        $product_name   = $request->product_name;
        $description    = $request->description;
        $discount       = $request->discount;
        // $gst            = $request->gst;
        $original_rate = $request->addmore[0]['actual_price'] ?? null;
    
        // Update the existing product
        $product                = Product::findOrFail($id);
        $product->category_id   = $category_id;
        $product->subcategory   = $subcategory;
        $product->product_name  = $product_name;
        $product->orginal_rate  = $original_rate;
        $product->description   = $description;
        $product->discount      = $discount;
        // $product->gst           = $gst;
    
        // Handle the main product image
        if ($request->hasFile('file1')) {
            $product_image = $request->file('file1');
            $fileName = Carbon::now()->format('YmdHis') . '.' . $product_image->getClientOriginalExtension();
            $product_image->move(public_path('product_images'), $fileName);
            $product->product_img = $fileName;
        }
        
        // dd($request->new_arrival);
        if($request->best_sellers)
        {
            $product->best_sellers  = $request->best_sellers;
        }
        else
        {
            $product->best_sellers  = 0;
        }
        
        if($request->new_arrival)
        {
            $product->new_arrival   = $request->new_arrival;
        }
        else
        {
            $product->new_arrival  = 0;
        }
        
        if($request->trending_tshirt)
        {
            $product->trending_tshirt       = $request->trending_tshirt;
        }
        else
        {
            $product->trending_tshirt  = 0;
        }
        
        if($request->trending_this_week)
        {
            $product->trending_this_week      = $request->trending_this_week;
        }
        else
        {
            $product->trending_this_week  = 0;
        }
    
        $product->save();
    
        // Handle product details based on color variants
        if ($request->is_color == 0) {
            // Handle gallery images
            if ($galleryImages) {
                foreach ($galleryImages as $key => $value) {
                    if ($value) {
                        $imageName1 = time().$key.'.'.$value->getClientOriginalExtension();
                        $value->move(public_path('product_images'), $imageName1);
                        
                        $imageModel             = new Upload();
                        $imageModel->name       = $imageName1;
                        $imageModel->path       = 'product_images/' . $imageName1;
                        $imageModel->product_id = $product->id;
                        $imageModel->save();
                    }
                }
            }
    
            // Delete existing product details
            ProductDetail::where('product_id', $product->id)->delete();
    
            // Save new product details
            if ($request->addmore) {
                foreach ($request->addmore as $admm) {
                    if ($admm['actual_price']) {
                        $details             = new ProductDetail();
                        $details->product_id = $product->id;
                        // $details->size       = $admm['sizecondition'];
                        $details->price      = $admm['actual_price'];
                        $details->quantity   = $admm['quantity'];
                        $details->save();
                    }
                }
            }
        } else if ($request->is_color == 1) {
            // Handle image uploads for each color variant
            $arr = [];
            if ($request->file('images')) {
                foreach ($request->file('images') as $key => $value) {
                    $imageName = time() . '-' . uniqid() . '-' . $key . '.' . $value->getClientOriginalExtension();
                    $value->move(public_path('product_images'), $imageName);
                    $arr[] = $imageName;
                }
            }
    
            // Delete existing product details
            ProductDetail::where('product_id', $product->id)->delete();
    
            // Save new product details with images
            if ($request->addmore) {
                foreach ($request->addmore as $admm) {
                    $multiple_image = [];
                    if ($admm['actual_price']) {
                        $details             = new ProductDetail();
                        $details->product_id = $product->id;
                        // $details->size       = $admm['sizecondition'];
                        // $details->color      = $admm['colorcondition'];
                        
                        /*$existing_images = json_decode($admm['existing_images'], true); 
                        dd($existing_images);*/
                        
                        if (isset($admm['images']) && is_array($admm['images'])) {
                            foreach ($admm['images'] as $key => $value) {
                                if ($value instanceof \Illuminate\Http\UploadedFile) {
                                    $imageName1 = time() . '-' . uniqid() . '-' . $key . '.' . $value->getClientOriginalExtension();
                                    $value->move(public_path('product_images'), $imageName1);
                                    $multiple_image[] = $imageName1;
                                } elseif (is_string($value)) {
                                    $multiple_image[] = $value;
                                }
                            }
                            $details->images = json_encode($multiple_image);
                        } else {
                            $details->images = json_decode($admm['existing_images'], true) ?? [];
                        }
    
                        $details->price    = $admm['actual_price'];
                        $details->quantity = $admm['quantity'];
                        $details->save();
                    }
                }
            }
        }
    
        return redirect()->route('admin.product')->with('success', 'Product has been updated successfully');
    }




    
    
        
    public function productDelete($id)
    {
        
        $product = Product::findOrFail($id);
        $product->deleted = 1;
        $product->save();
    
        return redirect()->back()->with('success', 'Product deleted successfully');
       
    }
    

    
    
    
    
    //coupon code
   
    public function coupon_code(Request $request)
    {
        $coupon_code = Coupon::latest()->get();
        return view('admin.product.coupon_code.index',compact('coupon_code'));
    }
    
    public function coupon_code_add(Request $request)
    {
        return view('admin.product.coupon_code.add');
    }
    
    public function coupon_code_store(Request $request)
    {
        $coupon_code                 = new Coupon();
        $coupon_code->code           = $request->code;
        $coupon_code->percentage     = $request->percentage;
        $coupon_code->status         = $request->status;
        $coupon_code->save();
        if($coupon_code)
        {
            return redirect()->route('admin.coupon_code')->with('success', 'Coupon code has been added successfully');
        }
    }
    
    public function coupon_code_edit($id)
    {
        $coupon_code = Coupon::findOrFail($id);
        return view('admin.product.coupon_code.edit',compact('coupon_code'));
    }
    
    
    public function coupon_code_update(Request $request)
    {
        $coupon_code                 = Coupon::where('id',$request->coupon_id)->first();
        $coupon_code->code           = $request->code;
        $coupon_code->percentage     = $request->percentage;
        $coupon_code->status         = $request->status;
        $coupon_code->save();
        if($coupon_code)
        {
            return redirect()->route('admin.coupon_code')->with('success', 'Coupon code has been updated successfully');
        }
    }
    
    public function coupon_code_delete($id)
    {
        $coupon_code                 = Coupon::where('id',$id)->first();
        $coupon_code->delete();
        if($coupon_code)
        {
            return redirect()->route('admin.coupon_code')->with('success', 'Coupon code has been deleted successfully');
        }
    }
    
    
    
    //color code
   
    public function color(Request $request)
    {
        $color_code = Color::latest()->get();
        return view('admin.product.color.index',compact('color_code'));
    }
    
    public function color_add(Request $request)
    {
        return view('admin.product.color.add');
    }
    
    public function color_store(Request $request)
    {
        $color_code                 = new Color();
        $color_code->code           = $request->code;
        $color_code->color          = $request->color;
        $color_code->save();
        if($color_code)
        {
            return redirect()->route('admin.color')->with('success', 'Color code has been added successfully');
        }
    }
    
    public function color_edit($id)
    {
        $color_code = Color::findOrFail($id);
        return view('admin.product.color.edit',compact('color_code'));
    }
    
    
    public function color_update(Request $request)
    {
        $color_code                 = Color::where('id',$request->coupon_id)->first();
        $color_code->code           = $request->code;
        $color_code->color          = $request->color;
        $color_code->save();
        if($color_code)
        {
            return redirect()->route('admin.color')->with('success', 'Color code has been updated successfully');
        }
    }
     
    public function color_delete($id)
    {
        $color_code                 = Color::where('id',$id)->first();
        $color_code->delete();
        if($color_code)
        {
            return redirect()->route('admin.color')->with('success', 'Color code has been deleted successfully');
        }
    }
    
    
    
    
    //size code
   
    public function size(Request $request)
    {
        $size = Size::latest()->get();
        return view('admin.product.size.index',compact('size'));
    }
    
    public function size_add(Request $request)
    {
        return view('admin.product.size.add');
    }
    
    public function size_store(Request $request)
    {
        $size                 = new Size();
        $size->name           = $request->name;
        $size->description    = $request->description;
        $size->save();
        if($size)
        {
            return redirect()->route('admin.size')->with('success', 'Size has been added successfully');
        }
    }
    
    public function size_edit($id)
    {
        $size = Size::findOrFail($id);
        return view('admin.product.size.edit',compact('size'));
    }
    
    public function size_update(Request $request)
    {
        $size                 = Size::where('id',$request->size_id)->first();
        $size->name           = $request->name;
        $size->description    = $request->description;
        $size->save();
        if($size)
        {
            return redirect()->route('admin.size')->with('success', 'Size has been updated successfully');
        }
    }
     
    public function size_delete($id)
    {
        $size                 = Size::where('id',$id)->first();
        $size->delete();
        if($size)
        {
            return redirect()->route('admin.size')->with('success', 'Size has been deleted successfully');
        }
    }
    
    
    
    
    
    
    public function AjaxCrop(Request $request){
        if(isset($request->image))
        {
            $data = $request->image;
            $image_array_1 = explode(";", $data);
            
            $image_array_2 = explode(",", $image_array_1[1]);
            $image_data = base64_decode($image_array_2[1]);
        
            $imageName = Carbon::now()->format('YmdHis') . '.jpg';
        
            $image_path =  ('public/product_images/category_images') . '/' . $imageName;
        
            file_put_contents($image_path, $image_data);
        
            return response()->json(['image_url' =>  asset('public/product_images/category_images/'.$imageName),'image_name'=>$imageName]);
        }
    }
    
    
    public function AjaxCropSubcat(Request $request){
        if(isset($request->image))
        {
            $data = $request->image;
            $image_array_1 = explode(";", $data);
            
            $image_array_2 = explode(",", $image_array_1[1]);
            $image_data = base64_decode($image_array_2[1]);
        
            $imageName = Carbon::now()->format('YmdHis') . '.jpg';
        
            $image_path =  ('public/product_images/subcategory_images') . '/' . $imageName;
        
            file_put_contents($image_path, $image_data);
        
            return response()->json(['image_url' =>  asset('public/product_images/subcategory_images/'.$imageName),'image_name'=>$imageName]);
        }
    }
    

    public function productCategoryDelete($id)
    {
        $category                 = ProductCategory::where('id',$id)->first();
        $category->delete();
        if($category)
        {
            return redirect()->route('admin.product.category')->with('success', 'category has been deleted successfully');
        }
    }
    
    
    public function productSubCategoryDelete($id)
    {
        $sub_category                 = ProductSubCategory::where('id',$id)->first();
        $sub_category->delete();
        if($sub_category)
        {
            return redirect()->route('admin.product.subcategory')->with('success', 'product category code has been deleted successfully');
        }
    }
    
    
    
    
    //gallery
    
    public function productGallery(Request $request)
    {
        $gallery = Gallery::latest()->get();
        return view('admin.gallery.index',compact('gallery'));
    }
    
    public function productGalleryAdd(Request $request)
    {
        return view('admin.gallery.add');
    }
    
    public function productGalleryStore(Request $request)
    {
        $imagePaths = [];
        $galleryImages      = $request->file('file2');

    
        $productGallery = new Gallery();
        $productGallery->name = $request->name;
        $productGallery->save();
        
        if ($galleryImages) {
            $imageIds = [];
    
            foreach ($galleryImages as $index => $image) {
    
                $imageName = Carbon::now()->format('YmdHis') . '_' . $image->getClientOriginalName();
    
                $image->move(public_path('gallery_images'), $imageName);
    
                $imageModel = new GalleryImage();
    
                $imageModel->image       = $imageName;
    
                $imageModel->gallery_id = $productGallery->id;
                $imageModel->save();
    
                $imageIds[] = $imageModel->id;
            }
        }
        
        if($productGallery)
        {
            return redirect()->route('admin.product.gallery')->with('success', 'Gallery has been added successfully');
        }
    }
    
    public function productGalleryEdit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('admin.gallery.edit',compact('gallery'));
    }
    
    
    public function productGalleryUpdate(Request $request)
    {
        $productGallery = Gallery::findOrFail($request->product_id);
        
        
        $galleryImages      = $request->file('file2');
    
        $productGallery->name = $request->name;
        $productGallery->save();
        
        if ($galleryImages) {
            $imageIds = [];
    
            foreach ($galleryImages as $index => $image) {
    
                $imageName = Carbon::now()->format('YmdHis') . '_' . $image->getClientOriginalName();
    
                $image->move(public_path('gallery_images'), $imageName);
    
                $imageModel = new GalleryImage();
    
                $imageModel->image       = $imageName;
    
                $imageModel->gallery_id = $productGallery->id;
                $imageModel->save();
    
                $imageIds[] = $imageModel->id;
            }
        }
        
       
        return redirect()->route('admin.product.gallery')->with('success', 'gallery has been updated successfully');
        
    }
    
    public function productGalleryImgDelete(Request $request)
    {
        $upload = GalleryImage::find($request->id);
    
        if ($upload) {
            $imagePath = public_path('gallery_images/' . $upload->image);
    
            if (file_exists($imagePath)) {
                unlink($imagePath); // Delete the image file from the server
            }
    
            $upload->delete();
    
            return response()->json(['success' => true]);
        } else {
            return response()->json(['error' => 'Image not found.'], 404);
        }
    }
    
    
    public function productGalleryDelete($id)
    {
            $gallery = Gallery::findOrFail($id);

            $productImages = GalleryImage::where('gallery_id', $gallery->id)->get();
            foreach ($productImages as $image) {
                if ($image->image) {
                    $filePath = public_path('storage/gallery_images/' . $image->image); // Assuming images are stored in storage/app/public/gallery_images
                    if (file_exists($filePath)) {
                        unlink($filePath); // Delete the file from the public storage directory
                    } else {
                        Log::error("Image file not found for image ID: {$image->id}");
                    }
                    $image->delete(); // Delete the image record from the database
                } else {
                    Log::error("Image filename is null for image ID: {$image->id}");
                }
            }
            
            $gallery->delete(); // Delete the gallery record from the database
            
            return redirect()->back()->with('success', 'Product deleted successfully');

        
    }
    
    
    
    public function deleteProductImage(Request $request)
    {
        $product_id = $request->input('product_id');
        $imageName = $request->input('image');
    
        // Fetch the product detail
        $productDetail = ProductDetail::where('product_id', $product_id)->first();
    
        if ($productDetail) {
            // Decode the existing images
            $images = json_decode($productDetail->images, true);
    
            // Remove the selected image from the array
            if (($key = array_search($imageName, $images)) !== false) {
                unset($images[$key]);
    
                // Re-encode and update the database
                $productDetail->images = json_encode(array_values($images));
                $productDetail->save();
    
                // Delete the image file from the storage
                $imagePath = public_path('product_images/' . $imageName);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
    
                return response()->json(['success' => true]);
            }
        }
    
        return response()->json(['success' => false]);
    }
    
    
    
    
    
}    