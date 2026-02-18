@extends('frontend.layouts.app')



@section('meta_title'){{ $product->product_name }}@stop

@section('meta_description'){{ $product->description}}@stop

@section('meta')
<!-- Schema.org markup for Google+ -->
<meta itemprop="name" content="{{ $product->product_name }}">
<meta itemprop="description" content="{{ $product->description}}">
<meta itemprop="image" content="{{ url('public/product_images/'.$productDetails->product_img) }}">

<!-- Twitter Card data -->
<meta name="twitter:card" content="product">
<meta name="twitter:site" content="@publisher_handle">
<meta name="twitter:title" content="{{ $product->product_name }}">
<meta name="twitter:description" content="{{ $product->description}}">
<meta name="twitter:creator" content="@author_handle">
<meta name="twitter:image" content="{{ url('public/product_images/'.$productDetails->product_img) }}">
<meta name="twitter:data1" content="{{ $productDetails->orginal_rate }}">
<meta name="twitter:label1" content="Price">

<!-- Open Graph data -->
<meta property="og:title" content="{{ $product->product_name }}" />
<meta property="og:type" content="og:product" />
<meta property="og:url" content="{{url()->current()}}" />
<meta property="og:image" content="{{ url('public/product_images/'.$productDetails->product_img) }}" />
<meta property="og:description" content="{{ $product->description}}" />
<meta property="og:site_name" content="{{ $product->product_name }}" />
<meta property="og:price:amount" content="{{ $productDetails->orginal_rate }}" />
@endsection
    
@section('content')


<style>
    .amount_strike {
        text-decoration: line-through !important;
        font-size: 19px;
        color:#EA4B48;
        margin-left: 5px;
    }

    .offer-amount {
        font-size: 11px;
        text-align: center;
        border-radius: 5px;
        padding: 6px 11px 3px;
        background:#21ba45;
        display: inline-block;
        color: #fff;
    }
</style>

