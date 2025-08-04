<?php include './assets/layout/header.php' ?>


<!-- Slider One -->
<section class="slider-one">
	<div class="main-slider swiper-container">
		<div class="swiper-wrapper">

			<!-- Slide -->
			<div class="swiper-slide">
				<div class="slider-one_image-layer" style="background-image:url(./assets/images/main-slider/1.jpg)"></div>
				<div class="slider-one_pattern" style="background-image:url(assets/images/main-slider/vector-1.png)"></div>
				<div class="auto-container">
					<!-- Content Column -->
					<div class="slider-one_content">
						<div class="slider-one_content-inner">
							<!-- <div class="slider-one_title">unleash digital potential</div> -->
							<h1 class="slider-one_heading">Start your<span>Entrepreneurial journey</span> with Aanoor</h1>
							<div class="slider-one_arrow" style="background-image:url(assets/images/main-slider/vector-2.png)"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- Slide -->
			<div class="swiper-slide">
				<div class="slider-one_image-layer" style="background-image:url(assets/images/main-slider/2.jpg)"></div>
				<div class="slider-one_pattern" style="background-image:url(assets/images/main-slider/vector-1.png)"></div>
				<div class="auto-container">
					<!-- Content Column -->
					<div class="slider-one_content">
						<div class="slider-one_content-inner">
							<!-- <div class="slider-one_title">unleash digital potential</div> -->
							<h1 class="slider-one_heading">Delivering tech <span>solutions</span> for your startups</h1>
							<!-- <div class="slider-one_button d-flex align-items-center flex-wrap">
									<a href="about.html" class="theme-btn btn-style-two">
										<span class="btn-wrap">
											<span class="text-one">Work With Us</span>
											<span class="text-two">Work With Us</span>
										</span>
									</a>
									<div class="slider-one_video">
										<a href="https://www.youtube.com/watch?v=kxPCFljwJws" class="lightbox-video play-box"><span class="fa fa-play"></span></a>
									</div>
								</div> -->
							<div class="slider-one_arrow" style="background-image:url(assets/images/main-slider/vector-2.png)"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- Slide -->
			<div class="swiper-slide">
				<div class="slider-one_image-layer" style="background-image:url(assets/images/main-slider/3.jpg)"></div>
				<div class="slider-one_pattern" style="background-image:url(assets/images/main-slider/vector-1.png)"></div>
				<div class="auto-container">
					<!-- Content Column -->
					<div class="slider-one_content">
						<div class="slider-one_content-inner">
							<!-- <div class="slider-one_title">unleash digital potential</div> -->
							<h1 class="slider-one_heading">Delivering tech <span>solutions</span> for your startups</h1>

							<div class="slider-one_arrow" style="background-image:url(assets/images/main-slider/vector-2.png)"></div>
						</div>
					</div>
				</div>
			</div>

		</div>

		<!-- If we need pagination -->
		<div class="slider-one_pagination"></div>

	</div>
	<!-- Slider One Socials -->
	<div class="slider-one_socials">
		<a href="https://www.facebook.com/people/Aakash-Associates/61573688305944/?_rdr">facebook</a>
		<a href="https://www.instagram.com/aakash.associates/">instagram</a>
	</div>

	<!-- Slider One Options -->
	<div class="slider-one_options">
		<div class="button">
			<a class="service-btn" href="service.html">More Services <i class="fa-arrow-right"></i></a>
		</div>
		<script
			src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.3.0/dist/dotlottie-wc.js"
			type="module"></script>
		<div class="slider-one_authors">
			<span style="width:17rem;">
				<dotlottie-wc src="https://lottie.host/030b69e5-b85c-4a18-ac66-92f742e9d722/KUpaFufWIn.lottie" autoplay loop></dotlottie-wc>
			</span>
			<!-- <ul>
				<li></li>
				<li><img src="assets/images/main-slider/author-2.png" alt="" /></li>
				<li><img src="assets/images/main-slider/author-3.png" alt="" /></li>
				<li><img src="assets/images/main-slider/author-4.png" alt="" /></li>
			</ul> -->
			<!-- <div class="slider-one_reviews">
				25k+ <br> <span>Clients Review</span>
			</div> -->
		</div>
	</div>
	<!-- End Slider One Options -->

