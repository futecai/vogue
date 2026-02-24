<?php include "header.php"; ?>

<!-- Add AOS and Font Awesome if not in header -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
    /* Primary Colors - Main brand colors */
    --primary-color: #0056b3;        /* Deep Engineering Blue */
    --primary-dark: #003d82;          /* Darker Blue for hover */
    --primary-light: #4d8fd8;         /* Lighter Blue for accents */
    
    /* Secondary Colors */
    --secondary-color: #dc3545;        /* Safety Red for alerts/accents */
    --secondary-dark: #b02a37;
    --secondary-light: #e35d6a;
    
    /* Industrial Accent Colors */
    --steel-gray: #4a5568;             /* Steel gray for text */
    --concrete-gray: #718096;           /* Concrete gray for secondary text */
    --aluminum: #cbd5e0;                /* Light aluminum for borders */
    --copper: #b87333;                   /* Copper accent */
    --warning-yellow: #ffc107;           /* Warning/Caution yellow */
    
    /* Neutral Colors */
    --dark: #1e2a3a;                    /* Dark navy for headers */
    --gray: #4a5568;                     /* Main gray */
    --light-gray: #f7fafc;                /* Light background */
    --white: #ffffff;                     /* White */
    --off-white: #f8f9fa;                 /* Off-white backgrounds */
    
    /* Semantic Colors */
    --success: #28a745;                  /* Success messages */
    --warning: #ffc107;                   /* Warning messages */
    --error: #dc3545;                      /* Error messages */
    --info: #17a2b8;                        /* Info messages */
    
    /* Background Colors */
    --bg-primary: var(--white);
    --bg-secondary: var(--light-gray);
    --bg-dark: var(--dark);
    --bg-industrial: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    
    /* Text Colors */
    --text-primary: var(--dark);
    --text-secondary: var(--steel-gray);
    --text-light: var(--white);
    
    /* Border Colors */
    --border-color: #dee2e6;
    --border-focus: var(--primary-color);
    
    /* Shadow */
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px rgba(0,0,0,0.07);
    --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
    --shadow-industrial: 0 20px 40px rgba(0,86,179,0.1);
    
    /* Gradient */
    --gradient-primary: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    --gradient-industrial: linear-gradient(135deg, #2c3e50, #3498db);
    --gradient-steel: linear-gradient(135deg, #4a5568, #2d3748);
    
    /* Engineering Patterns */
    --grid-pattern: repeating-linear-gradient(45deg, rgba(0,86,179,0.02) 0px, rgba(0,86,179,0.02) 10px, transparent 10px, transparent 20px);
    --blueprint-pattern: repeating-linear-gradient(0deg, rgba(0,86,179,0.03) 0px, rgba(0,86,179,0.03) 1px, transparent 1px, transparent 10px);
}

/* Engineering-specific typography */
.engineering-font {
    font-family: 'Roboto', 'Segoe UI', sans-serif;
    letter-spacing: 0.3px;
}

.technical-text {
    font-family: 'Courier New', monospace;
    background: var(--light-gray);
    padding: 2px 6px;
    border-radius: 4px;
    border-left: 3px solid var(--primary-color);
}

/* Blueprint lines effect */
.blueprint-bg {
    position: relative;
    overflow: hidden;
}

.blueprint-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--blueprint-pattern);
    pointer-events: none;
    z-index: 1;
}

/* Engineering specifications badge */
.spec-badge {
    display: inline-block;
    padding: 4px 12px;
    background: var(--primary-color);
    color: white;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 20px;
    margin-bottom: 15px;
}

.spec-badge.light {
    background: rgba(255,255,255,0.1);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
}

/* Animations */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes drawLine {
    from { stroke-dashoffset: 1000; }
    to { stroke-dashoffset: 0; }
}

@keyframes slideDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Loading Spinner - Engineering style */
.loader {
    border: 4px solid var(--light-gray);
    border-top: 4px solid var(--primary-color);
    border-right: 4px solid var(--secondary-color);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

/* Responsive Design */
@media (max-width: 768px) {
    .welcome-intro h1 {
        font-size: 2.5rem !important;
    }
    .single-promo, .single-service {
        margin-bottom: 20px;
    }
    .contact-box form {
        padding: 20px !important;
    }
    
    /* Mobile navigation adjustments */
    .navbar .nav-link {
        padding: 12px 15px !important;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    
    .navbar .dropdown-menu {
        border: none;
        box-shadow: none;
        padding-left: 20px;
    }
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
    scroll-padding-top: 80px; /* Accounts for fixed header */
}

/* Hover transitions */
.single-promo, .single-service, .single-case-studies, .btn {
    transition: all 0.3s ease;
}

/* Professional button styles */
.btn-primary-eng {
    background: var(--gradient-primary);
    color: var(--white);
    padding: 12px 30px;
    font-weight: 600;
    border-radius: 4px;
    border: none;
    display: inline-block;
    text-decoration: none;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.9rem;
    box-shadow: var(--shadow-sm);
    cursor: pointer;
}

.btn-primary-eng:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    background: var(--gradient-primary);
    color: var(--white);
    text-decoration: none;
}

.btn-outline-eng {
    border: 2px solid var(--primary-color);
    background: transparent;
    color: var(--primary-color);
    padding: 10px 28px;
    font-weight: 600;
    border-radius: 4px;
    display: inline-block;
    text-decoration: none;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.9rem;
    cursor: pointer;
}

.btn-outline-eng:hover {
    background: var(--primary-color);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    text-decoration: none;
}

.btn-outline-eng.white {
    border-color: var(--white);
    color: var(--white);
}

.btn-outline-eng.white:hover {
    background: var(--white);
    color: var(--primary-color);
}

.btn-outline-eng.active {
    background: var(--primary-color);
    color: white;
}

/* Form styles - Engineering precision */
.form-control {
    height: 50px;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    padding: 0 15px;
    transition: all 0.3s ease;
    width: 100%;
    font-size: 16px;
    font-family: 'Roboto', sans-serif;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(0,86,179,0.1);
    outline: none;
}

textarea.form-control {
    height: auto;
    padding: 15px;
    resize: vertical;
    min-height: 120px;
}

/* ===== STICKY NAVIGATION BAR STYLES ===== */
header, .header, .navbar, .navigation, .main-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    background: var(--white) !important;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    border-bottom: 3px solid var(--primary-color);
    z-index: 9999 !important;
    animation: slideDown 0.5s ease;
    padding: 5px 0 !important;
}

