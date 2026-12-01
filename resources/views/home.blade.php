<?php
/*
echo  $value = base_convert('1000', 10, 36) . 'R';
echo "<br>";
echo  substr($value, -1);   // L or R
echo "<br>";
echo substr($value, 0, -1); // remove last char
echo "<br>";
echo  $id = base_convert(str_replace(['L','R'], '', $value), 36, 10);
*/
?>




  @if(request()->has('ref'))
      @php
        $ref = request('ref');
        $side = substr($ref, -1);
        $id = base_convert(substr($ref, 0, -1), 36, 10);
      @endphp
      <!--
          Referrer ID: {{ $id }}<br>
    Side: {{ $side }}
-->
  @endif


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Globexa Capital Ltd</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
  <!-- Fonts -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Feb 22 2025 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

  <style>
    /* Registration Password Eye Button */

#registration-info .input-group .form-control {
    border-right: 0;
}

#registration-info .input-group .btn {
    border-color: #dee2e6;
    background-color: #fff;
    color: #6c757d;
    min-width: 45px;
}

#registration-info .input-group .btn:hover {
    background-color: #f8f9fa;
    color: #003366;
}

#registration-info .input-group .btn:focus {
    box-shadow: none;
}

#registration-info .input-group .btn i {
    font-size: 18px;
}
    </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">Globexa Capital Ltd</h1>
      </a>

        <nav id="navmenu" class="navmenu">

            <ul>

                <li>
                    <a href="#hero" class="active">Home</a>
                </li>

                <li>
                    <a href="#about">About</a>
                </li>

                <li>
                    <a href="#services">Services</a>
                </li>

                <li>
                    <a href="#pricing">Values</a>
                </li>

                <li>
                    <a href="#photo-gallery">Photo Gallery</a>
                </li>

                <li>
                    <a href="#contact">Contact</a>
                </li>

            </ul>

            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

        </nav>
<!--
      <a id="login-btn" class="btn-getstarted" href="https://client.globexacapital.com">Login</a>
      <a id="registration-btn" class="btn-getstarted" href="#registration">Registration</a>
-->

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
            <h1>Building Trust Beyond Markets</h1>
            <p>Globexa Capital is a modern international business brand focused on global financial innovation, digital opportunities, travel services, real estate development, and e-commerce solutions.</p>


          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">

          <div class="d-flex flex-wrap gap-3 app-download-buttons">

 
          <!--
  <a href="globexacapital.apk" class="btn-app-download android-btn">
      <i class="bi bi-android2"></i>
      <span>
          <small>Download for</small>
          <strong>Android App</strong>
      </span>
  </a>

  <a href="#" class="btn-app-download ios-btn">
      <i class="bi bi-apple"></i>
      <span>
          <small>Download for</small>
          <strong>iOS App</strong>
      </span>
  </a>
