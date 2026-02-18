@extends('frontend.layouts.app')
@section('content')


<section class="inner_pages">
    <div class="container">
        @if(empty(session('cart')))
        <section class="cart_detail">
            <h5 class="text-center">Your Cart is Empty.....</h5>
        </section> 
        @else
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cart</li>
            </ol>
        </nav>
        <h2 class="page_title">Cart Details</h2>
        <div class="cart_detail">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="cart_list">
                        <div class="row gy-4">
                            <?php $total = 0 ?>
                            @if(session('cart'))
                                @foreach(session('cart') as $id => $details)
                                    <div class="col-lg-12">
                                        <div class="cart_item">
                                            <div class="close_btn">
                                                <a href="javascript:void(0)" class="remove-item" data-id="{{ $id }}"><i class="bi bi-x-lg"></i></a>
                                            </div>
                                            <div class="row gy-4">
                                                <div class="col-lg-3 col-md-4">
                                                    <div class="img_box">
                                                        <img src="{{ url('public/product_images/'.$details['product_img']) }}" alt="">
                                                    </div>
                                                    <!--<p class="mt-3 text-center"><a href="#" class="text-link">Move to
                                                            whislist</a></p>-->
                                                </div>
                                                @php
                                                    $size  = App\Models\Size::where('id', $details['size'])->first();
                                                    $color = App\Models\Color::where('id', $details['color'])->first();
                                                    $ProductDiscountedPrice = round($details['offer_price'] - ($details['offer_price'] * ($details['discount'] / 100)));
                                                    $product = App\Models\ProductDetail::where('id',$id)->first();
                                                @endphp
                                                <div class="col-lg-9 col-md-8">
                                                    <h5 class="product_title">{{ $details['product_name'] }}</h5>
                                                    {{-- <ul class="product_filter_list">
                                                        @if($color)
                                                            <li>Color : <span>{{ $color->color }}</span></li>
                                                        @endif
                                                        <li>Size : <span>{{ $size->name }}</span></li>
                                                    </ul> --}}
                                                    <div class="d-flex align-items-center">
                                                        <input type="number" value="{{ $details['quantity'] }}" min="1" max="{{ $product->quantity }}" class="form-control quantity" id="quantity_{{ $details['id'] }}" onchange="validateQuantity(this)" style="width: 100px;background: antiquewhite;text-align: center;">
                                                        &nbsp;&nbsp;&nbsp;&nbsp;<h6 class="product_rate">₹ {{ round($ProductDiscountedPrice) * $details['quantity'] }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $total += $ProductDiscountedPrice * $details['quantity'] ?>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="total_box">
                        <h1 class="total_title">ORDER SUMMARY</h1>
                        <dl class="row mt-3 gy-1">
                            <dd class="col-6">
                                <p>Subtotal</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end"> @if(!empty($details)) ₹ {{ round($total) }} @else - @endif</p>
                            </dd>

                            <dd class="col-6">
                                <p>Shipping</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">FREE</p>
                            </dd>
                        </dl>
                        <div class="final_cost">
                            <div class="row">
                                <div class="col-6">
                                    <h4 class="total_rate">Order Total</h4>
                                </div>
                                <div class="col-6">
                                    <h5 class="total_rate text-end">@if(!empty($details)) ₹ {{ round($total) }} @else - @endif</h5>
                                </div>
                            </div>
                        </div>
                        <p class="text-end mt-3">Inclusive of all taxes</p>
                        @if(Auth::check())
                            <p class="mt-4"><a href="{{ route('product.proceed_to_checkout') }}" class="btn w-100 d-block common_btn">Checkout</a></p>
                        @else
                            <p class="mt-4"><a href="{{ route('user.login') }}" class="btn w-100 d-block common_btn">Checkout</a></p>
                        @endif
                        </p>
                    </div>
                    <div class="product-shipping-box mt-5">
                        <div class="row gy-lg-5 gx-lg-5 gy-3">
                            <div class="col-lg-6 col-md-6 ">
                                <div class="row gx-3 align-items-center">
                                    <div class="col-2 col-md-2 col-lg-4">
                                        <div class="shipping-icon">
                                            <img src="./assets/images/fast-delivery.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-10 col-md-10 col-lg-8">
                                        <h6 class="title">Free Delivery
                                            within india</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 ">
                                <div class="row gx-3 align-items-center">
                                    <div class="col-2 col-md-2 col-lg-4">
                                        <div class="shipping-icon">
                                            <img src="./assets/images/return.svg" alt="">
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
                </div>
            </div>
        </div>
        @endif
    </div>
</section>




<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


<script>
$(document).ready(function() {
    $('.remove-item').on('click', function(e) {
        e.preventDefault(); 

        var id = $(this).data('id'); 

        $.ajax({
            url: '{{ url("remove-from-cart") }}',
            method: 'POST',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#row_' + id).remove();
                    $('#total').text('₹ ' + response.total);
                    window.location.reload();
                }
            }
        });
    });
});
</script>

<script>
$(document).ready(function() {
    $(document).on('change', '.quantity', function() {
        var id = $(this).attr('id').replace('quantity_', '');
        var quantity = $(this).val();

        $.ajax({
            url: '{{ url("update-cart") }}',
            method: 'POST',
            data: {
                id: id,
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#subtotal_' + id).text('₹ ' + response.subtotal);
                $('#total').text('₹ ' + response.total);
                window.location.reload();
            }
        });
    });
});
</script>

<script>
    function validateQuantity(input) {
        let maxQuantity = input.getAttribute('max');
        let currentQuantity = input.value;

        if (parseInt(currentQuantity) > parseInt(maxQuantity)) {
            alert('The quantity entered exceeds the available stock.');
            input.value = '1'; 

            setTimeout(() => {
                location.reload(); 
            }, 5000); 
        }
    }
</script>

@endsection






