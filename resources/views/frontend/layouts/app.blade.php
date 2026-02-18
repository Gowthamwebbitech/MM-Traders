@include('frontend.include.header')

<body>
    <button onclick="topFunction()" id="myBtn" title="Go to top"><i class="bi bi-chevron-up"></i></button>


    @include('frontend.include.navbar') 
    
    @yield('content')
    
    @include('frontend.include.footer')


    <script type="text/javascript" src="<?php echo url('');?>/assets/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?php echo url('');?>/assets/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="<?php echo url('');?>/assets/js/owl.carousel.min.js"></script>
    <script type="text/javascript" src="<?php echo url('');?>/assets/js/fancybox.min.js"></script>
    <script type="text/javascript" src="<?php echo url('');?>/assets/js/wow.min.js"></script>
    <script type="text/javascript" src="<?php echo url('');?>/assets/js/custom.js"></script>
    <script type="text/javascript" src="<?php echo url('');?>/assets/js/jquery.meanmenu.min.js"></script>

    <script>

        $(".banner-carousel ").owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            autoplay: false,
            autoplayTimeout: 5000,
            responsive: {
                0: {
                    items: 1,
                },
                600: {
                    items: 1,
                },
                1000: {
                    items: 1,
                },
            },
        });

        $('.product-slider').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            autoplay: true,
            smartSpeed: 1000,
            autoplayTimeout: 4000,
            responsive: {
                0: {
                    items: 1,
                },
                600: {
                    items: 2,
                },
                1000: {
                    items: 4,
                },
            },
        });

        $('.product-slider1').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            autoplay: true,

            smartSpeed: 1000,

            autoplayTimeout: 4000,
            responsive: {
                0: {
                    items: 1,
                },
                600: {
                    items: 1.7,
                },
                1000: {
                    items: 3.2,
                },
            },
        });

        $(".testimonial-carousel").owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            autoplay: true,
            smartSpeed: 1000,
            autoplayTimeout: 3000,
            responsive: {
                0: {
                    items: 1,
                },
                600: {
                    items: 1,
                },
                1000: {
                    items: 1,
                },
            },
        });

        $(".gallery-slider").owlCarousel({
            loop: true,
            margin: 10,
            nav: false,
            autoplay: true,
            center: true,
            smartSpeed: 1000,
            autoplayTimeout: 3000,
            responsive: {
                0: {
                    items: 1.7,
                },
                600: {
                    items: 3.7,
                },
                1000: {
                    items: 5.7,
                },
            },
        });




        $(".owl-prev").html('<i class="fa-solid fa-angle-left"></i>');
        $(".owl-next").html('<i class="fa-solid fa-angle-right"></i>');

        $(".banner-carousel .owl-prev").html('<i class="bi bi-chevron-left"></i>');
        $(".banner-carousel .owl-next").html('<i class="bi bi-chevron-right"></i>');




        function counter(event) {
            var element = event.target;         // DOM element, in this example .owl-carousel
            var items = event.item.count;     // Number of items
            var item = event.item.index + 1;     // Position of the current item

            // it loop is true then reset counter from 1
            if (item > items) {
                item = item - items
            }
            $('#counter').html("" + item + " /" + items)
        }

    </script>



    <script>
        $('.mean-menulist').meanmenu({
            meanMenuContainer: '.mobile-menu',

        });
    </script>









</body>

</html>