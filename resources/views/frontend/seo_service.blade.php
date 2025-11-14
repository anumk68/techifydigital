@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

		<!-- Start Breadcrumb
		============================================= -->
		<div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/graphic-design-poster-with-omar-that-says-welcome-monetization-hacking_1031917-29392.jpg
		')}})">
			<div class="container">
				<div class="site-breadcrumb-wpr">
					<h1 class="breadcrumb-title">Seo Service</h1>
					<ul class="breadcrumb-menu clearfix">
						<li><a href="index.html">Home</a></li>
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
							<img src="{{asset('public/frontend/assets/img/pictures/seo_abouttt.jpg')}}" class="about-1" alt="social media marketing agency usa">


						</div>
					</div>
					<div class="about-right pl-60">
						<span class="hero-sub-title mb-20">
							<span class="hero-line"></span>
							SEO SERVICES
						</span>
						<h2 class="heading-1 mb-20">
							Affordable SEO Services in the USA

						</h2>
						<p>
							At Techify Digital, we deliver affordable and effective SEO services that enhance your website’s visibility, attract targeted audiences, and convert visitors into loyal customers. Our SEO experts use proven techniques to achieve measurable growth and long-term results.

						</p>
						<p class="custom-text mb-30">
							Why Choose Our SEO Services:

						</p>
						<div class="about-opt mb-40">
							<ul class="about-opt-list">
								<li><i class="ti-check"></i>Improve your website’s search engine rankings and visibility.</li>
								<li><i class="ti-check"></i>Drive more organic traffic and potential customers.</li>
								<li><i class="ti-check"></i>Tailored SEO strategies to fit your business goals.</li>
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
							 <img src="{{ asset('public/frontend/assets/img/vector/keyword_reseearch.svg') }}">
							</div>
							<div class="service-value-2">
								<span>01</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Keyword Research & Analysis</h5>
							<p>
								 Identify the most effective keywords to target your audience and improve search engine rankings.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/on_page_seo.svg') }}">
							</div>
							<div class="service-value-2">
								<span>02</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">On-Page SEO</h5>
							<p>
								 Optimize website content, meta tags, headings, and images for better visibility and user experience.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/off_page_seo.svg') }}">
							</div>
							<div class="service-value-2">
								<span>03</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Off-Page SEO & Link Building</h5>
							<p>
								 Build high-quality backlinks to boost website authority and search engine rankings.


							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/technical_seo.svg') }}">
							</div>
							<div class="service-value-2">
								<span>04</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Technical SEO</h5>
							<p>
                            Improve website speed, mobile-friendliness, crawlability, and indexation to enhance performance.							</p>
						</div>
					</div>
							<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/local_so_ser.svg') }}">
							</div>
							<div class="service-value-2">
								<span>05</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Local SEO</h5>
							<p>
								Optimize your website and Google Business Profile to attract more local customers.
							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
							 <img src="{{ asset('public/frontend/assets/img/vector/ecommerce_seo_seo.svg') }}">
							</div>
							<div class="service-value-2">
								<span>06</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">E-commerce SEO</h5>
							<p>
								Optimize product pages, category pages, and site structure to increase online sales.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
							 <img src="{{ asset('public/frontend/assets/img/vector/content_creation_optimization.svg') }}">
							</div>
							<div class="service-value-2">
								<span>07</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Content Creation & Optimization</h5>
							<p>
								Create SEO-friendly content, blogs, and landing pages that engage users and rank higher.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
							 <img src="{{ asset('public/frontend/assets/img/vector/seo_audit.svg') }}">
							</div>
							<div class="service-value-2">
								<span>08</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">SEO Audits & Reporting</h5>
							<p>
								 Analyze your website’s performance, identify issues, and provide actionable SEO recommendations.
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
									<img src="{{asset('public/frontend/assets/img/pictures/blog-page-1.jpg')}}" alt="affordable seo services">
								</div>
						</div>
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
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
												How can TechifyDigital.online help grow my business online?
											</button>
										</h2>
										<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													We create tailored SEO and digital marketing strategies to increase website traffic, generate leads, and boost online visibility.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingTwo">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												What other digital marketing services do you provide?

											</button>
										</h2>
										<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
											<div class="accordion-body">
												<p class="mb-0">
													We offer social media marketing, PPC campaigns, content marketing, email marketing, and website optimization to enhance your online presence.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingThree">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
											How is a custom SEO strategy created for my business?

											</button>
										</h2>
										<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													Our team analyzes your industry, competitors, and website to design a strategy that aligns with your specific business goals.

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
