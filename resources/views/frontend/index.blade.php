@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

        <!-- Start Slider
  ============================================= -->
        <div class="hero-area home-2 mt-160 pos-rel">
            <div class="swiper hero-sldr">
                <div class="swiper-wrapper">
                    <div class="swiper-slide hero-single-2">
                        <div class="hero-bg-animate hero-bg animate-pos hero-overlay"
                            style="background-image: url({{ asset('public/frontend/assets/img/pictures/slider-1.jpg') }})">
                        </div>
                        <img src="{{ asset('public/frontend/assets/img/vector/mix-clean-5.png') }}"
                            class="mix-clean-5" alt="digital marketing agency usa">
                        <div class="container g-0">
                            <div class="hero-wpr">
                                <div class="row g-0">
                                    <div class="col-xl-8 offset-xl-2">
                                        <div class="hero-content text-center">
                                            <div class="hero-content-desc">
                                                <h1 class="hero-title">
                                                   Top Digital Marketing & Web Development Agency USA
                                                </h1>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div> -->
            </div>
        </div>
        <!-- End Slider -->

        <!-- Start About
  ============================================= -->
        <div class="about-area-2 de-padding">
            <div class="container">
                <div class="about-wpr-2 grid-2">
                    <div class="about-left-2">
                        <div class="about-left-pics-2 pos-rel">
                            <img src="{{ asset('public/frontend/assets/img/pictures/about-2-1.jpg') }}"
                                class="about-2-1" alt="professional web development services">
                            <img src="{{ asset('public/frontend/assets/img/pictures/about-2-2.jpg') }}"
                                class="about-2-2" alt="affordable seo company usa">
                            <div class="about-exp-yr pos-rel">
                                <div class="about-exp">
                                    <h2 class="heading-2">25+</h2>
                                    <h5 class="heading-5 mb-0">Years Experience</h5>
                                </div>
                                <img src="{{ asset('public/frontend/assets/img/person/person-1.png') }}"
                                    alt="creative web design experts" class="about-exp-pic">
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
                                Let’s Build Your Success with Our <span>Digital </span> Solutions.
                            </h2>
                        </div>
                        <p class="mb-30">
                            As a leading digital marketing and web development company in the USA, Techify Digital helps businesses achieve measurable growth with data-driven strategies in SEO, PPC, local SEO, and web design. Our goal is to elevate your online presence and maximize ROI through customized digital solutions.
                        </p>
                        <!-- <p class="mb-30">
                            With 25+ years of combined experience, we understand what it takes to make your brand stand out in today’s competitive digital space.</p> -->
                        <ul class="about-opt-list-2">
                            <li><i class="ti-check"></i>Providing transparent marketing solutions</li>
                            <li><i class="ti-check"></i>Performing in-depth market research</li>
                            <li><i class="ti-check"></i>Strategic campaign planning</li>
                            <li><i class="ti-check"></i>Skilled designers, developers, and SEO experts</li>
                        </ul>
                        <div class="about-contact-2">
                            <div class="about-cnt-icon">
                                <i class="ti-microphone"></i>
                            </div>
                            <div class="about-cnt-text">
                                <h5 class="heading-5">Do you have any questions?</h5>
                                <p class="mb-0">
                                  Call Us: <a href="tel:9123456789">+91-123-4567-89</a>
                                </p>
                            </div>
                        </div>
                        <a href="{{route('contact')}}" class="btn-1 btn-md btn-border-2">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End About -->

        <!-- End Partner -->

        <!-- Start Service
  ============================================= -->
        <div class="service-area-2 bg de-pb service-top-padding service-minus-margin">
            <div class="container">
                <div class="row mb-60 align-items-center">
                    <div class="col-xl-8">
                        <span class="hero-sub-title mb-20">
                            <span class="hero-line"></span>
                            What We Do
                        </span>
                        <h2 class="heading-1">
                            We offer awesome services <br />
                            That will surprice you!
                        </h2>
                    </div>
                    <div class="col-xl-4">
                    </div>
                </div>
                <div class="service-wpr-2 grid-4">
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                  <img src="{{ asset('public/frontend/assets/img/vector/seo_service.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>01</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('seo-services')}}">
                                <h5 class="heading-4">SEO Services</h5>
                            </a>
                           <p>Improve website rankings and boost organic traffic with proven SEO strategies.</p>
                            <a href="{{route('seo-services')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                  <img src="{{ asset('public/frontend/assets/img/vector/ppc_services.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>02</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('ppc-services')}}">
                                <h5 class="heading-4">PPC Services</h5>
                            </a>
                           <p>Drive instant leads through targeted pay-per-click campaigns for maximum ROI</p>
                            <a href="{{route('ppc-services')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                <img src="{{ asset('public/frontend/assets/img/vector/social_media_makreting.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>03</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('social-media-marketing')}}">
                                <h5 class="heading-4">Social Media Marketing</h5>
                            </a>
                            <p>Build brand awareness and engage audiences across all major social platforms.</p>
                            <a href="{{route('social-media-marketing')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                 <img src="{{ asset('public/frontend/assets/img/vector/local_seo.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>04</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('local-seo')}}">
                                <h5 class="heading-4">Local SEO </h5>
                            </a>
                           <p> Increase visibility in local searches and attract nearby customers effectively online.</p>
                            <a href="{{route('local-seo')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                  <img src="{{ asset('public/frontend/assets/img/vector/web_design.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>05</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('web-design')}}">
                                <h5 class="heading-4">Web Design</h5>
                            </a>
                           <p>Create stunning, user-friendly websites that capture attention and convert visitors easily.
</p>
                            <a href="{{route('web-design')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                <img src="{{ asset('public/frontend/assets/img/vector/web_development.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>06</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('web-development')}}">
                                <h5 class="heading-4">Web Development</h5>
                            </a>
                          <p>Build fast, secure, and responsive websites tailored for your business growth.</p>
                            <a href="{{route('web-development')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                                 <img src="{{ asset('public/frontend/assets/img/vector/content_marketing.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>07</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('content-marketing-agency')}}">
                                <h5 class="heading-4">Content Marketing</h5>
                            </a>
                          <p>Share valuable content that builds trust and strengthens your brand presence.
</p>
                            <a href="{{route('content-marketing-agency')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-box-2">
                        <div class="service-up-2">
                            <div class="service-icon-2">
                               <img src="{{ asset('public/frontend/assets/img/vector/ecommerce_seo.svg') }}">
                            </div>
                            <div class="service-value-2">
                                <span>08</span>
                            </div>
                        </div>
                        <div class="service-desc-2">
                            <a href="{{route('e-commerce-seo')}}">
                                <h5 class="heading-4">Ecommerce SEO</h5>
                            </a>
                            <p> Optimize product pages to rank higher and drive more online sales. 
</p>
                            <a href="{{route('e-commerce-seo')}}" class="service-btn-2">
                                <i class="ti-arrow-top-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Service -->


      
        <!-- Start CTA
  ============================================= -->
        <div class="cta-area hero-overlay hero-bg de-pt cta-btm"
            style="background:url({{ asset('public/frontend/assets/img/pictures/counter.jpg') }})">
            <div class="container">
                <div class="cta-wpr grid-2">
                    <div class="cta-left">
                        <span class="hero-sub-title wh mb-20">
                            <span class="hero-line"></span>
                            Get Consultation
                        </span>
                        <h2 class="heading-1 mb-0">
                           Creating smart, scalable digital <br> projects for you
                        </h2>
                    </div>
                    <div class="cta-right center-right">
                        <a href="{{route('contact')}}" class="btn-1 btn-white btn-md">
                            See More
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
                <div class="counter-wpr hero-bg"
                    style="background-image: url({{ asset('public/frontend/assets/img/shape/shape-1.png') }})">
                    <div class="counter-1 grid-4">
                        <div class="fun-fact">
                            <div class="counter-icon">
                                <i class="flaticon-interview-1"></i>
                            </div>
                            <div class="counter">
                                <div class="timer" data-to="99" data-speed="2000"></div>
                                <div class="operator">%</div>
                            </div>
                            <span class="medium">Client Satisfaction Rate</span>
                        </div>
                        <div class="fun-fact">
                            <div class="counter-icon">
                                <i class="flaticon-online-meeting"></i>
                            </div>
                            <div class="counter">
                                <div class="timer" data-to="60" data-speed="2000"></div>
                                <div class="operator">k</div>
                            </div>
                            <span class="medium">Projects Successfully Delivered</span>
                        </div>
                        <div class="fun-fact">
                            <div class="counter-icon">
                                <i class="flaticon-dashboard"></i>
                            </div>
                            <div class="counter">
                                <div class="timer" data-to="97" data-speed="2000"></div>
                                <div class="operator">%</div>
                            </div>
                            <span class="medium">Proven Business Growth</span>
                        </div>
                        <div class="fun-fact">
                            <div class="counter-icon">
                                <i class="flaticon-customer-support"></i>
                            </div>
                            <div class="counter">
                                <div class="timer" data-to="200" data-speed="2000"></div>
                                <div class="operator">+</div>
                            </div>
                            <span class="medium">Expert Team Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Counter -->

       

        <!-- Start Team
  ============================================= -->
        <!-- Start Faq
  ============================================= -->
        <div class="faq-area bg pos-rel des-padding faq_home">
            <div class="container">
                <div class="faq-wpr">
                    <div class="row align-items-center">
                        <div class="col-xl-6">
                            <div class="faq-pics">
                                <img src="{{ asset('public/frontend/assets/img/pictures/blog-page-1.jpg') }}"
                                    alt="digital marketing agency usa">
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
                                <h2 class="heading-1">
                                   Frequently Asked Questions
                                </h2>
                                
                                <div class="accordion" id="accordionExample">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                                aria-expanded="true" aria-controls="collapseOne">
                                              How can SEO services help my business grow online?
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show"
                                            aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p class="mb-0">
                                                 Our SEO services improve your website’s visibility on Google, drive targeted traffic, and increase conversions. With proven strategies and on-page optimization, we ensure your business ranks higher and stays ahead of competitors.

                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                aria-expanded="false" aria-controls="collapseTwo">
                                               What is included in your Web Design services?

                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse"
                                            aria-labelledby="headingTwo" data-bs-parent="#accordionExample"
                                            style="">
                                            <div class="accordion-body">
                                                <p class="mb-0">
                                                   We create custom, responsive, and SEO-friendly websites designed to enhance user experience and brand appeal. Every design reflects your business goals and converts visitors into loyal customers.

                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                                aria-expanded="false" aria-controls="collapseThree">
                                               Do you offer custom Web Development solutions?
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse"
                                            aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p class="mb-0">
                                                  Yes, our web development team builds fast, secure, and scalable websites using modern technologies. We focus on functionality, performance, and smooth user experience to support your business growth.

                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingFour">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                                aria-expanded="false" aria-controls="collapseFour">
                                              How do PPC services deliver quick results?
                                            </button>
                                        </h2>
                                        <div id="collapseFour" class="accordion-collapse collapse"
                                            aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p class="mb-0">
                                                  Our PPC experts craft targeted ad campaigns that generate immediate visibility and qualified leads. We optimize every ad for maximum ROI, ensuring your brand reaches the right audience at the right time.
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
        <!-- End Team -->

        <!-- Start Review
  ============================================= -->
        <div class="review-area bg de-pt pos-rel">
            <div class="review-shapes">
                <img src="{{ asset('public/frontend/assets/img/vector/team-shape.png') }}" class="review-shape"
                    alt="professional web development services">
            </div>
            <div class="container container-stage">
                <div class="row g-0 align-items-center">
                    <div class="col-xl-5">
                        <div class="review-left">
                            <div class="review-left-content pos-rel">
                                <img src="{{ asset('public/frontend/assets/img/pictures/review-side.jpg') }}"
                                    alt="affordable seo company usa">
                                <div class="review-left-title-arrow">
                                    <h2 class="heading-5">What our client <br /> says</h2>
                                    <div class="review-slider-ico">
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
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
                                        <h5 class="heading-5">1. Mark Thompson | Business Owner</h5>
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
                                            Great Experience  \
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
                                            Excellent Results  \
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
                                            Very Satisfied \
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
                                            Highly Recommended \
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
        <!-- End Review -->

        <!-- Start Contact us
  ============================================= -->
        <div class="contact-area de-pt pos-rel">
            <img src="{{ asset('public/frontend/assets/img/vector/tiles-shape.png') }}" class="contact-tech-2"
                alt="creative web design experts">
            <div class="container">
                <div class="contact-wpr">
                    <div class="row g-5">
                        <div class="col-xl-4">
                            <div class="contact-sdebar">
                                <div class="contact-up-title">
                                    <h2 class="heading-1">
                                        Get in Touch
                                    </h2>
                                    <p class="mb-0">
                                        Ready to grow your business online? Get in touch with Techify Digital today for expert help.
                                    </p>
                                </div>
                                <div class="addr-home">
                                    <div class="addr-box">
                                        <div class="addr-box-single">
                                            <div class="addr-icon">
                                                <i class="icofont-google-map"></i>
                                            </div>
                                            <div class="addr-desc">
                                                <h5>Location</h5>
                                                <p class="mb-0">
                                                    22 Baker Street, London, United <br> Kingdom, W1U 3BW
                                                </p>
                                            </div>
                                        </div>
                                        <div class="addr-box-single">
                                            <div class="addr-icon">
                                                <i class="icofont-phone"></i>
                                            </div>
                                            <div class="addr-desc">
                                                <h5>Make a Call</h5>
                                                <p class="mb-0">
                                                    +1-940-394-2948<br>
                                                    +1-389-385-3807
                                                </p>
                                            </div>
                                        </div>
                                        <div class="addr-box-single">
                                            <div class="addr-icon">
                                                <i class="icofont-email"></i>
                                            </div>
                                            <div class="addr-desc">
                                                <h5>Our Email</h5>
                                                <p class="mb-0">
                                                    info@mdjonymia649.com<br>
                                                    support@logtra.com
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-8">
                            <div class="contact-home pl-30">
                                {{-- <form action="assets/mail/contact.php" method="post"
                                    class="overflow-hidden contact-form contact-cnt pos-rel">
                                    <div class="contact-form-title mb-30">
                                        <h2 class="heading-1">
                                            Send us a message
                                        </h2>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="text" class="form-control input-style-2"
                                                        id="name" name="name" placeholder="Your Full Name*">
                                                    <span class="alert alert-error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="email" class="form-control input-style-2"
                                                        id="email" name="email"
                                                        placeholder="Your Email Address*">
                                                    <span class="alert alert-error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="text" class="form-control input-style-2"
                                                        id="phone" name="phone" placeholder="Phone Number">
                                                    <span class="alert alert-error"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="col-md-12">
                                                <textarea class="form-control input-style-2" id="comment" name="comments" placeholder="Your Message..."></textarea>
                                                <!-- Alert Message -->
                                                <div class="alert-notification">
                                                    <div id="message" class="alert-msg"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-btn d-flex align-items-center justify-content-between">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                I agree to the <span>Terms &amp; Conditions</span>
                                            </label>
                                        </div>
                                        <div class="contact-sub-btn">
                                            <button type="submit" name="submit" id="submit" class="btn-submit">
                                                Send Message
                                                <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form> --}}
                                @include('frontend.common-form.commonForm')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Contact us -->

        <!-- Start Blog
  ============================================= -->
        <div class="blog-area de-padding">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 offset-xl-2">
                        <div class="site-title text-center">
                            <span class="hero-sub-title mb-20">
                                <span class="hero-line"></span>
                                Our Blog
                            </span>
                            <h2 class="heading-1 mb-0">
                                Checkout our latest <br /> news and article
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="blog-wpr grid-3">
                    <div class="blog-box">
                        <div class="blog-pic">
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-1.jpg') }}" alt="digital marketing agency usa">
                        </div>
                        <div class="blog-desc">
                            <ul class="blog-meta-item">
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    <a href="#">By admin</a>
                                </li>
                                <li>
                                    <i class="fa-regular fa-comments"></i>
                                    <a href="#">Comments (07)</a>
                                </li>
                            </ul>
                            <div class="blog-content">
                                <h4 class="heading-4">Innovative solutions for a better future</h4>
                                <div class="blog-date-item">
                                    <h4>28</h4>
                                    <p>August</p>
                                </div>
                            </div>
                            <div class="blog-bottom">
                                <a href="{{route('blog-detail')}}" class="blog-btn">
                                    Read More
                                    <i class="ti-arrow-top-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="blog-box">
                        <div class="blog-pic">
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-2.jpg') }}" alt="professional web development services">
                        </div>
                        <div class="blog-desc">
                            <ul class="blog-meta-item">
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    <a href="#">By admin</a>
                                </li>
                                <li>
                                    <i class="fa-regular fa-comments"></i>
                                    <a href="#">Comments (07)</a>
                                </li>
                            </ul>
                            <div class="blog-content">
                                <h4 class="heading-4">Leading the way in business</h4>
                                <div class="blog-date-item">
                                    <h4>27</h4>
                                    <p>August</p>
                                </div>
                            </div>
                            <div class="blog-bottom">
                                <a href="{{route('blog-detail')}}" class="blog-btn">
                                    Read More
                                    <i class="ti-arrow-top-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="blog-box">
                        <div class="blog-pic">
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-3.jpg') }}" alt="affordable seo company usa">
                        </div>
                        <div class="blog-desc">
                            <ul class="blog-meta-item">
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    <a href="#">By admin</a>
                                </li>
                                <li>
                                    <i class="fa-regular fa-comments"></i>
                                    <a href="#">Comments (07)</a>
                                </li>
                            </ul>
                            <div class="blog-content">
                                <h4 class="heading-4">Great power of your business</h4>
                                <div class="blog-date-item">
                                    <h4>26</h4>
                                    <p>August</p>
                                </div>
                            </div>
                            <div class="blog-bottom">
                                <a href="{{route('blog-detail')}}" class="blog-btn">
                                    Read More
                                    <i class="ti-arrow-top-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Blog -->

  @endsection
