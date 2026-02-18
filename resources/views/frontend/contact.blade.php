@extends('frontend.layouts.app')
@section('content')

<section class="contact_section">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-5">
                <div class="contact_left">
                    <h1 class="contact_title">Contact Information</h1>
                    <p class="contact_text mb-2">Need something ? Our Team here to help ! If
                        you
                        have any questions or queries , Please fill form.
                    </p>
                    <div class="row gy-4 mt-2">
                        <div class="col-md-11">
                            <div class="contact_box">
                                <div class="row gy-3 gx-0 align-items-center">
                                    <div class="col-3 col-md-2">
                                        <div class="icon">
                                            <i class="bi bi-geo-alt"></i>

                                        </div>
                                    </div>
                                    <div class="col-9 col-md-10">
                                        <p class="contact_box_text">
                                            <strong>BLENDE OFFICE</strong><br>
                                            1/422, M M TRADERS, Madavankanam,<br> KANNAN TEMPLE MADAVANKANAM, Anavilasam, Idukki,<br> Kerala - 685535
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-11">
                            <div class="contact_box">
                                <div class="row gy-3 align-items-center">
                                    <div class="col-3 col-md-2">
                                        <div class="icon">
                                            <i class="bi bi-envelope-paper"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 col-md-10">
                                        <strong>For Order / Tracking details, grievance /complaints:</strong>
                                        <p class="contact_box_text">mm0623traders@gmail.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-11">
                            <div class="contact_box">
                                <div class="row gy-3 align-items-center">
                                    <div class="col-3 col-md-2">
                                        <div class="icon">
                                            <i class="bi bi-telephone-forward"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 col-md-10">
                                        <p class="contact_box_text">+91 7200456098</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <ul class="social-icon">
                        <li><a href="https://www.youtube.com/@blendeofficial"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="https://www.instagram.com/myblendeofficial/"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://x.com/officialblende"><i class="fa-brands fa-x"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/myblende"><i class="fa-brands fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="contact_right">
                    <h1 class="get_title">Have a Question?</h1>
                    @if(session('success'))
                        <div id="success-message" class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        <script>
                            // Automatically hide the success message after 5 seconds
                            setTimeout(function() {
                                document.getElementById('success-message').style.display = 'none';
                            }, 5000); // 5000 milliseconds = 5 seconds
                        </script>
                    @endif
                    <form method="POST" action="{{ route('contact.send') }}" class="mt-3">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-lg-6 col-md-12">
                                <input type="text" class="form-control" placeholder="Name" name="name" required>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <input type="phone" class="form-control" placeholder="Phone" name="phone" required>
                            </div>
                            <div class="col-lg-6 col-md-4">
                                <input type="text" class="form-control" placeholder="Subject" name="subject" required>
                            </div>
                            <div class="col-lg-6 col-md-4">
                                <input type="email" class="form-control" placeholder="Email" name="email" required>
                            </div>
                            <div class="col-lg-12">
                                <textarea class="form-control" rows="6" placeholder="Message" name="message" required></textarea>
                            </div>
                            <div class="col-lg-12">
                                <p class="mt-3"><button type="submit" class="btn common_btn"><span>Send
                                            a
                                            Message<i class="bi bi-arrow-right ms-2"></i></span></button></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d837761.5904956767!2d75.58206194687502!3d10.6663378!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba815c28cdb42c7%3A0x434873df29a51a36!2sMM%20traders!5e1!3m2!1sen!2sin!4v1771416105007!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>


@endsection
