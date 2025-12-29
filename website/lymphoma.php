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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" fill="rgba(255,255,255,0.1)"><path d="M0,0L60,10C120,20,240,40,360,46.7C480,53,600,47,720,50C840,53,960,67,1080,76.7C1200,87,1320,93,1380,96.7L1440,100L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        /* Section Styling */
        .section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--light-purple));
            border-radius: 2px;
        }

        /* Lymphoma Definition Section */
        .lymphoma-section {
            background: var(--white);
        }

        .lymphoma-card {
            background: var(--light-bg);
            border-radius: var(--border-radius);
            padding: 3rem;
            box-shadow: var(--box-shadow);
            border-left: 6px solid var(--primary);
            margin-bottom: 3rem;
        }

        .lymphoma-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 2rem;
            text-align: center;
        }

        .lymphoma-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .type-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .type-card:hover {
            transform: translateY(-5px);
        }

        .type-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .type-card h4 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* Diagnostic Tools */
        .diagnostic-section {
            background: var(--light-bg);
        }

        .diagnostic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .diagnostic-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .diagnostic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(109, 1, 7, 0.15);
        }

        .diagnostic-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .diagnostic-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* Treatment Options */
        .treatment-section {
            background: var(--white);
        }

        .treatment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .treatment-card {
            background: var(--light-bg);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-left: 6px solid var(--primary);
            position: relative;
        }

        .treatment-card:hover {
            transform: translateY(-5px);
            background: var(--white);
            box-shadow: 0 12px 30px rgba(109, 1, 7, 0.15);
        }

        .treatment-number {
            background: var(--primary);
            color: var(--white);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            position: absolute;
            top: -25px;
            left: 2rem;
        }

        .treatment-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
            margin-top: 1rem;
        }

        .treatment-description {
            margin-bottom: 1rem;
        }

        .treatment-bullets {
            list-style: none;
            padding: 0;
        }

        .treatment-bullets li {
            padding: 0.3rem 0;
            padding-left: 1.5rem;
            position: relative;
        }

        .treatment-bullets li::before {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        /* Warning Signs */
        .warning-section {
            background: var(--light-bg);
        }

        .warning-intro {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        .warning-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .warning-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .warning-card:hover {
            transform: translateY(-3px);
        }

        .warning-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .warning-text {
            font-weight: 600;
            color: var(--primary);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary), var(--light-purple));
            color: var(--white);
            padding: 80px 0;
            text-align: center;
        }

        .cta-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.4rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .cta-tagline {
            font-size: 1.2rem;
            margin-bottom: 3rem;
            font-style: italic;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .cta-btn {
            background: var(--white);
            color: var(--primary);
            border: none;
            padding: 1.2rem 2.5rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            transition: var(--transition);
            box-shadow: var(--box-shadow);
            font-size: 1.1rem;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            color: var(--primary);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .section-title {
                font-size: 2.2rem;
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

            .treatment-grid {
                grid-template-columns: 1fr;
            }

            .lymphoma-types {
                grid-template-columns: 1fr;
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
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">What Is Lymphoma?</h1>
                </div>
                <div class="col-lg-6">
                    <div>
                        <img src="assets/Advanced.webp" class="img-fluid" style="border-radius:10px">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lymphoma Definition Section -->
    <section class="section lymphoma-section">
        <div class="container">
            <div class="lymphoma-card">
                <div class="lymphoma-icon">
                    <i class="fas fa-microscope"></i>
                </div>
                <p class="lead text-center mb-4">Lymphoma occurs when white blood cells (lymphocytes) grow abnormally and form tumors. There are two main types:</p>
                
                <div class="lymphoma-types">
                    <div class="type-card">
                        <div class="type-icon">
                            <i class="fas fa-dna"></i>
                        </div>
                        <h4>Hodgkin Lymphoma (HL)</h4>
                        <p>Characterized by the presence of Reed-Sternberg cells</p>
                    </div>
                    <div class="type-card">
                        <div class="type-icon">
                            <i class="fas fa-virus"></i>
                        </div>
                        <h4>Non-Hodgkin Lymphoma (NHL)</h4>
                        <p>More common and includes multiple subtypes</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Diagnostic Tools Section -->
    <section class="section diagnostic-section">
        <div class="container">
            <h2 class="section-title">Advanced Diagnostic Tools</h2>
            
            <div class="diagnostic-grid">
                <div class="diagnostic-card">
                    <div class="diagnostic-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="diagnostic-title">Lymph node biopsy & immunophenotyping</h3>
                </div>
                <div class="diagnostic-card">
                    <div class="diagnostic-icon">
                        <i class="fas fa-x-ray"></i>
                    </div>
                    <h3 class="diagnostic-title">PET-CT and MRI to evaluate spread</h3>
                </div>
                <div class="diagnostic-card">
                    <div class="diagnostic-icon">
                        <i class="fas fa-vial"></i>
                    </div>
                    <h3 class="diagnostic-title">Molecular and genetic testing to personalize therapy</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Treatment Options -->
    <section class="section treatment-section">
        <div class="container">
            <h2 class="section-title">Advanced Lymphoma Treatment Options</h2>
            
            <div class="treatment-grid">
                <div class="treatment-card">
                    <div class="treatment-number">1</div>
                    <h3 class="treatment-title">Chemotherapy</h3>
                    <ul class="treatment-bullets">
                        <li>Chemotherapy is a treatment that uses anti-cancer drugs to destroy or slow the growth of cancer cells throughout the body</li>
                        <li>Apollo offers protocol-driven, patient-specific chemotherapy to maximize results</li>
                    </ul>
                </div>
                
                <div class="treatment-card">
                    <div class="treatment-number">2</div>
                    <h3 class="treatment-title">Targeted Therapy</h3>
                    <ul class="treatment-bullets">
                        <li>Uses drugs that specifically target cancerous cells, sparing healthy cells</li>
                        <li>Especially effective in certain Non-Hodgkin Lymphoma subtypes</li>
                    </ul>
                </div>
                
                <div class="treatment-card">
                    <div class="treatment-number">3</div>
                    <h3 class="treatment-title">Immunotherapy</h3>
                    <ul class="treatment-bullets">
                        <li>Helps the body's immune system recognize and attack lymphoma cells</li>
                        <li>Includes monoclonal antibodies and CAR T-cell therapy for select patients</li>
                    </ul>
                </div>
                
                <div class="treatment-card">
                    <div class="treatment-number">4</div>
                    <h3 class="treatment-title">Radiation Therapy</h3>
                    <ul class="treatment-bullets">
                        <li>High-precision external beam radiation may be used for localized lymphoma</li>
                        <li>Often combined with chemotherapy in early-stage Hodgkin Lymphoma</li>
                    </ul>
                </div>
                
                <div class="treatment-card">
                    <div class="treatment-number">5</div>
                    <h3 class="treatment-title">Bone Marrow/Stem Cell Transplant</h3>
                    <ul class="treatment-bullets">
                        <li>Recommended for relapsed or aggressive cases</li>
                        <li>Apollo offers autologous and allogeneic transplants in sterile, high-tech transplant units</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Warning Signs -->
    <section class="section warning-section">
        <div class="container">
            <h2 class="section-title">Warning Signs of Lymphoma</h2>
            <p class="warning-intro">Early symptoms can be subtle. Consult a specialist if you notice:</p>
            
            <div class="warning-grid">
                <div class="warning-card">
                    <div class="warning-icon">
                        <i class="fas fa-circle-nodes"></i>
                    </div>
                    <p class="warning-text">Swollen lymph nodes (neck, armpits, or groin)</p>
                </div>
                
                <div class="warning-card">
                    <div class="warning-icon">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <p class="warning-text">Fever, night sweats, or unexplained weight loss</p>
                </div>
                
                <div class="warning-card">
                    <div class="warning-icon">
                        <i class="fas fa-tired"></i>
                    </div>
                    <p class="warning-text">Fatigue or breathlessness</p>
                </div>
                
                <div class="warning-card">
                    <div class="warning-icon">
                        <i class="fas fa-lungs"></i>
                    </div>
                    <p class="warning-text">Persistent cough or chest pain</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2 class="cta-title">Take Action Today — Early Treatment Saves Lives</h2>
                    <p class="cta-subtitle">Revolutionizing Lymphoma Treatment with Innovation</p>
                    <p class="cta-tagline">Book your expert consultation now</p>
                    
                    <div class="cta-buttons">
                        <a href="tel:+911171791090" class="cta-btn">
                            <i class="fas fa-phone"></i>
                            Call us at: +91-11-71791090
                        </a>
                        <a href="https://delhi.apollohospitals.com" class="cta-btn" target="_blank">
                            <i class="fas fa-calendar-alt"></i>
                            Visit: delhi.apollohospitals.com
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.treatment-card, .warning-card, .diagnostic-card, .type-card');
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
