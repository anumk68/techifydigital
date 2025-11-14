@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

		<!-- Start Breadcrumb
		============================================= -->
		<div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/man-suit-writing-piece-paper-suitable-business-concepts_153912-71482.jpg')}})">
			<div class="container">
				<div class="site-breadcrumb-wpr">
					<h2 class="breadcrumb-title">Latest Blog</h2>
					<ul class="breadcrumb-menu clearfix">
						<li><a href="{{route('home')}}">Home</a></li>
						<li class="active">Latest Blog</li>
					</ul>
				</div>
			</div>
		</div>
        <!-- End Breadcrumb -->

      	<!-- Start Blog
		============================================= -->
		<div class="blog-area de-padding">
			<div class="container">
				<div class="row g-5">
					<div class="col-xl-8">
						<div class="blog-page-content pr-30">
							<div class="blog-page-wpr">
								<div class="blog-box blog-page-shadow">
									<div class="blog-pic">
										<img src="{{asset('public/frontend/assets/img/pictures/blog-page-1.jpg')}}" alt="no image">
									</div>
									<div class="blog-desc">
										<a href="{{route('blog-detail')}}">
											<h2 class="heading-2">Your supply chain focus</h2>
										</a>
										<p class="blog-text">
											Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit sequi, voluptates minus eos distinctio vero laudantium quaerat quod porro consequatur laborum culpa ratione. Magni porro labore cupiditate sapiente a sit?
												Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit sequi, voluptates minus eos distinctio vero laudantium quaerat quod porro consequatur laborum culpa ratione. Magni porro labore cupiditate sapiente a sit?
													Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit sequi, voluptates minus eos distinctio vero laudantium quaerat quod porro consequatur laborum culpa ratione. Magni porro labore cupiditate sapiente a sit?
										</p>
										<div class="blog-meta mb-30">
											<div class="blog-admin">
												<i class="ti-user"></i>
												<span>20 March, 2023</span>
											</div>
											<div class="blog-like-com">
												<div class="blog-like">
													<i class="ti-heart"></i>
													<span>101</span>
												</div>
												<div class="blog-com">
													<i class="ti-comment"></i>
													<span>288</span>
												</div>
											</div>
										</div>
										<div class="blog-btnb">
											<a href="{{route( 'blog-detail')}}" class="btn-1 btn-md">Read More</a>
										</div>
									</div>
								</div>

							</div>
							<div class="pagination">
								<span class="page-value current">1</span>
								<a class="page-value" href="#">2</a>
								<a class="next page-value" href="#">
									<i class="ti ti-arrow-right"></i>
								</a>
							</div>
						</div>
					</div>
					<div class="col-xl-4">
						<aside class="sidebar">
							<!-- Search-->
							<div class="widget search">
								<h5 class="work-title">Search</h5>
								<form class="search-form">
									<input type="text" class="input-style-2" placeholder="Search">
									<button class="btn-sub">
										<i class="icofont-search"></i>
									</button>
								</form>
							</div>
							<!-- Category -->

							<!-- Recent Post -->
							<div class="widget recent-post">
								<h5 class="work-title">Recent Post</h5>
								<div class="recent-post-single">
									<div class="recent-post-pic">
										<img src="{{asset('public/frontend/assets/img/pictures/post-4.png')}}" alt="thumb">
									</div>
									<div class="recent-post-bio">
										<span>
											<i class="icofont-ui-user"></i>
											12 Feb, 2023
										</span>
										<a href="{{route('blog-detail')}}">
											<h6>
												Learning transport is not difficult variety
											</h6>
										</a>
									</div>
								</div>
								<div class="recent-post-single">
									<div class="recent-post-pic">
										<img src="{{asset('public/frontend/assets/img/pictures/post-2.png')}}" alt="thumb">
									</div>
									<div class="recent-post-bio">
										<span>
											<i class="icofont-ui-user"></i>
											05 Jul, 2023
										</span>
										<a href="{{route('blog-detail')}}">
											<h6>
												Plane transport to the variety countries
											</h6>
										</a>
									</div>
								</div>
								<div class="recent-post-single">
									<div class="recent-post-pic">
										<img src="{{asset('public/frontend/assets/img/pictures/post-3.png')}}" alt="thumb">
									</div>
									<div class="recent-post-bio">
										<span>
											<i class="icofont-ui-user"></i>
											29 Aug, 2023
										</span>
										<a href="{{route('blog-detail')}}">
											<h6>
												Logistics planning from good to great
											</h6>
										</a>
									</div>
								</div>
							</div>
							<!-- Recent Post -->
							<div class="widget sidebar-tags">
								<h5 class="work-title">Tags</h5>
								<div class="tags">
									<a href="#" class="tags-link">Web Development</a>
									<a href="#" class="tags-link">wordpress</a>
									<a href="#" class="tags-link">Mobile Apps</a>
									<a href="#" class="tags-link">Admon Pannel</a>
									<a href="#" class="tags-link">HTML Css</a>
									<a href="#" class="tags-link">Laravels</a>
								</div>
							</div>
							<!-- Recent Subscribe -->
							<div class="widget subs bg-overlay hero-bg" style="background-image: url({{asset('public/frontend/assets/img/pictures/service-sidebar.jpg')}})">
								<h5 class="work-title">Newsletter</h5>
								<p class="subs-title">
									Give lady of they such they sure it. Me contained explained my education.
								</p>
								<div class="subs-sub">
									<div class="ipp">
										<input type="text" placeholder="Enter Your Email">
									</div>
									<button type="submit">Subscribe</button>
								</div>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</div>
		<!-- End Blog -->
@endsection