<section class="product_detail_inner">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Product Details</li>
            </ol>
        </nav>
        <h1 class="product_title">Product Details</h1>
        <div class="detail_divider mt-5">
            <div class="row gy-4">
                <div class="col-lg-5">
                    <div class="image-gallery">
                        
                        @if(($productDetails->images != null && $productDetails->color != null) && ($productDetails->images != '' && $productDetails->color != ''))
                            <div class="row gy-4 gx-2">
                                <div class="col-lg-3 col-md-3 order-1 order-md-0">
                                    <aside class="thumbnails">
                                        @php $productImages = json_decode($productDetails->images, true); @endphp
    
                                        @if($productImages)
                                            @foreach($productImages as $key => $image)
                                                <a href="javascript:void(0)" class="@if($key == 0) selected @endif thumbnail"
                                                    data-big="{{ url('public/product_images/' . $image) }}">
                                                    <div class="thumbnail-image"
                                                        style="background-image: url({{ url('public/product_images/' . $image) }})">
                                                    </div>
                                                </a>
                                            @endforeach
                                        @endif
                                    </aside>
                                </div>
                                
                                @if($productImages[0])
                                    <div class="col-lg-9 col-md-9 order-0 order-md-1">
                                        <div class="big-img">
                                            <main class="primary" style="background-image: url('{{ url('public/product_images/' . $productImages[0]) }}');">
                                            </main>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="row gy-4 gx-2">
                                <div class="col-lg-3 col-md-3 order-1 order-md-0">
                                    <aside class="thumbnails">
                                        @if($productImages)
                                            @foreach($productImages as $key=>$item)
                                                <a href="javascript:void(0)" class="@if($key == 0) selected @endif thumbnail"
                                                    data-big="{{ url('public/product_images/' . $item->name) }}">
                                                    <div class="thumbnail-image"
                                                        style="background-image: url({{ url('public/product_images/' . $item->name) }})">
                                                    </div>
                                                </a>
                                            @endforeach
                                        @endif
                                    </aside>
                                </div>
                                @if(isset($productImages[0]))
                                    @if($productImages[0])
                                        <div class="col-lg-9 col-md-9 order-0 order-md-1">
                                            <div class="big-img">
                                                <main class="primary" style="background-image: url('{{ url('public/product_images/' . $item->name) }}');">
                                                </main>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @endif
                        
                    </div>
                  
                </div>
                @php 
                    $FirstProductDiscountedPrice = $productDetails->price - ($productDetails->price * ($product->discount / 100));
                @endphp  
                <div class="col-lg-7">
                    <div class="product_detail_content">
                        <h2 class="detail_title">{{ $product->product_name ?? '' }}</h2>
                        <h3 class="product_rate">₹ {{ round($FirstProductDiscountedPrice) }} <span>MRP (inclusive of all taxes)</span></h3>
                        <span class="amount_strike">₹ {{ $productDetails->price }}</span> &nbsp; &nbsp; &nbsp;
                        @if($product->discount)<span class="offer-amount">{{ $product->discount }} % Off </span>@endif
                        <!--<p class="detail_text">SKU ID - SB166579-987</p>-->
                        @if(($productDetails->images != null && $productDetails->color != null) && ($productDetails->images != '' && $productDetails->color != ''))
                            <style>
                                .color_picker input {
                                    display: none;
                                }
                                
                                .color_picker label {
                                    cursor: pointer;
                                    border: 1px solid #b5b5b5;
                                    border-radius: 10px;
                                    display: inline-block;
                                    
                                }
                                
                                .color_picker input:checked + label span {
                                    border: 2px solid snow;
                                    border-radius: 10px;
                                    display: inline-block;
                                    width: 20px;
                                    height: 20px;
                                }
                                .product_detail_inner .product_detail_content .color_picker label:hover span{
                                    outline: unset;
                                    outline-offset: unset;
                                }
                              
                            </style>
                            <form id="combined-form" action="" method="GET">
                                <div class="mt-3">
                                   <!--  <h5 class="detail_subtitle">SELECT COLOR</h5> -->
                                        <div class="">
                                            @foreach($colors as $color)
                                                <input type="radio" name="color"  hidden="hidden" value="{{ $color->id }}">
                                                <!-- <label for="color-{{ $color->id }}" style="background: {{ $color->code }}; display: inline-block;">
                                                    <span></span>
                                                </label> -->
                                            @endforeach
                                        </div>
                                </div>
                                @if(request('color'))
                                <div class="mt-3">
                                    <!--<h5 class="detail_subtitle">SELECT SIZE <span class="size_chart"><i class="bi bi-info-circle"></i>Size Chart</span></h5>-->
                                       
                                            <!--@foreach($sizes as $index => $size)-->
                                            <!--    <input type="radio" class="btn-check" name="size"  hidden="hidden" value="{{ $size->id }}" -->
                                            <!--        @if(request('size') == $size->id || (old('size') == $size->id) || ($index == 0 && !request('size') && !old('size'))) -->
                                            <!--            checked -->
                                            <!--        @endif>-->
                                              <!--   <label class="btn size_btn" for="size-{{ $size->id }}">{{ $size->name }}</label> -->
                                            <!--@endforeach-->
                                        
                                </div>
                                @endif
                           </form> 
                        @else
                        
                        <div class="mt-3">
                            <!--<h5 class="detail_subtitle">SELECT SIZE <span class="size_chart"><i class="bi bi-info-circle"></i>Size Chart</span></h5>-->
                            <form id="size-form" action="" method="GET">
                                <div class="d-flex flex-wrap gap-3 d-md-block">
                                    {{-- @foreach($sizes as $size)
                                        <input type="radio" hidden="hidden" class="btn-check check_size_without" name="size"  value="{{ $size->id }}">
                                         <label class="btn size_btn" for="size-{{ $size->id }}">{{ $size->name }}</label> 
                                    @endforeach --}}
                                </div>
                            </form>
                        </div>
                        
                        @endif
                        
                        <style>
                          .green-btn{
                                border: 1px solid #008000 !important;
                                background: #008000;
                                font-size: 15px;
                                font-weight: 400;
                                color: #fff;
                                border-radius: 25px;
                                padding: 12px 25px;
                                margin-right: 19px;
                             }
                             .green-btn:focus , .green-btn:hover{
                                 background: #008000 !important;
                                 color: #fff !important;
                             }
                             .green-btn i{
                                margin-left: 5px;
                             }
                        </style>
                        
                        <div id="" style="color: red; display: none;font-weight: 700;">Please select both color and size.</div>
                        <div id="" style="color: red; display: none;font-weight: 700;">Please select size.</div>
                       
                        <div class="mt-3 d-flex flex-wrap">
                            @if(($productDetails->images != null && $productDetails->color != null) && ($productDetails->images != '' && $productDetails->color != ''))
                            
                                @if($productDetails->quantity != 0 && $productDetails->quantity != '') 
                                    <a href="javascript:void(0);"
                                        data-product-id="{{ $productDetails->id }}"
                                        id="add-cart-btnn-{{ $productDetails->id }}"
                                        class="btn cart_btn add-cart-btn add-to-cart-buttonn">Add to Cart<i class="bi bi-cart2 ms-2"></i></a>
    
                                    <a href="javascript:void(0);"
                                        data-product-id="{{ $productDetails->id }}"
                                        id="adding-cart-{{ $productDetails->id }}"
                                        style="display: none" class="btn green-btn"><i class="fas fa-shopping-cart"></i> Added</i></a>
                                @else
                                    <div class="out-of-stock">
                                        <a class="btn cart_btn" style="background: white; color: #b33425;">(Out of stock)</a>
                                    </div>
                                @endif
                            @else
                                @if($productDetails->quantity != 0 && $productDetails->quantity != '') 
                                    <a href="javascript:void(0);"
                                        data-product-id="{{ $productDetails->id }}"
                                        id="add-cart-btnn-{{ $productDetails->id }}"
                                        class="btn cart_btn add-cart-btn add-to-cart-buttonn-size">Add to Cart<i class="bi bi-cart2 ms-2"></i></a>
                                    <a href="javascript:void(0);"
                                        data-product-id="{{ $productDetails->id }}"
                                        id="add-to-cart-button-buy-product-{{ $productDetails->id }}"
                                        class="btn book_btn add-to-cart-button-buy-product">Buy Now</a>
                                    <a href="javascript:void(0);"
                                        data-product-id="{{ $productDetails->id }}"
                                        id="adding-cart-{{ $productDetails->id }}"
                                        style="display: none" class="btn green-btn"><i class="fas fa-shopping-cart"></i> Added</i></a>
                                @else
                                    <div class="out-of-stock">
                                        <a class="btn cart_btn" style="background: white; color: #b33425;">(Out of stock)</a>
                                    </div>
                                @endif                           
                            @endif
         
                            <a href="javascript:void(0);"
                                data-product-id="{{ $product->id }}"
                                id="add-wishlist-btn-{{ $product->id }}"
                                class="btn wishlist_btn add-wishlist-btn add-to-wishlist-button"><i class="bi bi-heart"></i>
                            </a>

                            <a id="adding-wishlist-{{ $product->id }}"
                                class="btn wishlist_btn added-msg"
                                style="display: none"><i class="bi bi-heart-fill"></i></a>

                        
                        </div>
                        <div class="product-shipping-box mt-4">
                            <div class="row gy-lg-5 gx-lg-5 gy-3">
                                <div class="col-lg-4 col-md-6 ">
                                    <div class="row gx-0 align-items-center">
                                        <div class="col-2 col-md-2 col-lg-4">
                                            <div class="shipping-icon">
                                                <img src="<?php echo url(''); ?>/assets/images/fast-delivery.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="col-10 col-md-10 col-lg-8">
                                            <h6 class="title">Free Delivery
                                                within india</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 ">
                                    <div class="row gx-0 align-items-center">
                                        <div class="col-2 col-md-2 col-lg-4">
                                            <div class="shipping-icon">
                                                <img src="<?php echo url(''); ?>/assets/images/return.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="col-10 col-md-10 col-lg-8">
                                            <h6 class="title">Easy returns in
                                                15 days</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="accordion mt-4" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                        aria-expanded="false" aria-controls="collapseOne">
                                        PRODUCT DETAILS
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" 
                                    data-bs-parent="#accordionExample">
                                    <style>
                                        .accordion-body ul {
                                            list-style: disc;
                                            margin-left: 20px;
                                        }
                                        .accordion-body ol {
                                            list-style: decimal;
                                            margin-left: 20px;
                                        }
                                    </style>
                                    <div class="accordion-body">
                                        {!! $product->description !!}
                                    </div>
                                </div>
                            </div>
                            <!--<div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                        aria-expanded="false" aria-controls="collapseTwo">
                                        FEATURES
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Morbi porttitor ligula in nunc varius sagittis. Proin dui nisi, laoreet ut
                                        tempor ac, cursus vitae eros. Cras quis
                                        ultricies elit. Proin ac lectus arcu. Maecenas aliquet vel tellus at
                                        accumsan. Donec a eros non massa vulputate ornare.
                                        Vivamus ornare commodo ante, at commodo felis congue vitae.
                                    </div>
                                </div>
                            </div>-->
                            <!--<div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                        aria-expanded="false" aria-controls="collapseThree">
                                        PRODUCT DECLARATION
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Morbi porttitor ligula in nunc varius sagittis. Proin dui nisi, laoreet ut
                                        tempor ac, cursus vitae eros. Cras quis
                                        ultricies elit. Proin ac lectus arcu. Maecenas aliquet vel tellus at
                                        accumsan. Donec a eros non massa vulputate ornare.
                                        Vivamus ornare commodo ante, at commodo felis congue vitae.
                                    </div>
                                </div>
                            </div>-->


                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                      <!--Related Products-->
                    <div class="related_products mt-4">
                          <h1 class="product_title">Related Products</h1>
                        <div class="row gy-2">
                            @php
                                $related_products = App\Models\Product::where('deleted',0)->where('category_id', $product->category_id)
                                            ->limit(3)
                                            ->latest()
                                            ->get();
                            @endphp

                            @if($related_products)
                                @foreach($related_products as $key=>$item) 
                                @php 
                                    $details = App\Models\ProductDetail::where('product_id',$item->id)->first();
                                     $discountedPrice = $details->price - ($details->price * ($item->discount / 100));
                                @endphp
                                    <div class="col-lg-4">
                                        <div class="product_card">
                                            <div class="row gx-2">
                                                <div class="col-md-2 col-lg-3">
                                                    <div class="card_img">
                                                        <img src="{{ url('public/product_images/' . $item->product_img) }}" alt="">
                                                        @if($item->new_arrival == 1)
                                                            <div class="trending_bg">
                                                                <img src="<?php echo url(''); ?>/assets/images/cart-badge.svg" alt="">New
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-10 col-lg-9">
                                                    <div class="card_body">
                                                        <h5 class="card_title text-truncate"><a
                                                                href="{{ route('product.details.show',$item->id) }}">{{ $item->product_name }}</a></h5>
                                                        <p class="card_text ">Rs. {{ round($discountedPrice) ?? '' }} &nbsp;<span class="offer_text">@if($item->discount) {{ $item->discount }} % @endif</span></p>
                                                        <div class="mt-2  d-flex">
                                                            <a href="{{ route('product.details.show',$item->id) }}" class="btn cart_btn me-2">Add to
                                                                cart</a>
                                                            <!--<button type="button" class="btn wishlist_btn"><i
                                                                    class="bi bi-heart"></i></button>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                    <div class="col-lg-4">
                                        <a href="{{ route('category.list', ['id' => $product->category_id]) }}" class="btn showmore_btn">Show More</a>
                                    </div>
                            @endif
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>