/* Navigation container */
.navbar {
    background: var(--white) !important;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    padding: 10px 0;
    border-bottom: 3px solid var(--primary-color);
    transition: all 0.3s ease;
}

/* Navigation links */
.navbar .nav-link,
.navbar a,
.navbar .menu-item a {
    color: var(--dark) !important;
    font-weight: 500;
    transition: color 0.3s ease;
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
    padding: 10px 15px !important;
    position: relative;
}

/* Hover effect with bottom line */
.navbar .nav-link::after,
.navbar .menu-item a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background: var(--primary-color);
    transition: width 0.3s ease;
}

.navbar .nav-link:hover::after,
.navbar .menu-item a:hover::after {
    width: 70%;
}

.navbar .nav-link:hover,
.navbar a:hover,
.navbar .menu-item a:hover {
    color: var(--primary-color) !important;
}

/* Logo styling */
.navbar .logo img,
.navbar-brand img {
    filter: none;
    height: 50px;
    transition: all 0.3s ease;
}

/* Mobile menu toggle */
.navbar-toggler {
    border-color: var(--dark) !important;
    padding: 8px 12px;
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(0, 0, 0, 0.5)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
}

/* Active menu item */
.navbar .nav-link.active,
.navbar .menu-item.current-menu-item a {
    color: var(--primary-color) !important;
    font-weight: 600;
}

.navbar .nav-link.active::after,
.navbar .menu-item.current-menu-item a::after {
    width: 70%;
}

/* Dropdown menu */
.navbar .dropdown-menu {
    background: var(--white);
    border: none;
    box-shadow: var(--shadow-md);
    border-radius: 4px;
    border-top: 3px solid var(--primary-color);
    margin-top: 10px;
    animation: slideDown 0.3s ease;
}

