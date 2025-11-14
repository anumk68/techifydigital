@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

    <!-- Start Breadcrumb
      ============================================= -->
    <div class="site-breadcrumb" style="background: url({{ asset('public/frontend/assets/img/pictures/3d-rendered-image-girl-who-have-addiction-shopping_1332456-3067.jpg') }})">
        <div class="container">
            <div class="site-breadcrumb-wpr">
                <h1 class="breadcrumb-title">Ecommerce Seo</h1>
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
                        <img src="{{ asset('public/frontend/assets/img/pictures/ecommerce-data-software-provide-modish-dashboard-sale-analysis_31965-499045.jpg') }}" class="about-1"
                            alt="ecommerce seo services usa">

                    </div>
                </div>
                <div class="about-right pl-60">
                    <span class="hero-sub-title mb-20">
                        <span class="hero-line"></span>
                       Ecommerce SEO
                    </span>
                    <h2 class="heading-1 mb-20">
                        Professional E-Commerce SEO Services in the USA
                    </h2>
                    <p>
                        At Techify Digital, we specialize in E-Commerce SEO services that drive sales and enhance your store’s visibility. Our team optimizes product pages, improves site speed, and implements data-driven SEO strategies to help your online store rank higher and attract more buyers. Partner with us to achieve consistent growth and long-term success in the competitive E-Commerce market.

                    </p>
                    <p class="custom-text mb-30">
                        What We Deliver
                    </p>
                    <div class="about-opt mb-40">
                        <ul class="about-opt-list">
                            <li><i class="ti-check"></i>Product and category page optimization for stronger visibility.</li>
                            <li><i class="ti-check"></i>Conversion-focused keyword targeting and content strategy.</li>
                            <li><i class="ti-check"></i>Technical SEO for faster load times and mobile-first performance.</li>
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
                <h2 class="text-center">Ecommerce SEO Services We Offer</h2>
            </div>
            <div class="service-wpr-2 grid-4">
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/store_setup_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>01</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Store Setup & SEO Foundation</h5>
                        <p>
                           Build a strong organic base for your ecommerce website with optimized product data, structured architecture, and clean technical SEO.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/product_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>02</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Product Visibility Optimization</h5>
                        <p>
                           Craft high-performing product pages through keyword-rich content, optimized images, and metadata designed to boost search rankings.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                           <img src="{{ asset('public/frontend/assets/img/vector/categort_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>03</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Category Structure & Navigation SEO</h5>
                        <p>
                           Organize your online store with category-focused SEO that improves visibility, crawlability, and customer discovery.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                           <img src="{{ asset('public/frontend/assets/img/vector/mobile_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>04</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Mobile Performance Optimization</h5>
                        <p>
                           Deliver a smooth shopping experience on all devices through mobile SEO, fast load times, and compliance with Google’s Core Web Vitals.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/authority_link_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>05</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Authority & Link Growth Strategy</h5>
                        <p>
                           Strengthen your brand credibility with curated link-building campaigns from trusted, industry-relevant sources.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/plaform_migrationecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>06</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Platform Migration SEO Support</h5>
                        <p>
                            Safely transition your store to Shopify, WooCommerce, or Magento while preserving SEO equity and minimizing ranking loss.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                             <img src="{{ asset('public/frontend/assets/img/vector/competitor_insight_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>07</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Competitor Insights & Keyword Strategy</h5>
                        <p>
                           Analyze competitor trends, keyword gaps, and backlink profiles to uncover new growth opportunities in your market.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/seo_report_ecommerce.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>08</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">SEO Reporting & Conversion Analytics</h5>
                        <p>
                            Track performance with transparent analytics showing traffic gains, keyword movement, and ROI-driven outcomes.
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
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-page-1.jpg') }}" alt="best ecommerce seo company">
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
                                FAQS
                            </span>
                            <h2 class="heading-1">
                               Frequently Asked <br /> Questions
                            </h2>
                            
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            What makes Techify Digital’s Ecommerce SEO different from other agencies?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                              Techify Digital focuses on data-driven and result-oriented SEO strategies designed specifically for ecommerce businesses. We optimize every element—from product pages to technical performance—to drive qualified traffic, higher rankings, and measurable sales growth across the U.S. market.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            How long does it take to see results from Ecommerce SEO?

                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                               Ecommerce SEO is a long-term growth strategy. Most clients start seeing visible improvements in keyword rankings and organic traffic within 3 to 6 months, depending on factors like website structure, competition, and content optimization level.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Do you provide SEO support for different ecommerce platforms?

                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                               Yes. Techify Digital offers SEO support for all major ecommerce platforms including Shopify, WooCommerce, and Magento. Our platform migration SEO services ensure your website transition is seamless while preserving your existing rankings and SEO equity.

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
