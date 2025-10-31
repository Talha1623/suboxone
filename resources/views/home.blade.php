<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Suboxone Doctor Florida</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
 
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
  <style>
    .topbar { background: #bc254e !important; }
    .btn-primary { background: #bc254e !important; border-color: #bc254e !important; }
    .btn-primary:hover { background: #a61f43 !important; border-color: #a61f43 !important; }
    /* Pricing heading underline and icon colors */
    #pricing .section-title h2 { color: #000; display: inline-block; position: relative; }
    #pricing .section-title h2::after { content: ''; display: block; width: 80px; height: 4px; background: #bc254e; border-radius: 2px; margin-top: 8px; }
    #pricing .price-card .feature-list i { color: #bc254e !important; }
    /* Contact icons match brand color */
    #contact .contact-icon i { color: #bc254e !important; }
    /* Alerts */
    .sent-message {
      background: #16a34a; /* green */
        color: #fff;
      padding: 12px 16px;
      border-radius: 8px;
      display: block;
    }
    .error-message {
      background: #dc2626; /* red */
        color: #fff;
      padding: 12px 16px;
        border-radius: 8px;
    }
    .fade-out { opacity: 0; transition: opacity 500ms ease; }
    /* Map responsive styles */
    .map-container iframe { border-radius:12px; }
    @media (max-width: 768px) {
      .map-container { height: 300px !important; }
    }
  </style>

  <!-- =======================================================
  * Template Name: CoreBiz
  * Template URL: https://bootstrapmade.com/corebiz-bootstrap-business-template/
  * Updated: Aug 30 2025 with Bootstrap v5.3.8
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:{{ $topbar->email ?? 'info@suboxonedoctorfl.com' }}">{{ $topbar->email ?? 'info@suboxonedoctorfl.com' }}</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>{{ $topbar->phone ?? '239-748-1020' }}</span></i>
        </div>
        
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="assets/img/logo.webp" alt=""> -->
          <h1 class="sitename">Suboxone Doctor Florida</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
   
      <div class="hero-content">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <div class="content">
                <h3>{{ $hero->heading ?? 'Same day appointment for patients struggling with opioid addiction TEXT OR CALL US NOW' }}</h3>
                <h1 style="color:#bc254e;">{{ $hero->phone ?? '239-748-1020' }}</h1>
          
                <div class="cta-group">
                  <a href="#contact" class="btn-primary">Contact Us</a>
                </div>
              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image">
                @php
                  $heroImage = $hero->image ?? 'image1.png';
                  $heroImagePath = public_path('images/' . $heroImage);
                  if (!file_exists($heroImagePath)) {
                    $heroImage = 'image1.png';
                    $heroImagePath = public_path('images/' . $heroImage);
                  }
                  $heroVer = file_exists($heroImagePath) ? filemtime($heroImagePath) : time();
                @endphp
                <img src="{{ asset('images/' . $heroImage) }}?v={{ $heroVer }}" alt="Hero Image" class="img-fluid">
                <!-- <div class="floating-card" data-aos="fade-up" data-aos-delay="300">
                  <div class="card-content">
                    <div class="metric">
                      <span class="number">150+</span>
                      <span class="label">Successful Projects</span>
                    </div>
                    <div class="metric">
                      <span class="number">98%</span>
                      <span class="label">Client Satisfaction</span>
                    </div>
                  </div>
                </div> -->
              </div>
            </div>
          </div>
        </div>

        <div class="hero-features" id="about">
          <div class="container">
            <h1 class="text-center mb-4" style="color:#000;">About Us</h1>
            <div class="row g-4 justify-content-center">
              <div class="col-lg-6">
                <div class="feature-item" style="background:#146ef5; color:#fff; padding:24px; border-radius:12px;">
                  <h3 class="mb-2" style="color:#fff;">{{ $aboutUs->card1_title ?? 'Benefits of Suboxone' }}</h3>
                  <p style="color:#fff;">{{ $aboutUs->card1_content ?? 'Suboxone helps reduce cravings, controls withdrawal symptoms, and supports long-term recovery. It allows patients to focus on rebuilding their lives with a lower risk of misuse.' }}</p>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="feature-item" style="background:#bc254e; color:#fff; padding:24px; border-radius:12px;">
                  <h3 class="mb-2" style="color:#fff;">{{ $aboutUs->card2_title ?? 'Effects of Suboxone' }}</h3>
                  <p style="color:#fff;">{{ $aboutUs->card2_content ?? 'Suboxone works by partially activating opioid receptors in the brain. This reduces withdrawal discomfort, lowers cravings, and creates a \'ceiling effect\' that prevents feeling high, making it safer than other opioids.' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Hero Section -->



        </div>

      </div>

    </section><!-- /Clients Section -->


    <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Pricing</h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row justify-content-center">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <article class="price-card h-100">
              <div class="card-head">
                <h3 class="title">Our Fees</h3>
              </div>
              <ul class="feature-list list-unstyled mb-0">
                <li><i class="bi bi-check-circle"></i> First consultation fee : <strong>{{ $pricing->consultation_fee ?? '$299' }}</strong></li>
                <li><i class="bi bi-check-circle"></i> Follow up monthly visits : <strong>{{ $pricing->monthly_visit_fee ?? '$175' }}</strong></li>
                <li><i class="bi bi-check-circle"></i> Restart treatment : <strong>{{ $pricing->restart_fee ?? '$299' }}</strong></li>
              </ul>
            </article>
          </div>
        </div>
      </div>

    </section><!-- /Pricing Section -->

    

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Need Help? Contact Us</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-stretch">
          <div class="col-lg-7 order-lg-1 order-2" data-aos="fade-right" data-aos-delay="200">
            <div class="contact-form-container">
              <div class="form-intro">
                <h2>Contact Us</h2>
               
              </div>

              <form action="{{ route('contact.submit') }}" method="post" class="contact-form">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-field">
                      <input type="text" name="first_name" class="form-input" id="userFirstName" placeholder="First name" required="">
                      <label for="userFirstName" class="field-label">First name</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-field">
                      <input type="text" name="last_name" class="form-input" id="userLastName" placeholder="Last name" required="">
                      <label for="userLastName" class="field-label">Last name</label>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-field">
                      <input type="email" class="form-input" name="email" id="userEmail" placeholder="Email" required="">
                      <label for="userEmail" class="field-label">Email</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-field">
                      <input type="tel" class="form-input" name="phone" id="userPhone" placeholder="Phone number">
                      <label for="userPhone" class="field-label">Phone number</label>
                    </div>
                  </div>
                </div>

                <div class="form-field message-field">
                  <textarea class="form-input message-input" name="message" id="userMessage" rows="5" placeholder="Message" required=""></textarea>
                  <label for="userMessage" class="field-label">Message</label>
                </div>
                
                <div class="my-3">
                  @if ($errors->any())
                    <div class="error-message">
                      <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif
                  @if (session('success'))
                    <div class="sent-message">{{ session('success') }}</div>
                  @endif
                </div>

                <button type="submit" class="send-button">
                  Send Message
                  <span class="button-arrow">→</span>
                </button>
              </form>
            </div>
          </div>

          <div class="col-lg-5 order-lg-2 order-1" data-aos="fade-left" data-aos-delay="300">
            <div class="contact-sidebar">
              <div class="contact-header">
                <h3>Get in Touch</h3>
               
              </div>

              <div class="contact-methods">
                <div class="contact-method" data-aos="fade-in" data-aos-delay="300">
                  <div class="contact-icon">
                    <i class="bi bi-geo-alt"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Address</span>
                    <p>{!! $contact->address ?? '12771 kenwood lane Second floor suite 36 Fort Myers 33907' !!}</p>
                  </div>
                </div>

                <div class="contact-method" data-aos="fade-in" data-aos-delay="350">
                  <div class="contact-icon">
                    <i class="bi bi-envelope"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Email</span>
                    <p>{{ $contact->email ?? 'info@suboxonedoctorfl.com' }}</p>
                  </div>
                </div>
            
                <div class="contact-method" data-aos="fade-in" data-aos-delay="400">
                  <div class="contact-icon">
                    <i class="bi bi-telephone"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Phone</span>
                    <p>{{ $contact->phone ?? '239-748-1020' }}</p>
                  </div>
                </div>
                
                <div class="contact-method" data-aos="fade-in" data-aos-delay="450">
                  <div class="contact-icon">
                    <i class="bi bi-clock"></i>
                  </div>
                  <div class="contact-details">
                    <span class="method-label">Hours</span>
                    <p>{!! $contact->hours ?? 'Monday - Friday: 9AM - 6PM<br>Saturday: 10AM - 4PM' !!}</p>
                  </div>
                </div>
              </div>

              <!-- <div class="connect-section" data-aos="fade-up" data-aos-delay="550">
                <span class="connect-label">Connect with us</span>
                <div class="social-links">
                  <a href="#" class="social-link">
                    <i class="bi bi-linkedin"></i>
                  </a>
                  <a href="#" class="social-link">
                    <i class="bi bi-twitter-x"></i>
                  </a>
                  <a href="#" class="social-link">
                    <i class="bi bi-instagram"></i>
                  </a>
                  <a href="#" class="social-link">
                    <i class="bi bi-facebook"></i>
                  </a>
                </div>
              </div> -->
            </div>
          </div>
        </div>
        
        <!-- Google Map -->
        <div class="row mt-5">
          <div class="col-12">
            <div class="map-container" style="width:100%; height:400px; border-radius:12px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,.1);">
              <iframe 
                src="https://www.google.com/maps?q=12771+kenwood+lane+Fort+Myers+FL+33907&output=embed" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer" style="background:#000; color:#fff;">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h3 class="mb-3" style="color:#fff;">Suboxone Doctor fl</h3>
          <p class="mb-1">12771 kenwood lane</p>
          <p class="mb-1">Second floor suite 36</p>
          <p class="mb-0">Fort Myers 33907</p>
            </div>
        </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
  </div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var successEl = document.querySelector('.sent-message');
      if (successEl) {
        setTimeout(function () {
          successEl.classList.add('fade-out');
          setTimeout(function () { successEl.remove(); }, 600);
        }, 5000);
      }
    });
  </script>

</body>

</html>