<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <script>
        $('.thumbnail').on('click', function () {
            var clicked = $(this);
            var newSelection = clicked.data('big');
            var $img = $('.primary').css("background-image", "url(" + newSelection + ")");
            clicked.parent().find('.thumbnail').removeClass('selected');
            clicked.addClass('selected');
            $('.primary').empty().append($img.hide().fadeIn('slow'));
        });

    </script>

                            
<script>
    document.querySelectorAll('.color_picker input[type="radio"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var form = document.getElementById('combined-form');
            var url = new URL(form.action, window.location.origin);
            var params = new URLSearchParams(url.search);
            params.delete('size');
            params.set('color', this.value);
            window.location.href = url.pathname + '?' + params.toString();
        });
    });

    document.querySelectorAll('.check_size[type="radio"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.getElementById('combined-form').submit();
        });
    });
    
    document.querySelectorAll('.check_size_without[type="radio"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.getElementById('size-form').submit();
        });
    });
</script>

 <script>
    $(document).ready(function() {
        // Check if the item is in the cart and show the message if necessary
        @if(session('cart'))
            @foreach(session('cart') as $id => $details)
                $('#adding-cart-{{ $id }}').show();
                $('#add-cart-btnn-{{ $id }}').hide();
            @endforeach
        @endif
        
        @if(session('wishlist'))
            @foreach(session('wishlist') as $id => $details)
                $('#adding-wishlist-{{ $id }}').show();
                $('#add-wishlist-btn-{{ $id }}').hide();
            @endforeach
        @endif
    });
 </script>
 
 