</section>
<!-- End Main Slider Section -->
<script>
  var swiper = new Swiper(".main-slider", {
    loop: true,
    autoplay: {
      delay: 4000,
    },
    pagination: {
      el: ".slider-one_pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    }
  });
</script>


<!-- Clients One -->
<section class="clients-one mt-2">
	<div class="auto-container">
		<div class="inner-container">
			<div class="row clearfix">
				<!-- Column -->
				<div class="column col-lg-12 col-md-12 col-sm-12">
					<div class="clients-one_title">
						A startup centre is a dedicated hub designed to support aspiring entrepreneurs and early-stage businesses.
						These centres provide a range of essential services, including expert business mentorship,
						networking platforms, access to investors and funding, and strategic growth guidance.
						Whether you're launching your first idea or scaling an existing venture,
						startup centres offer the resources and community needed to succeed in a competitive business environment.</div>
				</div>
				<!-- Column -->
				<!-- <div class="column col-lg-9 col-md-12 col-sm-12">
						<div class="clients-one_slider swiper-container">
							<div class="swiper-wrapper">
								
								<div class="swiper-slide">
									<div class="client-image">
										<a href="#"><img src="assets/images/clients/1.png" alt="" /></a>
									</div>
								</div>

								<div class="swiper-slide">
									<div class="client-image">
										<a href="#"><img src="assets/images/clients/2.png" alt="" /></a>
									</div>
								</div>

								<div class="swiper-slide">
									<div class="client-image">
										<a href="#"><img src="assets/images/clients/3.png" alt="" /></a>
									</div>
								</div>

								<div class="swiper-slide">
									<div class="client-image">
										<a href="#"><img src="assets/images/clients/4.png" alt="" /></a>
									</div>
								</div>

								<div class="swiper-slide">
									<div class="client-image">
										<a href="#"><img src="assets/images/clients/3.png" alt="" /></a>
									</div>
								</div>

							</div>

						</div>
					</div> -->
			</div>
		</div>
	</div>
</section>
<!-- End Clients One -->

<!-- Our Services One -->
<section class="process-one">
	<div class="auto-container">
		<!-- Sec Title -->
		<div class="sec-title">
			<div class="sec-title_title">
				Our Services
				<div class="sec-title_dots">
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<h2 class="sec-title_heading">Your Statutory <br> Registration and <br> Compliance Partner</h2>
		</div>
		<div class="row clearfix">

			<!-- Step Block One -->
			<div class="step-block_one col-xl-3 col-lg-6 col-md-6 col-sm-12">
				<div class="step-block_one-inner">
					<div class="step-block_one-bg" style="background-image:url(assets/images/background/pattern-5.png)"></div>
					<div class="step-block_one-number"><span>01</span></div>
					<h4 class="step-block_one-heading">Startup Centre</h4>
					<div class="step-block_one-text">11 Services available</div>
				</div>
			</div>

			<!-- Step Block One -->
			<div class="step-block_one col-xl-3 col-lg-6 col-md-6 col-sm-12">
				<div class="step-block_one-inner">
					<div class="step-block_one-bg" style="background-image:url(assets/images/background/pattern-5.png)"></div>
					<div class="step-block_one-number"><span>02</span></div>
					<h4 class="step-block_one-heading">Intellectual Property</h4>
					<div class="step-block_one-text">7 Services available</div>
				</div>
			</div>

			<!-- Step Block One -->
			<div class="step-block_one col-xl-3 col-lg-6 col-md-6 col-sm-12">
				<div class="step-block_one-inner">
					<div class="step-block_one-bg" style="background-image:url(assets/images/background/pattern-5.png)"></div>
					<div class="step-block_one-number"><span>03</span>Step</div>
					<h4 class="step-block_one-heading">Registration & Liaison Works</h4>
					<div class="step-block_one-text">18 Services available</div>
				</div>
			</div>

			<!-- Step Block One -->
			<div class="step-block_one col-xl-3 col-lg-6 col-md-6 col-sm-12">
				<div class="step-block_one-inner">
					<div class="step-block_one-bg" style="background-image:url(assets/images/background/pattern-5.png)"></div>
					<div class="step-block_one-number"><span>04</span>Step</div>
					<h4 class="step-block_one-heading">Certification & SEC Audits</h4>
					<div class="step-block_one-text">7 Services available</div>
				</div>
			</div>

		</div>

		<!-- Process One Content -->
		<!-- <div class="process-one_content">
			<div class="process-one_button">
				<a href="about.html" class="theme-btn btn-style-three">
					<span class="btn-wrap">
						<span class="text-one">Get Started</span>
						<span class="text-two">Get Started</span>
					</span>
				</a>
			</div>
			<div class="process-one_content-text">There are many variations of passages of lorem free market to <br> available, but the majority have alteration in some form, by injected <br> humour, or randomised words.</div>
		</div> -->

	</div>
</section>
<!-- End Process One -->




<!-- About One -->

<!-- End About One -->

<!-- Marketing One -->
<section class="marketing-one">
	<div class="outer-container">
		<div class="animation_mode">
			<h1> Company Registration. &nbsp;</h1>
			<h1> Sole Proprietorship. &nbsp;</h1>
			<h1> Udyam/MSME Registration. &nbsp;</h1>
			<h1> Trust / NGO Registration. &nbsp;</h1>
			<!-- <h1> marketing. &nbsp;</h1>
			<h1> strategy. &nbsp;</h1> -->
		</div>
	</div>
</section>
<!-- End Marketing One -->

<!-- Achieve One -->
<section class="achieve-one">
	<div class="achieve-one_bg" style="background-image:url(assets/images/background/1.png)"></div>
	<div class="achieve-one_vector" style="background-image:url(assets/images/background/vector-1.png)"></div>
	<div class="achieve-one_vector-two" style="background-image:url(assets/images/background/vector-2.png)"></div>
	<div class="auto-container">
		<div class="sec-title title-anim light">
			<h2 class="sec-title_heading">We are Happy for Our <br> Achievement</h2>
		</div>

		<div class="achieve-one_counter">
			<div class="row g-0 clearfix">
				<!-- Counter One -->
				<div class="counter-one_column col-lg-4 col-md-6 col-sm-12">
					<div class="counter-one_inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="counter-one_text">Years Of Experience</div>
						<div class="counter-one_count"><span class="odometer" data-count="5"></span>+</div>
					</div>
				</div>
				<!-- Counter One -->
				<div class="counter-one_column col-lg-4 col-md-6 col-sm-12">
					<div class="counter-one_inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="counter-one_text">Service Accuracy</div>
						<div class="counter-one_count"><span class="odometer" data-count="100"></span>%</div>
					</div>
				</div>
				<!-- Counter One -->
				<div class="counter-one_column col-lg-4 col-md-6 col-sm-12">
					<div class="counter-one_inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="counter-one_text">Success Rate</div>
						<div class="counter-one_count"><span class="odometer" data-count="99.9"></span>%</div>
					</div>
				</div>
				<!-- Counter One -->
				<div class="counter-one_column col-lg-4 col-md-6 col-sm-12">
					<div class="counter-one_inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="counter-one_text">Team Members</div>
						<div class="counter-one_count"><span class="odometer" data-count="42"></span></div>
					</div>
				</div>
				<!-- Counter One -->
				<!-- Counter One -->
				<div class="counter-one_column col-lg-4 col-md-6 col-sm-12">
					<div class="counter-one_inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="counter-one_text">Satisfied Customers</div>
						<div class="counter-one_count"><span class="odometer" data-count="42"></span></div>
					</div>
				</div>
				<!-- Counter One -->
				<div class="counter-one_column col-lg-4 col-md-6 col-sm-12">
					<div class="counter-one_inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="counter-one_text">Satisfied Customers</div>
						<div class="counter-one_count"><span class="odometer" data-count="26"></span>K+</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</section>
<!-- End Achieve One -->
 <!-- Testimonils -->
  <section class="testimonial-two">
		<div class="testimonial-two_shadow" style="background-image:url(assets/images/background/pattern-25.png)"></div>
		<div class="auto-container">
			<!-- Sec Title -->
			<div class="sec-title">
				<div class="d-flex justify-content-between align-items-center flex-wrap">
					<div class="left-box">
						<div class="sec-title_title">
							CLIENT TESTIMONIALS
							<div class="sec-title_dots">
								<span></span>
								<span></span>
								<span></span>
							</div>
						</div>
						<h2 class="sec-title_heading">Expert strategies, <br> proven SEO Success</h2>
					</div>
					<div class="right-box">
						<div class="testimonial-two_arrows" style="background-image:url(assets/images/background/pattern-20.png)"></div>
						<div class="d-flex justify-content-between align-items-center flex-wrap">
							<div class="testimonial-one_talk d-flex align-items-center"><span class="up-down_animation" style="opacity: 1;"><div style="display: block; text-align: start; position: relative;"><div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(14, 14, 254);">L</div><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(18, 14, 253);">e</div><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(22, 14, 253);">t</div><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(27, 14, 252);">s</div></div> <div style="position:relative;display:inline-block;"><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(33, 14, 252);">T</div><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(39, 15, 251);">a</div><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(45, 15, 251);">l</div><div style="position: relative; display: inline-block; translate: none; rotate: none; scale: none; transform-origin: 50% 100%; transform: translate(0px, 0px); color: rgb(52, 15, 250);">k</div></div></div></span> <i><img src="assets/images/icons/hand-shake.png" alt=""></i></div>
							<!-- Button Box -->
							<div class="testimonial-two_button d-flex justify-content-end">
								<a href="contact.html" class="theme-btn btn-style-three">
									<span class="btn-wrap">
										<span class="text-one">Contact Us</span>
										<span class="text-two">Contact Us</span>
									</span>
								</a>
							</div>
						</div>
						<div class="sec-title_text">Collaborate Consulting exists to find the place where to being <br> seemingly disparate interests meet.</div>
					</div>
				</div>
			</div>
			<div class="row clearfix">
				
				<!-- Testimonial Two Rating Column -->
				<div class="testimonial-two_rating-column col-lg-4 col-md-4 col-sm-12">
					<div class="testimonial-two_rating-outer">
						<div class="testimonial-two_rating">4.9</div>
						<div class="testimonial-two_authors">
							<ul>
								<li><img src="assets/images/main-slider/author-1.png" alt=""></li>
								<li><img src="assets/images/main-slider/author-2.png" alt=""></li>
								<li><img src="assets/images/main-slider/author-3.png" alt=""></li>
								<li><img src="assets/images/main-slider/author-4.png" alt=""></li>
							</ul>
							<div class="testimonial-two_reviews">
								Our Client <br> (5k + Reviews)
							</div>
						</div>
						<h4 class="testimonial-two_title">Customer experiences that speak for themselves</h4>
						<!-- Button Box -->
						<div class="testimonial-two_title-button">
							<a href="testimonial.html" class="theme-btn btn-style-one">
								<span class="btn-wrap">
									<span class="text-one">Book Now</span>
									<span class="text-two">Book Now</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				
				<!-- Testimonial Two Rating Column -->
				<div class="testimonial-two_carousel-column col-lg-8 col-md-8 col-sm-12">
					<div class="testimonial-two_carousel-outer" style="background-image:url(assets/images/background/pattern-23.png)">
						<div class="testimonial-two_carousel swiper-container swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events">
							<div class="swiper-wrapper" id="swiper-wrapper-1e36b5f4b135cdd4" aria-live="off" style="transform: translate3d(-1504px, 0px, 0px); transition-duration: 0ms;"><div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-active" data-swiper-slide-index="2" role="group" aria-label="1 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-2.jpg" alt="">
												</div>
												Michel Markar
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div><div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-next" data-swiper-slide-index="3" role="group" aria-label="2 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two alternate">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-3.jpg" alt="">
												</div>
												Smith Gordon
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div>

								<!-- Slide -->
								<div class="swiper-slide" data-swiper-slide-index="0" role="group" aria-label="3 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-2.jpg" alt="">
												</div>
												Michel Markar
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div>
								
								<!-- Slide -->
								<div class="swiper-slide swiper-slide-prev" data-swiper-slide-index="1" role="group" aria-label="4 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two alternate">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-3.jpg" alt="">
												</div>
												Smith Gordon
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div>
								
								<!-- Slide -->
								<div class="swiper-slide swiper-slide-active" data-swiper-slide-index="2" role="group" aria-label="5 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-2.jpg" alt="">
												</div>
												Michel Markar
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div>
								
								<!-- Slide -->
								<div class="swiper-slide swiper-slide-next" data-swiper-slide-index="3" role="group" aria-label="6 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two alternate">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-3.jpg" alt="">
												</div>
												Smith Gordon
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div>
								
							<div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="0" role="group" aria-label="7 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-2.jpg" alt="">
												</div>
												Michel Markar
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div><div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-prev" data-swiper-slide-index="1" role="group" aria-label="8 / 8" style="width: 376px;">
									<!-- Testimonial Block Two -->
									<div class="testimonial-block_two alternate">
										<div class="testimonial-block_two-inner">
											<div class="testimonial-block_two-text">“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products &amp; affordable prices. I’m extremly satisfied!. ”</div>
											<div class="testimonial-block_two-author">
												<div class="testimonial-block_two-author_image">
													<img src="assets/images/resource/author-3.jpg" alt="">
												</div>
												Smith Gordon
												<span>CEO Archin Studio</span>
											</div>
											<div class="testimonial-block_two-rating">
												5.0 &nbsp;
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
												<span class="fa fa-star"></span>
											</div>
										</div>
									</div>
								</div></div>
							
							<!-- Slider One Arrows -->
							<div class="testimonial-two_arrow">
								<!-- If we need navigation buttons -->
								<div class="testimonial-two_carousel-prev fas fa-arrow-left fa-fw" tabindex="0" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-1e36b5f4b135cdd4"></div>
								<div class="testimonial-two_carousel-next fas fa-arrow-right fa-fw" tabindex="0" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-1e36b5f4b135cdd4"></div>
							</div>
							
						<span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
						
					</div>
				</div>
				
			</div>
		</div>
	</section>
 <!-- why us end -->
<?php include './assets/layout/footer.php' ?>