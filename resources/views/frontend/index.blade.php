@extends('frontend.layouts.app')
@section('content')

<section class="banner">
    <div class="owl-carousel banner-carousel">
        @php $banner = App\Models\BannerImages::latest()->get(); @endphp
        @if($banner)
            @foreach($banner as $key => $item)
                <div class="item">
                    <a href="{{ $item->banner_link ?? '#' }}" target="_blank">
                        <img src="{{ url('public/banner_images/'.$item->image) }}" alt="Banner {{ $key + 1 }}">
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</section>

<section class="trending_collection">
    <div class="container">
        <h1 class="trending_title">Seeds</h1>
        <div class="mt-lg-5 mt-2">
            <div class="collection_list">
                <div class="row gy-4 gx-lg-2 gx-xxl-5">
                    @php
                        $product_unique_img = App\Models\Product::where('deleted', 0)->where('new_arrival', 1)->where('status', 1)->latest()->take(4)->get();
                    @endphp

                    @foreach($product_unique_img as $key=>$value)
                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card_img">
                                    <img src="{{ url('public/product_images/'.$value->product_img) }}" alt="">
                                    <div class="trending_bg">
                                        <img src="<?php echo url('');?>/assets/images/cart-badge.svg" alt="">New Arivals
                                    </div>
                                </div>
                                @php $product_price = App\Models\ProductDetail::where('product_id',$value->id)->first(); @endphp

                                <div class="card_body">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-md-12">
                                            <!--<h5 class="card_title text-truncate">Cool & Sexy Calvin Klein</h5>-->
                                            <p class="card_text text-truncate">{{ $value->product_name }}</p>
                                        </div>
                                        <div class="col-md-12">
                                            @if(isset($product_price))
                                            <p class="">
                                                @php
                                                    $discountedPrice = $product_price->price - ($product_price->price * ($value->discount / 100));
                                                @endphp
                                                <a href="{{ route('product.details.show',$value->id) }}" class="btn shop-btn"><span>₹ {{ round($discountedPrice) ?? ''}}</span>Shop
                                                    Now</a>
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


