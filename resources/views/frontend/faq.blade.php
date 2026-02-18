@extends('frontend.layouts.app')
@section('content')
    <div class="page-banner">
        <div class="page-banner-content">
            <div class="container">
                <h1 class="page-banner-title">Frequently Asked Questions</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Frequently Asked Questions</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="our-gallery mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-10">
                <h6 class="gallery-title">Frequently Asked Questions</h6>
            </div>
        </div>
        <div class="accordion mt-5" id="faqAccordion">

    <!-- Category 1: ORDER -->
    <h5 class="mb-3 mt-4">1) ORDER</h5>

    <div class="accordion-item">
        <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                How do I place an order?
            </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <p>
                    Step 1: Select your preferred dry fruits, spices, or seeds.<br>
                    Step 2: Click on "Add to Cart" or "Buy Now".<br>
                    Step 3: Proceed to Checkout.<br>
                    Step 4: Enter your shipping details and confirm your order.
                </p>
                <p>
                    After placing your order, you will receive confirmation via WhatsApp and Email with tracking details.
                    For assistance, contact us at <strong>+91 7200456098</strong> or email <strong>mm0623ttraders@gmail.com</strong>.
                </p>
            </div>
        </div>
    </div>

    <div class="accordion-item">
        <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                How can I track my order?
            </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <p>
                    Once your order is shipped, you will receive tracking details via WhatsApp and Email.
                    You can use the tracking number provided to monitor your delivery status.
                </p>
            </div>
        </div>
    </div>

    <div class="accordion-item">
        <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                Do you offer Cash on Delivery (COD)?
            </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <p>
                    Yes, MM Traders offers Cash on Delivery (COD) for selected locations.
                    COD availability depends on your pin code. Currently, we accept payments in Indian Rupees only.
                </p>
            </div>
        </div>
    </div>

    <!-- Category 2: PRODUCTS -->
    <h5 class="mb-3 mt-4">2) PRODUCTS</h5>

    <div class="accordion-item">
        <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                Are MM Traders products fresh and safe?
            </button>
        </h2>
        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <p>
                    Yes. All our dry fruits, spices, and seeds are carefully sourced, cleaned, and hygienically packed to ensure premium quality and freshness.
                </p>
                <p>
                    We focus on providing natural products without harmful additives or chemicals.
                </p>
            </div>
        </div>
    </div>

    <div class="accordion-item">
        <h2 class="accordion-header" id="headingFive">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                Who can consume MM Traders products?
            </button>
        </h2>
        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <p>
                    Our dry fruits, spices, and seeds are suitable for all age groups. However, individuals with specific allergies or medical conditions should consult a doctor before consumption.
                </p>
            </div>
        </div>
    </div>

    <div class="accordion-item">
        <h2 class="accordion-header" id="headingSix">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
                Where are your products sourced from?
            </button>
        </h2>
        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
                <p>
                    MM Traders sources premium quality dry fruits, spices, and seeds from trusted farmers and certified suppliers across India to ensure freshness and authenticity.
                </p>
            </div>
        </div>
    </div>

</div>

    </div>

</div>


@endsection
