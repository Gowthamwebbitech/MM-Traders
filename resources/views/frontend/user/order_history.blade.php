@extends('frontend.layouts.app')
@section('content')


<section class="my_profile">
    <div class="container">
        <div class="row gx-2">
            @include('frontend.user.sidebar')
            <div class="col-lg-10 col-md-12">
                <div class="profile_right">
                    <div class="row gy-4 align-items-center">
                        <div class="col-lg-4 col-md-6">
                            <h2 class="profile_title">Order History</h2>
                        </div>
                        <!--<div class="col-lg-8 col-md-6">
                            <div class="row gx-2 justify-content-end">
                                <div class="col-lg-4 col-6">
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected>All</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                                <div class="col-lg-4 col-6">
                                    <select class="form-select" aria-label="Default select example">
                                        <option selected>Last 30 days</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                            </div>
                        </div>-->
                    </div>
                    <div class="order_history">
                        <div class="product_collections ">
                            <div class="row gy-4">
                                
                                @if($orders)
                                    @foreach($orders as $order) 
                                    <?php
                                        $orderDetailsCount = 0;
                                        $orderDetails = App\Models\OrderDetail::where('order_id', $order->id)->get();
                                        $product = null;
                                        
                                        if ($orderDetails->isNotEmpty()) {
                                            // Get the first order detail
                                            $firstOrderDetail = $orderDetails[0]; // or $orderDetails->first();
                                            $orderDetailsCount = $orderDetails->count();
                                            // Fetch the product associated with the first order detail
                                            $product = App\Models\Product::find($firstOrderDetail->product_id);
                                        }
                                     ?>
                                     
                                    <div class="col-lg-6 col-md-6">
                                        <div class="card">
                                            <div class="order_delivered">
                                                @if($order->shipping_status == 1)
                                                <p class="title green">Order Received</p>
                                                @elseif($order->shipping_status == 2)
                                                <p class="title green">Shipped</p>
                                                @elseif($order->shipping_status == 3)
                                                <p class="title green">Out Of Delivery</p>
                                                @elseif($order->shipping_status == 4)
                                                <p class="title green">Delivered</p>
                                                @else
                                                <p class="title blue">Pending</p>
                                                @endif
                                            </div>
                                            <div class="row gx-2 gy-3">
                                                <div class="col-lg-4">
                                                    <div class="card_img">
                                                        <a href="product-detail.html">
                                                            @if ($product)
                                                            <img src="{{ url('public/product_images/'.$product->product_img) }}" alt="">
                                                            @endif
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="card_body">
                                                        <div class="row gy-3">
                                                            <div class="col-lg-12">
                                                                <p class="card_text">Order ID / Date</p>
                                                                <h5 class="card_title">#{{ $order->payment_order_id }} / {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</h5>
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <p class="card_text">No of products</p>
                                                                <h5 class="card_title">{{ $orderDetailsCount }}</h5>
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <p class="card_text">Total</p>
                                                                @php
                                                                    $amount = floatval($order->total_amount);
                                                                    $gst    = floatval($order->gst);
                                                                    $total  = number_format($amount + $gst, 2, '.', '');
                                                                @endphp
                                                                <h5 class="card_title">₹ {{ $total }}</h5>
                                                            </div>
                                                        </div>
    
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <p class="">
                                                        <a href="{{ route('user.order.details',$order->id) }}" data-bs-toggle="modal" data-bs-target="#reviewModal"
                                                            class="btn review_btn me-3">Write Review</a>
                                                        <a href="{{ route('user.order.details',$order->id) }}" class="btn detail_btn">Order
                                                            Details</a>
                                                    </p>
                                                </div>
                                            </div>
    
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            </div>


                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>



@endsection