<section class="best_product">
    <div class="container">
        <h6 class="product_subtitle">Our product</h6>
        <h5 class="product_title">Best Selling Products</h5>
        <div class="product_collections mt-5">
            <div class="owl-carousel product-slider">
                @php
                    $product_unique_img = App\Models\Product::where('deleted', 0)->where('best_sellers', 1)->where('status', 1)->latest()->get();
                @endphp

                @foreach($product_unique_img as $key=>$value)
                    <div class="item">
                        <div class="card">
                            <div class="card_img">
                                <a href="{{ route('product.details.show',$value->id) }}"><img src="{{ url('public/product_images/'.$value->product_img) }}" alt=""></a>
                            </div>
                            @php $product_price = App\Models\ProductDetail::where('product_id',$value->id)->first(); @endphp
                            <div class="card_body">
                                <h5 class="card_title text-truncate"><a href="{{ route('product.details.show',$value->id) }}">{{ $value->product_name }}</a></h5>
                               <div class="row align-items-center">
                                    @if(isset($product_price))
                                    <div class="col-6">
                                        @php
                                            $FirstProductDiscountedPrice = $product_price->price - ($product_price->price * ($value->discount / 100));
                                        @endphp
                                        <p class="card_text ">Rs. {{ round($FirstProductDiscountedPrice) ?? '' }} &nbsp;<span class="offer_text">@if($value->discount) {{ $value->discount }} % @endif</span></p>
                                    </div>
                                    @endif
                                <div class="col-6">
                                     <p class="text-center">
                                    <a href="{{ route('product.details.show',$value->id) }}" class="btn shop-btn">Add to cart</a>
                                </p>
                                </div>
                               </div>


                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<section class="offer_product">
    <h6 class="product_subtitle">Our product</h6>
    <h5 class="product_title">offer Products</h5>
    <div class="mt-5">
        <div class="row gy-4 align-items-center">
            <div class=" col-lg-4 col-md-5">
                <div class="product_left">
                    <h5 class="product_left_title">Popular Categories</h5>
                    <div class="d-flex align-items-start">
                        <div class="nav flex-column nav-pills " id="v-pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <button class="nav-link active" id="v-pills-new-arrival-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-new-arrival" type="button" role="tab"
                                aria-controls="v-pills-new-arrival" aria-selected="true">New Arrivals</button>
                            <button class="nav-link" id="v-pills-best-selling-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-best-selling" type="button" role="tab"
                                aria-controls="v-pills-best-selling" aria-selected="false">Best Selling</button>
                            <button class="nav-link" id="v-pills-trending-week-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-trending-week" type="button" role="tab"
                                aria-controls="v-pills-trending-week" aria-selected="false">Trending This
                                Week</button>

                        </div>

                    </div>
                    <!--<p class="mt-4"><a href="product-list.html" class="btn view-btn">View All</a></p>-->
                </div>
            </div>
            <div class="col-lg-8 col-md-7">
                <div class="product_collections ">
                    <div class="tab-content  " id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-new-arrival" role="tabpanel"
                            aria-labelledby="v-pills-new-arrival-tab" tabindex="0">
                            <div class="owl-carousel product-slider1">
                                @php
                                    $product_unique_img = App\Models\Product::where('deleted', 0)->where('new_arrival', 1)->where('status', 1)->latest()->get();
                                @endphp

                                @foreach($product_unique_img as $key=>$value)
                                    <div class="item">
                                        <div class="card">
                                            <div class="card_img">
                                                <a href="{{ route('product.details.show',$value->id) }}"><img src="{{ url('public/product_images/'.$value->product_img) }}"
                                                        alt=""></a>
                                            </div>
                                            @php $product_price = App\Models\ProductDetail::where('product_id',$value->id)->first(); @endphp
                                            <div class="card_body">
                                                <h5 class="card_title text-truncate"><a
                                                        href="{{ route('product.details.show',$value->id) }}">{{ $value->product_name }}</a></h5>
                                                <div class="row align-items-center">
                                                    @if(isset($product_price))
                                                        <div class="col-6">
                                                            @php
                                                                $price = $product_price->price - ($product_price->price * ($value->discount / 100));
                                                            @endphp
                                                            <p class="card_text ">Rs. {{ round($price) ?? '' }} &nbsp;<span class="offer_text">@if($value->discount) {{ $value->discount }} % @endif</span></p>
                                                        </div>
                                                    @endif
                                                        <div class="col-6">
                                                            <p class="text-end">
                                                                <a href="{{ route('product.details.show',$value->id) }}" class="btn shop-btn">Add to cart</a>
                                                            </p>
                                                        </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-best-selling" role="tabpanel"
                            aria-labelledby="v-pills-best-selling-tab" tabindex="0">
                            <div class="owl-carousel product-slider1">
                                @php
                                    $product_unique_img = App\Models\Product::where('deleted', 0)->where('best_sellers', 1)->where('status', 1)->latest()->get();
                                @endphp

                                @foreach($product_unique_img as $key=>$value)
                                    <div class="item">
                                        <div class="card">
                                            <div class="card_img">
                                                <a href="{{ route('product.details.show',$value->id) }}"><img src="{{ url('public/product_images/'.$value->product_img) }}"
                                                        alt=""></a>
                                            </div>
                                            @php $product_price = App\Models\ProductDetail::where('product_id',$value->id)->first(); @endphp
                                            <div class="card_body">
                                                <h5 class="card_title text-truncate"><a
                                                        href="{{ route('product.details.show',$value->id) }}">{{ $value->product_name }}</a></h5>
                                                <div class="row align-items-center">
                                                    @if(isset($product_price))
                                                        <div class="col-6">
                                                            @php
                                                                $price = $product_price->price - ($product_price->price * ($value->discount / 100));
                                                            @endphp
                                                            <p class="card_text ">Rs. {{ round($price) ?? ''}} &nbsp;<span class="offer_text">@if($value->discount) {{ $value->discount }} % @endif</span></p>
                                                        </div>
                                                    @endif
                                                        <div class="col-6">
                                                            <p class="text-end">
                                                                <a href="{{ route('product.details.show',$value->id) }}" class="btn shop-btn">Add to cart</a>
                                                            </p>
                                                        </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-trending-week" role="tabpanel"
                            aria-labelledby="v-pills-trending-week-tab" tabindex="0">
                            <div class="owl-carousel product-slider1">
                                @php
                                    $product_unique_img = App\Models\Product::where('deleted', 0)->where('trending_this_week', 1)->where('status', 1)->latest()->get();
                                @endphp

                                @foreach($product_unique_img as $key=>$value)
                                <div class="item">
                                    <div class="card">
                                        <div class="card_img">
                                            <a href="{{ route('product.details.show',$value->id) }}"><img src="{{ url('public/product_images/'.$value->product_img) }}"
                                                    alt=""></a>
                                        </div>
                                        @php $product_price = App\Models\ProductDetail::where('product_id',$value->id)->first(); @endphp
                                        <div class="card_body">
                                            <h5 class="card_title text-truncate"><a
                                                    href="{{ route('product.details.show',$value->id) }}">{{ $value->product_name }}</a></h5>
                                           <div class="row align-items-center">
                                                        <div class="col-6">
                                                            @php
                                                                $price = $product_price->price - ($product_price->price * ($value->discount / 100));
                                                            @endphp
                                                            <p class="card_text ">Rs. {{ round($price) ?? '' }} &nbsp;<span class="offer_text">@if($value->discount) {{ $value->discount }} % @endif</span></p>
                                                        </div>
                                                        <div class="col-6">
                                                            <p class="text-end">
                                                                <a href="{{ route('product.details.show',$value->id) }}" class="btn shop-btn">Add to cart</a>
                                                            </p>
                                                        </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </div>
