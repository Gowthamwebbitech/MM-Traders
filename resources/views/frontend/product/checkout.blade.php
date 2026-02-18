
@extends('frontend.layouts.app')
@section('content')

<!--New Address Modal -->
<div class="modal fade form_modal" id="newAddressModal" tabindex="-1" aria-labelledby="newAddressModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="exampleModalLabel">Add Address</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row gy-4 gx-3" action="{{ route('user.addNewAddress') }}" method="post" id="myForm">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">First Name*</label>
                        <input type="text" class="form-control" placeholder="Tom" name="fname" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name*</label>
                        <input type="text" class="form-control" placeholder="Latham" name="lname" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone*</label>
                        <input type="number" class="form-control" placeholder="98765 65785" name="phone" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email*</label>
                        <input type="email" class="form-control" placeholder="tom@mail.com" name="email" required>
                    </div>


                    <div class="col-md-12">
                        <label class="form-label">Address *</label>
                        <input type="text" class="form-control" placeholder="Enter your address" name="address" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Town /City*</label>
                        <input type="text" class="form-control" placeholder="Enter your address" name="city" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pincode</label>
                        <input type="text" class="form-control" placeholder="Enter Your Pincode" name="pincode" required>
                    </div>
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="make_default" id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Make this my default address
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn common_btn w-100 d-block">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@php
    $getAllAddress = App\Models\Address::where('user_id', Auth::id())->get(); 
    $defaultAddress = App\Models\Address::where('user_id', Auth::id())->get()->firstWhere('make_default', 1);
@endphp

<!--Change Address Modal -->
<div class="modal fade address_modal" id="changeAddressModal" tabindex="-1"
    aria-labelledby="changeAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered ">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="exampleModalLabel">Change Shipping Address</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.setDefault') }}" method="post">
            @csrf
            <div class="modal-body">
                <div class="row gy-1">
                    <div class="col-lg-12">
                        @if($getAllAddress)
                            @foreach($getAllAddress as $key=>$item)
                            
                                <div class="modal_address_box ">
                                    <input type="radio" name="address" value="{{ $item->id }}" id="address" @if($item->make_default == 1) checked @endif>
                                    <label for="card1">
                                        <div class="row gx-3">
                                            <div class="col-md-9">
                                                <address class="address_text">{{ $item->shipping_name }}<br> {{ $item->shipping_address }}
                                                    <br> {{ $item->city }} -
                                                    {{ $item->pincode }}
                                                </address>
                                                <p><b>Mobile : {{ $item->shipping_phone }}</b></p>
        
                                            </div>
                                            
                                        </div>
                                    </label>
                                </div>
                                
                            @endforeach
                        @endif
                    </div>
                </div>
                
                

                @if($getAllAddress)
                    <p class="mt-4">
                        <button type="submit" class="btn common_btn w-100 d-block">Confirm Shipping Address</button>
                    </p>
                @else
                <style>
                    .not_found {
                        text-align: center;
                        padding: 50px 0px 20px 0px;
                        color: #cbcbcb;
                        font-weight: 200;
                    }
                </style>
                <p class="not_found">No address found!</p>
                    <p class="mt-4">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#newAddressModal" class="btn common_btn w-100 d-block">Add Address</a>
                    </p>
                @endif

            </div>
            
            
        </div>
    </div>
</div>

