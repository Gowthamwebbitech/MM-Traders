@extends('frontend.layouts.app')
@section('content')



<section class="login_detail">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-5 col-lg-5 col-md-9">
                <div class="login_box">
                    <div class="logo">
                        <a href="#"><img src="<?php echo url(''); ?>/assets/images/logo.png" alt=""></a>
                    </div>
                    <h5 class="login_title">Sign in / Sign Up</h5>
                    @if (session('success'))
                    <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('danger'))
                    <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
                    @endif

                    <script>
                        setTimeout(function() {
                            $('#successMessage').fadeOut('slow');
                        }, 5000);

                        setTimeout(function() {
                            $('#dangerMessage').fadeOut('slow');
                        }, 5000);
                    </script>
                    <form method="POST" action="{{ route('signin') }}">
                        @csrf
                        <div class="row gy-3">
                            <div class="col-12">
                                <label for="formGroupExampleInput" class="form-label">Enter Phone</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="formGroupExampleInput"
                                    name="phone_or_email"
                                    placeholder=""
                                    required>
                            </div>

                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="invalidCheck">
                                    <label class="form-check-label" for="invalidCheck">
                                        Remember me
                                    </label>
                                </div>

                                <!-- Forgot Password Link -->
                                <a href="{{ route('forgot_password_step1') }}" class="text-decoration-none">
                                    Forgot Password?
                                </a>
                            </div>

                            <div class="col-12">
                                <small>
                                    By Signing in, I agree to the
                                    <a href="#" class="text-decoration-none">Terms of Use</a>
                                    and
                                    <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </small>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn submit_btn mt-3 w-100">
                                    Continue
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>



@endsection
