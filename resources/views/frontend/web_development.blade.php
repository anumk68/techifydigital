@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

    <!-- Start Breadcrumb
              ============================================= -->
    <div class="site-breadcrumb" style="background: url({{ asset('public/frontend/assets/img/pictures/man-busy-photographer-editing-home-office-concept_53876-19030.jpg') }})">
        <div class="container">
            <div class="site-breadcrumb-wpr">
                <h1 class="breadcrumb-title">Web Development</h1>
                <ul class="breadcrumb-menu clearfix">
                    <li><a href="{{route('home')}}">Home</a></li>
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
                        <img src="{{ asset('public/frontend/assets/img/pictures/side-view-people-working-together_23-2149546180 (1).jpg') }}" class="about-1"
                            alt="web development company usa">

                    </div>
                </div>
                <div class="about-right pl-60">
                    <h2 class="heading-1 mb-20">
                       Custom Web Development Services in the USA
                    </h2>
                    <p>
                       At Techify Digital, we specialize in providing high-quality web development services that align with your business goals. Our experienced developers build fast, secure, and responsive websites using the latest technologies and frameworks. Whether you need a corporate site, eCommerce platform, or custom web solution, we ensure exceptional performance and seamless user experience that drives growth and success.

                    </p>
                    <p class="custom-text mb-30">
                        OUR COMPANY DELIVERS TOP-NOTCH WEB DEVELOPMENT SERVICES

                    </p>
                    <div class="about-opt mb-40">
                        <ul class="about-opt-list">
                            <li><i class="ti-check"></i>Providing Tailored Development Solutions.</li>
                            <li><i class="ti-check"></i>Conducting In-Depth Market Research.</li>
                            <li><i class="ti-check"></i>Offering Strategic Web Development for Future Success   .</li>
                        </ul>
                        <div class="about-one-opt">
                            <h3><span class="about-counter">150</span>K+</h3>
                            <h6>Clients Worldwide</h6>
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
                <h2 class="text-center">Web Development Services</h2>
            </div>
            <div class="service-wpr-2 grid-4">
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/front_develop.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>01</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">Front-End Development</h3>
                       <p>We design responsive, visually appealing, and user-friendly front-end interfaces, ensuring smooth navigation and an engaging experience on all devices.</p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/backend_development.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>02</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">Back-End Development</h3>
                        <p>
                            Our back-end development ensures that your website or application runs securely, efficiently, and scales seamlessly, using robust server-side technologies and industry best practices.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/full_stack_develop.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>03</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">Full-Stack Development</h3>
                        <p>
                          We offer end-to-end solutions by combining front-end and back-end expertise, handling all aspects of your website or app, from design to functionality.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/ecommerce_devlop.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>04</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">E-Commerce Development</h3>
                        <p>
                           Our secure, feature-rich e-commerce websites include seamless checkout processes, optimized product pages, and scalable architecture to boost sales and customer trust.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/cms_develop_development.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>05</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">CMS Development</h3>
                        <p>
                           We create easy-to-manage content management systems (CMS) that allow you to efficiently update and control your website content without needing a developer.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/web_application_development.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>06</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">Web Application Development</h3>
                        <p>
                            Our web applications are tailored to your business needs, solving challenges, automating processes, and improving user engagement through modern technologies.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/api_development.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>07</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">API Integration</h3>
                        <p>
                            We seamlessly integrate third-party APIs, enabling advanced functionalities such as payment gateways, CRM tools, and analytics to enhance your website's capabilities.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/website_maintence_develop.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>08</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h3 class="heading-4">Website Maintenance & Support</h3>
                        <p>
                           We provide ongoing maintenance and support, ensuring your website remains fast, secure, and fully optimized for performance.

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
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-page-1.jpg') }}" alt="web development company usa">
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
                                FAQ
                            </span>
                            <h2 class="heading-1">
                               Frequently Asked  Question
                            </h2>
                            
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                           Q1: How long does it take to develop a website?

                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                               The timeline for developing a website depends on the complexity and features required. On average, it takes 4-6 weeks for a standard website, but we provide custom timelines based on your project's scope.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                           Q2: Will my website be mobile-friendly?

                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                Yes, all websites we create are fully responsive and optimized for mobile devices, ensuring a smooth browsing experience on smartphones, tablets, and desktops.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                           Q3: Do you offer ongoing website support and maintenance?

                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                              Yes, we provide ongoing website maintenance and support services, including updates, backups, security monitoring, and troubleshooting to ensure your website continues to perform at its best.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                            aria-expanded="false" aria-controls="collapseFour">
                                          Q4: Can you redesign my existing website?


                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse"
                                        aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                             Absolutely! We specialize in redesigning websites to enhance design, functionality, and performance, ensuring that your site meets modern standards and offers a better user experience.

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
