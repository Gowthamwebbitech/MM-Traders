@extends('frontend.layouts.app')
@section('content')

<section class="product_list">
    @php 
        $subcatname = App\Models\ProductSubCategory::where('id',$sub_cat_id)->first(); 
        $catname = App\Models\ProductCategory::where('id',$subcatname->category_id)->first();
    
    @endphp
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $catname->name }}</li>
            </ol>
        </nav>
        <div class="filter_box">
                
        <form id="sort-form" action="" method="GET">
            <div class="row gy-4 align-items-center">
                <div class="col-lg-6">
                    <h1 class="product_title">{{ $catname->name }}</h1>
                </div>
                <div class="col-lg-6">
                    <div class="row gx-2 gy-3">
                        <!--<div class="col-lg-4 col-md-4 col-6">
                            <select class="form-select" name="sort_price" aria-label="Sort by" id="sort-select-price">
                                <option value="" {{ request('sort_price') == '' ? 'selected' : '' }}>Select Price</option>
                                <option value="high_to_low" {{ request('sort_price') == 'high_to_low' ? 'selected' : '' }}>High To Low Price</option>
                                <option value="low_to_high" {{ request('sort_price') == 'low_to_high' ? 'selected' : '' }}>Low To High Price</option>
                            </select>
                        </div>-->
                        <div class="col-lg-8 col-md-4 col-6">
                            
                        </div>
                        {{-- <div class="col-lg-4 col-md-4 col-6">
                            <select class="form-select" name="sort_size" aria-label="Sort by" id="sort-select-size">
                                <option value="" {{ request('sort_size') == '' ? 'selected' : '' }}>Select Size</option>
                                @php 
                                    $sizes = App\Models\Size::latest()->get(); 
                                @endphp
                                
                                @if($sizes)
                                    @foreach($sizes as $key => $value)
                                        <option value="{{ $value->id }}" {{ request('sort_size') == $value->id ? 'selected' : '' }}>
                                            {{ $value->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>--}}
                        <div class="col-lg-4 col-md-4 col-6">
                            <select class="form-select" name="sort_val" aria-label="Sort by" id="sort-select">
                                <option value="" {{ request('sort_val') == '' ? 'selected' : '' }}>Select Sorting</option>
                                <option value="newest" {{ request('sort_val') == 'newest' ? 'selected' : '' }}>Newest</option>
                                <option value="oldest" {{ request('sort_val') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                <!--<option value="high_to_low" {{ request('sort_val') == 'high_to_low' ? 'selected' : '' }}>High To Low Price</option>
                                <option value="low_to_high" {{ request('sort_val') == 'low_to_high' ? 'selected' : '' }}>Low To High Price</option>-->
                                <option value="a_z" {{ request('sort_val') == 'a_z' ? 'selected' : '' }}>A To Z</option>
                                <option value="z_a" {{ request('sort_val') == 'z_a' ? 'selected' : '' }}>Z To A</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <script>
            document.getElementById('sort-select').addEventListener('change', function() {
                document.getElementById('sort-form').submit();
            });
            document.getElementById('sort-select-size').addEventListener('change', function() {
                document.getElementById('sort-form').submit();
            });
            document.getElementById('sort-select-price').addEventListener('change', function() {
                document.getElementById('sort-form').submit();
            });
        </script>
            <!--<div class="mt-3">
                <ul class="filter_list">
                    <li>401 Items</li>
                    <li><span class="filter_badge">M <a href="#"><i class="bi bi-x"></i></a></span></li>
                    <li><span class="filter_badge">XXl <a href="#"><i class="bi bi-x"></i></a></span></li>
                    <li><a href="#" class="text-link">Clear all</a></li>
                </ul>
            </div>-->
        </div>
        <div class="list_product">
            <div class="mt-5">
                <div class="product_collections ">
                    <div class="row gy-4">
                        @if($product)
                        @foreach($product as $key => $item)
                            <div class="col-lg-3 col-md-4">
                            <div class="card">
                                <div class="card_img">
                                    <a href="{{ route('product.details.show',$item->id) }}">
                                        <img src="{{ url('public/product_images/'.$item->product_img) }}" alt="">
                                    </a>
                                    @if($item->new_arrival == 1)
                                    <div class="trending_bg">
                                        <img src="<?php echo url(''); ?>/assets/images/cart-badge.svg" alt="">New Arivals
                                    </div>
                                    @endif
                                    
                                    
                                    <a href="javascript:void(0);"
                                        data-product-id="{{ $item->id }}"
                                        id="add-wishlist-btn-{{ $item->id }}"
                                        class="whislist_icon add-wishlist-btn add-to-wishlist-button"><i class="bi bi-heart"></i>
                                    </a>
                                                
                                    <a id="adding-wishlist-{{ $item->id }}"
                                        class="whislist_icon added-msg"
                                        style="display: none"><i class="bi bi-heart-fill"></i>
                                    </a>
                                    
                                    
                                </div>
                                <div class="card_body">
                                    <h5 class="card_title text-truncate"><a href="{{ route('product.details.show',$item->id) }}">
                                            {{ $item->product_name }}</a></h5>
                                    <div class="row align-items-center">
                                        <div class="col-6">
                                            @php 
                                                $product_price = App\Models\ProductDetail::where('product_id',$item->id)->first(); 
                                                $discountedPrice = $product_price->price - ($product_price->price * ($item->discount / 100));
                                            @endphp        
                                            <p class="card_text ">Rs. {{ round($discountedPrice) }} &nbsp;<span class="offer_text">@if($item->discount) {{ $item->discount }} % @endif</span></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-center">
                                                @if($product_price->quantity != 0 && $product_price->quantity != '')
                                                    <a href="{{ route('product.details.show',$item->id) }}"
                                                        data-product-id="{{ $item->id }}"
                                                        id="add-cart-btnn-{{ $item->id }}"
                                                        class="btn shop-btn add-cart-btn add-to-cart-button">Add to Cart</a>
                                                
                                                    <a href="javascript:void(0);"
                                                        data-product-id="{{ $item->id }}"
                                                        id="adding-cart-{{ $item->id }}"
                                                        style="display: none" class="btn shop-btn" style="padding: 12px 30px;">
                                                        <i class="fas fa-shopping-cart"></i> Added
                                                    </a>
                                                @else
                                                    <div class="out-of-stock text-center">
                                                        <a class="btn cart-btn" style="background: white; color: #b33425;">(Out of stock)</a>
                                                    </div>
                                                @endif
                                            </p>
                                        </div>
                                    </div>        
                                    
                                    
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>


                </div>
                <!--<nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-end mt-5">
                        <li class="page-item">
                            <a class="page-link prev"><i class="bi bi-chevron-left"></i></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link next" href="#"><i class="bi bi-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>-->
            </div>
        </div>

    </div>
    
    
    <!-- Modal -->
    <div class="modal fade" id="productDetailsModal" tabindex="-1" role="dialog" aria-labelledby="productDetailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="productDetailsModalLabel">Product Details</h5>
            <button type="button" class="close btn-close"  data-bs-dismiss="modal" aria-label="Close">
            </button>
          </div>
          <div class="modal-body" id="productDetailsBody">
            <!-- Product details will be populated here -->
          </div>
        </div>
      </div>
    </div>
                
                
                
</section>


 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
 <script>
    $(document).ready(function() {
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
   $(document).ready(function() {
        // Event listener for Add to Cart button
        $('.add-to-cart-button').on('click', function() {
            var productId = $(this).data('product-id');
    
            // Fetch product details using AJAX
            $.ajax({
                url: '{{ url("get-product-details") }}',
                method: 'GET',
                data: {
                    id: productId
                },
                success: function(response) {
                    // Populate modal with product details
                    $('#productDetailsBody').html(response);
                    // Open the modal
                    $('#productDetailsModal').modal('show');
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

<script type="text/javascript">
    function filter(){
        $('#search-form').submit();
    }
    function updatePriceInputs() {
        document.getElementById('input-min').value = document.querySelector('.range-min').value;
        document.getElementById('input-max').value = document.querySelector('.range-max').value;
        filter();
    }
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