-->

  <style>

    .app-download-buttons {
      margin-top: 10px;
    }

    .btn-app-download {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      min-width: 185px;
      padding: 12px 20px;
      border-radius: 10px;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.25);
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(8px);
      color: #fff;
    }

    .btn-app-download > i {
      font-size: 30px;
      line-height: 1;
    }

    .btn-app-download span {
      display: flex;
      flex-direction: column;
      text-align: left;
      line-height: 1.2;
    }

    .btn-app-download small {
      font-size: 11px;
      opacity: 0.75;
      margin-bottom: 3px;
    }

    .btn-app-download strong {
      font-size: 15px;
      font-weight: 600;
    }

    .android-btn:hover {
      background: #003366;
      border-color: #003366;
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 51, 102, 0.3);
    }

    .ios-btn:hover {
      background: #111;
      border-color: #111;
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    @media (max-width: 576px) {
      .app-download-buttons {
        width: 100%;
        flex-direction: column;
      }


      .btn-app-download {
          width: 100%;
          max-width: 220px;
      }


    }

  </style>

</div>
            <img src="{{ asset('assets/img/hero-img.png') }}" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

 

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>About Us</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <h1 class="sitename">OUR MISSION</h1>
            <p>
              To build a powerful international business ecosystem through innovation, trust, technology, and global opportunities.
            </p>
 
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <h1 class="sitename">OUR VISION</h1>
            <p>
                To become one of the most trusted global brands in finance, travel, real estate, and digital commerce.
             
            </p>
             <br><br>  <br>   <br><br>  <br>       <br><br>  <br>       <br><br>  <br>     
          </div>
        </div>

      </div>

    </section><!-- /About Section -->


    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
 
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

            <div class="col-xl-6 col-md-12 d-flex"
                data-aos="fade-up"
                data-aos-delay="100">

                <div class="service-item position-relative">

                    <div class="icon">
                        <i class="bi bi-bag-heart icon"></i>
                    </div>

                    <h4>
                        <a href="https://www.globexacapital.com"
                        class="stretched-link">
                            GLOBEXA FOOTWEAR   
                        </a>
                    </h4>

                    <p>
                        <strong>Step Into Style. Walk With Confidence.</strong>
                    </p>

                    <p>
                        <strong>
                            Globexa Footwear – Where Style Meets
                            Comfort and Quality.
                        </strong>
                    </p>

                    <p>
                        At Globexa Footwear, we believe that every step
                        tells a story. Our mission is to bring together
                        style, comfort, quality, and innovation to create
                        footwear that inspires confidence and complements
                        every lifestyle.
                    </p>

                    <p>
                        From elegant everyday footwear to modern fashion
                        collections, we aim to offer products that meet
                        the expectations of today's customers.
                        Our focus is on delivering stylish designs,
                        reliable quality, comfortable experiences,
                        and customer satisfaction.
                    </p>

                    <br>

                    <h5><strong>Our Vision</strong></h5>

                    <p>
                        To become a trusted and recognized footwear brand
                        in the global marketplace by offering innovative
                        designs, exceptional quality, and outstanding value.
                    </p>

                    <br>

                    <h5><strong>Our Mission</strong></h5>

                    <p>
                        To make quality footwear accessible to everyone
                        through creativity, customer-focused service,
                        continuous innovation, and a commitment to excellence.
                    </p>

                    <br>

                    <h5>
                        <strong>Why Choose Globexa Footwear?</strong>
                    </h5>

                    <ul>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>Premium &amp; Modern Designs</span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>Comfort for Every Step</span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>Quality You Can Trust</span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>Fashion for Men &amp; Women</span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>Customer Satisfaction</span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>Affordable Style &amp; Value</span>
                        </li>

                    </ul>

                    <br>

                    <h5>
                        <strong>
                            Walk Beyond Limits. Walk With Globexa.
                        </strong>
                    </h5>

                    <p>
                        Globexa Footwear is more than just footwear;
                        it's a commitment to style, confidence,
                        comfort, and a better walking experience.
                    </p>

                    <p>
                        <strong>
                            A Proud Brand of Globexa Capital Ltd.
                        </strong>
                    </p>

                    <p>
                        <i class="bi bi-globe"></i>
                        Website: www.globexacapital.com
                    </p>

                </div>

            </div>
            <!-- End Service Item -->

          <div class="col-xl-6 col-md-12 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-bounding-box-circles icon"></i></div>
              <h4><a href="" class="stretched-link">INTERNATIONAL TOUR & TRAVELS</a></h4>
              <p>Globexa Capital also works in international travel and tourism services, helping clients explore the world with comfort and confidence.
                <br><br>
                We aim to provide trusted travel support, international tour management, and professionaltravel solutions.
              </p>
              <br> 
                <ul>
 
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>International Tour Packages  </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Visa Assistance  </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Air Ticket Support  </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Business Travel Solutions </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Premium Travel Experience</span>
                    </li>
 
 
                </ul>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-6 col-md-12 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-calendar4-week icon"></i></div>
              <h4><a href="" class="stretched-link">REAL ESTATE SERVICES</a></h4>
              <p>Our Real Estate division focuses on premium property opportunities, smart investments, and trusted client relationships.
                <br><br>
                We work to create secure and profitable real estate solutions for future growth.
              </p>
               <br>
                <ul>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Property Investment  </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Land & Apartment Solutions  </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Commercial Projects   </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Smart Investment Planning  </span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Long-Term Asset Growth</span>
                    </li>
 
                </ul>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-6 col-md-12 d-flex" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-broadcast icon"></i></div>
              <h4><a href="" class="stretched-link">ONLINE SHOPPING & E-COMMERCE</a></h4>
              <p>Globexa Capital is building a modern e-commerce and online shopping platform designed to provide quality products and smooth digital experiences for customers worldwide.</p>
                             <br>
                <ul>
 

                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Trusted Online Shopping</span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Modern Digital Marketplace</span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Fast & Secure Service</span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>International Product Access</span>
                    </li>
                    <li><i class="bi bi-check2-circle"></i> 
                        <span>Customer Satisfaction</span>
                    </li>
                </ul>
 
                </ul>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->


    <!-- Pricing Section -->
    <section id="pricing" class="pricing section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Values</h2>
 
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="pricing-item featured">
              <h3>CORE VALUES</h3>
              <ul>
                <li><i class="bi bi-check"></i> <span>Trust & Transparency</span></li>
                <li><i class="bi bi-check"></i> <span>Innovation & Technology</span></li>
                <li><i class="bi bi-check"></i> <span>Global Connectivity</span></li>
                <li><i class="bi bi-check"></i> <span>Professional Service</span></li>
                <li><i class="bi bi-check"></i> <span>Client Success & Satisfaction</span></li>
              </ul>
            </div>
          </div><!-- End Pricing Item -->

          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="pricing-item featured">
              <h3>OFFICIAL BRAND SLOGANS</h3>
              <ul>
                <li><i class="bi bi-check"></i> <span>Global Vision, Unlimited Opportunities. </span></li>
                <li><i class="bi bi-check"></i> <span>Building Success Worldwide. </span></li>
                <li><i class="bi bi-check"></i> <span>Trade Travel  Invest Grow.</span></li>
                <li><i class="bi bi-check"></i> <span>Your Trusted International Partner. </span></li>
                <li><i class="bi bi-check"></i> <span>From Markets To The World.</span></li>
              </ul>
            </div>
          </div><!-- End Pricing Item -->
        </div>
      </div>

    </section><!-- /Pricing Section -->


    <!-- =======================================================
     Photo Gallery Section
    ======================================================== -->

    <section id="photo-gallery" class="gallery section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">

            <h2>Photo Gallery</h2>

            <p>
                Explore our latest activities, events and memorable moments.
            </p>

        </div>

        <div class="container">

            <div class="row gy-4">

                @forelse($galleryPhotos as $photo)

                    <div
                        class="col-lg-4 col-md-6"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($loop->index % 3) * 100 }}"
                    >

                        <div class="website-gallery-item">

                            <a
                                href="{{ asset('storage/' . ltrim($photo->image, '/')) }}"
                                class="glightbox"
                                data-gallery="globexa-gallery"
                                data-title="{{ $photo->title }}"
                                data-description="{{ $photo->description ?? '' }}"
                            >

                                <div class="website-gallery-image">

                                    <img
                                        src="{{ asset('storage/' . ltrim($photo->image, '/')) }}"
                                        alt="{{ $photo->title }}"
                                        class="img-fluid"
                                        loading="lazy"
                                    >

                                    <div class="website-gallery-overlay">

                                        <i class="bi bi-zoom-in"></i>

                                    </div>

                                </div>

                            </a>

                            <div class="website-gallery-info">

                                <h4>
                                    {{ $photo->title }}
                                </h4>

                                @if(!empty($photo->description))

                                    <p>
                                        {{ $photo->description }}
                                    </p>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="text-center py-5">

                            <i
                                class="bi bi-images"
                                style="font-size:50px;color:#6c757d;"
                            ></i>

                            <h4 class="mt-3">
                                No Photos Available
                            </h4>

                            <p class="text-muted">
                                Our photo gallery will be updated soon.
                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

    <!-- End Photo Gallery Section -->


    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p> </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Address</h3>
                  <p>Head Office Dhaka Uttara </p>
                </div>
              </div><!-- End Info Item -->
 <!--
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                   
                  <h3>Call Us</h3>
                  <p>+8801732955000</p>

                </div>
              </div> -->  <!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                    <!--
                  <h3>Email Us</h3>
                  <p>globexacapital@gmail.com</p>