.navbar .dropdown-item {
    color: var(--dark);
    padding: 10px 20px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.navbar .dropdown-item:hover {
    background: var(--light-gray);
    color: var(--primary-color);
    padding-left: 25px;
}

/* Shrink navigation on scroll */
.navbar.navbar-shrink {
    padding: 5px 0;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.navbar.navbar-shrink .navbar-brand img {
    height: 40px;
}

/* Add padding to body to account for fixed header */
body {
    padding-top: 80px !important;
}

@media (max-width: 768px) {
    body {
        padding-top: 70px !important;
    }
    
    .navbar .navbar-collapse {
        background: var(--white);
        max-height: 400px;
        overflow-y: auto;
        border-radius: 8px;
        box-shadow: var(--shadow-md);
        margin-top: 10px;
        padding: 10px 0;
    }
}

/* Engineering section headings */
.section-heading-eng {
    position: relative;
    padding-bottom: 20px;
    margin-bottom: 30px;
}

.section-heading-eng h2 {
    color: var(--dark);
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.section-heading-eng .heading-line {
    width: 80px;
    height: 4px;
    background: var(--gradient-primary);
    margin: 0 auto;
    position: relative;
}

.section-heading-eng .heading-line::before {
    content: '';
    position: absolute;
    width: 40px;
    height: 4px;
    background: var(--secondary-color);
    left: -50px;
    top: 0;
}

.section-heading-eng .heading-line::after {
    content: '';
    position: absolute;
    width: 40px;
    height: 4px;
    background: var(--secondary-color);
    right: -50px;
    top: 0;
}

/* Engineering stats counter */
.stat-item {
    text-align: center;
    padding: 30px;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow-sm);
    border-bottom: 3px solid var(--primary-color);
}

.stat-number {
    font-size: 3rem;
    font-weight: 700;
    color: var(--primary-color);
    line-height: 1;
    margin-bottom: 10px;
}

.stat-label {
    color: var(--steel-gray);
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Custom checkbox styling */
.custom-control-input:checked ~ .custom-control-label::before {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}
</style>

<!-- Loading Spinner -->
<div id="loadingSpinner" 
     style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: var(--white); z-index: 99999; display: flex; 
            align-items: center; justify-content: center;">
    <div class="loader"></div>
</div>

<!-- ***** Engineering Hero Section Start ***** -->
<section id="home" class="section welcome-area overflow-hidden d-flex align-items-center blueprint-bg" 
         style="background: var(--gradient-industrial); min-height: 100vh; position: relative;">
    <!-- Engineering grid overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center">
            <!-- Welcome Intro Start -->
            <div class="col-12 col-md-7">
                <?php
                $rr=mysqli_query($con,"SELECT * FROM static");
                $r = mysqli_fetch_row($rr);
                $stitle = $r[1];
                $stext=$r[2];
                ?>
                <div class="welcome-intro" data-aos="fade-right">
                    <span class="spec-badge light" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3);">EST. 2024 • ENGINEERING EXCELLENCE</span>
                    <h1 class="text-white" style="font-size: 3.8rem; font-weight: 800; line-height: 1.2; text-transform: uppercase; letter-spacing: 3px; margin-top: 20px;">
                        <?php print $stitle?>
                    </h1>
                    <p class="text-white my-4" style="font-size: 1.2rem; opacity: 0.95; max-width: 90%;">
                        <?php print $stext?>
                    </p>
                    
                    <!-- Engineering Specifications -->
                    <div class="d-flex mb-4" style="gap: 30px;">
                        <div>
                            <span style="color: white; font-size: 0.9rem; opacity: 0.8;">ISO 9001:2024</span>
                            <div style="width: 40px; height: 2px; background: var(--secondary-color); margin-top: 5px;"></div>
                        </div>
                        <div>
                            <span style="color: white; font-size: 0.9rem; opacity: 0.8;">OSHA COMPLIANT</span>
                            <div style="width: 40px; height: 2px; background: var(--secondary-color); margin-top: 5px;"></div>
                        </div>
                        <div>
                            <span style="color: white; font-size: 0.9rem; opacity: 0.8;">PE CERTIFIED</span>
                            <div style="width: 40px; height: 2px; background: var(--secondary-color); margin-top: 5px;"></div>
                        </div>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="button-group">
                        <a href="#contact" class="btn-primary-eng" style="background: var(--secondary-color); margin-right: 15px;">Request Engineering Quote</a>
                        <a href="#service" class="btn-outline-eng white">View Engineering Services</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5">
                <!-- Engineering Technical Illustration -->
                <div class="welcome-thumb-wrapper mt-5 mt-md-0" data-aos="fade-left" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.2);">
                    <span class="welcome-thumb-1">
                        <img class="welcome-animation d-block ml-auto" 
                             src="assets/img/welcome/thumb_1.png" 
                             alt="Engineering Solutions" 
                             style="animation: float 6s ease-in-out infinite; max-width: 100%; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));">
                    </span>
                    <!-- Engineering specs overlay -->
                    <div class="mt-3 text-center">
                        <span style="color: white; font-size: 0.8rem; background: rgba(255,255,255,0.15); padding: 5px 15px; border-radius: 20px; display: inline-block;">
                            <i class="fas fa-cog" style="margin-right: 5px;"></i> Precision Engineering • CAD/CAM • FEA Analysis
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Engineering Statistics Bar -->
    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.8); padding: 15px 0; z-index: 3;">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6">
                    <span style="color: white; font-size: 1.5rem; font-weight: 700;">500+</span>
                    <span style="color: var(--secondary-color); display: block; font-size: 0.8rem;">PROJECTS COMPLETED</span>
                </div>
                <div class="col-md-3 col-6">
                    <span style="color: white; font-size: 1.5rem; font-weight: 700;">50+</span>
                    <span style="color: var(--secondary-color); display: block; font-size: 0.8rem;">ENGINEERS</span>
                </div>
                <div class="col-md-3 col-6">
                    <span style="color: white; font-size: 1.5rem; font-weight: 700;">15</span>
                    <span style="color: var(--secondary-color); display: block; font-size: 0.8rem;">COUNTRIES</span>
                </div>
                <div class="col-md-3 col-6">
                    <span style="color: white; font-size: 1.5rem; font-weight: 700;">98%</span>
                    <span style="color: var(--secondary-color); display: block; font-size: 0.8rem;">CLIENT SATISFACTION</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Shape Bottom -->
    <div class="shape shape-bottom" style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; z-index: 2;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none" style="width: 100%; height: 100px;">
            <path class="shape-fill" fill="var(--white)" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7
                c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4
                c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"></path>
        </svg>
    </div>
</section>
<!-- ***** Engineering Hero Section End ***** -->

<!-- ***** Engineering Capabilities Section Start ***** -->
<section class="section promo-area ptb_100" style="background: var(--bg-secondary); padding: 100px 0; position: relative;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="section-heading-eng text-center" data-aos="fade-up">
                    <span class="spec-badge">ENGINEERING CAPABILITIES</span>
                    <h2>Why Choose Our Engineering Services</h2>
                    <div class="heading-line"></div>
                    <p class="mt-4" style="color: var(--steel-gray);">Leveraging advanced engineering principles, cutting-edge technology, and decades of industry experience to deliver precision solutions.</p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <?php
            $q="SELECT * FROM why_us ORDER BY id DESC LIMIT 3";
            $r123 = mysqli_query($con,$q);
            
            $engineering_icons = ['fa-drafting-compass', 'fa-calculator', 'fa-hard-hat'];
            $i = 0;
            
            while($ro = mysqli_fetch_array($r123)) {
                $title="$ro[title]";
                $detail="$ro[detail]";
                $icon = $engineering_icons[$i % 3];
            ?>
            <div class='col-12 col-md-6 col-lg-4 res-margin' data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                <div class='single-promo text-center p-5' 
                     style='background: var(--white); border-radius: 8px; box-shadow: var(--shadow-sm); 
                            cursor: pointer; height: 100%; border-bottom: 3px solid transparent;
                            transition: all 0.3s ease; position: relative; overflow: hidden;'
                     onmouseover="this.style.boxShadow='var(--shadow-lg)'; this.style.transform='translateY(-10px)'; this.style.borderBottomColor='var(--primary-color)';"
                     onmouseout="this.style.boxShadow='var(--shadow-sm)'; this.style.transform='translateY(0)'; this.style.borderBottomColor='transparent';">
                    
                    <!-- Engineering pattern overlay -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: var(--gradient-primary);"></div>
                    
                    <div style="width: 90px; height: 90px; background: linear-gradient(135deg, var(--primary-color)10, var(--primary-light)10); 
                                border-radius: 50%; margin: 0 auto 25px; display: flex; align-items: center; 
                                justify-content: center; border: 2px dashed var(--primary-color);">
                        <i class="fas <?php echo $icon; ?>" style="color: var(--primary-color); font-size: 40px;"></i>
                    </div>
                    
                    <h3 class='mb-3' style='color: var(--dark); font-weight: 700; font-size: 1.3rem;'><?php echo $title?></h3>
                    
                    <!-- Technical specs mini -->
                    <div style="background: var(--light-gray); padding: 8px; border-radius: 4px; margin-bottom: 15px; font-size: 0.8rem; color: var(--steel-gray);">
                        <span><i class="fas fa-check-circle" style="color: var(--primary-color);"></i> ANSI Compliant</span>
                        <span class="mx-2">|</span>
                        <span><i class="fas fa-check-circle" style="color: var(--primary-color);"></i> ISO Certified</span>
                    </div>
                    
                    <p style='color: var(--steel-gray); line-height: 1.8;'><?php echo $detail?></p>
                    
                    <a href="#" class="btn-outline-eng mt-3" style="font-size: 0.8rem; padding: 8px 20px;">View Engineering Specifications</a>
                </div>
            </div>
       01     <?php
                $i++;
            }
            ?>
        </div>
    </div>
</section>
<!-- ***** Engineering Capabilities Section End ***** -->

<!-- ***** Engineering Services Section Start ***** -->
<section id="service" class="section service-area ptb_150" 
         style="background: var(--white); padding: 150px 0; position: relative;">
    <!-- Blueprint background effect -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--blueprint-pattern); opacity: 0.5; pointer-events: none;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="section-heading-eng text-center" data-aos="fade-up">
                    <span class="spec-badge">OUR ENGINEERING DISCIPLINES</span>
                    <h2><?php print $service_title?></h2>
                    <div class="heading-line"></div>
                    <p class="mt-4" style="color: var(--steel-gray);"><?php print $service_text?></p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <?php
            $qs="SELECT * FROM service ORDER BY id DESC LIMIT 6";
            $r1 = mysqli_query($con,$qs);
            
            $service_icons = [
                'fa-hard-hat',           // Civil/Structural
                'fa-cogs',                // Mechanical
                'fa-bolt',                 // Electrical
                'fa-water',                 // Plumbing/HVAC
                'fa-drafting-compass',      // Design
                'fa-chart-line'              // Project Management
            ];
            
            $engineering_fields = [
                'Structural Engineering',
                'Mechanical Systems',
                'Electrical Engineering',
                'HVAC & Plumbing',
                'CAD/ BIM Services',
                'Construction Management'
            ];
            
            $j = 0;
            
            while($rod = mysqli_fetch_array($r1)) {
                $id="$rod[id]";
                $serviceg="$rod[service_title]";
                $service_desc="$rod[service_desc]";
                $icon = $service_icons[$j % 6];
                $field = $engineering_fields[$j % 6];
            ?>
            <div class='col-12 col-md-6 col-lg-4 mb-4' data-aos="fade-up" data-aos-delay="<?php echo $j * 50; ?>">
                <div class='single-service p-4' 
                     style='background: var(--white); border-radius: 8px; 
                            box-shadow: var(--shadow-sm); transition: all 0.3s ease; 
                            border: 1px solid var(--border-color); height: 100%;
                            position: relative; overflow: hidden;'
                     onmouseover="this.style.boxShadow='var(--shadow-lg)'; this.style.transform='translateY(-5px)'; this.style.borderColor='var(--primary-color)';"
                     onmouseout="this.style.boxShadow='var(--shadow-sm)'; this.style.transform='translateY(0)'; this.style.borderColor='var(--border-color)';">
                    
                    <!-- Engineering discipline tag -->
                    <span style="position: absolute; top: 15px; right: 15px; background: var(--light-gray); padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; color: var(--steel-gray);">
                        <?php echo $field; ?>
                    </span>
                    
                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--primary-color)10, var(--primary-light)10); 
                                border-radius: 8px; margin-bottom: 20px; display: flex; 
                                align-items: center; justify-content: center;">
                        <i class="fas <?php echo $icon; ?>" style="color: var(--primary-color); font-size: 30px;"></i>
                    </div>
                    
                    <h3 class='mb-3' style='color: var(--dark); font-weight: 700; font-size: 1.3rem;'><?php echo $serviceg?></h3>
                    
                    <!-- Engineering specifications -->
                    <div class="d-flex mb-3" style="gap: 15px;">
                        <span style="font-size: 0.7rem; background: var(--light-gray); padding: 3px 8px; border-radius: 3px;">
                            <i class="fas fa-ruler"></i> Precision
                        </span>
                        <span style="font-size: 0.7rem; background: var(--light-gray); padding: 3px 8px; border-radius: 3px;">
                            <i class="fas fa-chart-bar"></i> Analysis
                        </span>
                    </div>
                    
                    <p style='color: var(--steel-gray); line-height: 1.8; margin-bottom: 20px; font-size: 0.95rem;'><?php echo substr($service_desc, 0, 120)?>...</p>
                    
                    <a class='service-btn mt-3 d-inline-flex align-items-center' 
                       href='servicedetail.php?id=<?php echo $id?>'
                       style='color: var(--primary-color); font-weight: 600; text-decoration: none;'>
                        View Technical Details <i class="fas fa-arrow-right ml-2" style="margin-left: 8px; font-size: 0.8rem;"></i>
                    </a>
                </div>
            </div>
            <?php
                $j++;
            }
            ?>
        </div>
        
        <div class="row justify-content-center mt-5">
            <a href="#" class="btn-primary-eng">Download Engineering Portfolio <i class="fas fa-download ml-2"></i></a>
        </div>
    </div>
</section>
<!-- ***** Engineering Services Section End ***** -->

<!-- ***** Engineering Portfolio Section Start ***** -->
<section id="portfolio" class="portfolio-area overflow-hidden ptb_100" style="background: var(--bg-secondary); padding: 100px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="section-heading-eng text-center" data-aos="fade-up">
                    <span class="spec-badge">FEATURED ENGINEERING PROJECTS</span>
                    <h2><?php print $port_title?></h2>
                    <div class="heading-line"></div>
                    <p class="mt-4" style="color: var(--steel-gray);"><?php print $port_text?></p>
                </div>
            </div>
        </div>
        
        <!-- Engineering Project Filter -->
        <div class="row justify-content-center mb-5">
            <div class="col-auto">
                <div class="btn-group" style="gap: 10px;">
                    <button class="btn-outline-eng active filter-btn" data-filter="all">All Projects</button>
                    <button class="btn-outline-eng filter-btn" data-filter="structural">Structural</button>
                    <button class="btn-outline-eng filter-btn" data-filter="mechanical">Mechanical</button>
                    <button class="btn-outline-eng filter-btn" data-filter="electrical">Electrical</button>
                    <button class="btn-outline-eng filter-btn" data-filter="civil">Civil</button>
                </div>
            </div>
        </div>
        
        <!-- Portfolio Items -->
        <div class="row items portfolio-items">
            <?php
            $q="SELECT * FROM portfolio ORDER BY id DESC LIMIT 6";
            $r123 = mysqli_query($con,$q);
            
            $k = 0;
            $project_types = ['structural', 'mechanical', 'electrical', 'civil', 'industrial', 'commercial'];
            $project_type_labels = ['Structural', 'Mechanical', 'Electrical', 'Civil', 'Industrial', 'Commercial'];
            
            while($ro = mysqli_fetch_array($r123)) {
                $id="$ro[id]";
                $port_title="$ro[port_title]";
                $port_desc="$ro[port_desc]";
                $ufile="$ro[ufile]";
                $project_type = $project_types[$k % 6];
                $project_label = $project_type_labels[$k % 6];
            ?>
            <div class='col-12 col-sm-6 col-lg-4 portfolio-item mb-4 <?php echo $project_type; ?>' data-aos="zoom-in" data-aos-delay="<?php echo $k * 100; ?>">
                <div class='single-case-studies' 
                     style='border-radius: 8px; overflow: hidden; box-shadow: var(--shadow-sm); 
                            position: relative; height: 300px;'>
                    
                    <!-- Project type badge -->
                    <span style="position: absolute; top: 15px; left: 15px; background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; z-index: 3; font-weight: 600;">
                        <?php echo $project_label; ?>
                    </span>
                    
                    <!-- Case Studies Thumb -->
                    <a href='portdetail.php?id=<?php echo $id?>' class="d-block h-100">
                        <img src='dashboard/uploads/portfolio/<?php echo $ufile?>' 
                             alt='<?php echo $port_title?>' 
                             style='width: 100%; height: 100%; object-fit: cover; 
                                    transition: transform 0.5s ease;'
                             onmouseover="this.style.transform='scale(1.1)';"
                             onmouseout="this.style.transform='scale(1)';">
                    </a>
                    
                    <!-- Case Studies Overlay with engineering data -->
                    <div class='case-studies-overlay'
                         style='position: absolute; top: 0; left: 0; right: 0; bottom: 0; 
                                background: linear-gradient(to top, rgba(0,53,102,0.95), rgba(0,86,179,0.85)); 
                                opacity: 0; transition: opacity 0.3s ease; display: flex; 
                                align-items: flex-end; padding: 25px; text-decoration: none; z-index: 2;'
                         onmouseover="this.style.opacity='1';"
                         onmouseout="this.style.opacity='0';">
                        
                        <div class='overlay-text w-100'>
                            <h4 class='text-white mb-2' style='font-size: 1.2rem; font-weight: 700; margin: 0;'>
                                <?php echo $port_title?>
                            </h4>
                            
                            <!-- Engineering specs -->
                            <div class="d-flex mb-2" style="gap: 15px;">
                                <span style="color: white; font-size: 0.7rem;"><i class="fas fa-hard-hat"></i> 2024</span>
                                <span style="color: white; font-size: 0.7rem;"><i class="fas fa-users"></i> PE Certified</span>
                            </div>
                            
                            <p class='text-white' style='opacity: 0.9; font-size: 0.9rem; margin-bottom: 15px;'>
                                <?php echo substr($port_desc, 0, 80)?>...
                            </p>
                            
                            <span style="color: white; border-bottom: 2px solid var(--secondary-color); padding-bottom: 3px; font-size: 0.9rem;">
                                View Engineering Details <i class="fas fa-arrow-right ml-2"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                $k++;
            }
            ?>
        </div>
        
        <div class="row justify-content-center mt-5">
            <a href="portfolio" class="btn-primary-eng">View Complete Engineering Portfolio <i class="fas fa-arrow-right ml-2"></i></a>
        </div>
    </div>
</section>
<!-- ***** Engineering Portfolio Section End ***** -->

<!-- ***** Engineering Testimonials Section Start ***** -->
<section id="review" class="section review-area ptb_100" 
         style="background: linear-gradient(135deg, var(--dark), var(--primary-dark)); padding: 100px 0; position: relative;">
    
    <!-- Grid overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="section-heading-eng text-center" data-aos="fade-up">
                    <span class="spec-badge light" style="background: rgba(255,255,255,0.2); color: white;">CLIENT TESTIMONIALS</span>
                    <h2 style="color: white;"><?php print $test_title; ?></h2>
                    <div class="heading-line" style="background: white;"></div>
                    <p class="mt-4" style="color: rgba(255,255,255,0.8);"><?php print $test_text;?></p>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-12">
                <div class="client-reviews owl-carousel">
                    <?php
                    $q="SELECT * FROM testimony ORDER BY id DESC LIMIT 6";
                    $r123 = mysqli_query($con,$q);
                    
                    while($ro = mysqli_fetch_array($r123)) {
                        $name="$ro[name]";
                        $position="$ro[position]";
                        $message="$ro[message]";
                        $ufile="$ro[ufile]";
                        
                        // Generate random engineering project rating
                        $rating = rand(4, 5);
                    ?>
                    <div class='single-review p-5' 
                         style='background: var(--white); border-radius: 8px; margin: 15px; 
                                box-shadow: var(--shadow-lg); position: relative; overflow: hidden;'>
                        
                        <!-- Engineering quote mark -->
                        <i class="fas fa-quote-right" style="position: absolute; bottom: 20px; right: 20px; font-size: 4rem; color: var(--primary-color); opacity: 0.1;"></i>
                        
                        <!-- Project rating -->
                        <div class="mb-3">
                            <?php for($r=1; $r<=5; $r++): ?>
                                <i class="fas fa-star" style="color: <?php echo ($r <= $rating) ? 'var(--warning-yellow)' : 'var(--light-gray)'; ?>;"></i>
                            <?php endfor; ?>
                            <span style="color: var(--steel-gray); margin-left: 10px; font-size: 0.9rem;">Engineering Excellence</span>
                        </div>
                        
                        <div class='review-content'>
                            <div class='review-text'>
                                <p style='color: var(--steel-gray); line-height: 1.8; font-style: italic; font-size: 1rem;'><?php echo $message?></p>
                            </div>
                        </div>
                        
                        <div class='reviewer media mt-4 d-flex align-items-center'>
                            <div class='reviewer-thumb'>
                                <img class='avatar-lg radius-100' src='dashboard/uploads/testimony/<?php echo $ufile?>' 
                                     alt='<?php echo $name?>'
                                     style='width: 70px; height: 70px; border-radius: 50%; object-fit: cover; 
                                            border: 3px solid var(--primary-color);'>
                            </div>
                            <div class='reviewer-meta media-body align-self-center ml-3'>
                                <h5 class='reviewer-name mb-1' style='color: var(--dark); font-weight: 700;'><?php echo $name?></h5>
                                <h6 style='color: var(--steel-gray); font-size: 0.9rem;'><?php echo $position?></h6>
                                <span style="font-size: 0.8rem; color: var(--primary-color);"><i class="fas fa-certificate"></i> Verified Engineering Client</span>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Engineering Testimonials Section End ***** -->
<!--====== Engineering Contact Section Start ======-->
<section id="contact" class="contact-area ptb_100" style="background: var(--bg-secondary); padding: 100px 0;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading-eng text-center mb-5" data-aos="fade-up">
                    <span class="spec-badge">ENGINEERING CONSULTATION</span>
                    <h2><?php print $contact_title ?></h2>
                    <div class="heading-line"></div>
                    <p class="mt-4" style="color: var(--steel-gray);"><?php print $contact_text ?></p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-between align-items-center">
            <div class="col-12 col-lg-5">
                <!-- Engineering Office Information -->
                <div class="contact-us" data-aos="fade-right">
                    <div style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: var(--shadow-md);">
                        <h4 style="color: var(--dark); font-weight: 700; margin-bottom: 30px; border-bottom: 2px solid var(--primary-color); padding-bottom: 15px;">
                            <i class="fas fa-hard-hat mr-2" style="color: var(--primary-color);"></i> Engineering Headquarters
                        </h4>
                        
                        <ul style="list-style: none; padding: 0;">
                            <li class="mb-4 d-flex align-items-center">
                                <div style="width: 50px; height: 50px; background: var(--primary-color)10; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas fa-phone-alt" style="color: var(--primary-color);"></i>
                                </div>
                                <div>
                                    <span style="color: var(--steel-gray); font-size: 0.9rem;">24/7 Engineering Support</span>
                                    <h5 style="margin: 0; color: var(--dark);"><a href="tel:<?php print $phone1 ?>" style="color: var(--dark); text-decoration: none;"><?php print $phone1 ?></a></h5>
                                </div>
                            </li>
                            
                            <li class="mb-4 d-flex align-items-center">
                                <div style="width: 50px; height: 50px; background: var(--secondary-color)10; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas fa-envelope" style="color: var(--secondary-color);"></i>
                                </div>
                                <div>
                                    <span style="color: var(--steel-gray); font-size: 0.9rem;">Technical Inquiries</span>
                                    <h5 style="margin: 0; color: var(--dark);"><a href="mailto:<?php print $email1 ?>" style="color: var(--dark); text-decoration: none;"><?php print $email1 ?></a></h5>
                                </div>
                            </li>
                            
                            <li class="mb-4 d-flex align-items-center">
                                <div style="width: 50px; height: 50px; background: var(--warning-yellow)10; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas fa-map-marker-alt" style="color: var(--warning-yellow);"></i>
                                </div>
                                <div>
                                    <span style="color: var(--steel-gray); font-size: 0.9rem;">Engineering Office</span>
                                    <h5 style="margin: 0; color: var(--dark);">123 Engineering Blvd, Suite 100</h5>
                                </div>
                            </li>
                        </ul>
                        
                        <!-- Engineering Certifications -->
                        <div class="mt-4 pt-3" style="border-top: 1px dashed var(--border-color);">
                            <div class="row text-center">
                                <div class="col-4">
                                    <i class="fas fa-certificate fa-2x" style="color: var(--primary-color);"></i>
                                    <div style="font-size: 0.7rem; color: var(--steel-gray);">ISO 9001</div>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-shield-alt fa-2x" style="color: var(--primary-color);"></i>
                                    <div style="font-size: 0.7rem; color: var(--steel-gray);">OSHA</div>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-trophy fa-2x" style="color: var(--primary-color);"></i>
                                    <div style="font-size: 0.7rem; color: var(--steel-gray);">PE Certified</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-lg-6 pt-4 pt-lg-0">
                <div class="contact-box text-center" data-aos="fade-left">
                    <?php
                    $status = "OK";
                    $msg = "";
                    $errormsg = ""; // Initialize the variable
                    
                    if(isset($_POST['save'])){
                        $name = mysqli_real_escape_string($con,$_POST['name']);
                        $email = mysqli_real_escape_string($con,$_POST['email']);
                        $phone = mysqli_real_escape_string($con,$_POST['phone']);
                        $message = mysqli_real_escape_string($con,$_POST['message']);

                        if (strlen($name) < 5){
                            $msg .= "Name Must Be More Than 5 Characters.<br>";
                            $status = "NOTOK";
                        }
                        if (strlen($email) < 9){
                            $msg .= "Email Must Be More Than 9 Characters.<br>";
                            $status = "NOTOK";
                        }
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $msg .= "Please enter a valid email address.<br>";
                            $status = "NOTOK";
                        }
                        if (strlen($message) < 10){
                            $msg .= "Message Must Be More Than 10 Characters.<br>";
                            $status = "NOTOK";
                        }
                        if (strlen($phone) < 8){
                            $msg .= "Phone Must Be More Than 8 Characters.<br>";
                            $status = "NOTOK";
                        }

                        if($status == "OK"){
                            // For local development, we'll just show a success message
                            // Instead of trying to send an actual email
                            $errormsg = "
                            <div class='alert alert-success' style='background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;'>
                                <i class='fas fa-check-circle mr-2'></i> Thank you! Your engineering inquiry has been received. Our team will contact you within 24 hours.
                            </div>";
                            
                            // Optional: Save to database if you want
                            $insert_query = "INSERT INTO inquiries (name, email, phone, message, date) VALUES ('$name', '$email', '$phone', '$message', NOW())";
                            mysqli_query($con, $insert_query);
                            
                        } else {
                            $errormsg = "
                            <div class='alert alert-danger' style='background: var(--error); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;'>
                                <i class='fas fa-exclamation-triangle mr-2'></i> Please correct the following errors:<br>" . $msg . "</div>";
                        }
                    }
                    
                    // Display error/success message if exists
                    if(!empty($errormsg)) {
                        echo $errormsg;
                    }
                    ?>

                    <form action="" method="post" enctype="multipart/form-data" 
                          style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: var(--shadow-lg);" 
                          data-aos="fade-left">
                        
                        <h4 style="color: var(--dark); font-weight: 700; margin-bottom: 30px; text-align: left;">
                            <i class="fas fa-clipboard-list mr-2" style="color: var(--primary-color);"></i> Project Inquiry Form
                        </h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4 text-left">
                                    <label style="color: var(--steel-gray); font-size: 0.9rem; font-weight: 500;">Full Name *</label>
                                    <input type="text" class="form-control" name="name" placeholder="John Engineering" required="required" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-4 text-left">
                                    <label style="color: var(--steel-gray); font-size: 0.9rem; font-weight: 500;">Email Address *</label>
                                    <input type="email" class="form-control" name="email" placeholder="john@engineering.com" required="required" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group mb-4 text-left">
                                    <label style="color: var(--steel-gray); font-size: 0.9rem; font-weight: 500;">Phone Number *</label>
                                    <input type="text" class="form-control" name="phone" placeholder="+1 (555) 123-4567" required="required" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group mb-4 text-left">
                                    <label style="color: var(--steel-gray); font-size: 0.9rem; font-weight: 500;">Project Type</label>
                                    <select class="form-control" name="project_type" style="height: 50px;">
                                        <option value="Structural Engineering">Structural Engineering</option>
                                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                                        <option value="Electrical Engineering">Electrical Engineering</option>
                                        <option value="Civil Engineering">Civil Engineering</option>
                                        <option value="Project Management">Project Management</option>
                                        <option value="Other Engineering Service">Other Engineering Service</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-group mb-4 text-left">
                                    <label style="color: var(--steel-gray); font-size: 0.9rem; font-weight: 500;">Project Details *</label>
                                    <textarea class="form-control" name="message" placeholder="Describe your engineering project requirements..." required="required" rows="5"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="custom-control custom-checkbox mb-4 text-left">
                                    <input type="checkbox" class="custom-control-input" id="engineeringTerms" required>
                                    <label class="custom-control-label" for="engineeringTerms" style="color: var(--steel-gray); font-size: 0.9rem;">
                                        I agree to the <a href="#" style="color: var(--primary-color);">Engineering Terms & Conditions</a> and privacy policy.
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn-primary-eng" name="save" style="width: 100%; padding: 15px;">
                                    <i class="fas fa-paper-plane mr-2"></i> Submit Engineering Inquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== Engineering Contact Section End ======-->
