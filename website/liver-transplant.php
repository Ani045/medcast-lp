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
            content: "ðŸ“ž";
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
      <a href="index.php" class="side-cta second-opinion">
          Free Second Opinion
      </a>
      <!-- <a href="https://wa.me/+918800154003" class="side-cta whatsapp" target="_blank">
          <span class="whatsapp-icon">ðŸ’¬</span>
      </a> -->
  </div>
    

    
    
  
    


    <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
    
      <?php include('header.php'); ?>


   
      <main>

    <style>
       
     /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: var(--white);
            padding: 35px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,0 1000,100 1000,0"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Section Styling */
        .section {
            padding: 60px 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--light-purple));
            border-radius: 2px;
        }

        /* Cards */
        .feature-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: var(--transition);
            border: 1px solid rgba(109, 1, 7, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(109, 1, 7, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* Benefits Section */
        .benefits-section {
            background: var(--light-bg);
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .benefit-item:hover {
            transform: translateX(5px);
        }

        .benefit-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-right: 1rem;
            min-width: 60px;
        }

        .benefit-content h4 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Statistics */
        .stats-section {
            background: var(--primary);
            color: var(--white);
            padding: 60px 0;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Donor Section */
        .donor-section {
            background: var(--white);
        }

        .donor-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .donor-card {
            background: var(--light-bg);
            border-radius: var(--border-radius);
            padding: 2rem;
            border-left: 5px solid var(--primary);
            transition: var(--transition);
        }

        .donor-card:hover {
            background: var(--white);
            box-shadow: var(--box-shadow);
        }

        .donor-card h4 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .donor-requirements {
            list-style: none;
            padding: 0;
        }

        .donor-requirements li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(109, 1, 7, 0.1);
        }

        .donor-requirements li:last-child {
            border-bottom: none;
        }

        .donor-requirements li::before {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        /* FAQ Section */
        .faq-section {
            background: var(--light-bg);
        }

        .faq-item {
            background: var(--white);
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .faq-question {
            background: var(--white);
            border: none;
            padding: 1.5rem;
            width: 100%;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .faq-question:hover {
            background: var(--light-bg);
        }

        .faq-question::after {
            content: '+';
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .faq-question.active::after {
            content: '−';
        }

        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .faq-answer.active {
            max-height: 200px;
            padding: 1.5rem;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary), var(--light-purple));
            color: var(--white);
            padding: 80px 0;
            text-align: center;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .cta-btn {
            background: var(--white);
            color: var(--primary);
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            box-shadow: var(--box-shadow);
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            color: var(--primary);
        }

        .whatsapp-btn {
            background: var(--whatsapp-green);
            color: var(--white);
        }

        .whatsapp-btn:hover {
            background: #128C7E;
            color: var(--white);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .benefit-item {
                flex-direction: column;
                text-align: center;
            }

            .benefit-icon {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-on-scroll {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>

   <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Advanced Liver Transplant Services</h1>
                    <p class="hero-subtitle">Apollo Hospitals Delhi offers world-class liver transplant care with expert surgeons, advanced technology, and comprehensive support for your journey to better health.</p>
                </div>
                <div class="col-lg-6">
                    <div>
                        <img src="assets/Liver.webp" class="img-fluid" style="border-radius:10px">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Overview Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Expert Liver Transplant Care</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <p class="lead">A liver transplant is a surgery where a damaged or failing liver is replaced with a healthy one from a donor. This treatment is often recommended for people with severe liver disease or liver failure.</p>
                        <p>Every patient is carefully checked to make sure they are fit for the surgery and matched with a suitable donor. The transplant is performed by a skilled team using modern medical technology to ensure safety and better outcomes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Apollo Section -->
    <section class="section benefits-section">
        <div class="container">
            <h2 class="section-title">Why Choose Apollo Hospital Delhi?</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Expert Liver Transplant Team</h4>
                            <p>Apollo has a highly experienced team of liver transplant surgeons and critical care specialists who work together to ensure the best possible outcomes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Advanced Technology</h4>
                            <p>The hospital is equipped with modern operation theatres, advanced ICU facilities, and the latest surgical tools for safe complex liver transplants.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Comprehensive Care</h4>
                            <p>From diagnosis and donor matching to surgery and post-transplant recovery, Apollo offers complete care under one roof with personalized treatment plans.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Living & Deceased Donor Transplants</h4>
                            <p>Apollo performs both living donor and deceased donor liver transplants, giving patients more options and reducing waiting time.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>High Success Rates</h4>
                            <p>Apollo Hospital Delhi has a strong track record of successful liver transplants with excellent survival and recovery rates.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>International Standards</h4>
                            <p>Apollo follows global best practices in transplant surgery, infection control, and patient safety, preferred by both Indian and international patients.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="stat-item">
                        <div class="stat-number">5,000+</div>
                        <div class="stat-label">Liver Transplants Performed</div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Pediatric Liver Transplants</div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="stat-item">
                        <div class="stat-number">95%+</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits of Liver Transplant -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Benefits of Liver Transplant</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-filter"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Restores Liver Function</h4>
                            <p>The new liver takes over filtering toxins, making proteins, and helping digestion, improving your overall health.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Increases Life Expectancy</h4>
                            <p>For many patients with liver failure, a transplant can add many healthy years to their life.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-smile"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Relieves Symptoms</h4>
                            <p>Common problems like jaundice, swelling, fatigue, and confusion often get better or go away after transplant.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Improves Energy and Strength</h4>
                            <p>Patients usually feel much stronger and have more energy to enjoy daily activities.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Donor Information Section -->
    <section class="section donor-section">
        <div class="container">
            <h2 class="section-title">Who Is a Good Liver Donor?</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <p class="lead text-center mb-5">A good liver donor is someone who is healthy and a good match for the person needing a liver transplant. Liver donors can be living or deceased.</p>
                </div>
            </div>
            <div class="donor-types">
                <div class="donor-card">
                    <h4><i class="fas fa-heart text-danger me-2"></i>Living Donors</h4>
                    <p>Living donors are usually close family members or sometimes friends who are willing to donate a part of their liver. Because the liver can grow back, a healthy person can live well after donating a portion of their liver.</p>
                    <h5>Requirements for Living Donors:</h5>
                    <ul class="donor-requirements">
                        <li>Be in good overall health, with no serious diseases</li>
                        <li>Have compatible blood type with the recipient</li>
                        <li>Pass thorough medical tests</li>
                        <li>Be emotionally ready and willing to donate</li>
                    </ul>
                </div>
                <div class="donor-card">
                    <h4><i class="fas fa-gift text-info me-2"></i>Deceased Donors</h4>
                    <p>Deceased donors are people who have passed away and donated their organs through official organ donation programs. Their livers are carefully matched to recipients to ensure a safe and successful transplant.</p>
                    <h5>Deceased Donor Process:</h5>
                    <ul class="donor-requirements">
                        <li>Organs donated through official programs</li>
                        <li>Careful matching to recipients</li>
                        <li>Strict medical evaluation</li>
                        <li>Coordination with transplant centers</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Post Transplant Care -->
    <section class="section benefits-section">
        <div class="container">
            <h2 class="section-title">Post Transplant Care and Recovery</h2>
            <div class="row">
                <div class="col-lg-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-hospital-alt"></i>
                        </div>
                        <div class="feature-title">Hospital Stay</div>
                        <p>You will stay in the hospital for some days after surgery so doctors can watch you closely and ensure your new liver is working properly.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div class="feature-title">Medications</div>
                        <p>You will take medicines every day to prevent your body from rejecting the new liver. These medicines are very important and must be taken as prescribed.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div class="feature-title">Regular Check-Ups</div>
                        <p>After leaving the hospital, you will need regular visits for blood tests and check-ups to ensure your liver stays healthy.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-apple-alt"></i>
                        </div>
                        <div class="feature-title">Healthy Lifestyle</div>
                        <p>You will be advised to eat a balanced diet, avoid alcohol and smoking, and stay active to help your liver stay strong.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="feature-title">Infection Prevention</div>
                        <p>Since your medicines lower your body's ability to fight infections, it's important to take care to avoid getting sick.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            What is a liver transplant?
                        </button>
                        <div class="faq-answer">
                            <p>A liver transplant is a surgery to replace a damaged liver with a healthy one from a donor.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Who needs a liver transplant?
                        </button>
                        <div class="faq-answer">
                            <p>People with severe liver disease or liver failure may need a liver transplant to improve their health and quality of life.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Who can donate a liver?
                        </button>
                        <div class="faq-answer">
                            <p>A liver can come from a living donor, usually a close family member, or from a deceased donor through an organ donation program.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How long does the surgery take?
                        </button>
                        <div class="faq-answer">
                            <p>Liver transplant surgery usually takes several hours, depending on the patient's condition.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Is liver transplant safe?
                        </button>
                        <div class="faq-answer">
                            <p>Yes, liver transplant is a common and safe procedure when done by experienced doctors, like those at Apollo Hospitals Delhi.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How long will I stay in the hospital after surgery?
                        </button>
                        <div class="faq-answer">
                            <p>Most patients stay in the hospital for about 1 to 2 weeks to recover and be closely monitored.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            Can I live a normal life after a liver transplant?
                        </button>
                        <div class="faq-answer">
                            <p>Yes, many patients return to their normal activities, including work and hobbies, after recovery.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="cta-title">Take the Next Step Towards a Healthy Life</h2>
                    <p class="lead">If you or a loved one needs a liver transplant, Apollo Hospitals Delhi is here to help. With expert doctors, modern technology, and full support before and after surgery, we provide the best care for your transplant journey.</p>
                    <div class="cta-buttons">
                        <a href="tel:+911234567890" class="cta-btn">
                            <i class="fas fa-phone"></i>
                            Call us today
                        </a>
                        <a href="#" class="cta-btn">
                            <i class="fas fa-calendar-alt"></i>
                            Schedule Appointment
                        </a>
                        <a href="#" class="cta-btn whatsapp-btn">
                            <i class="fab fa-whatsapp"></i>
                            Chat on WhatsApp
                        </a>
                    </div>
                    <p class="mt-4">Start your path to better health with Apollo Hospitals Delhi — your trusted partner for safe and successful liver transplants.</p>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const isActive = element.classList.contains('active');
            
            // Close all other FAQs
            document.querySelectorAll('.faq-question').forEach(q => {
                q.classList.remove('active');
                q.nextElementSibling.classList.remove('active');
            });
            
            // Toggle current FAQ
            if (!isActive) {
                element.classList.add('active');
                answer.classList.add('active');
            }
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.feature-card, .benefit-item, .donor-card');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('animate-on-scroll');
                }
            });
        }

        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
    </script>


     
     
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
