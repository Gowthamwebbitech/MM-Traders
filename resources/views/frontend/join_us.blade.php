@extends('frontend.layouts.app')
@section('content')
    <div class="page-banner">
        <div class="page-banner-content">
            <div class="container">
                <h1 class="page-banner-title">JOIN US</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">JOIN US</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="our-gallery mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-md-10 text-center">
                    <h2 class="gallery-title text-center mt-4">
                        <strong>Build Your Career with MM Traders!</strong>
                    </h2>
                </div>
            </div>
            <div class="tab-content mt-5" id="pills-tabContent">
                <div class="terms-and-conditions text-center">
                    <h4>
                        MM Traders is always looking for passionate, dedicated, and hardworking individuals
                        to join our growing team. If you are interested in working with a dynamic company
                        specializing in premium dry fruits, spices, and seeds, please send your resume/profile to
                        <b><u><a href="mailto:mm0623ttraders@gmail.com">mm0623ttraders@gmail.com</a></u></b>.
                    </h4>
                    <p>
                        We look forward to reviewing your profile and welcoming you to the MM Traders family!
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