-->
                </div>
              </div><!-- End Info Item -->

              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="col-lg-7">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Your Name</label>
                  <input type="text" name="name" id="name-field" class="form-control" required="">
                </div>

                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Your Email</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Subject</label>
                  <input type="text" class="form-control" name="subject" id="subject-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Message</label>
                  <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>

                  <button type="submit">Send Message</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->


    <!-- Registration Section -->
     <!--
    <section id="registration" class="contact section">

 
      <div class="container section-title" data-aos="fade-up">
        <h2>Registration</h2>
        <p> </p>
      </div> 

      <div id="registration-form" class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-6 col-12 mx-auto">

              <div id="registration-info" class=" info-wrap">
 
                  <div class="mb-3">
                    <label class="form-label">Provide your referance link</label>
                    <input type="text" class="form-control col-12" placeholder="Reference Link" name="ref" id="ref" value="">
                    <span style="display: none;" id="reference_link-error" class="text-danger">Reference link is required</span>
                  </div>

                  <div class="m-3 d-flex justify-content-center">
                      <button id='btnSubmitLink' type="button" onclick="submitLink()" class="btn btn-primary">Submit Link</button>
                  </div>
         
              </div>

          </div>
              
        </div>

      </div>
          <br><br><br><br><br> 
    </section> 

              -->
  </main>

  <footer id="footer" class="footer">



    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="d-flex align-items-center">
            <span class="sitename">Arsha</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Head Office </p>
            <p>Dhaka Uttara</p>
            <!--
            <p class="mt-3"><strong>Phone:</strong> <span>+8801732955000</span></p>
            <p><strong>Email:</strong> <span>globexacapital@gmail.com</span></p>
              -->
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Home</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">About us</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Services</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Values</a></li>
            <li>
                <i class="bi bi-chevron-right"></i>

                <a href="#photo-gallery">
                    Photo Gallery
                </a>
            </li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Globexa Footwear</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">International tour & travels</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Real estate services</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Online shopping & e-commerce</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-12">
          <h4>Follow Us</h4>
          <p>Cras fermentum odio eu feugiat lide par naso tierra videa magna derita/?ref=rsL#registration valies</p>
          <div class="social-links d-flex">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p><span><strong class="px-1 sitename">Copyright Globexa Capital © 2026 </strong></span><br> <span>Official International Business Brand</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> | <a href="https://bootstrapmade.com/tools/">DevTools</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
  <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <script>

    async function updateRegistration() {

        const otp =
            document.getElementById('otp').value.trim();

        const registrationToken =
            document.getElementById('registration_token').value;

        const errorElement =
            document.getElementById('otp-error');

        const button =
            document.getElementById('submitOtp');

        errorElement.style.display = 'none';

        if (!/^\d{6}$/.test(otp)) {
            errorElement.textContent =
                'Enter a valid 6-digit OTP.';
            errorElement.style.display = 'block';
            return;
        }

        button.disabled = true;
        button.textContent = 'Verifying...';

        try {

            const response = await axios.post(
                '/api/registration',
                {
                    registration_token: registrationToken,
                    otp: otp
                }
            );

            if (response.data.success) {

                document.getElementById(
                    'registration-info'
                ).innerHTML = `
                    <div class="alert alert-success">
                        Registration successful.
                        Please check your email.
                    </div>
                `;

                setTimeout(() => {
                    window.location.href = window.location.pathname;
                }, 3000);

            }

        } catch (error) {

            errorElement.textContent =
                error.response?.data?.message ||
                'OTP verification failed.';

            errorElement.style.display = 'block';

            button.disabled = false;
            button.textContent = 'Submit OTP';

        }
    }


    async function submitRegister() {

        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword =
            document.getElementById('confirm_password').value;

        const referral_id =
            document.getElementById('referral_id').value.trim();

        const referral_side =
            document.getElementById('referral_side').value.trim();

        const referral_code =
            document.getElementById('referral_code').value.trim();

        const button = document.getElementById('submitDetails');

        document.querySelectorAll('.text-danger').forEach(el => {
            el.style.display = 'none';
        });

        if (!name || !email || !phone || !password) {
            alert('Please complete all required fields.');
            return;
        }

        if (password.length < 8) {
            alert('Password must contain at least 8 characters.');
            return;
        }
        
        if (password !== confirmPassword) {
            const error =
                document.getElementById('confirm_password-error');

            error.textContent = 'Passwords do not match';
            error.style.display = 'block';
            return;
        }


        const turnstileToken =
            registrationTurnstileId !== null && window.turnstile
                ? turnstile.getResponse(registrationTurnstileId)
                : '';

        if (!turnstileToken) {
            const errorElement = document.getElementById('turnstile-error');

            if (errorElement) {
                errorElement.style.display = 'block';
            }

            alert('Please complete the security verification.');
            return false;
        }

        button.disabled = true;
        button.textContent = 'Sending OTP...';

        try {

            const response = await axios.post('/api/register', {
                name,
                email,
                phone,
                password,
                password_confirmation: confirmPassword,
                referral_id,
                referral_side,
                referral_code,
                turnstile_token: turnstileToken
            });

            const registrationToken =
                response.data.registration_token;

            if (!registrationToken) {
                throw new Error('Registration token missing.');
            }

            const container =
                document.getElementById('registration-info');

            container.replaceChildren();

            const message = document.createElement('div');
            message.className = 'alert alert-success';
            message.textContent =
                'OTP sent successfully! Please check your email.';

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.id = 'registration_token';
            tokenInput.value = registrationToken;

            const label = document.createElement('label');
            label.className = 'form-label';
            label.textContent = 'Provide your email OTP';

            const otpInput = document.createElement('input');
            otpInput.type = 'text';
            otpInput.id = 'otp';
            otpInput.className = 'form-control';
            otpInput.placeholder = 'Enter 6-digit OTP';
            otpInput.maxLength = 6;
            otpInput.inputMode = 'numeric';
            otpInput.autocomplete = 'one-time-code';

            const error = document.createElement('span');
            error.id = 'otp-error';
            error.className = 'text-danger';
            error.style.display = 'none';

            const submitButton = document.createElement('button');
            submitButton.id = 'submitOtp';
            submitButton.type = 'button';
            submitButton.className = 'btn btn-primary mt-3';
            submitButton.textContent = 'Submit OTP';

            submitButton.addEventListener(
                'click',
                updateRegistration
            );

            container.append(
                message,
                tokenInput,
                label,
                otpInput,
                error,
                submitButton
            );

        } catch (error) {

            const responseData = error.response?.data;
            const errors = responseData?.errors || {};

            let displayedError = false;

            Object.keys(errors).forEach(field => {

                const errorElement =
                    document.getElementById(field + '-error');

                if (errorElement) {
                    errorElement.textContent = errors[field][0];
                    errorElement.style.display = 'block';

                    displayedError = true;
                }
            });

            if (!displayedError) {
                alert(
                    responseData?.message ||
                    error.message ||
                    'Unable to send OTP.'
                );
            }

            if (registrationTurnstileId !== null && window.turnstile) {
                turnstile.reset(registrationTurnstileId);
            }

            button.disabled = false;
            button.textContent = 'Submit Details';
        }
    }



    async function submitLink() {
 
        const ref = document.getElementById('ref').value.trim();
 
        if (!ref) {
            document.getElementById('reference_link-error').style.display = 'block';
            return false;
        }

 
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {

            const response = await axios.post('/api/check-ref', {
                ref: ref,
            });

            const info = response.data.ref.split("|");
  
            
            let cont = ""; 

 

            cont = cont + "<input type='hidden' name='referral_id' id='referral_id' value='" + info[0] + "'>";
            cont = cont + "<input type='hidden' name='referral_side' id='referral_side' value='" + info[2] + "'>";
            cont = cont + "<input type='hidden' id='referral_code' value='" + (BigInt(info[0]).toString(36) + info[2]) + "'>";
            cont = cont + "<input type='hidden' name='level' id='level' value='" + info[1] + "'>";

            cont = cont + " <div class='mb-3'>";
            cont = cont + "<label class='form-label'>Name</label>";   
            cont = cont + "<input type='text' class='form-control' placeholder='Name' name='name' id='name' value=''>";
            cont = cont + "<span style='display: none;' id='name-error' class='text-danger'>Name is required</span>";
            cont = cont + "</div>";

            cont = cont + "<div class='mb-3'>";
            cont = cont + "<label class='form-label'>Email</label>";
            cont = cont + "<input type='email' class='form-control' placeholder='Email' name='email' id='email' value=''>";
            cont = cont + "<span style='display: none;' id='email-error' class='text-danger'>Email is required</span>";
            cont = cont + "</div>";

            cont = cont + "<div class='mb-3'>";
            cont = cont + "<label class='mb-2 d-block'>Phone</label>";
            cont = cont + "<input type='text' class='form-control'  placeholder='Phone' name='phone' id='phone' value=''>";
            cont = cont + "<span style='display: none;' id='phone-error' class='text-danger'>Phone is required</span>";
            cont = cont + "</div>";

            cont += `
                <div class="mb-3">
                    <label class="mb-2 d-block">Password</label>

                    <div class="input-group">
                        <input
                            type="password"
                            class="form-control"
                            placeholder="Password"
                            name="password"
                            id="password"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="togglePassword('password', 'passwordEye')"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i id="passwordEye" class="bi bi-eye"></i>
                        </button>
                    </div>

                    <span
                        style="display:none;"
                        id="password-error"
                        class="text-danger"
                    >
                        Password is required
                    </span>
                </div>
            `;

            cont += `
                <div class="mb-3">
                    <label class="mb-2 d-block">Confirm Password</label>

                    <div class="input-group">
                        <input
                            type="password"
                            class="form-control"
                            placeholder="Confirm Password"
                            name="confirm_password"
                            id="confirm_password"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="togglePassword('confirm_password', 'confirmPasswordEye')"
                            aria-label="Show confirm password"
                            aria-pressed="false"
                        >
                            <i id="confirmPasswordEye" class="bi bi-eye"></i>
                        </button>
                    </div>

                    <span
                        style="display:none;"
                        id="confirm_password-error"
                        class="text-danger"
                    >
                        Confirm Password is required
                    </span>
                </div>
            `;

            cont += `
                    <div class="mb-3">
                        <div id="registration-turnstile"></div>
                        <span id="turnstile-error"
                              class="text-danger"
                              style="display:none;">
                            Please complete the security verification.
                        </span>
                    </div>
                `;

            cont = cont + "<div class='card-footer'>";
            cont = cont + "<div class='m-3 d-flex justify-content-center'>";
            cont = cont + "<button id='submitDetails' type='button' onclick='submitRegister()'  class='btn btn-primary'>Submit Details</button>";
            cont = cont + "</div></div>";

 
            removeRegistrationTurnstile();

            document.getElementById('registration-info').innerHTML = cont;

            renderRegistrationTurnstile();

        } catch (error) {

            const errorElement =
                document.getElementById('reference_link-error');

            const message =
                error.response?.data?.message ||
                'Unable to validate referral link.';

            if (errorElement) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }

            console.error('Referral validation failed:', error);
        }
    }

 
  document.addEventListener('DOMContentLoaded', function () {
      const params = new URLSearchParams(window.location.search);
      const ref = params.get('ref');
    
      if (ref) {
          document.getElementById('ref').value = window.location.href;
          // Scroll to registration section
          document.getElementById('registration').scrollIntoView({
              behavior: 'smooth'
          });
          document.getElementById('btnSubmitLink').click();
          
      }
  });
 
 

