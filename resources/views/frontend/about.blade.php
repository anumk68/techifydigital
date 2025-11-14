@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

    <!-- Start Breadcrumb
      ============================================= -->
    <div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/breadcrumb.jpg')}})">
        <div class="container">
            <div class="site-breadcrumb-wpr">
                <h2 class="breadcrumb-title">About Us</h2>
                <ul class="breadcrumb-menu clearfix">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li class="active">About Us</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start About
      ============================================= -->
    <div class="about-area-2 de-padding">
        <div class="container">
            <div class="about-wpr-2 grid-2">
                <div class="about-left-2">
                    <div class="about-left-pics-2 pos-rel">
                        <img src="{{asset('public/frontend/assets/img/pictures/back-view-colleagues-working-laptop_23-2147707779.jpg')}}" class="about-2-1" alt="no image">
                        <!-- <img src="{{asset('public/frontend/assets/img/pictures/about-2-2.jpg')}}" class="about-2-2" alt="no image"> -->
                        <div class="about-exp-yr pos-rel">
                            <div class="about-exp">
                                <h2 class="heading-2">25+</h2>
                                <h5 class="heading-5 mb-0">Years Experience</h5>
                            </div>
                            <!-- <img src="{{asset('public/frontend/assets/img/person/person-1.png')}}" alt="no image" class="about-exp-pic"> -->
                        </div>
                    </div>
                </div>
                <div class="about-right-2 pl-30">
                    <div class="about-right-up mb-30">
                        <span class="hero-sub-title mb-20">
                            <span class="hero-line"></span>
                            About us
                        </span>
                        <h2 class="heading-1 mb-0">
                           Helping Your Business Grow Online
                        </h2>
                    </div>
                    <p class="mb-30">
                        At Techify Digital, we help businesses in the USA build a strong online presence and reach more customers. Our goal is to make digital marketing simple, effective, and results-driven.
                    </p>
                    <p class="mb-30">
                       We offer a full range of services, including Digital Marketing, SEO Services, PPC Advertising, Social Media Marketing, Local SEO, Ecommerce SEO, Web Design, and Web Development. Each service is designed to help your business get more traffic, leads, and sales.
                    </p>
                    <ul class="about-opt-list-2">
                        <li><i class="ti-check"></i>Custom strategies for every business.</li>
                        <li><i class="ti-check"></i>Creative and user-friendly website designs.</li>
                        <li><i class="ti-check"></i>Measurable marketing results.</li>
                        <li><i class="ti-check"></i>Experienced and reliable team.</li>
                    </ul>
                    <p>With years of experience and a passion for digital growth, Techify Digital is your trusted partner for online success.</p>
                    <div class="about-contact-2">
                        <div class="about-cnt-icon">
                            <i class="ti-microphone"></i>
                        </div>
                        <div class="about-cnt-text">
                            <h5 class="heading-5">Have a question?</h5>
                            <p class="mb-0">
                               Contact our team today : <a href="tel:9123456789">+91-123-4567-89</a>
                            </p>
                        </div>
                    </div>
                    <a href="{{route('about-us')}}" class="btn-1 btn-md btn-border-2">
                        Contact Us  
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- End About -->

    <!-- Start CTA
      ============================================= -->
    <div class="cta-area hero-overlay hero-bg de-pt cta-btm" style="background:url({{asset('public/frontend/assets/img/pictures/counter.jpg')}})">
        <div class="container">
            <div class="cta-wpr grid-2">
                <div class="cta-left">
                    <span class="hero-sub-title wh mb-20">
                        <span class="hero-line"></span>
                        GET CONSULTATION
                    </span>
                    <h2 class="heading-1 mb-0">
                        Let’s Build Your Digital <br> Success Together

                    </h2>
                </div>
                <div class="cta-right center-right">
                    <a href="{{route('contact')}}" class="btn-1 btn-md">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- End CTA -->

    <!-- Start Counter
      ============================================= -->
    <div class="counter-area counter-top-minus">
        <div class="container">
            <div class="counter-wpr hero-bg" style="background-image: url({{asset('public/frontend/assets/img/shape/shape-1.png')}})">
                <div class="counter-1 grid-4">
                    <div class="fun-fact">
                        <div class="counter-icon">
                            <i class="flaticon-interview-1"></i>
                        </div>
                        <div class="counter">
                            <div class="timer" data-to="99" data-speed="2000"></div>
                            <div class="operator">%</div>
                        </div>
                        <span class="medium">Client Satisfaction</span>
                    </div>
                    <div class="fun-fact">
                        <div class="counter-icon">
                            <i class="flaticon-online-meeting"></i>
                        </div>
                        <div class="counter">
                            <div class="timer" data-to="60k" data-speed="2000"></div>
                            <div class="operator">+</div>
                        </div>
                        <span class="medium">Projects Delivered</span>
                    </div>
                    <div class="fun-fact">
                        <div class="counter-icon">
                            <i class="flaticon-dashboard"></i>
                        </div>
                        <div class="counter">
                            <div class="timer" data-to="97" data-speed="2000"></div>
                            <div class="operator">%</div>
                        </div>
                        <span class="medium">Business Growth</span>
                    </div>
                    <div class="fun-fact">
                        <div class="counter-icon">
                            <i class="flaticon-customer-support"></i>
                        </div>
                        <div class="counter">
                            <div class="timer" data-to="200" data-speed="2000"></div>
                            <div class="operator">+</div>
                        </div>
                        <span class="medium">Digital Experts</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Counter -->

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

    <!-- Start Why Choose Us
      ============================================= -->
    <div class="faq-area pos-rel de-padding">
        <img src="{{asset('public/frontend/assets/img/shape/shape-11.png')}}" class="shape-11" alt="no image">
        <div class="container">
            <div class="faq-wpr">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="faq-pics pr-60 grid-2">
                            <div class="faq-pic-1 pos-rel">
                                <img src="{{asset('public/frontend/assets/img/pictures/businessman-using-digital-marketing-data-analysis-virtual-interface_963421-25447.jpg')}}" alt="no image">
                                <img src="{{asset('public/frontend/assets/img/dot/faq-dot.png')}}" class="faq-dot up-move" alt="no image">
                            </div>
                            <div class="faq-pic-2">
                                <img src="{{asset('public/frontend/assets/img/pictures/businessman-showing-book-against-grey-background_1134-79889.jpg')}}" alt="no image">
                            </div>
                            <div class="faq-pic-3">
                                <img src="{{asset('public/frontend/assets/img/pictures/faq-2.jpg')}}" alt="no image">
                            </div>
                            <div class="faq-pic-4 pos-rel">
                                <img src="{{asset('public/frontend/assets/img/pictures/smart-logistics-businessman-touch-connected-data-global-logistics-network-distribution-large-warehouse-transportation-techno.jpg')}}" alt="no image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="course-accordion">
                            <span class="hero-sub-title  mb-20">
                                <span class="hero-line"></span>
                                Why Choose Us
                            </span>
                            <h2 class="heading-1 mb-30">
                                Delivering Reliable and <br> Effective Digital Solutions

                            </h2>
                            <p class="mb-30">
                                At Techify Digital, we focus on delivering quality work that helps your business grow online. Every project we handle is guided by strategy, creativity, and the latest digital tools to ensure the best results.
                            </p>
                            <p class="mb-30">
                                We take pride in offering complete digital services — from SEO and PPC to Web Design, Web Development, and Social Media Marketing — all under one roof. Our approach is simple: understand your goals, plan smart, and deliver measurable success.
                            </p>
                            <ul class="about-opt-list-2">
                                <li><i class="ti-check"></i>Data-driven Digital Marketing</li>
                                <li><i class="ti-check"></i> 24/7 Project Support </li>
                                <li><i class="ti-check"></i> Transparent and honest communication</li>
                                <li><i class="ti-check"></i>  Experienced and creative professionals</li>
                            </ul>
                            <div class="progress-wrapper mt-30 grid-2">
                                <div class="progress-box">
                                    <div class="chart" data-percent="73"><span>(90%)</span></div>
                                    <h4>Business Growth </h4>
                                </div>
                                <div class="progress-box">
                                    <div class="chart" data-percent="65"><span>(85%)</span></div>
                                    <h4>Client Retention</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Us -->

    <!-- Start Review
      ============================================= -->
    <div class="review-area bg de-padding pos-rel">
        <div class="container container-stage">
            <div class="review-wpr">
                <div class="row g-0 align-items-center">
                    <div class="col-xl-5">
                        <div class="review-left">
                            <div class="review-left-content pos-rel">
                                <img src="{{asset('public/frontend/assets/img/pictures/business-owner-interacting-with-clients_1104763-18935.jpg')}}" alt="no image">
                                <h2 class="heading-5">What our client <br /> says</h2>
                                <div class="review-slider-ico">
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="reveiw-wpr review-sldr swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Single Item -->
                                <div class="swiper-slide">
                                    <div class="review-single">
                                        <h5 class="heading-5">1. Mark Thompson | Business Owner </h5>
                                        <p>
                                           Techify Digital did an amazing job improving my website’s SEO. Within a few months, I started getting more visitors and calls from potential customers. The team is helpful, quick to respond, and really understands how to grow a business online.
                                        </p>
                                        <span>
                                           Quality Service \
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                        </span>
                                    </div>
                                </div>
                                <!-- End Single Item -->

                                <!-- Single Item -->
                                <div class="swiper-slide">
                                    <div class="review-single">
                                        <h5 class="heading-5">2. Lisa Howard | Online Store Owner</h5>
                                        <p>
                                           I’m very happy with the website Techify Digital created for my store. It looks professional, works perfectly on mobile, and loads fast. They explained everything clearly and made sure every detail matched my brand style. Highly recommended for small businesses.

                                        </p>
                                        <span>
                                            Great Experience     \
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                        </span>
                                    </div>
                                </div>
                                <!-- End Single Item -->

                                <!-- Single Item -->
                                <div class="swiper-slide">
                                    <div class="review-single">
                                        <h5 class="heading-5">3. Robert Miller | Marketing Head</h5>
                                        <p>
                                           We hired Techify Digital for PPC management, and the results were fantastic. They optimized our campaigns and reduced costs while increasing conversions. The reports were clear, and communication was great throughout the project. We’re already planning to extend our contract.

                                        </p>
                                        <span>
                                            Excellent Results \
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                        </span>
                                    </div>
                                </div>
                                <!-- End Single Item -->

                                <!-- Single Item -->
                                <div class="swiper-slide">
                                    <div class="review-single">
                                        <h5 class="heading-5">4. Emily Davis | Entrepreneur</h5>
                                        <p>
                                            The Techify Digital team handled our web development perfectly. They fixed all technical issues, improved website speed, and added new features that made our site easier to use. Their support was excellent, and everything was completed on time without any hassle.

                                        </p>
                                        <span>
                                            Very Satisfied   \
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                        </span>
                                    </div>
                                </div>
                                <!-- End Single Item -->
                                <!-- Single Item -->
                                <div class="swiper-slide">
                                    <div class="review-single">
                                        <h5 class="heading-5">5. John Wilson | Small Business Owner</h5>
                                        <p>
                                           I contacted Techify Digital for SEO and social media help. They completely changed how my business performs online. I’m seeing better rankings, more engagement, and real customers finding us. Their team is polite, skilled, and truly delivers what they promise. 

                                        </p>
                                        <span>
                                            Highly Recommended     \
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                            <i class="icofont-star"></i>
                                        </span>
                                    </div>
                                </div>
                                <!-- End Single Item -->
                            </div>
                            <!-- Pagination -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