<script>
    $(document).ready(function () {
        $('.add-to-cart-buttonn').on('click', function () {
            var productId = $(this).data('product-id');
          
    
    
            $.ajax({
                type: 'GET',
                url: '{{ url("add-to-cart") }}/' + productId,
                success: function (data) {
                    window.location.reload();
                },
                error: function (error) {
                    console.error('Error adding to cart:', error);
                }
            });
        });
    });
    
    $(document).ready(function () {
        $('.add-to-cart-buttonn-size').on('click', function () {
            var productId = $(this).data('product-id');
            
    
    
            $.ajax({
                type: 'GET',
                url: '{{ url("add-to-cart") }}/' + productId,
                success: function (data) {
                    window.location.reload();
                },
                error: function (error) {
                    console.error('Error adding to cart:', error);
                }
            });
        });
    });
    
    
    $(document).ready(function () { 
        $('.add-to-cart-button-buy-product').on('click', function () {
            var productId = $(this).data('product-id');
   
    
            $.ajax({
                type: 'GET',
                url: '{{ url("add-to-cart-buy-product") }}/' + productId,
                success: function (data) {
                    /*$("#adding-cart-" + productId).show();
                    $("#add-cart-btn-buy-product-" + productId).hide();*/
                    window.location.href = '{{ url("/cart") }}';
                },
                error: function (error) {
                    console.error('Error adding to cart:', error);
                }
            });
        });
    });
    
    
</script>


<script>
    $(document).ready(function () {
        $('.add-to-wishlist-button').on('click', function () {
            var productId = $(this).data('product-id');
    
            $.ajax({
                type: 'GET',
                url: '{{ url("add-to-wishlist") }}/' + productId,
                success: function (data) {
                    $("#adding-wishlist-" + productId).show();
                    $("#add-wishlist-btn-" + productId).hide();
                    window.location.reload();
                },
                error: function (error) {
                    console.error('Error adding to cart:', error);
                }
            });
        });
    });
</script>


@endsection



