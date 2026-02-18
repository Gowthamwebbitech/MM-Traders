@extends('frontend.layouts.app')
@section('content')



<!--New Address Modal -->
<div class="modal fade form_modal" id="newAddressModal" tabindex="-1" aria-labelledby="newAddressModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="exampleModalLabel">Add Address</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row gy-4 gx-3" action="{{ route('user.addNewAddress') }}" method="post" id="myForm">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">First Name*</label>
                        <input type="text" class="form-control" placeholder="Tom" name="fname" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name*</label>
                        <input type="text" class="form-control" placeholder="Latham" name="lname" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone*</label>
                        <input type="number" class="form-control" placeholder="98765 65785" name="phone" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email*</label>
                        <input type="email" class="form-control" placeholder="tom@mail.com" name="email" required>
                    </div>


                    <div class="col-md-12">
                        <label class="form-label">Address *</label>
                        <input type="text" class="form-control" placeholder="Enter your address" name="address" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Town /City*</label>
                        <input type="text" class="form-control" placeholder="Enter your address" name="city" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pincode</label>
                        <input type="text" class="form-control" placeholder="Enter Your Pincode" name="pincode" required>
                    </div>
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="make_default" id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Make this my default address
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn common_btn w-100 d-block">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<section class="my_profile">
    <div class="container">
        <div class="row gx-2">
            @include('frontend.user.sidebar')
            <div class="col-lg-10">
                <div class="profile_right">
                    <div class="row gy-4 align-items-center">
                        <div class="col-lg-4 col-md-6">
                            <h2 class="profile_title">My Address</h2>
                        </div>
                        <div class="col-lg-8 col-md-6">
                            <p class="text-end"><a href="#" data-bs-toggle="modal" data-bs-target="#newAddressModal"
                                    class="btn common_btn"><i class="bi bi-plus-lg"></i>Add
                                    Address</a></p>
                        </div>
                    </div>
                    
                    @if (session('addsuccess'))
                        <div id="successMessage" class="alert alert-success">
                            {{ session('addsuccess') }}
                        </div>
                    
                        <script>
                            // Automatically hide the success message after 5 seconds
                            setTimeout(function() {
                                document.getElementById('successMessage').style.display = 'none';
                            }, 5000);
                        </script>
                    @endif
                    
                    @if (session('error'))
                        <div id="errorMessage" class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    
                        <script>
                            // Automatically hide the error message after 5 seconds
                            setTimeout(function() {
                                document.getElementById('errorMessage').style.display = 'none';
                            }, 5000);
                        </script>
                    @endif
                    
                    <div class="my_address">
                        <div class="row gy-4">
                            @foreach($userAddress as $address)
                                <div class="col-lg-6">
                                    <div class="address_card">
                                        <input id="address1" class="radio-button" type="radio" name="radio" {{ $address->make_default == 1 ? 'checked' : '' }} />
                                        <div class="address_tail">
                                            <div class="row gx-3">
                                                <div class="col-md-12">
                                                    <h5 class="address_title">{{ $address->shipping_name }}</h5>
                                                    <address class="address_text">{{ $address->shipping_address }},<br>
                                                        {{ $address->city ?? '' }} -
                                                        {{ $address->pincode }}
                                                    </address>
                                                    <p class="address_text">{{ $address->shipping_email }}</p>
                                                    <p class="address_text">{{ $address->shipping_phone }}</p>
                                                    <p class="mt-3"><a href="{{ route('user.address.delete',$address->id) }}"
                                                            class="change_link ms-3">Delete</a></p>
                                                </div>
    
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection


