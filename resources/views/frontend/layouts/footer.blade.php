  </main>

  <!-- Start Footer
 ============================================= -->
  <footer class="footer overflow-hidden">
      <div class="footer-up de-padding dbr-top">
          <div class="container">

              <div class="row g-5">
                  <div class="col-xl-4 col-lg-6 col-md-6">
                      <div class="footer-widget about-us pr-60">
                          <div class="footer_logo">
                              <img src="{{ asset('public/frontend/assets/img/logo/Artboard 1Techify digital .png') }}" class="logo-scrolled"
                                  alt="thumb">
                          </div>
                          <p class="mb-0">
                           Techify provides expert SEO, PPC, web design, and development services, delivering customized solutions for online growth.

                          </p>
                          <ul class="footer-social">
                              <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                              <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                              <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                              <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                          </ul>
                      </div>
                  </div>
                  <div class="col-xl-2 col-lg-6 col-md-6">
                      <div class="footer-widget footer-link">
                          <ul class="footer-list">
                              <li>
                                  <a href="{{ route('seo-services') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      seo Services
                                  </a>
                              </li>
                              <li>
                                  <a href="{{ route('local-seo') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      Local Seo
                                  </a>
                              </li>
                              <li>
                                  <a href="{{ route('e-commerce-seo') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      Ecommerce Seo
                                  </a>
                              </li>
                              <li>
                                  <a href="{{ route('content-marketing-agency') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      Content Marketing Agency
                                  </a>
                              </li>
                          </ul>
                      </div>
                  </div>
                  <div class="col-xl-2 col-lg-6 col-md-6">
                      <div class="footer-widget footer-link">
                          <ul class="footer-list">
                              <li>
                                  <a href="{{ route('ppc-services') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      PPC
                                  </a>
                              </li>
                              <li>
                                  <a href="{{ route('social-media-marketing') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      social Media Marketing
                                  </a>
                              </li>
                              <li>
                                  <a href="{{ route('about-us') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      About Us
                                  </a>
                              </li>
                              <li>
                                  <a href="{{ route('contact') }}">
                                      <i class="fa-solid fa-chevron-right"></i>
                                      Contact
                                  </a>
                              </li>
                          </ul>
                      </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                      <div class="footer-widget pl-60">
                          <p class="mb-30">
                              Subscribe our newsletter to get our latest update &amp;
                              news
                          </p>
                          <div class="subscribe-area">
                              <form id="subscribe-form" action="{{ route('subscribe') }}" method="POST">
                                  @csrf
                                  <span class="btn-shape"></span>
                                  <input type="email" id="email" name="email" class="input-style-4"
                                      placeholder="Enter Email...">

                                  <button type="submit" class="btn-subs">
                                      <span class="btn-text"><i class="fa-solid fa-chevron-right"></i></span>
                                      <span class="btn-loader d-none"><i class="fa-solid fa-spinner fa-spin"></i></span>
                                  </button>
                              </form>
                              <span id="email-error" style="display:none; font-size:12px; margin-top:5px;"></span>

                          </div>
                      </div>

                  </div>
              </div>
          </div>
      </div>
      <div class="copyright py-5">
          <div class="container">
              <div class="copyright-element d-flex align-items-center justify-content-between">
                  <p class="mb-0"> 2025 Techifydigital.online . All Rights Reserved By Techifydigital</p>

                  <ul class="privacy_bottom">
                      <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                      <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
                      <li><a href="{{ route('terms-and-condition') }}">Terms & Conditions</a></li>
                  </ul>
              </div>
          </div>
      </div>
  </footer>
  <!-- End Footer -->

  <!-- Start Scroll top
 ============================================= -->
  <a href="#bdy" id="scrtop" class="smooth-menu"><i class="ti-arrow-up"></i></a>
  <!-- End Scroll top-->



  </body>

  </html>