<!--====== Engineering Contact Section End ======-->

<!--====== Engineering CTA Section Start ======-->
<section class="section cta-area ptb_100" 
         style="background: linear-gradient(135deg, var(--primary-dark), var(--dark)); padding: 100px 0; position: relative;">
    
    <!-- Engineering pattern overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="section-heading-eng text-center m-0" data-aos="zoom-in">
                    <span class="spec-badge light" style="background: rgba(255,255,255,0.2); color: white;">START YOUR ENGINEERING PROJECT</span>
                    <h2 class="text-white" style="font-size: 2.5rem; font-weight: 700;"><?php print $enquiry_title; ?></h2>
                    <p class="text-white mt-4" style="opacity: 0.9; font-size: 1.1rem; max-width: 700px; margin-left: auto; margin-right: auto;"><?php print $enquiry_text; ?></p>
                    
                    <div class="d-flex justify-content-center mt-5" style="gap: 20px;">
                        <a href="#contact" class="btn-primary-eng" style="background: var(--secondary-color);">Request Engineering Consultation</a>
                        <a href="#" class="btn-outline-eng white">Download Engineering Brochure</a>
                    </div>
                    
                    <!-- Engineering trust badges -->
                    <div class="d-flex justify-content-center mt-5" style="gap: 30px; flex-wrap: wrap;">
                        <span style="color: white; opacity: 0.7;"><i class="fas fa-check-circle mr-2" style="color: var(--secondary-color);"></i> PE Certified</span>
                        <span style="color: white; opacity: 0.7;"><i class="fas fa-check-circle mr-2" style="color: var(--secondary-color);"></i> ISO 9001:2024</span>
                        <span style="color: white; opacity: 0.7;"><i class="fas fa-check-circle mr-2" style="color: var(--secondary-color);"></i> Licensed & Insured</span>
                        <span style="color: white; opacity: 0.7;"><i class="fas fa-check-circle mr-2" style="color: var(--secondary-color);"></i> 24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== Engineering CTA Section End ======-->

