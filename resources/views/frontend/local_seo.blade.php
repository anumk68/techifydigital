@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

    <!-- Start Breadcrumb
          ============================================= -->
    <div class="site-breadcrumb" style="background: url({{ asset('public/frontend/assets/img/pictures/concentrated-freelance-man-post-blog-online-businessman-using-laptop-blogging_545934-33141.jpg') }})">
        <div class="container">
            <div class="site-breadcrumb-wpr">
                <h1 class="breadcrumb-title">Local Seo</h1>
                <ul class="breadcrumb-menu clearfix">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="active">Our Services</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <div class="about-area de-padding">
        <div class="container">
            <div class="about-wpr grid-2">
                <div class="about-left">
                    <div class="about-pics-service pos-rel">
                        <img src="{{ asset('public/frontend/assets/img/pictures/3d-location-map_167718-2345.jpg') }}" class="about-1"
                            alt="local seo services usa">
                    </div>
                </div>
                <div class="about-right pl-60">
                    <span class="hero-sub-title mb-20">
                        <span class="hero-line"></span>
                        Local SEO
                    </span>
                    <h2 class="heading-1 mb-20">
                       Affordable Local SEO Services in the USA
                    </h2>
                    <p>
                        At Techify Digital, we help local businesses dominate search results in their target areas. Our Local SEO experts optimize your Google My Business profile, manage local citations, and improve online reviews to increase traffic and credibility. Get found by customers near you with our result-driven Local SEO services in the USA.
                    </p>
                    <p class="custom-text mb-30">
                        OUR COMPANY PROVIDES TOP-QUALITY LOCAL SEO SOLUTIONS
                    </p>
                    <div class="about-opt mb-40">
                        <ul class="about-opt-list">
                            <li><i class="ti-check"></i>Optimizing Google Business Profiles
                            </li>
                            <li><i class="ti-check"></i>Generating High-Quality Local Citations
                            </li>
                            <li><i class="ti-check"></i>Managing Reviews & Reputation
                            </li>
                        </ul>
                        <div class="about-one-opt">
                            <h3><span class="about-counter">150</span>K+</h3>
                            <h6>Clients Worldwide
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Service
          ============================================= -->
    <div class="service-area-2 bg de-pb service-top-padding service-minus-margin">
        <div class="container">
            <div class="under_main_heading">
                <h2 class="text-center">Our Services
                </h2>
            </div>
            <div class="service-wpr-2 grid-4">
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/marketing_advertise_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>01</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Marketing and Advertising
                        </h5>
                        <p>
                            We craft targeted marketing campaigns to enhance your online visibility and customer engagement.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                         <img src="{{ asset('public/frontend/assets/img/vector/itsupport_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>02</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">IT Support and Consulting
                        </h5>
                        <p>
                            Our IT support ensures your systems run smoothly, from security to troubleshooting.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/accounting_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>03</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Accounting and Bookkeeping
                        </h5>
                        <p>
                            Streamline your finances with expert accounting and bookkeeping services, ensuring compliance
                            and organization.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/virtual_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>04</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Virtual Assistant Services
                        </h5>
                        <p>
                            Our virtual assistants handle your administrative tasks, allowing you to focus on growing your
                            business.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                           <img src="{{ asset('public/frontend/assets/img/vector/web_development_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>05</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Web Development and Design
                        </h5>
                        <p>
                            Custom websites with responsive design, optimized for user experience and conversion.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/search_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>06</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4"> Search Engine Optimization (SEO)
                        </h5>
                        <p>
                            Boost your local visibility and organic traffic with our expert SEO strategies.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/social_media_local.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>07</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Social Media Management
                        </h5>
                        <p>
                            We create and manage content across platforms to enhance your social media presence and
                            engagement.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/keyword_reseearch.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>08</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">content_writing_local
                        </h5>
                        <p>
                            High-quality, SEO-optimized content to engage and convert your target audience.

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Service -->
    <!-- Start Faq
          ============================================= -->
    <div class="faq-area bg pos-rel des-padding">
        <div class="container">
            <div class="faq-wpr">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="faq-pics">
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-page-1.jpg') }}" alt="best local seo company">
                        </div>
                    </div>

                    <!-- //extra schema 14nov,25 -->
                        <script type="application/ld+json">
                        {{ $extra }}
                        </script>
                        <!-- extra schema 14nov,25 ends -->

                        <!-- //faq schema 14nov,25 -->
                        <script type="application/ld+json">
                            {{ $faq }}
                        </script>
                        <!-- faq schema 14nov,25 ends -->

                    <div class="col-xl-6">
                        <div class="course-accordion">
                            <span class="hero-sub-title  mb-20">
                                <span class="hero-line"></span>
                                (FAQ)

                            </span>
                            <h2 class="heading-1">
                                Frequently Asked Questions

                            </h2>

                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">

                                            1. How much does Local SEO cost?

                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                The cost of Local SEO depends on the services you require and the
                                                competitiveness of your industry. We offer customized SEO packages designed
                                                to suit your business needs and budget. Contact us for a free consultation
                                                and quote.



                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            2. How long does it take to see results with Local SEO?

                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                Typically, Local SEO results can take 3 to 6 months to show significant
                                                improvements in search rankings. However, some businesses may experience
                                                quicker results, depending on the level of competition and the optimization
                                                efforts implemented.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            3. Why is Local SEO important for my business?

                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                Local SEO helps your business rank higher in search results for
                                                location-specific searches, driving targeted traffic to your website and
                                                increasing foot traffic to your store. It's essential for attracting local
                                                customers who are actively looking for services or products like yours.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            4. How can I improve my business's local search ranking?


                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                To improve your local search ranking, focus on optimizing your Google My
                                                Business profile, getting customer reviews, ensuring consistent NAP (Name,
                                                Address, Phone Number) across directories, and targeting local keywords. Our
                                                Local SEO services can help implement these strategies and more to boost
                                                your online presence.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Faq -->
@endsection
