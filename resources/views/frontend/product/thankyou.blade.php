
@extends('frontend.layouts.app')
@section('content')

<style>
    .invoice-btn {
    background: #fff;
    border: 1px solid var(--orange-color);
    padding: 11px 20px;
    border-radius: 30px;
    color: var(--orange-color);
    font-size: 12px;
    text-transform: capitalize;
    font-weight: 500;
    outline: none;
    margin-right: 10px;
   }

    .invoice-btn:hover{
    background: var(--orange-color);
    color: #fff;
   }

</style>

<section class="inner_pages">
    <div class="container">

        <div class="confirmed_detail">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="order_box mb-4">
                        <div class="body">
                            <div class="row gy-4 align-items-center">
                                <div class="col-lg-4 col-md-5">
                                    <img src="./assets/images/order-confirmed.jpg" width="100%" alt="">
                                </div>
                                <div class="col-lg-8 col-md-7">
                                    <div class="address-detail">
                                        <h5 class="address-title text-dark"><b>Thank you !</b></h5>
                                        <p class="address-text mb-2">Your order <span><b><a href="order-detail.html"
                                                        class="common"> &nbsp;{{ $order->payment_order_id }}&nbsp; </a></b></span> has been Confirmed.
                                        </p>
                                        <p class="address-text">Your items will be delivered on or before <span
                                                class="common"><b>5-7 days</b></span>. Any information will be
                                            redirected to
                                            the contact details your provided</p>
                                        <h5 class="address-subtitle">Email</h5>
                                        <p class="address-text">{{ auth()->user()->email }}</p>
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h5 class="address-subtitle">Phone</h5>
                                                <p class="address-text mb-0">{{ auth()->user()->phone }}</p>
                                            </div>
                                            <div>
                                                <!--<a href="cart.html" class="btn w-80 d-block invoice-btn"><i class="fa fa-download me-2"></i>Download Invoice</a>-->
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="address_box1">
                        <div class="row gx-3">
                            <div class="col-md-12">
                                <h5 class="address_title">Shipping Address</h5>
                                <address class="address_text">{{ $shipping_address->shipping_name }}<br> {{ $shipping_address->shipping_address }}
                                    <br> {{ $shipping_address->city }} -
                                   {{ $shipping_address->pincode }}
                                </address>
                                <p class="address_text">{{ $shipping_address->shipping_email }}</p>
                                <p class="address_text">{{ $shipping_address->shipping_phone }}</p>
                            </div>

                        </div>
                    </div>

                    <div class="cart_list">
                        <div class="row gy-4">
                            
                            @php $order_list = App\Models\OrderDetail::where('order_id',$order->id)->get(); @endphp
                            @foreach($order_list as $key=>$item)
                            @php 
                                $color = App\Models\Color::where('id',$item->color)->first(); 
                                $size  = App\Models\Size::where('id',$item->size)->first(); 
                                $product_img  = App\Models\Product::where('id',$item->product_id)->first(); 
                            @endphp
                                <div class="col-lg-12">
                                    <div class="cart_item">
                                        <div class="row gy-4">
                                            <div class="col-lg-3 col-md-4">
                                                <div class="img_box">
                                                    @if(isset($product_img->product_img))
                                                        <img src="{{ url('public/product_images/'.$product_img->product_img) }}" alt="">
                                                    @endif
                                                </div>
    
                                            </div>
                                            <div class="col-lg-9 col-md-8">
                                                <h5 class="product_title">{{ $item->productname }}</h5>
                                                {{-- <ul class="product_filter_list">
                                                    @if($color)<li>Color : <span>{{ $color->color }}</span></li>@endif
                                                    <li>Size : <span>{{ $size->name }}</span></li>
                                                    <li>Qty : <span>{{ $item->quantity }}</span></li>
                                                </ul> --}}
                                                <h6 class="product_rate">₹ {{ $item->offer_price }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="total_box">
                        <div class="payment_detail">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h6 class="payment_title">Order Id</h6>
                                    <h6 class="payment_text">#{{ $order->payment_order_id }}</h6>
                                </div>
                                <div class="col-1">
                                    <div class="vr" style="height: 30px;"></div>
                                </div>
                                <div class="col-5">
                                    <h6 class="payment_title text-end">Payment Method</h6>
                                    <h6 class="payment_text text-end">{{ $order->payment_method }}</h6>
                                </div>
                            </div>
                        </div>
                        <h1 class="total_title">ORDER SUMMARY</h1>

                        <dl class="row mt-3 gy-1">
                            <dd class="col-6">
                                <p>Subtotal</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">₹ {{ $order->total_amount }}</p>
                            </dd>
                            
                            {{--<dd class="col-6">
                                <p>GST Charge(+)</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">₹ {{ $order->gst }}</p>
                            </dd>--}}
                            
                            
                            <dd class="col-6">
                                <p>Coupon Discount(-)</p>
                            </dd>
                            <dd class="col-6">
                                <p class="text-end">₹ {{ $order->coupon_discount }}</p>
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
                                <?php $total_amount = str_replace(',', '', $order->total_amount); ?>
                                <div class="col-6">
                                    <h5 class="total_rate text-end">₹ {{ ($total_amount+$order->gst)-$order->coupon_discount }}</h5>
                                </div>
                            </div>
                        </div>
                        <p class="text-end mt-3">Inclusive of all taxes</p>
                        <p class="mt-4"><a href="{{ route('home') }}" class="btn w-100 d-block common_btn"><i
                                    class="bi bi-arrow-left me-2"></i>Return
                                Shopping</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<script>
// Prevent page refresh using F5 and Ctrl+R
        window.addEventListener('keydown', function (e) {
            if (e.keyCode === 116 || (e.ctrlKey || e.metaKey) && e.keyCode === 82) {
                e.preventDefault();
                alert('Page refresh is disabled. Please use the designated buttons.');
            }
        });

        // Show confirmation dialog on page unload
        window.addEventListener('beforeunload', function (e) {
            var message = 'Are you sure you want to leave? Any unsaved changes will be lost.';
            e.returnValue = message; // Standard for most browsers
            return message; // For older browsers
        });
</script>
@endsection