</script>



<script
    src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit"
    async
    defer>
</script>

<script>
    const TURNSTILE_SITE_KEY = @json(config('services.turnstile.site_key'));

    let registrationTurnstileId = null;
    let turnstileRenderTimer = null;

    function removeRegistrationTurnstile() {
        if (turnstileRenderTimer !== null) {
            clearTimeout(turnstileRenderTimer);
            turnstileRenderTimer = null;
        }

        if (registrationTurnstileId !== null && window.turnstile) {
            try {
                turnstile.remove(registrationTurnstileId);
            } catch (error) {
                console.warn('Turnstile cleanup failed:', error);
            }
        }

        registrationTurnstileId = null;
    }

    function renderRegistrationTurnstile(attempt = 0) {
        const container = document.getElementById('registration-turnstile');

        if (!container) {
            return;
        }

        if (!TURNSTILE_SITE_KEY) {
            console.error('Turnstile site key is missing.');
            return;
        }

        if (!window.turnstile) {
            if (attempt >= 50) {
                console.error('Cloudflare Turnstile failed to load.');
                return;
            }

            turnstileRenderTimer = setTimeout(() => {
                renderRegistrationTurnstile(attempt + 1);
            }, 200);

            return;
        }

        try {
            registrationTurnstileId = turnstile.render(container, {
                sitekey: TURNSTILE_SITE_KEY,
                theme: 'auto',
                'expired-callback': function () {
                    const error = document.getElementById('turnstile-error');

                    if (error) {
                        error.textContent =
                            'Security verification expired. Please verify again.';
                        error.style.display = 'block';
                    }
                },
                'error-callback': function () {
                    const error = document.getElementById('turnstile-error');

                    if (error) {
                        error.textContent =
                            'Security verification failed. Please retry.';
                        error.style.display = 'block';
                    }
                }
            });

        } catch (error) {
            console.error('Unable to render Turnstile:', error);
        }
    }



    function togglePassword(inputId, iconId) {

    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (!input || !icon) {
        return;
    }

    const button = icon.closest('button');

    if (input.type === 'password') {

        input.type = 'text';

        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');

        if (button) {
            button.setAttribute('aria-label', 'Hide password');
            button.setAttribute('aria-pressed', 'true');
        }

    } else {

        input.type = 'password';

        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');

        if (button) {
            button.setAttribute('aria-label', 'Show password');
            button.setAttribute('aria-pressed', 'false');
        }
    }
}
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof GLightbox !== 'undefined') {

        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: false
        });

    }

});
</script>
</body>

</html>


 