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
                <h5 class="login_title">Sign Up</h5>
                    @if (session('success'))
                        <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('danger'))
                        <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
                    @endif

                    <script>
                        setTimeout(function () {
                            $('#successMessage').fadeOut('slow');
                        }, 5000);

                        setTimeout(function () {
                            $('#dangerMessage').fadeOut('slow');
                        }, 5000);
                    </script>
                <form method="POST" action="{{ route('signup') }}">
                    @csrf
                    <div class="row gy-3">
                        <div class="col-12">
                            <label for="formGroupExampleInput" class="form-label">Name</label>
                            <input type="text" class="form-control" id="formGroupExampleInput" name="name" placeholder="">
                        </div>
                        @if($user_input == 'phone')
                        <div class="col-12">
                            <label for="formGroupExampleInput" class="form-label">Email</label>
                            <input type="text" class="form-control" id="formGroupExampleInput" name="email" placeholder="">
                        </div>
                        <input type="hidden" class="form-control" id="formGroupExampleInput" value="{{ $val }}" name="phone">
                        @else
                        <div class="col-12">
                            <label for="formGroupExampleInput" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="formGroupExampleInput" name="phone" placeholder="">
                        </div>
                        <input type="hidden" class="form-control" id="formGroupExampleInput" value="{{ $val }}" name="email">
                        @endif
                        <div class="col-12">
                          <button type="submit" class="btn submit_btn mt-3">Continue</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</section>



@endsection
