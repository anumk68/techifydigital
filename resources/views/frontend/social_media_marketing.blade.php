@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

		<!-- Start Breadcrumb
		============================================= -->
		<div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/contemporary-urban-portrait-woman-texting-smartphone_1254878-97844.jpg')}})">
			<div class="container">
				<div class="site-breadcrumb-wpr">
					<h1 class="breadcrumb-title">Social Media Marketing</h1>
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
							<img src="{{asset('public/frontend/assets/img/pictures/group-people-are-sitting-around-table-with-wall-social-media-it_712444-5366.jpg')}}" class="about-1" alt="social media marketing agency usa">

						</div>
					</div>
					<div class="about-right pl-60">
						<span class="hero-sub-title mb-20">
							<span class="hero-line"></span>
						Social Media Marketing

						</span>
						<h2 class="heading-1 mb-20">
							Professional Social Media Marketing Services in the USA

						</h2>
						<p>
						At Techify Digital, we help businesses strengthen their online presence through effective social media marketing. Our expert team crafts customized strategies for platforms like Facebook, Instagram, LinkedIn, and Twitter to increase engagement, attract followers, and drive real business growth. Partner with us to turn your social media into a powerful marketing tool.

						</p>
						<p class="custom-text mb-30">
						Our Company Provides High-Quality Social Media Marketing Solutions

						</p>
						<div class="about-opt mb-40">
							<ul class="about-opt-list">
								<li><i class="ti-check"></i>Building Strong Social Media Strategies
</li>
								<li><i class="ti-check"></i>Content Creation & Management
</li>
								<li><i class="ti-check"></i>Targeted Advertising Campaigns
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
					<h2 class="text-center">Our Services</h2>
				</div>
				<div class="service-wpr-2 grid-4">
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/social_media_stretegy_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>01</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Social Media Strategy Development
</h5>
							<p>
								We create custom-tailored social media strategies that align with your business goals and help you engage with your target audience effectively.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/content_creation_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>02</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Content Creation & Curation
</h5>
							<p>
							Our team crafts engaging and relevant content that resonates with your audience, from visually stunning posts to informative videos and stories.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/social_media_campign_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>03</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4"> Social Media Campaign Management
</h5>
							<p>
								We handle everything from setting up and managing paid ads to organic campaigns, ensuring your business reaches the right audience at the right time.


							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/community_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>04</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4"> Community Engagement & Management
</h5>
							<p>
								We engage with your community by responding to comments and messages and by initiating conversations, which helps foster long-term relationships with your followers.

							</p>
						</div>
					</div>
							<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/social_media_stretegy_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>05</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Social Media Analytics & Reporting
</h5>
							<p>
							We track the performance of your campaigns, providing detailed reports and insights to help you understand what's working and what needs improvement.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/brand_repu_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>06</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4"> Brand Reputation Management
</h5>
							<p>
								We help manage and improve your brand's online reputation by addressing customer feedback, reviews, and mentions on social media.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/influencer_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>07</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4"> Influencer Marketing
</h5>
							<p>
								We partner with influencers who share your brand's values to boost visibility, credibility, and drive conversions.

							</p>
						</div>
					</div>
					<div class="service-box-2">
						<div class="service-up-2">
							<div class="service-icon-2">
								 <img src="{{ asset('public/frontend/assets/img/vector/social_media_smm.svg') }}">
							</div>
							<div class="service-value-2">
								<span>04</span>
							</div>
						</div>
						<div class="service-desc-2">
								<h5 class="heading-4">Social Media Advertising
</h5>
							<p>
								We create and optimize paid social media campaigns that drive traffic, generate leads, and boost sales through targeted ads across platforms.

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
									<img src="{{asset('public/frontend/assets/img/pictures/blog-page-1.jpg')}}" alt="social media management services">
								</div>
						</div>
						<div class="col-xl-6">
							<div class="course-accordion">
								<span class="hero-sub-title  mb-20">
									<span class="hero-line"></span>
									FAQS
								</span>
								<h2 class="heading-1">
									Frequently Asked Questions
								</h2>
								<p class="mb-30">
									 
								</p>
								<div class="accordion" id="accordionExample">
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingOne">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
											
1. How much will Social Media Marketing cost for my business?

											</button>
										</h2>
										<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													The cost of social media marketing depends on the services you need, the platforms you want to target, and the goals you're aiming to achieve. Contact us for a personalized quote based on your business needs.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingTwo">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
											2. How long does it take to see results from Social Media Marketing?

											</button>
										</h2>
										<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
											<div class="accordion-body">
												<p class="mb-0">
													Results vary based on the strategy and platforms used. Typically, you can start seeing significant results within 3 to 6 months. We continuously monitor and optimize your campaigns to improve performance.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingThree">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
											3. How do I choose the right social media platforms for my business?

											</button>
										</h2>
										<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
													Choosing the right platform depends on your target audience and business objectives. We will help identify the best platforms—such as Instagram, Facebook, Twitter, or LinkedIn—that align with your goals and customer base.

												</p>
											</div>
										</div>
									</div>
									<div class="accordion-item">
										<h2 class="accordion-header" id="headingThree">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
										4. What types of content will you create for my social media?


											</button>
										</h2>
										<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
											<div class="accordion-body">
												<p class="mb-0">
						We offer a wide range of content, including engaging posts, videos, infographics, stories, and more. All content is tailored to resonate with your audience and enhance brand awareness.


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