<section class="inner_pages">
    <div class="container">
        <div class="step_detail">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="step-indicator">
                        <div class="step step1 active">
                            <div class="step-icon">1</div>
                            <p>Cart</p>
                        </div>
                        <div class="indicator-line active"></div>
                        <div class="step step2 active">
                            <div class="step-icon">2</div>
                            <p>Address & Shipping</p>
                        </div>
                        <div class="indicator-line active"></div>
                        <div class="step step3">
                            <div class="step-icon">3</div>
                            <p>Payment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <h2 class="page_title">Checkout</h2>
        <div class="checkout_detail">
            <div class="row gy-4">
                <div class="col-lg-8">
                    
                    
                    @if(session('addsuccess'))
                        <div class="alert alert-success" id="add-success-alert">
                            {{ session('addsuccess') }}
                        </div>
                    @endif
                    
                    @if(session('adderror'))
                        <div class="alert alert-danger" id="add-error-alert">
                            {{ session('adderror') }}
                        </div>
                    @endif
                    
                    <!-- JavaScript to Hide Messages after 5 Seconds -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            setTimeout(function() {
                                const successAlert = document.getElementById('add-success-alert');
                                const errorAlert = document.getElementById('add-error-alert');
                    
                                if (successAlert) {
                                    successAlert.style.display = 'none';
                                }
                    
                                if (errorAlert) {
                                    errorAlert.style.display = 'none';
                                }
                            }, 5000);
                        });
                    </script>
                    
                    
                    @php
                        $authUserId = Auth::id(); 
                        $getDefaultAddress = App\Models\Address::where('user_id', $authUserId)->where('make_default' , 1)->first(); 
                    @endphp
                    @if($getDefaultAddress)
                        <div class="address_box">
                            <div class="row gx-3">
                                
                                <div class="col-md-10">
                                    <h5 class="address_title">Shipping Address</h5>
                                    <address class="address_text">{{ $getDefaultAddress->shipping_name }}<br>{{ $getDefaultAddress->shipping_address }}
                                        <br> {{ $getDefaultAddress->city }} -
                                        {{ $getDefaultAddress->pincode }}
                                    </address>
                                    <p class="mt-3"><a data-bs-toggle="modal" data-bs-target="#changeAddressModal"
                                            href="#" class="change_link">Change Address</a></p>
                                </div>
                                
                                <div class="col-md-2">
                                    <p class="text-end"><a href="#" data-bs-toggle="modal"
                                            data-bs-target="#newAddressModal" class="address_link"><i
                                                class="fa-solid fa-plus"></i>Add New</a></p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="address_box">
                            <div class="row gx-3">
                                <div class="col-md-10">
                                    <!--<p class="mt-3"><a data-bs-toggle="modal" data-bs-target="#changeAddressModal" href="#" class="change_link">Change Address</a></p>-->
                                </div>
                                
                                <div class="col-md-2">
                                    <p class="text-end"><a href="#" data-bs-toggle="modal"
                                            data-bs-target="#newAddressModal" class="address_link"><i
                                                class="fa-solid fa-plus"></i>Add New</a></p>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="cart_list">
                        <div class="row gy-4">
                            <?php $total = 0; ?>
                            @if(session('cart'))
                            @foreach(session('cart') as $id => $details)
                            @php $ProductDiscountedPrice = round($details['offer_price'] - ($details['offer_price'] * ($details['discount'] / 100))); @endphp
                            <?php $total += $ProductDiscountedPrice * $details['quantity'] ?> 
                                <div class="col-lg-12">
                                    <div class="cart_item">
                                        <div class="row gy-4">
                                            <div class="col-lg-3 col-md-4">
                                                <div class="img_box">
                                                    <img src="{{ url('public/product_images/'.$details['product_img']) }}" alt="">
                                                </div>
    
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
                                                    <li>Qty : <span>{{ $details['quantity'] }}</span></li>
                                                </ul> --}}
                                                <h6 class="product_rate">₹ {{ $ProductDiscountedPrice * $details['quantity'] }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="total_box">
                        <h1 class="total_title">ORDER SUMMARY</h1>
                        
                        
                        @if(session('success'))
                            <div class="alert alert-success" id="success-alert">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        @if(session('error'))
                            <div class="alert alert-danger" id="error-alert">
                                {{ session('error') }}
                            </div>
                        @endif
                        
                        <!-- JavaScript to Hide Messages after 5 Seconds -->
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                setTimeout(function() {
                                    const successAlert = document.getElementById('success-alert');
                                    const errorAlert = document.getElementById('error-alert');
                        
                                    if (successAlert) {
                                        successAlert.style.display = 'none';
                                    }
                        
                                    if (errorAlert) {
                                        errorAlert.style.display = 'none';
                                    }
                                }, 5000);
                            });
                        </script>
                
                        @if(session()->has('coupon'))
                            @php
                                $coupon = session('coupon');
                            @endphp
                            <div class="applied-coupon">
                                <p>Coupon Applied: <strong>{{ $coupon->code }}</strong></p>
                                <!--<p>Percentage: <strong>{{ $coupon->percentage }}%</strong></p>-->
                                <form action="{{ route('remove.coupon') }}" method="POST" class="mt-2">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('apply.coupon') }}" method="POST">
                                @csrf
                                <div class="input-group mt-3">
                                    <input type="text" class="form-control" placeholder="Coupon"
                                        aria-label="What are you Looking For ?" name="coupon_code" aria-describedby="button-addon2">
                                    <button class="btn search-btn" type="submit" id="button-addon2">Apply</button>
                                </div>
                            </form>
                        @endif
                        
                        
                        
                        <dl class="row mt-3 gy-1">
                            <dd class="col-6">
                                <p>Subtotal</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">@if(!empty($details)) ₹ {{ $total }} @else - @endif</p>
                            </dd>
                            
                            {{--<dd class="col-6">
                                <p>GST Charge(+)</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">₹{{ number_format($total_gst,2) }}</p>
                            </dd>--}}
                            
                            <dd class="col-6">
                                <p>Coupon Discount(-)</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">(-)₹{{ session()->has('coupon') ? number_format($total * $coupon->percentage / 100, 2) : '0.00' }}</p>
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
                                @php $totalgst = str_replace(',', '', $total_gst); @endphp
                                <div class="col-6">
                                    <h5 class="total_rate text-end">₹ {{ number_format($total + $totalgst - (session()->has('coupon') ? $total * $coupon->percentage / 100 : 0), 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        
                        <form action="{{ route('order.confirm') }}" method="post" id="confirm_order">
                            @csrf
                            
                            @php 
                                $total_amount    = number_format($total + 0.00 - (session()->has('coupon') ? $total * $coupon->percentage / 100 : 0), 2);
                                $shipping_cost   = 0.00;
                                $gst             = $totalgst;
                                $coupon_discount = session()->has('coupon') ? number_format($total * $coupon->percentage / 100, 2) : '0.00';
                            @endphp
                            
                            
                            <input type="hidden" name="total_amount" value="{{ $total_amount }}">
                            <input type="hidden" name="shipping_cost" value="{{ $shipping_cost }}">
                           {{-- <input type="hidden" name="gst" value="{{ $gst }}">--}}
                            <input type="hidden" name="coupon_discount" value="{{ $coupon_discount }}">
                            
                            <p class="text-end mt-3">Inclusive of all taxes</p>
                            <p class="mt-4">
                                <button type="submit" class="btn w-100 d-block common_btn" id="confirm_order_btn">Checkout</button>
                            </p>
                        </form>
                        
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
    </div>
</section>
       
   

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
       
<script>
    $(document).ready(function() {
        $('#confirm_order').submit(function(event) {
            event.preventDefault(); // Prevent the default form submission

            var isValid = true;
            
            // Validate additional_info_form
            $('#additional_info_form').find('input[required]').each(function() {
                var input = $(this);
                if (!input.val()) {
                    isValid = false;
                    input.addClass('is-invalid');
                    input.next('.invalid-feedback').show();
                } else {
                    input.removeClass('is-invalid');
                    input.next('.invalid-feedback').hide();
                }
            });

            if (!isValid) {
                return; // Stop form submission if validation fails
            }

            // Gather data from the second form
            $('#additional_info_form').find('input, select, textarea').each(function() {
                var input = $(this);
                var name = input.attr('name');
                var value = input.val();
                // Create hidden inputs and append them to the confirm_order form
                $('<input>').attr({
                    type: 'hidden',
                    name: name,
                    value: value
                }).appendTo('#confirm_order');
            });

            // Submit the confirm_order form
            this.submit();
        });
    });
</script>


@endsection