<!-- Back to Top Button -->
<button id="backToTop" 
        style="position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; 
               background: var(--primary-color); color: white; border: none; 
               border-radius: 50%; cursor: pointer; display: none; z-index: 9999;
               box-shadow: var(--shadow-md); transition: all 0.3s ease;"
        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='var(--shadow-lg)'; this.style.background='var(--secondary-color)';"
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)'; this.style.background='var(--primary-color)';">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

// Hide loading spinner
window.addEventListener('load', function() {
    document.getElementById('loadingSpinner').style.display = 'none';
});

// Back to top button
const backToTop = document.getElementById('backToTop');

window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
        backToTop.style.display = 'block';
    } else {
        backToTop.style.display = 'none';
    }
    
    // Shrink navigation on scroll
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.classList.add('navbar-shrink');
    } else {
        navbar.classList.remove('navbar-shrink');
    }
});

backToTop.addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Add active class to navigation based on scroll
window.addEventListener('scroll', function() {
    let sections = document.querySelectorAll('section');
    let navLinks = document.querySelectorAll('.nav-link');
    
    sections.forEach(section => {
        let top = window.scrollY;
        let offset = section.offsetTop - 100; // Adjusted for fixed header
        let height = section.offsetHeight;
        let id = section.getAttribute('id');
        
        if (top >= offset && top < offset + height) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + id) {
                    link.classList.add('active');
                }
            });
        }
    });
});

// Form validation enhancement
document.querySelector('form')?.addEventListener('submit', function(e) {
    let name = document.querySelector('input[name="name"]');
    let email = document.querySelector('input[name="email"]');
    let phone = document.querySelector('input[name="phone"]');
    let message = document.querySelector('textarea[name="message"]');
    let isValid = true;
    
    if (name.value.length < 5) {
        name.style.borderColor = 'var(--error)';
        isValid = false;
    }
    
    if (email.value.length < 9 || !email.value.includes('@')) {
        email.style.borderColor = 'var(--error)';
        isValid = false;
    }
    
    if (phone.value.length < 8) {
        phone.style.borderColor = 'var(--error)';
        isValid = false;
    }
    
    if (message.value.length < 10) {
        message.style.borderColor = 'var(--error)';
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        alert('Please complete all required fields correctly.');
    }
});

// Initialize Owl Carousel for testimonials
$(document).ready(function(){
    $('.client-reviews').owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        responsive: {
            0: { items: 1 },
            768: { items: 2 },
            992: { items: 3 }
        }
    });
});

// Engineering project filter
$('.filter-btn').click(function() {
    // Remove active class from all buttons
    $('.filter-btn').removeClass('active').css({'background': 'transparent', 'color': 'var(--primary-color)'});
    
    // Add active class to clicked button
    $(this).addClass('active').css({'background': 'var(--primary-color)', 'color': 'white'});
    
    // Get filter value
    let filterValue = $(this).data('filter');
    
    // Show/hide portfolio items
    if (filterValue === 'all') {
        $('.portfolio-item').show();
    } else {
        $('.portfolio-item').hide();
        $('.portfolio-item.' + filterValue).show();
    }
});

// Smooth scroll for anchor links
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

// Close mobile menu on click
$(document).ready(function() {
    $('.navbar-nav .nav-link').click(function() {
        $('.navbar-collapse').collapse('hide');
    });
});
</script>

<!-- Add Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<?php include "footer.php"; ?>