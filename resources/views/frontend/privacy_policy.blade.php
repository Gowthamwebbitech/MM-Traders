@extends('frontend.layouts.app')
@section('content')
    <div class="page-banner">
        <div class="page-banner-content">
            <div class="container">
                <h1 class="page-banner-title">Privacy Policy</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="our-gallery mb-5">
    <div class="container">
        <div class="tab-content mt-5" id="pills-tabContent">
            <div class="privacy-policy text-center">
                <h2 class="mb-4 text-center">PRIVACY POLICY</h2>

                <p>
                    This website is owned and operated by <strong>MM Traders</strong>, a trusted supplier of premium dry fruits, spices, and seeds. We are committed to protecting your privacy and ensuring that your personal information is handled in a safe and responsible manner.
                </p>

                <p>
                    We collect personal information such as your name, contact number, email address, shipping address, and payment details when you place an order, create an account, or contact us. This information is used solely for processing orders, providing customer support, improving our services, and sending important updates related to your purchases.
                </p>

                <p>
                    MM Traders may also collect non-personal information such as browser type, device information, and website usage data to enhance user experience and improve website performance.
                </p>

                <p>
                    We do not sell, trade, or rent your personal information to third parties. Your information may only be shared with trusted service providers such as payment gateways and delivery partners for order processing purposes or when required by law.
                </p>

                <p>
                    We implement appropriate security measures to safeguard your personal data against unauthorized access, alteration, disclosure, or destruction.
                </p>

                <p>
                    By using our website, you consent to the collection and use of your information in accordance with this Privacy Policy. If you do not agree with our policy, please discontinue the use of our website.
                </p>

                <p>
                    MM Traders reserves the right to update this Privacy Policy at any time. Any changes will be posted on this page with the updated effective date.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
