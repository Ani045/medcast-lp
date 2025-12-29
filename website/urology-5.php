<!DOCTYPE html>
<html lang="en"  dir="ltr" prefix="og: https://ogp.me/ns#">
  <head>
       
    

    <title>TruHealer Healthcare</title>
   
    <meta charset="UTF-8">

    <meta
      name="viewport"
      content="width=device-width, height=device-height, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0"
    />
   
   <?php include('header-links.php') ?>





  <style>
    /* ----- Base Variables ----- */
:root {
  --primary-purple: #6D0107;       /* Deep red instead of blue */
  --light-purple: #8B0D16;         /* Lighter red instead of light blue */
  --dark-purple: #5A0106;          /* Darker red instead of dark blue */
  --primary-brown: #5B5959;        /* Dark gray instead of sky blue */
  --light-brown: #737171; 
  --whatsapp-green: #25D366;         /* Lighter gray instead of lighter sky blue */
  --dark-brown: #494747;           /* Darker gray instead of darker sky blue */
  --bg-cream: #FFF5F5;             /* Very light red background instead of light blue */
  --text-dark: #333333;            /* Dark gray for text instead of slate blue */
  --yellow: #8B0D16;               /* Lighter red instead of medium blue */
  --primary: #6D0107;              /* Deep red instead of royal blue */
  --secondary: #5B5959;            /* Dark gray for secondary */
  --teal: #494747;                 /* Darker gray instead of blue-teal */
  --background: #ffffff;           /* Keeping white background */
  --text-light: #666666;           /* Gray for light text */
  --white: #ffffff;                /* Keeping white */
  --border-radius: 10px;           /* Keeping same border radius */
  --box-shadow: 0 4px 12px rgba(109, 1, 7, 0.1); /* Red-tinted shadow */
  --transition: all 0.3s ease; 
  --text-color: #333333;
            --light-bg: #FFF9F9;
      /* Keeping same transition */
} 

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--bg-cream);
    color: var(--text-dark);
}





/* ----- Fixed Bottom Bar ----- */
.fixed-bottom-bar {
    position: fixed;
    bottom: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    background-color: white;
    padding: 10px 0;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
    z-index: 999;
}

