<!-- resources/views/frontend/product/razorpay_payment.blade.php -->
@extends('frontend.layouts.app')

@section('content')
<div class="container" style="text-align: center;padding: 100px;">
    <h2>Complete Payment</h2>
    <form id="razorpay-payment-form" action="{{ route('payment.success') }}" method="POST">
        @csrf
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="{{ $razorpayOrderId }}">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>
    
    <button id="rzp-button1" class="btn btn-primary">Pay with Razorpay</button>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    key: "{{ config('services.razorpay.key') }}",
    amount: "{{ $total_amount * 100 }}",
    currency: "INR",
    name: "Blende",
    description: "Order Payment",
    order_id: "{{ $razorpayOrderId }}",
    handler: function (response) {

        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
        document.getElementById('razorpay_signature').value = response.razorpay_signature;

        document.getElementById('razorpay-payment-form').submit();
    }
};

var rzp1 = new Razorpay(options);

document.getElementById('rzp-button1').onclick = function (e) {
    rzp1.open();
    e.preventDefault();
};
</script>

@endsection
