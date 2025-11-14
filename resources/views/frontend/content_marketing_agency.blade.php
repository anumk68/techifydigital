@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

    <!-- Start Breadcrumb
              ============================================= -->
    <div class="site-breadcrumb" style="background: url({{ asset('public/frontend/assets/img/pictures/man-sitting-working-laptop-grayscale_53876-144321.jpg') }})">
        <div class="container">
            <div class="site-breadcrumb-wpr">
                <h1 class="breadcrumb-title">Content Marketing Agecny</h1>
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
                        <img src="{{ asset('public/frontend/assets/img/pictures/worktable-with-paper-crayons_1134-246.jpg') }}" class="about-1"
                            alt="content marketing services usa">

                    </div>
                </div>
                <div class="about-right pl-60">
                    <span class="hero-sub-title mb-20">
                        <span class="hero-line"></span>
                        About us
                    </span>
                    <h2 class="heading-1 mb-20">
                        Affordable Content Marketing Services in the USA
                    </h2>
                    <p>
                        At Techify Digital, we specialize in providing affordable content marketing services that help brands grow through high-quality, SEO-driven content. Our experts craft blogs, website copy, articles, and digital assets designed to increase engagement and search visibility. With our proven strategies, your business can attract the right audience, improve brand credibility, and achieve sustainable online growth.
                    </p>
                    <p class="custom-text mb-30">
                        We Turn Content Into Business Value

                    </p>
                    <div class="about-opt mb-40">
                        <ul class="about-opt-list">
                            <li><i class="ti-check"></i>We Turn Content Into Business Value
                            </li>
                            <li><i class="ti-check"></i>Researching Audience Insights & Market Trends
                            </li>
                            <li><i class="ti-check"></i>Delivering Performance-Focused Campaigns
                            </li>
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
                <h2 class="text-center">Strategic Content Services for Business Growth</h2>
            </div>
            <div class="service-wpr-2 grid-4">
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/content_strategy_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>01</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Content Strategy Development</h5>
                        <p>
                            We create structured strategies built on audience insights, helping brands communicate with
                            purpose and consistency across all digital channels.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                          <img src="{{ asset('public/frontend/assets/img/vector/seo_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>02</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">SEO Content Writing</h5>
                        <p>
                            Our writers craft search-optimized content that ranks naturally and attracts the right audience
                            while maintaining your brand voice.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/blog_article_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>03</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Blog and Article Creation</h5>
                        <p>
                            Engaging, research-based blogs that position your business as a trusted source of information
                            and thought leadership.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/social_media_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>04</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Social Media Content</h5>
                        <p>
                            Build stronger connections through creative, goal-oriented social media posts that inspire
                            engagement and brand growth.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/website_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>05</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Website Copywriting</h5>
                        <p>
                            Clear, persuasive, and user-focused web copy that strengthens your brand message and guides
                            visitors toward action.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/email_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>06</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Email Marketing Content</h5>
                        <p>
                            Compelling newsletters and email campaigns designed to nurture relationships and drive
                            measurable results.

                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                           <img src="{{ asset('public/frontend/assets/img/vector/video_visual_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>07</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Video and Visual Content</h5>
                        <p>
                            Story-driven video scripts, captions, and visuals that communicate ideas effectively and keep
                            audiences engaged.
                        </p>
                    </div>
                </div>
                <div class="service-box-2">
                    <div class="service-up-2">
                        <div class="service-icon-2">
                            <img src="{{ asset('public/frontend/assets/img/vector/content_perform_content.svg') }}">
                        </div>
                        <div class="service-value-2">
                            <span>04</span>
                        </div>
                    </div>
                    <div class="service-desc-2">
                        <h5 class="heading-4">Content Performance Analysis</h5>
                        <p>
                            We measure impact through detailed analytics, identifying what drives engagement and improving
                            future content performance.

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
                            <img src="{{ asset('public/frontend/assets/img/pictures/blog-page-1.jpg') }}" alt="best content marketing agency">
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
                                Frequently Asked Questions
                            </h2>

                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            What does Techify Digital offer in content marketing?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                We create data-driven, story-focused content that builds brand trust and
                                                drives measurable results.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            Do you provide SEO content writing services?

                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                Yes, we craft search-optimized content that improves visibility while
                                                maintaining your brand voice.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            What types of content do you create?

                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                We offer blogs, social media posts, website copy, email campaigns, videos,
                                                and performance reports.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            How do you measure content performance?


                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="mb-0">
                                                We track engagement and analytics to refine strategies and enhance future
                                                content results.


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
