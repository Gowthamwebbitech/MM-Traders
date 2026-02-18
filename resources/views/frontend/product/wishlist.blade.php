@extends('frontend.layouts.app')
@section('content')


<section class="inner_pages">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
            </ol>
        </nav>
        <h2 class="page_title">Wishlist</h2>
        <div class="wishlist_product">
            <div class="mt-5">
                <div class="product_collections ">
                    <div class="row gy-4">
                        @if(session('wishlist'))
                                @foreach(session('wishlist') as $id => $details)
                                    <div class="col-lg-3 col-md-6">
                                        <div class="card">
                                            <div class="card_img">
                                                <a href="{{ route('product.details.show', $id) }}"><img src="{{ url('public/product_images/'.$details['product_img']) }}"
                                                        alt=""></a>
                                                <div class="whislist_close">
                                                    <a href="#" class="close-icon remove-item-wishlist" data-id="{{ $id }}"><i class="bi bi-x-lg"></i></a>
                                                </div>
                                            </div>
                                            <div class="card_body">
                                                <h5 class="card_title text-truncate"><a href="{{ route('product.details.show', $id) }}">{{ $details['product_name'] }}</a></h5>
                                                @php 
                                                    $product = App\Models\Product::where('id',$id)->first(); 
                                                    $product_details = App\Models\ProductDetail::where('product_id',$id)->first(); 
                                                @endphp 
                                                <div class="row align-items-center">
                                                    <div class="col-6">
                                                        <p class="card_text ">Rs. {{ $product_details->price }}&nbsp;<span class="offer_text">@if($product->discount) {{ $product->discount }} % @endif</span></p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p class="text-end">
                                                            <a href="{{ route('product.details.show',$product->id) }}" class="btn shop-btn">Add to cart</a>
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

            </div>
        </div>

    </div>
</section>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.move-to-cart').click(function(e) {
            e.preventDefault();
            var productId = $(this).data('id');

            $.ajax({
                url: '{{ route("wishlist.moveToCart") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $('#wishlist-item-' + productId).remove();
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        });

        $('.remove-item-wishlist').click(function(e) {
            e.preventDefault();
            var productId = $(this).data('id');

            $.ajax({
                url: '{{ route("wishlist.remove") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $('#wishlist-item-' + productId).remove();
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        });
    });
</script>


@endsection




