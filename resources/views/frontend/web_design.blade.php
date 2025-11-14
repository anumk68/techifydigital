@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

		<!-- Start Breadcrumb
		============================================= -->
		<div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/man-busy-photographer-editing-home-office-concept_53876-36397.jpg')}})">
			<div class="container">
				<div class="site-breadcrumb-wpr">
					<h1 class="breadcrumb-title">Web Design</h1>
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
							<img src="{{asset('public/frontend/assets/img/pictures/side-view-people-working-together_23-2149546180.jpg')}}" class="about-1" alt="web design company usa">

						</div>
					</div>
					<div class="about-right pl-60">
						<span class="hero-sub-title mb-20">
							<span class="hero-line"></span>
							About us
						</span>
						<h2 class="heading-1 mb-20">
							Creative & Responsive Web Design Services in the USA
						</h2>
						<p>
							At Techify Digital, we specialize in delivering professional web design services that combine creativity with performance. Our expert designers craft responsive and visually appealing websites tailored to your business goals. From intuitive layouts to seamless navigation, we ensure your website not only looks stunning but also drives engagement and conversions. Build a lasting online impression with our custom web design solutions in the USA.

						</p>
						<p class="custom-text mb-30">
							OUR COMPANY PROVIDES HIGH-QUALITY WEB DESIGN SERVICES
						</p>
						<div class="about-opt mb-40">
							<ul class="about-opt-list">
								<li><i class="ti-check"></i>Modern & Responsive Website Design.</li>
								<li><i class="ti-check"></i>User-Friendly UI/UX Development.</li>
								<li><i class="ti-check"></i>Custom Business Website Solutions.</li>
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
					<h2 class="text-center">Our Services</h2>
				</div>
				<div class="service-wpr-2 grid-4">
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/responsive_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>01</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">Responsive Web Design</h3>
							<p>
								We design mobile-friendly, responsive websites that automatically adjust to any device, ensuring a smooth user experience across desktops, tablets, and smartphones.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/custom_website_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>02</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">Custom Website Development</h3>
							<p>
								Our team creates tailor-made websites built to match your brand identity and business goals, delivering unique, professional, and scalable solutions for long-term growth.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/ecommerce_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>03</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">E-Commerce Web Solutions</h3>
							<p>We build secure and scalable online stores with user-friendly layouts, payment integrations, and powerful features to boost sales and customer trust.
</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/ui_ux_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>04</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">UI/UX Design</h3>
							<p>We focus on crafting visually stunning interfaces that are intuitive, engaging, and user-friendly, ensuring your visitors enjoy a seamless browsing experience every time.
</p>
						</div>
					</div>
							<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/website_redesign_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>05</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">Website Redesign</h3>
							<p>Transform outdated or underperforming websites into modern, high-performing platforms that improve user engagement, functionality, and overall online presence.
</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								<img src="{{ asset('public/frontend/assets/img/vector/landing_page.svg') }}">
							</div>
							<div class="service-value-2">
								<span>06</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">Landing Page Design</h3>
							<p>Our high-converting landing pages are built to capture leads, boost conversions, and maximize the success of your marketing campaigns and sales promotions.
</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/website_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>07</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">Website Maintenance</h3>
							<p>We provide reliable website maintenance, including updates, backups, monitoring, and security checks, ensuring your site remains safe, fast, and functional.
</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/cms_design.svg') }}">
							</div>
							<div class="service-value-2">
								<span>08</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h3 class="heading-4">CMS Development</h3>
							<p>We develop flexible, easy-to-manage content management systems like WordPress and Shopify, empowering you to update and control your site effortlessly.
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
									<img src="{{asset('public/frontend/assets/img/pictures/blog-page-1.jpg')}}" alt="responsive website design services">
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
									Frequently Asked  Question
								</h2>
								
								<div class="accordion" id="accordionExample">
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingOne">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
												Q1. How long does it take to design a website?

											</button>
										</h2>
										<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													The timeline depends on project size and complexity. On average, a website takes 2–6 weeks to design and launch, ensuring every detail is polished for the best performance.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingTwo">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												Q2. Will my website be mobile-friendly?
											</button>
										</h2>
										<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
											<div class="accordion-body">
												<p class="mb-0">
													Yes, every website we create is fully responsive. It will automatically adjust to desktops, tablets, and smartphones, offering a seamless browsing experience for all users.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingThree">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
											Q3. Do you provide ongoing website maintenance?
											</button>
										</h2>
										<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													Yes, we offer reliable maintenance services that include updates, backups, monitoring, and security checks to ensure your website always runs smoothly and securely online.
												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingFour">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
											Q4. Can I update the website myself?
											</button>
										</h2>
										<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
												Yes, we provide CMS-based websites like WordPress and Shopify, which give you complete control to edit, update, and manage your website content easily, anytime you want.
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