.help-button, 
.chat-button {
    width: 47%;
    padding: 10px 0;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.help-button {
    background-color: red;
    color: white;
    margin-left: 10px;
}

.chat-button {
    background-color: green;
    color: white;
    margin-right: 10px;
}
.banner-section .banner-content {
  position: absolute;
  left: -80px;
  right: 0;
  bottom: 38px;
}

/* ----- Animations ----- */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes pulse {
    0% { transform: translateX(-50%) scale(1); opacity: 0.5; }
    50% { transform: translateX(-50%) scale(1.2); opacity: 0.3; }
    100% { transform: translateX(-50%) scale(1); opacity: 0.5; }
}

@keyframes glow {
    0% { box-shadow: 0 0 5px rgba(139, 13, 22, 0.5); }
    100% { box-shadow: 0 0 12px rgba(139, 13, 22, 0.8), 0 0 20px rgba(139, 13, 22, 0.3); }
}

/* ----- Responsive Media Queries ----- */
@media only screen and (min-width: 600px) {
    .international-page .international-header .international-top-header {
        display: none;
    }
}

@media only screen and (max-width: 600px) {
    .desktop-banner {
        display: none;
    }
    
    .mob-banner {
        display: block;
    }
    
    .fixed-bottom-bar {
        display: block;
    }
    
    .submit-btn {
        flex-direction: column;
        gap: 0;
    }
    
    .banner-section .banner-left .banner-text {
        backdrop-filter: blur(20px) !important;
        margin-top: 150px;
        display: none !important;
    }
    
    .international-main-header {
        display: none;
    }
    
    .phone-wrap {
        margin-right: 10px;
    }
    
    .mob-banner-text {
        backdrop-filter: blur(20px) !important;
        background: rgba(255, 255, 255, 0.5);
        margin-top: 20px;
        display: inline-block;
        border-radius: 8px;
        padding: 8px 42px 8px 11px;
    }
    
    .help-button, 
    .chat-button {
        font-size: 14px;
    }
}

@media only screen and (max-width: 767px) {
    .int-number-view .international-number-list li:nth-child(5n+3),
    .int-number-view .international-number-list li:nth-child(5n+4) {
        width: calc(50% - 6px) !important;
        margin: 0 3px 6px;
    }
    
    .int-number-view .international-number-list li:nth-child(5n+5) {
        width: calc(100% - 6px);
        margin: 0 3px 6px;
    }
}

@media (max-width: 768px) {
    .section-bg {
        padding: 2rem 1.5rem;
    }
    
    .cost-card {
        margin-bottom: 1.5rem;
    }
    
    .section-title h2 {
        font-size: 2rem;
    }
    
    .timeline-title {
        font-size: 1.2rem;
    }
    
    .btn-primary, 
    .btn-secondary {
        display: block;
        width: 100%;
        margin-bottom: 10px;
        margin-right: 0;
    }
}

@media (max-width: 992px) {
    .timeline-container::after {
        display: none;
    }
    
    .top-dot, 
    .bottom-dot {
        display: none;
    }
    
    .timeline-content {
        flex-direction: column;
        gap: 15px;
    }
    
    .timeline-left, 
    .timeline-right {
        width: 100%;
        order: 2;
        margin-top: 10px;
    }
    
    .timeline-center {
        width: 100%;
        order: 1;
        justify-content: flex-start;
        padding-left: 0;
        margin-bottom: 5px;
        margin-left: 0;
    }
    
    .diamond {
        margin: 0 auto 15px auto;
        transform: rotate(45deg);
    }
    
    .timeline-item:nth-child(even) .timeline-content .timeline-left,
    .timeline-item:nth-child(even) .timeline-content .timeline-right {
        order: 2;
    }
    
    .timeline-item {
        margin-bottom: 25px;
        padding-left: 0;
        border-radius: 10px;
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        padding: 15px;
        position: relative;
        overflow: hidden;
    }
    
    .timeline-item:nth-child(even) .timeline-text {
        border-right: none;
        border-left: 3px solid var(--teal);
    }
    
    .timeline-text {
        box-shadow: none;
        padding: 10px 0 0 0;
        border-left: none !important;
        border-right: none !important;
    }
    
    .timeline-text:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        opacity: 0.8;
    }
    
    .timeline-item:nth-child(odd) .timeline-text:before {
        background: linear-gradient(to right, var(--yellow), var(--primary));
    }
    
    .timeline-item:nth-child(even) .timeline-text:before {
        background: linear-gradient(to right, var(--teal), var(--secondary));
    }
}
.truh-banner-outer {
      position: relative;
      overflow: hidden;
    }
    
    .truh-banner-img img {
      width: 100%;
      height: auto;
    }
    
    .truh-desktop-banner {
      display: block;
    }
    
    .truh-mob-banner {
      display: none;
    }
    
    @media (max-width: 767px) {
      .truh-desktop-banner {
        display: none;
      }
      
      .truh-mob-banner {
        display: block;
      }
    }
    
    .truh-banner-content {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
    }
    
    .truh-wrapper {
      width: 100%;
      padding: 0 15px;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
    }
    
    .truh-banner-left {
      width: 50%; /* Take only half of the banner width */
      background-color: rgba(234, 234, 234, 0.75); /* Semi-transparent light gray */
      padding: 30px 40px;
      margin-left: 0; /* Ensure it sticks to the left */
      border-radius: 15px; /* Rounded corners */
      backdrop-filter: blur(8px); /* Glass effect */
      -webkit-backdrop-filter: blur(8px); /* For Safari */
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */
      border: 1px solid rgba(255, 255, 255, 0.3); /* Subtle border for glass effect */
    }
    
    .truh-banner-right {
      width: 50%; /* Reserve the remaining space */
      display: block; /* Make it visible but empty */
    }
    
    .truh-banner-text {
      color: #000;
      padding: 0;
    }
    
    .truh-banner-text h1 {
      margin-bottom: 15px;
      font-size: 2.2rem;
      font-weight: bold;
      color: #000;
    }
    
    .truh-banner-text p {
      font-size: 1.1rem;
      line-height: 1.6;
      color: #222;
    }
    
    /* Mobile view adjustments */
    @media (max-width: 767px) {
      .truh-desktop-banner {
        display: none;
      }
      
      .truh-mob-banner {
        display: block;
      }
      
      /* Hide content in mobile view */
      .truh-banner-content {
        display: none;
      }
    }
    
    /* Carousel specific styles */
    .truh-carousel-container .carousel-indicators {
      z-index: 15;
      bottom: 20px;
    }
    
    .truh-carousel-container .carousel-control-prev,
    .truh-carousel-container .carousel-control-next {
      width: 5%;
      z-index: 20;
    }
    
    /* Ensure carousel doesn't break existing styles */
    .truh-carousel-container .carousel,
    .truh-carousel-container .carousel-inner,
    .truh-carousel-container .carousel-item {
      height: 100%;
    }
    
    .truh-carousel-container .carousel-item.active {
      display: block;
    }
    
    /* Custom styling for carousel controls */
    .truh-carousel-container .carousel-indicators [data-bs-target] {
      background-color: #fff;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      margin: 0 5px;
      opacity: 0.7;
    }
    
    .truh-carousel-container .carousel-indicators .active {
      opacity: 1;
    }
    
    @media (max-width: 767px) {
      .truh-banner-left {
        width: 100%;
      }
      
      .truh-banner-right {
        display: none;
      }
      
      .truh-banner-text h1 {
        font-size: 1.5rem;
      }
      
      .truh-banner-text p {
        font-size: 0.875rem;
      }
    }
    .patient-left {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .patient-image-container {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f5f5f5;
            border: 3px solid #6D0107;
            display: flex;
            justify-content: center;
            /* align-items: center; */
        }
        
        .patient-image-container img {
            height: auto;
            width: 100%;
            object-fit: cover;
        }
        @media (max-width: 767px)
          {
            .patient-image-container { 
              width: 120px;
              height: 120px;
            }
          }
          .right-cta-container {
            position: fixed;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 2px; /* Small gap between buttons */
        }

        /* Individual CTA buttons */
        .side-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 160px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
            writing-mode: vertical-rl;
            text-orientation: mixed;
            transform: rotate(180deg);
            border: none;
            outline: none;
            background-color: var(--primary-purple);
            box-shadow: -2px 0 8px rgba(0,0,0,0.15);
        }

        .side-cta:hover {
            /*width: 45px;*/
            color: white;
            text-decoration: none;
            background-color: var(--dark-purple);
        }

        /* Contact button with icon */
        .side-cta.contact {
            height: 45px;
            width: 35px;
            writing-mode: horizontal-tb;
            transform: none;
            font-size: 18px;
        }

        .side-cta.contact:hover {
            width: 45px;
        }

        /* Phone icon */
        .phone-icon {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .phone-icon::before {
            content: "📞";
            font-size: 16px;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .side-cta {
                width: 30px;
                height: 130px;
                font-size: 11px;
                letter-spacing: 0.3px;
            }
            
            .side-cta:hover {
                width: 35px;
            }
            
            .side-cta.contact {
                height: 40px;
                width: 30px;
            }
            
            .side-cta.contact:hover {
                width: 35px;
            }
            
            .phone-icon::before {
                font-size: 14px;
            }
        }

        /* Very small screens */
        @media (max-width: 480px) {
            .right-cta-container {
                top: 60%;
            }
            
            .side-cta {
                width: 28px;
                height: 110px;
                font-size: 10px;
            }
            
            .side-cta.contact {
                height: 35px;
                width: 28px;
            }
            
            .phone-icon::before {
                font-size: 12px;
            }
        }

        /* Ensure text stays centered */
        .side-cta {
            padding: 15px 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .th-intl-patients-section {
            width: 100%;
            padding: 30px 0;
            background-color: var(--light-bg);
            position: relative;
        }

        .th-intl-container {
            max-width: 1270px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (max-width: 768px) {
            .th-intl-refined-section {
                display: none !important;
            }
        }

        /* Main Section - Desktop Only */
        .th-intl-refined-section {
            width: 100%;
            padding: 50px 0;
            /* background-color: var(--light-bg); */
            position: relative;
        }

        .th-intl-refined-container {
            max-width: 1270px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Content Wrapper */
        .th-intl-refined-content {
            background: white;
            padding: 30px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            max-width: 1270px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        /* Accent Border */
        .th-intl-refined-content::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            /* background: linear-gradient(180deg, var(--primary-purple) 0%, var(--light-purple) 100%); */
        }

        /* Main Text */
        .th-intl-refined-text {
            font-size: 18px;
            line-height: 1.8;
            color: var(--text-color);
            text-align: center;
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
        }

        /* Brand Name */
        .th-intl-brand-name {
            color: var(--primary-purple);
            font-weight: 600;
            font-size: 19px;
        }

        /* Emphasized Text */
        .th-intl-emphasis {
            color: var(--primary-purple);
            font-weight: 500;
        }

        /* Top Decoration */
        .th-intl-top-accent {
            width: 60px;
            height: 2px;
            background: var(--primary-purple);
            margin: 0 auto 30px;
        }

        /* Subtle Animation */
        .th-intl-refined-content {
            animation: thIntlSubtleFadeIn 1.2s ease-out;
        }

        @keyframes thIntlSubtleFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Hover Effect */
        .th-intl-refined-content {
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .th-intl-refined-content:hover {
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        /* Optional: Small icon */
        .th-intl-small-icon {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-purple);
            border-radius: 50%;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .th-intl-icon-wrapper {
            text-align: center;
        }
  </style>
  
  <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-W2T4CGDV');</script>
<!-- End Google Tag Manager -->
  
    </head>

  <body class="international-page fortis-path-node">
      <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W2T4CGDV"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


    <div class="right-cta-container">
      <a href="https://wa.me/+918800154003" class="side-cta book-appointment">
          Book Doctor Appointment
      </a>
      <a href="" class="side-cta second-opinion" data-bs-toggle="modal" data-bs-target="#treatmentModal">
          Free Second Opinion
      </a>
      <!-- <a href="https://wa.me/+918800154003" class="side-cta whatsapp" target="_blank">
          <span class="whatsapp-icon">💬</span>
      </a> -->
  </div>
    

    
    
  
    


    <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
    
      <?php include('header.php'); ?>


   
      <main>

    <style>
       
        .hero-section {
            background: #6D0107;
            color: white;
            opacity:0.8;
            padding: 60px 0;
        }
        
        .condition-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        
        .condition-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        
        .condition-header {
            background: var(--secondary-color);
            border-radius: 10px 10px 0 0;
            padding: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .condition-title {
            color: #6D0107;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .approaches-section {
            padding: 20px;
        }
        
        .approach-item {
            background: #f8f9fa;
            padding: 10px 15px;
            margin: 8px 0;
            border-radius: 25px;
            border-left: 3px solid var(--accent-color);
            font-size: 0.9em;
        }
        
        .contact-section {
            background: linear-gradient(135deg, var(--accent-color), #218838);
            color: white;
            padding: 50px 0;
        }
        
        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            color: var(--text-dark);
        }
        
        .icon-wrapper {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .btn-appointment {
            background: var(--primary-color);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-appointment:hover {
            background: #004499;
            transform: translateY(-2px);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            color: var(--primary-color);
            font-weight: bold;
        }
        
        .intro-text {
            font-size: 1.1em;
            text-align: center;
            margin-bottom: 50px;
            color: #666;
        }
    </style>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">What Is Urology?</h1>
                    <p class="lead mb-4">
                        Urology is a branch of medicine that deals with conditions related to the urinary system 
                        (kidneys, ureters, bladder, and urethra) in both men and women, and the male reproductive system.
                    </p>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="icon-wrapper" style="width: 120px; height: 120px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-user-md" style="font-size: 60px; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Urological Conditions & Advanced Treatment Approaches</h2>
            <p class="intro-text">
                Our comprehensive urology department offers state-of-the-art treatments for a wide range of urological conditions, 
                utilizing the latest medical technologies and minimally invasive procedures.
            </p>

            <div class="row">
                <!-- Kidney Stones -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Kidney Stones
                            </h4>
                            <p class="mb-0">Hard mineral deposits that form in the kidneys and cause severe pain during passage.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Laser stone removal (RIRS)</div>
                            <div class="approach-item">Shockwave therapy (ESWL)</div>
                            <div class="approach-item">Minimally invasive surgeries like PCNL</div>
                            <div class="approach-item">Advanced imaging (CT/KUB, Ultrasound) for accurate detection</div>
                        </div>
                    </div>
                </div>

                <!-- Prostate Enlargement -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Prostate Enlargement (BPH)
                            </h4>
                            <p class="mb-0">Non-cancerous swelling of the prostate gland, leading to urinary problems in men.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">TURP (Transurethral Resection of Prostate)</div>
                            <div class="approach-item">HoLEP laser prostate surgery</div>
                            <div class="approach-item">Medication management for mild cases</div>
                            <div class="approach-item">Uroflowmetry to measure urine flow and bladder pressure</div>
                        </div>
                    </div>
                </div>

                <!-- UTIs -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Urinary Tract Infections (UTIs)
                            </h4>
                            <p class="mb-0">Infection in the urinary system, often causing burning urination, urgency, and fever.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Urine culture and sensitivity tests</div>
                            <div class="approach-item">Targeted antibiotics based on lab reports</div>
                            <div class="approach-item">Cystoscopy for recurrent infections</div>
                            <div class="approach-item">Imaging (Ultrasound, CT) for hidden causes</div>
                        </div>
                    </div>
                </div>

                <!-- Bladder Dysfunction -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Bladder Dysfunction
                            </h4>
                            <p class="mb-0">Conditions like overactive bladder, neurogenic bladder, or bladder retention.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Urodynamic studies to assess bladder behaviour</div>
                            <div class="approach-item">Medications to relax or stimulate bladder muscles</div>
                            <div class="approach-item">Botox injections for overactive bladder</div>
                            <div class="approach-item">Surgical interventions when needed</div>
                        </div>
                    </div>
                </div>

                <!-- Male Infertility -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Male Infertility
                            </h4>
                            <p class="mb-0">Inability to conceive due to low sperm count, poor sperm motility, or hormonal imbalance.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Semen analysis and hormone tests</div>
                            <div class="approach-item">Microsurgical procedures (like varicocelectomy)</div>
                            <div class="approach-item">Hormonal therapy</div>
                            <div class="approach-item">Assisted Reproductive Techniques (ART) in coordination with fertility centers</div>
                        </div>
                    </div>
                </div>

                <!-- Erectile Dysfunction -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Erectile Dysfunction (ED)
                            </h4>
                            <p class="mb-0">Inability to maintain or achieve an erection suitable for intercourse.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Penile Doppler Ultrasound to identify blood flow issues</div>
                            <div class="approach-item">Medications (like PDE5 inhibitors)</div>
                            <div class="approach-item">Shockwave therapy for vascular ED</div>
                            <div class="approach-item">Penile implant surgery in severe cases</div>
                            <div class="approach-item">Psychosexual counselling support</div>
                        </div>
                    </div>
                </div>

                <!-- Urinary Incontinence -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Urinary Incontinence
                            </h4>
                            <p class="mb-0">Loss of bladder control, causing leakage or inability to hold urine.</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Bladder training & pelvic floor therapy</div>
                            <div class="approach-item">Medications to reduce bladder spasms</div>
                            <div class="approach-item">Urodynamic tests for precise diagnosis</div>
                            <div class="approach-item">Surgical options like sling procedures or artificial sphincters</div>
                        </div>
                    </div>
                </div>

                <!-- Urologic Cancers -->
                <div class="col-lg-6">
                    <div class="card condition-card">
                        <div class="condition-header">
                            <h4 class="condition-title">
                                Urologic Cancers
                            </h4>
                            <p class="mb-0">Cancer affecting the urinary or male reproductive organs (Prostate, Kidney, Bladder, Testicular).</p>
                        </div>
                        <div class="approaches-section">
                            <h6 class="fw-bold mb-3" style="color:#6D0107">Treatment Approaches:</h6>
                            <div class="approach-item">Robotic and laparoscopic cancer surgeries</div>
                            <div class="approach-item">Image-guided biopsies and PET-CT scans</div>
                            <div class="approach-item">Targeted therapy and immunotherapy</div>
                            <div class="approach-item">Precision radiation (IMRT, IGRT, Brachytherapy)</div>
                            <div class="approach-item">Multidisciplinary cancer board for expert planning</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-card text-center text-white" style="background:#6D0107">
                        <h3 class="fw-bold mb-4">Take Charge of Your Urological Health</h3>
                        <p class="lead mb-4">Trusted Urology Care for Every Stage of Life</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-phone-alt text-primary me-3" style="font-size: 24px;"></i>
                                    <div>
                                        <h6 class="mb-1">Call Now</h6>
                                        <p class="mb-0 fw-bold">+91-11-71791090</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="https://delhi.apollohospitals.com" class="btn btn-appointment btn-lg">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    Book Appointment
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


     
     
      </main>

      <!-- FOOTER START -->
      <footer class="footer">
        <!-- FOOTER  TOP START -->
        

        <!-- FOOTER  TOP END -->
        <!-- FOOTER BOTTOM START -->
        <div class="footer-bottom">
          <div class="wrapper">
            <div class="footer-bottom-inner">
              <!-- FOOTER LEFT START -->
              <div class="footer-bottom-left">
                <div>
                  <div id="block-footerbottomlogo">
                    <div class="layout layout--onecol">
                      <div class="layout__region layout__region--content">
                        <div>
                          <div class="footer-logo">
                            <img
                              src="assets/TruHealers (1).png" width="200px" alt="Home" class="img-fluid" 
                             
                            />
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- FOOTER LEFT END -->
             
              <div class="footer-link-outer">
                <div>
                  <nav
                    role="navigation"
                    aria-labelledby="block-footer-menu"
                    id="block-footer"
                    class="footer-link"
                  >
                    <h2 class="visually-hidden" id="block-footer-menu">
                      Footer
                    </h2>

                    
                  </nav>
                  <div id="block-footerbottomcopyrightblock">
                    <div class="layout layout--onecol">
                      <div class="layout__region layout__region--content">
                        <div>
                          <p>2024 TruHealers . All Rights Reserved.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- FOOTER RIGHT END -->
            </div>
          </div>
        </div>
      </footer>
      <!-- FOOTER END -->
    </div>

    <div class="popup-outer video-popup">
      <div class="popup-sec">
        <div class="close-video"></div>
        <iframe
          title="Window"
          loading="lazy"
          width="900"
          height="506"
          src=""
          frameborder="0"
          allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen
        ></iframe>
        <video
          class="video-mp4"
          width="900"
          height="506"
          controls
          src=""
          type="video/mp4"
        >
          Browser not supported
        </video>
      </div>
    </div>

    <?php include('footer-links.php') ?>
    
    <script>
      // Direct trigger for modal opening (fallback)
      document.getElementById('manualModalTrigger')?.addEventListener('click', function() {
        try {
          var treatmentModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('treatmentModal'));
          treatmentModal.show();
        } catch (error) {
          console.error('Error showing modal:', error);
          try {
            var modalElement = document.getElementById('treatmentModal');
            if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
              $(modalElement).modal('show');
            } else {
              modalElement.style.display = 'block';
              modalElement.classList.add('show');
            }
          } catch (e) {
            console.error('All modal opening methods failed:', e);
          }
        }
      });
      
      // Ensure modal shows on page init
      window.onload = function() {
        // Forcefully trigger modal
        setTimeout(function() {
          document.getElementById('manualModalTrigger')?.click();
        }, 100);
      };
    </script>
  

    
    <!-- Custom JS to show modal on page load -->
    <script>
      // Function to get URL parameters
      function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
      }
      
      // Function to show the modal
      function showTreatmentModal() {
        try {
          var treatmentModal = new bootstrap.Modal(document.getElementById('treatmentModal'), {
            backdrop: 'static' // Modal doesn't close when clicking outside
          });
          treatmentModal.show();
        } catch (e) {
          console.error('Error showing modal:', e);
          // Fallback method if the first approach fails
          $('#treatmentModal').modal('show');
        }
      }
      

      // window.addEventListener('load', function() {
     
      //   var openModal = getUrlParameter('showModal');
      //   if (openModal === 'true' || openModal === '' || !openModal) {
          
      //     setTimeout(showTreatmentModal, 300);
      //   }
      // });
      
      // Also use the traditional DOMContentLoaded to be thorough
      document.addEventListener('DOMContentLoaded', function() {
        // Another approach to ensure modal shows up
        var modalElement = document.getElementById('treatmentModal');
        
        // For links that should open the modal
        var modalTriggers = document.querySelectorAll('.open-treatment-modal');
        modalTriggers.forEach(function(trigger) {
          trigger.addEventListener('click', function(e) {
            e.preventDefault();
            showTreatmentModal();
          });
        });
        
        // Form validation and submission
        document.getElementById('treatment-form').addEventListener('submit', function(event) {
          event.preventDefault();
          
          // Simple validation
          const patientName = document.getElementById('patient-name').value.trim();
          const countryCode = document.getElementById('country-code').value.trim();
          const contactNumber = document.getElementById('contact-number').value.trim();
          const country = document.getElementById('country').value;
          
          if (!patientName || !countryCode || !contactNumber || country === '0') {
            alert('Please fill in all required fields.');
            return;
          }
          
          // You can add more form validation and submission logic here
          alert('Thank you! Your information has been submitted. We will contact you shortly with your personalized treatment plan.');
          
          // Optionally close the modal after submission
          // var modal = bootstrap.Modal.getInstance(modalElement);
          // if (modal) modal.hide();
        });
        
        // Limit the input length for telephone number
        document.getElementById('contact-number').addEventListener('input', function() {
          if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
          }
        });
      });
    </script>

 
    
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize the carousel with auto-sliding
    var bannerCarousel = new bootstrap.Carousel(document.getElementById('truhBannerCarousel'), {
      interval: 3000, // Auto-slide every 5 seconds
      wrap: true,     // Continuous loop
      keyboard: true, // Enable keyboard navigation
      pause: 'hover', // Pause on hover
      touch: true     // Enable touch swiping on mobile
    });
  });
</script>
<script>
// Auto-open modal when page loads
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('treatmentModal'), {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();
    }, 1000); // Opens after 1 second
});
</script>

  </body>
</html>
