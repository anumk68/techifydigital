<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>@yield('title', 'Top Digital Marketing & Web Development Agency USA | Techify Digital')</title>
    <meta name="description" content="@yield('meta_description', 'Boost your business with SEO, PPC, web design, social media, and content marketing. IT Care Digital delivers results-driven strategies for growth.')">
    <meta name="keywords" content="@yield('meta_keywords', '')">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex" />

    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon"
        href="{{ asset('public/frontend/assets/img/logo/techify_digital.png') }}">
    <!-- ========== Start Stylesheet ========== -->
    <link href="{{ asset('public/frontend/assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/all.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/themify-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/icofont.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/flaticon.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/bootstrap-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/bsnav.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/preloader.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/magnific-popup.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/css/swiper-bundle.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/frontend/assets/style.css') }}" rel="stylesheet">

    <link href="{{ asset('public/frontend/assets/css/responsive.css') }}" rel="stylesheet" />
    <link rel="canonical" href="https://techifydigital.online/">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-VK67C86560"></script>
    <meta name="google-site-verification" content="HTE8TPeeGC_YIz5jidWz8NheqJrr-NJgKYzKlPmHMHc" />
    <meta name="msvalidate.01" content="8253C6BBF14978C513A8C56BC7E7C2B5" />
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-VK67C86560');
    </script>
    <!-- Google tag ends -->

    <!-- Organisation Schema can be written here -->
    @verbatim
        <script type="application/ld+json">
            {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Techify Digital",
            "url": "https://techifydigital.online/",
            "publisher": {
                "@type": "Organization",
                "name": "Techify Digital",
                },
            "hasPart": [
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/about"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/web-development"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/web-design"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/seo-services"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/ppc-services"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/social-media-marketing"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/content-marketing"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/local-seo"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/ecommerce-seo"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/blogs"
                },
                {
                "@type": "WebPage",
                "url": "https://techifydigital.online/contact-us"
                }
            ]
            }
</script>
    @endverbatim

    <style>
        /* Ensure all input-style-2 elements are full width */
        .input-style-2,
        select.form-control.input-style-2 {
            width: 100%;
            height: 50px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px 15px;
            background-color: #fff;
            color: #333;
            appearance: none;
            /* Removes browser default dropdown arrow */
        }

        /* Fix dropdown menu width and visibility */
        select.form-control.input-style-2 option {
            color: #000;
            background-color: #fff;
        }

        /* Ensure dropdown isn’t cut off by overflow hidden */
        .form-group,
        .col-md-12,
        .col-xl-6,
        .row {
            overflow: visible !important;
        }

        /* Make sure mobile view keeps spacing */
        @media (max-width: 768px) {
            .input-style-2 {
                width: 100%;
                margin-bottom: 15px;
            }
        }

        .input-style-2:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.4);
            outline: none;
        }
    </style>

</head>

<body id="bdy">

    @include('frontend.layouts.header')


    @yield('content')


    @include('frontend.layouts.footer')


    <script src="{{ asset('public/frontend/assets/js/jquery-3.7.0.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/bsnav.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/count-to.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/progress-bar.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/jquery.easypiechart.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/typed.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/YTPlayer.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/active-class.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('public/frontend/assets/js/main.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('subscribe-form');
            const emailInput = document.getElementById('email');
            const submitBtn = form.querySelector('.btn-subs');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoader = submitBtn.querySelector('.btn-loader');
            const messageSpan = document.getElementById('email-error');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                messageSpan.style.display = 'none';
                messageSpan.textContent = '';
                submitBtn.disabled = true;
                btnText.classList.add('d-none');
                btnLoader.classList.remove('d-none');
                const formData = new FormData(form);
                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => {
                        return response.json().then(data => ({
                            status: response.status,
                            data: data
                        }));
                    })
                    .then(({
                        status,
                        data
                    }) => {
                        if (data.success) {
                            messageSpan.style.color = 'green';
                            messageSpan.textContent = data.message || '✅ Subscribed successfully!';
                            messageSpan.style.display = 'block';
                            emailInput.value = '';
                            setTimeout(() => {
                                messageSpan.style.display = 'none';
                            }, 5000);
                            form.reset();
                        } else {
                            messageSpan.style.color = 'red';
                            messageSpan.textContent = data.message ||
                                'Something went wrong. Please try again.';
                            messageSpan.style.display = 'block';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        messageSpan.style.color = 'red';
                        messageSpan.textContent = 'An error occurred. Please try again later.';
                        messageSpan.style.display = 'block';
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        btnText.classList.remove('d-none');
                        btnLoader.classList.add('d-none');
                    });
            });
        });
    </script>


</body>

</html>
