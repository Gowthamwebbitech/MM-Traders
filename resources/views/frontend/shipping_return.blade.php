@extends('frontend.layouts.app')
@section('content')

    <div class="page-banner">
        <div class="page-banner-content">
            <div class="container">
                <div class="ps-4">
                    <h1 class="page-banner-title">Shipping & Returns Policy</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Shipping & Returns Policy</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="our-gallery my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-10 text-center">
                <h2 class="gallery-title text-center"><strong>Shipping  & Returns Policy</strong></h2>
            </div>
        </div>
        <div class="tab-content mt-5" id="pills-tabContent">
            <div class="policy-content">

    <!-- Shipping Section -->
    <h3 class="mb-3">Shipping</h3>
    <p>
        Purchases from MM Traders are shipped from our warehouse through trusted and reputed courier partners.
        Please allow the following timeline from the date of order confirmation.
    </p>
    <ul class="mb-3">
        <li><strong>For India Orders</strong> – All prepaid orders are processed within <b>1-2 business days</b>.
            Cash on Delivery (COD) orders are processed within <b>2 business days</b> after order verification.</li>
        <li>Orders are typically delivered within <b>2-5 business days</b> after dispatch.</li>
        <li>Delivery to remote or low-coverage areas may take up to <b>7-10 working days</b>.</li>
    </ul>

    <h3>Order deliveries will be made between:</h3>
    <ul class="mb-3">
        <li>10:00 AM – 6:00 PM, Monday to Saturday (excluding public holidays).</li>
        <li>All deliveries require a signature upon receipt. If unavailable, you may authorize a family member, colleague, or neighbor to receive the parcel.</li>
        <li>MM Traders is not responsible for goods received and signed by an alternative person.</li>
        <li>MM Traders is not liable for any damage reported after successful delivery.</li>
        <li>For any delivery-related concerns, please contact Customer Support within <b>48 hours</b> of receiving the order.</li>
        <li>Shipping charges, if applicable, will be displayed at checkout before payment confirmation.</li>
    </ul>

    <!-- Returns Section -->
    <h3 class="mb-3 mt-4">Returns</h3>
    <p>
        Due to the perishable nature of dry fruits, spices, and seeds, returns are accepted only if the product is
        <b>damaged during transit</b>, has a <b>manufacturing defect</b>, or if an <b>incorrect product</b> was delivered.
    </p>

    <p>
        To initiate a return request, please inform us within <b>48 hours of delivery</b> by emailing us at
        <a href="mailto:mm0623ttraders@gmail.com">mm0623ttraders@gmail.com</a>
        or calling us at
        <a href="tel:+917200456098">+91 7200456098</a>.
        Kindly attach clear photos of the damaged or incorrect product for verification.
    </p>

    <ul class="mb-3">
        <li>Returns will not be accepted if the product has been opened, used, or the seal has been broken.</li>
        <li>Once received, MM Traders will inspect the returned product and validate the claim.</li>
        <li>If approved, a <b>refund or replacement</b> will be processed.</li>
        <li>If the return request is rejected, the product will be shipped back to the customer.</li>
    </ul>

    <h3>Refund Timelines:</h3>
    <ul>
        <li>For prepaid orders – Refund will be processed within <b>7 working days</b> to the original payment method.</li>
        <li>For COD orders – Refund will be processed within <b>10-14 working days</b> to the customer’s bank account after approval.</li>
    </ul>

</div>

        </div>
    </div>

</div>



@endsection
