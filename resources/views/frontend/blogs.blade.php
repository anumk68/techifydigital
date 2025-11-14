@extends('frontend.layouts.app')
@section('title', $title)
@section('meta_description', $desc)
@section('meta_keywords', $key)
@section('content')

		<!-- Start Breadcrumb
		============================================= -->
		<div class="site-breadcrumb" style="background: url({{asset('public/frontend/assets/img/pictures/top-view-person-working-laptop-wooden-desk-with-notebook-coffee_1002851-2420.jpg')}})">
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
				<div class="blog-wpr grid-3">
					<div class="blog-box">
						<div class="blog-pic">
							<img src="{{asset('public/frontend/assets/img/pictures/blog-1.jpg')}}" alt="no image">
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
							<img src="{{asset('public/frontend/assets/img/pictures/blog-2.jpg')}}" alt="no image">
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
							<img src="{{asset('public/frontend/assets/img/pictures/blog-3.jpg')}}" alt="no image">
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
							<div class="blog-box">
						<div class="blog-pic">
							<img src="{{asset('public/frontend/assets/img/pictures/blog-1.jpg')}}" alt="no image">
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
							<img src="{{asset('public/frontend/assets/img/pictures/blog-2.jpg')}}" alt="no image">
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
							<img src="{{asset('public/frontend/assets/img/pictures/blog-3.jpg')}}" alt="no image">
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