</section>

<section class="divider_section">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-12">
                <div class="card mens_collection">
                    <div class="row g-0">
                        <div class="col-md-6 order-md-0 order-1">
                            <div class="card_body">
                                <div>
                                    <h4 class="card_title" style="font-size: 40px;">Your Daily Dry Fruit Delights</h4>
                                    <p class="card_text" style="font-size: 20px;">Natural nutrition. Pure energy.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 order-md-1 order-0">
                            <div class="card_img">
                                <img src="<?php echo url('');?>/assets/images/pamplet.png" alt="...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-lg-6">
                <div class="card womens_collection">
                    <div class="row g-0">
                        <div class="col-md-7 order-md-0 order-1">
                            <div class="card_body">
                                <div>
                                    <h5 class="card_title">Best Sellers Everyone Love</h5>
                                    <p class="card_text">Lets play dress up</p>
                                    <p class="card_link">Exlopre all category</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 order-md-1 order-0">
                            <div class="card_img">
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</section>


<section class="offer_product">
    <div class="container">
        <h6 class="product_subtitle">Our product</h6>
        <h5 class="product_title">Trending Products</h5>
        <div class="mt-5">
            <div class="product_collections ">
                <div class="owl-carousel product-slider">
                    @php
                        $product_unique_img = App\Models\Product::where('deleted', 0)->where('trending_tshirt', 1)->where('status', 1)->latest()->get();
                    @endphp

                    @foreach($product_unique_img as $key=>$value)
                        <div class="item">
                            <div class="card">
                                <div class="card_img">
                                    <a href="{{ route('product.details.show',$value->id) }}"><img src="{{ url('public/product_images/'.$value->product_img) }}" alt=""></a>
                                </div>
                                @php $product_price = App\Models\ProductDetail::where('product_id',$value->id)->first(); @endphp
                                <div class="card_body">
                                    <h5 class="card_title text-truncate"><a href="{{ route('product.details.show',$value->id) }}">{{ $value->product_name }}</a></h5>
                                    <div class="row align-items-center">
                                        <div class="col-6">
                                            @php
                                                $Price = $product_price->price - ($product_price->price * ($value->discount / 100));
                                            @endphp
                                            <p class="card_text ">Rs. {{ round($Price) ?? ''}} &nbsp;<span class="offer_text">@if($value->discount) {{ $value->discount }} % @endif</span></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-end">
                                                <a href="{{ route('product.details.show',$value->id) }}" class="btn shop-btn">Add to cart</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gallery_slider">
    <div class="owl-carousel gallery-slider">
        @php
            $product_unique_img = App\Models\Product::where('deleted', 0)->where('status', 1)->latest()->get();
        @endphp

        @foreach($product_unique_img as $key=>$value)
            <div class="item">
                <div class="img_box">
                    <img src="{{ url('public/product_images/'.$value->product_img) }}" alt="">
                </div>
            </div>
        @endforeach

    </div>
</section>

@endsection


