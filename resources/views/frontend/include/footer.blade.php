<footer class="footer">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-3 col-md-6 order-1 order-lg-0">
                    <div class="left_column">
                        <h5 class="footer_title">Contact With Us</h5>
                        <ul class="social-icon mt-5">
                            <li><a href="https://www.youtube.com/@blendeofficial"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="https://www.instagram.com/tasteofkumily?igsh=ZTA4dXJjYWE0d204" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://x.com/officialblende"><i class="fa-brands fa-x"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/myblende"><i class="fa-brands fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-10 order-0 order-lg-1">
                    <div class="center_column">
                        <h5 class="footer_title">SIGN UP FOR EMAIL OFFERS & UPDATE</h5>
                        @if(session('message'))
                            <div class="text-success">{{ session('message') }}</div>
                        @endif
                        <form action="{{ route('newsletter.subscribe')}}" method="post" class="subscribe-form">
                            @csrf
                            <div class="input-group mt-5">
                                <input type="text" class="form-control" placeholder="Email" name="email"
                                    aria-label="Recipient's username" aria-describedby="button-addon2" style="color: white;">
                                <button class="btn  subscribe-btn" type="submit" id="button-addon2">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 order-2 order-lg-2">
                    <div class="right_column">
                        <h5 class="footer_title">Secure ordering & transactions</h5>
                        <ul class="footer_pay_list mt-5">
                            <li><a href="#"><img src="<?php echo url('');?>/assets/images/payment-1.png" alt=""></a></li>
                            <li><a href="#"><img src="<?php echo url('');?>/assets/images/payment-2.png" alt=""></a></li>
                            <li><a href="#"><img src="<?php echo url('');?>/assets/images/payment-3.png" alt=""></a></li>
                            <li><a href="#"><img src="<?php echo url('');?>/assets/images/payment-4.png" alt=""></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row gy-3 align-items-center">
                    <div class="col-lg-3">
                        <p class="copyright-text">© Copyrights {{date('Y')}}. All Rights Reserved.</p>
                    </div>
                    <div class="col-lg-7">
                        <ul class="footer-bottom-list">
                            <li><a href="{{ route('contact')}}">Contact Us</a></li>
                            <li><a href="{{ route('terms_condition')}}">Terms and Conditions</a></li>
                            <li><a href="{{ route('privacy_policy')}}">Privacy Policies</a></li>
                            <li><a href="{{route('faq')}}">Frequently Asked Questions</a></li>
                            <li><a href="{{ route('shipping_return')}}">Shipping & Return Policy </a></li>
                            <li><a href="{{ route('join_us')}}">Join us </a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2">
                        <p class="copyright-text text-end">Designed By <a target="_blank" href="https://webbitech.com">Webbitech.com</a></p>
                    </div>
                </div>
            </div>
        </div>

    </footer>
