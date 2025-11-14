@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

		<!-- Start Breadcrumb
		============================================= -->
		<div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/ppc_banner_mainnn.jpg')}})">
			<div class="container">
				<div class="site-breadcrumb-wpr">
					<h1 class="breadcrumb-title">PPC Service</h1>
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
						<img src="{{asset('public/frontend/assets/img/pictures/ppc_website_about.jpg')}}" class="about-1" alt="social media marketing agency usa">
						</div>
					</div>
					<div class="about-right pl-60">
						<span class="hero-sub-title mb-20">
							<span class="hero-line"></span>
							PPC SERVICES
						</span>
						<h2 class="heading-1 mb-20">
							Affordable PPC Services in the USA
						</h2>
						<p>
							At Techify Digital, we specialize in creating strategic PPC campaigns that drive instant results. Our certified PPC experts optimize Google Ads, Bing Ads, and social media campaigns to ensure maximum ROI. We focus on targeted keyword selection, ad optimization, and performance tracking to help you reach the right audience at the right time.

						</p>
						<p class="custom-text mb-30">
							We provide top-quality digital solutions to grow your business:
						</p>
						<div class="about-opt mb-40">
							<ul class="about-opt-list">
								<li><i class="ti-check"></i>Understanding client goals.</li>
								<li><i class="ti-check"></i>Market research & competitor analysis</li>
								<li><i class="ti-check"></i>Strategic campaign planning</li>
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
								 <img src="{{ asset('public/frontend/assets/img/vector/target_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>01</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Targeted PPC Campaigns</h5>
							<p>
								Reach the right audience with precision-targeted campaigns on Google Ads, Bing, and social media platforms.
							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/key_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>02</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Keyword Research & Analysis</h5>
							<p>
								Identify high-performing keywords to attract quality traffic and maximize ROI.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
						 <img src="{{ asset('public/frontend/assets/img/vector/add_creation_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>03</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4"> Add Creation & Optimization</h5>
							<p>
								Craft compelling ad copy and visuals that capture attention and drive clicks.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/landing_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>04</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Landing Page Optimization</h5>
							<p>
								Design and optimize landing pages to improve conversions and campaign performance.

							</p>
						</div>
					</div>
							<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
							 <img src="{{ asset('public/frontend/assets/img/vector/budget_managemnt_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>05</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Budget Management</h5>
							<p>
								Allocate and manage your ad budget effectively to get the best return on investment.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/competitior_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>06</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Competitor Analysis</h5>
							<p>
								Monitor and analyze competitors’ campaigns to stay ahead in your industry.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
							 <img src="{{ asset('public/frontend/assets/img/vector/performance_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>07</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Performance Tracking & Reporting
</h5>
							<p>
								Measure KPIs like CTR, CPC, and conversions with detailed, easy-to-understand reports.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/remarketing_ppc.svg') }}">
							</div>
							<div class="service-value-2">
								<span>08</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Remarketing Campaigns</h5>
							<p>
								Re-engage previous visitors with targeted ads to increase conversions and brand recall.
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Service -->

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
				<!-- Start Faq
		============================================= -->
		<div class="faq-area bg pos-rel des-padding">
			<div class="container">
				<div class="faq-wpr">
					<div class="row align-items-center">
						<div class="col-xl-6">
							<div class="faq-pics">
									<img src="{{asset('public/frontend/assets/img/pictures/blog-page-1.jpg')}}" alt="google ads management company">
								</div>
						</div>
						<div class="col-xl-6">
							<div class="course-accordion">
								<span class="hero-sub-title  mb-20">
									<span class="hero-line"></span>
									FAQS
								</span>
								<h2 class="heading-1">
									 PPC Services
								</h2>
								
								<div class="accordion" id="accordionExample">
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingOne">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
												How do I get started with PPC at TechifyDigital.online?
											</button>
										</h2>
										<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													Simply share your business goals with us, and our team will design and launch a customized PPC campaign to drive results quickly.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingTwo">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												How much do PPC services cost?
											</button>
										</h2>
										<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
											<div class="accordion-body">
												<p class="mb-0">
													Our pricing is flexible and tailored to your objectives, ad platforms, and budget, ensuring every dollar delivers maximum value.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingThree">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
											When will I start seeing results from PPC?
											</button>
										</h2>
										<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													 Most campaigns begin generating traffic and leads within a few weeks, though timelines may vary depending on industry and competition.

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
