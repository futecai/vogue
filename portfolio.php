<?php include "header.php"; ?>

<!-- Add required CSS libraries if not in header -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
    /* Primary Colors - Main brand colors - MODIFY THESE TO CHANGE COLOR SCHEME */
    --primary-color: #0056b3;        /* Main brand color - change this */
    --primary-dark: #003d82;          /* Darker shade for hover */
    --primary-light: #4d8fd8;         /* Lighter shade for accents */
    
    /* Secondary Colors */
    --secondary-color: #dc3545;        /* Secondary brand color - change this */
    --secondary-dark: #b02a37;
    --secondary-light: #e35d6a;
    
    /* Accent Color */
    --accent-color: #ffc107;           /* Accent/highlight color - change this */
    
    /* Neutral Colors */
    --dark: #1e2a3a;                    /* Dark text */
    --gray: #4a5568;                     /* Secondary text */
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
    --text-secondary: var(--gray);
    --text-light: var(--white);
    
    /* Border Colors */
    --border-color: #dee2e6;
    --border-focus: var(--primary-color);
    
    /* Shadow - for hover animations */
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px rgba(0,0,0,0.07);
    --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
    --shadow-hover: 0 20px 40px rgba(0,86,179,0.15);
    
    /* Gradient Effects */
    --gradient-primary: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    --gradient-secondary: linear-gradient(135deg, var(--secondary-color), var(--secondary-dark));
    --gradient-accent: linear-gradient(135deg, var(--accent-color), #ff9f00);
    --gradient-dark: linear-gradient(135deg, var(--dark), #000000);
    
    /* Engineering Patterns */
    --grid-pattern: repeating-linear-gradient(45deg, rgba(0,86,179,0.02) 0px, rgba(0,86,179,0.02) 10px, transparent 10px, transparent 20px);
    --blueprint-pattern: repeating-linear-gradient(0deg, rgba(0,86,179,0.03) 0px, rgba(0,86,179,0.03) 1px, transparent 1px, transparent 10px);
}

/* ===== STICKY WHITE NAVIGATION BAR STYLES (same as index.php) ===== */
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

.navbar {
    background: var(--white) !important;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    padding: 10px 0;
    border-bottom: 3px solid var(--primary-color);
    transition: all 0.3s ease;
}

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

/* Hover animation for nav links */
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

.navbar .logo img,
.navbar-brand img {
    filter: none;
    height: 50px;
    transition: all 0.3s ease;
}

.navbar-toggler {
    border-color: var(--dark) !important;
    padding: 8px 12px;
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(0, 0, 0, 0.5)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
}

.navbar .nav-link.active,
.navbar .menu-item.current-menu-item a {
    color: var(--primary-color) !important;
    font-weight: 600;
}

.navbar .nav-link.active::after,
.navbar .menu-item.current-menu-item a::after {
    width: 70%;
}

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

/* Animations */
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

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes countUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Loading Spinner */
.loader {
    border: 4px solid var(--light-gray);
    border-top: 4px solid var(--primary-color);
    border-right: 4px solid var(--secondary-color);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

/* Engineering specifications badge */
.spec-badge {
    display: inline-block;
    padding: 4px 12px;
    background: var(--gradient-primary);
    color: white;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 20px;
    margin-bottom: 15px;
    box-shadow: var(--shadow-sm);
}

.spec-badge.light {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
}

/* Gradient Effects */
.gradient-bg {
    background: var(--gradient-primary);
}

.gradient-text {
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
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

/* Responsive Design */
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
    
    .breadcrumb-content h2 {
        font-size: 2rem !important;
    }
    
    .portfolio-card {
        margin-bottom: 30px;
    }
    
    .owl-carousel .single-review {
        margin: 10px !important;
    }
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
    scroll-padding-top: 80px;
}

/* Professional button styles with hover animations */
.btn-primary-eng {
    background: var(--gradient-primary);
    color: var(--white);
    padding: 15px 35px;
    font-weight: 600;
    border-radius: 4px;
    border: none;
    display: inline-block;
    text-decoration: none;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1rem;
    box-shadow: var(--shadow-sm);
    cursor: pointer;
}

.btn-primary-eng:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
    color: var(--white);
    text-decoration: none;
}

.btn-outline-eng {
    border: 2px solid var(--primary-color);
    background: transparent;
    color: var(--primary-color);
    padding: 13px 33px;
    font-weight: 600;
    border-radius: 4px;
    display: inline-block;
    text-decoration: none;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1rem;
    cursor: pointer;
}

.btn-outline-eng:hover {
    background: var(--primary-color);
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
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

/* ===== BLUE BREADCRUMB AREA - SAME AS INDEX.PHP ===== */
.breadcrumb-area {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    position: relative;
    padding: 150px 0 100px;
    margin-top: -80px;
}

.breadcrumb-area::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--grid-pattern);
    opacity: 0.1;
    pointer-events: none;
}

.breadcrumb-content h2 {
    font-size: 3rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 3px;
    position: relative;
    padding-bottom: 20px;
    color: white;
}

.breadcrumb-content h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--secondary-color);
}

.breadcrumb {
    background: rgba(255,255,255,0.15);
    padding: 12px 25px;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 50px;
    display: inline-flex;
    backdrop-filter: blur(10px);
}

.breadcrumb-item,
.breadcrumb-item a {
    color: white !important;
    font-weight: 500;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255,255,255,0.6) !important;
    content: "/";
    font-weight: 400;
    padding: 0 8px;
}

.breadcrumb-item a:hover {
    color: var(--accent-color) !important;
    text-decoration: none;
    transform: translateY(-2px);
}

.breadcrumb-item.active {
    color: rgba(255,255,255,0.9) !important;
    font-weight: 600;
}

/* Spec badge in breadcrumb */
.breadcrumb-area .spec-badge.light {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    backdrop-filter: blur(10px);
    font-size: 0.85rem;
    padding: 6px 18px;
}

/* Portfolio Section */
.portfolio-area {
    background: var(--bg-secondary);
    padding: 100px 0;
    position: relative;
}

/* Portfolio Filter Buttons */
.portfolio-filter {
    margin-bottom: 50px;
}

.filter-btn {
    border: 2px solid var(--primary-color);
    background: transparent;
    color: var(--primary-color);
    padding: 10px 25px;
    font-weight: 600;
    border-radius: 30px;
    display: inline-block;
    text-decoration: none;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.85rem;
    cursor: pointer;
    margin: 0 5px 10px;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary-color);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

/* Portfolio Cards */
.portfolio-card {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    margin-bottom: 30px;
    height: 300px;
    cursor: pointer;
}

.portfolio-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.portfolio-card:hover img {
    transform: scale(1.1);
}

/* Project Type Badge */
.project-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: var(--gradient-primary);
    color: white;
    padding: 6px 18px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 3;
    box-shadow: var(--shadow-md);
}

/* Portfolio Overlay */
.portfolio-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to top, rgba(0,53,102,0.95), rgba(0,86,179,0.85));
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    align-items: flex-end;
    padding: 30px;
    text-decoration: none;
    z-index: 2;
}

.portfolio-card:hover .portfolio-overlay {
    opacity: 1;
}

.overlay-content {
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.portfolio-card:hover .overlay-content {
    transform: translateY(0);
}

.overlay-content h3 {
    color: white;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.overlay-content p {
    color: rgba(255,255,255,0.9);
    font-size: 0.9rem;
    margin-bottom: 15px;
    line-height: 1.6;
}

.project-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.project-meta span {
    color: white;
    font-size: 0.8rem;
    opacity: 0.9;
}

.project-meta i {
    color: var(--accent-color);
    margin-right: 5px;
}

.view-project {
    color: white;
    border-bottom: 2px solid var(--secondary-color);
    padding-bottom: 3px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.view-project:hover {
    color: var(--accent-color);
    border-bottom-color: var(--accent-color);
    gap: 12px;
}

/* Section Heading */
.section-heading {
    margin-bottom: 60px;
}

.section-heading h2 {
    color: var(--dark);
    font-size: 2.5rem;
    font-weight: 700;
    position: relative;
    padding-bottom: 20px;
    margin-bottom: 20px;
}

.section-heading h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--gradient-primary);
}

.section-heading p {
    color: var(--gray);
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
}

/* Review Area with Owl Carousel */
.review-area {
    background: var(--gradient-primary) !important;
    position: relative;
    padding: 100px 0;
}

.review-area .section-heading h2,
.review-area .section-heading p {
    color: white !important;
}

.review-area .section-heading h2::after {
    background: white;
}

.owl-carousel .single-review {
    background: var(--white);
    border-radius: 12px;
    padding: 30px !important;
    margin: 15px;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.owl-carousel .single-review:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.owl-carousel .single-review::before {
    content: '\f10d';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    bottom: 20px;
    right: 20px;
    font-size: 4rem;
    color: var(--primary-color);
    opacity: 0.1;
}

.star-rating {
    color: var(--accent-color);
    margin-bottom: 15px;
}

.star-rating i {
    margin-right: 2px;
}

.reviewer-thumb img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary-color);
    transition: transform 0.3s ease;
}

.reviewer-thumb img:hover {
    transform: scale(1.1);
}

.reviewer-name {
    color: var(--dark);
    font-weight: 700;
    margin-bottom: 5px;
}

.reviewer-position {
    color: var(--gray);
    font-size: 0.9rem;
}

/* Contact Section */
.contact-area {
    background: var(--bg-secondary);
    position: relative;
    padding: 100px 0;
}

.contact-info {
    background: var(--white);
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
    padding: 40px !important;
}

.contact-info:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-bottom-color: var(--primary-color);
}

.contact-info i {
    color: var(--primary-color);
    margin-bottom: 15px;
    transition: transform 0.3s ease;
}

.contact-info:hover i {
    transform: scale(1.1);
}

.contact-info a {
    color: var(--dark);
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-info a:hover {
    color: var(--primary-color);
}

/* Contact Form */
.contact-box {
    background: var(--white);
    border-radius: 12px;
    padding: 40px;
    box-shadow: var(--shadow-lg);
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    height: 50px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 0 15px;
    transition: all 0.3s ease;
    width: 100%;
    font-size: 16px;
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

/* Submit Button */
.btn-submit {
    background: var(--gradient-primary);
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

/* CTA Area */
.cta-area {
    background: var(--gradient-primary) !important;
    position: relative;
    padding: 100px 0;
}

.cta-area::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--grid-pattern);
    opacity: 0.1;
    pointer-events: none;
}

.cta-area .section-heading h2,
.cta-area .section-heading p {
    color: white !important;
}

.cta-area .btn-bordered-white {
    border: 2px solid white;
    color: white;
    padding: 15px 40px;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    background: transparent;
    border-radius: 50px;
    display: inline-block;
    text-decoration: none;
}

.cta-area .btn-bordered-white:hover {
    background: white;
    color: var(--primary-color);
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

/* Engineering Statistics Bar */
.stats-bar {
    background: var(--gradient-dark);
    padding: 60px 0;
    width: 100%;
    position: relative;
    overflow: hidden;
}

.stat-item {
    text-align: center;
    padding: 25px;
    background: rgba(255,255,255,0.1);
    border-radius: 8px;
    border-left: 4px solid var(--accent-color);
    transition: all 0.3s ease;
    height: 100%;
}

.stat-item:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.15);
    border-left-color: var(--secondary-color);
}

.stat-icon {
    font-size: 2.5rem;
    color: var(--accent-color);
    margin-bottom: 15px;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: white;
    line-height: 1;
    margin-bottom: 10px;
}

.stat-label {
    color: rgba(255,255,255,0.9);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Trust Badges */
.trust-badges {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.trust-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.trust-badge:hover {
    opacity: 1;
    transform: translateY(-2px);
}

.trust-badge i {
    color: var(--accent-color);
    font-size: 1.2rem;
}

/* Alert styles */
.alert-success {
    background: var(--success) !important;
    color: white !important;
    border: none !important;
    border-radius: 8px !important;
    animation: pulse 0.5s ease;
}

.alert-danger {
    background: var(--error) !important;
    color: white !important;
    border: none !important;
    border-radius: 8px !important;
    animation: pulse 0.5s ease;
}

.btn-close {
    color: white !important;
    opacity: 0.8;
    transition: opacity 0.3s ease;
    background: transparent;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
}

.btn-close:hover {
    opacity: 1;
}

/* Back to Top Button */
#backToTop {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: none;
    z-index: 9999;
    box-shadow: var(--shadow-md);
    transition: all 0.3s ease;
}

#backToTop:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}
</style>

<!-- Loading Spinner -->
<div id="loadingSpinner" 
     style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: var(--white); z-index: 99999; display: flex; 
            align-items: center; justify-content: center;">
    <div class="loader"></div>
</div>

<!-- ***** Breadcrumb Area Start - Blue Background as in index.php ***** -->
<section class="section breadcrumb-area d-flex align-items-center blueprint-bg" data-aos="fade-down">
    <!-- Engineering grid overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb Content -->
                <div class="breadcrumb-content text-center" data-aos="fade-up" data-aos-delay="100">
                    <span class="spec-badge light" data-aos="zoom-in">ENGINEERING PORTFOLIO</span>
                    <h2 class="text-white text-uppercase mb-3" data-aos="fade-up" data-aos-delay="200">Our Past Works</h2>
                    <ol class="breadcrumb d-flex justify-content-center" data-aos="fade-up" data-aos-delay="300">
                        <li class="breadcrumb-item"><a class="text-uppercase" href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Our Portfolio</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Breadcrumb Area End ***** -->

<!-- ***** Engineering Statistics Bar ***** -->
<div class="stats-bar">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <div class="stat-number">500+</div>
                    <div class="stat-label">PROJECTS COMPLETED</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label">ENGINEERS</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <div class="stat-number">15</div>
                    <div class="stat-label">COUNTRIES</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number">98%</div>
                    <div class="stat-label">SATISFACTION</div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ***** Engineering Statistics Bar End ***** -->

<!-- ***** Portfolio Area Start ***** -->
<section id="portfolio" class="portfolio-area overflow-hidden ptb_100">
    <div class="container">
        <!-- Section Heading -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="section-heading text-center" data-aos="fade-up">
                    <span class="spec-badge">FEATURED PROJECTS</span>
                    <h2>Engineering Excellence in Action</h2>
                    <p>Explore our portfolio of successful engineering projects across various industries and disciplines.</p>
                </div>
            </div>
        </div>
        
        <!-- Portfolio Filter -->
        <div class="row justify-content-center portfolio-filter" data-aos="fade-up" data-aos-delay="100">
            <div class="col-auto">
                <button class="filter-btn active" data-filter="all">All Projects</button>
                <button class="filter-btn" data-filter="structural">Structural</button>
                <button class="filter-btn" data-filter="mechanical">Mechanical</button>
                <button class="filter-btn" data-filter="electrical">Electrical</button>
                <button class="filter-btn" data-filter="civil">Civil</button>
                <button class="filter-btn" data-filter="industrial">Industrial</button>
            </div>
        </div>
        
        <!-- Portfolio Items -->
        <div class="row items portfolio-items">
            <?php
            $q = "SELECT * FROM portfolio ORDER BY id DESC";
            $r123 = mysqli_query($con, $q);
            
            $project_types = ['structural', 'mechanical', 'electrical', 'civil', 'industrial', 'commercial'];
            $project_labels = ['Structural', 'Mechanical', 'Electrical', 'Civil', 'Industrial', 'Commercial'];
            $project_years = ['2024', '2023', '2024', '2023', '2024', '2023'];
            $delay = 100;
            
            while($ro = mysqli_fetch_array($r123)) {
                $id = $ro['id'];
                $port_title = $ro['port_title'];
                $port_desc = $ro['port_desc'];
                $ufile = $ro['ufile'];
                
                $project_type = $project_types[$delay % 6];
                $project_label = $project_labels[$delay % 6];
                $project_year = $project_years[$delay % 6];
            ?>
            <div class='col-12 col-sm-6 col-lg-4 portfolio-item <?php echo $project_type; ?>' data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                <div class='portfolio-card'>
                    <!-- Project Type Badge -->
                    <span class="project-badge"><?php echo $project_label; ?></span>
                    
                    <!-- Project Image -->
                    <img src='dashboard/uploads/portfolio/<?php echo $ufile; ?>' alt='<?php echo $port_title; ?>'>
                    
                    <!-- Portfolio Overlay -->
                    <a href='portdetail.php?id=<?php echo $id; ?>' class='portfolio-overlay'>
                        <div class="overlay-content">
                            <h3><?php echo $port_title; ?></h3>
                            
                            <!-- Project Meta -->
                            <div class="project-meta">
                                <span><i class="fas fa-calendar-alt"></i> <?php echo $project_year; ?></span>
                                <span><i class="fas fa-hard-hat"></i> PE Certified</span>
                            </div>
                            
                            <p><?php echo substr($port_desc, 0, 100); ?>...</p>
                            
                            <span class="view-project">
                                View Project Details <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
            <?php
                $delay += 50;
            }
            ?>
        </div>
    </div>
</section>
<!-- ***** Portfolio Area End ***** -->

<!-- ***** Review Area Start ***** -->
<section id="review" class="section review-area ptb_100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7">
                <!-- Section Heading -->
                <div class="section-heading text-center" data-aos="fade-up">
                    <span class="spec-badge light">CLIENT TESTIMONIALS</span>
                    <h2 class="text-white"><?php print $test_title; ?></h2>
                    <p class="text-white d-none d-sm-block mt-4"><?php print $test_text;?></p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="client-reviews owl-carousel owl-theme">
                    <?php
                    $q = "SELECT * FROM testimony ORDER BY id DESC LIMIT 6";
                    $r123 = mysqli_query($con, $q);
                    
                    while($ro = mysqli_fetch_array($r123)) {
                        $name = $ro['name'];
                        $position = $ro['position'];
                        $message = $ro['message'];
                        $ufile = $ro['ufile'];
                        
                        // Random rating for demo
                        $rating = rand(4, 5);
                    ?>
                    <div class="single-review" data-aos="zoom-in">
                        <div class="star-rating">
                            <?php for($r = 1; $r <= 5; $r++): ?>
                                <i class="fas fa-star" style="color: <?php echo ($r <= $rating) ? 'var(--accent-color)' : 'var(--light-gray)'; ?>;"></i>
                            <?php endfor; ?>
                        </div>
                        
                        <div class="review-content">
                            <div class="review-text">
                                <p style="color: var(--gray); line-height: 1.8; font-style: italic;"><?php echo $message; ?></p>
                            </div>
                        </div>
                        
                        <div class="reviewer media mt-4 d-flex align-items-center">
                            <div class="reviewer-thumb">
                                <img src='dashboard/uploads/testimony/<?php echo $ufile; ?>' alt='<?php echo $name; ?>'>
                            </div>
                            <div class="reviewer-meta media-body align-self-center ml-3">
                                <h5 class="reviewer-name"><?php echo $name; ?></h5>
                                <h6 class="reviewer-position"><?php echo $position; ?></h6>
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
<!-- ***** Review Area End ***** -->

<!--====== Contact Area Start ======-->
<section id="contact" class="contact-area ptb_100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="section-heading text-center mb-5" data-aos="fade-up">
                    <span class="spec-badge">GET IN TOUCH</span>
                    <h2><?php print $contact_title ?></h2>
                    <p class="d-none d-sm-block mt-4"><?php print $contact_text ?></p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-between align-items-center">
            <div class="col-12 col-lg-5">
                <!-- Contact Us -->
                <div class="contact-us" data-aos="fade-right">
                    <ul style="list-style: none; padding: 0;">
                        <!-- Contact Info -->
                        <li class="contact-info text-center p-5 m-3" data-aos="zoom-in" data-aos-delay="100">
                            <span><i class="fas fa-mobile-alt fa-3x"></i></span>
                            <span style="color: var(--gray); display: block; font-size: 0.9rem; margin-top: 10px;">24/7 Engineering Support</span>
                            <a class="d-block my-2" href="tel:<?php print $phone1 ?>">
                                <h3 style="font-size: 1.5rem;"><?php print $phone1 ?></h3>
                            </a>
                        </li>
                        
                        <!-- Contact Info -->
                        <li class="contact-info text-center p-5 m-3" data-aos="zoom-in" data-aos-delay="200">
                            <span><i class="fas fa-envelope-open-text fa-3x"></i></span>
                            <span style="color: var(--gray); display: block; font-size: 0.9rem; margin-top: 10px;">Technical Inquiries</span>
                            <a class="d-block my-2" href="mailto:<?php print $email1 ?>">
                                <h3 style="font-size: 1.5rem;"><?php print $email1 ?></h3>
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Engineering Certifications -->
                    <div class="mt-4 pt-3 text-center">
                        <div class="row">
                            <div class="col-4">
                                <i class="fas fa-certificate fa-2x" style="color: var(--primary-color);"></i>
                                <div style="font-size: 0.7rem; color: var(--gray);">ISO 9001</div>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-shield-alt fa-2x" style="color: var(--primary-color);"></i>
                                <div style="font-size: 0.7rem; color: var(--gray);">OSHA</div>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-trophy fa-2x" style="color: var(--primary-color);"></i>
                                <div style="font-size: 0.7rem; color: var(--gray);">PE Certified</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-lg-6 pt-4 pt-lg-0">
                <!-- Contact Box -->
                <div class="contact-box" data-aos="fade-left">
                    <!-- Contact Form -->
                    <?php
                    $status = "OK";
                    $msg = "";
                    
                    if(ISSET($_POST['save'])){
                        $name = mysqli_real_escape_string($con, $_POST['name']);
                        $email = mysqli_real_escape_string($con, $_POST['email']);
                        $phone = mysqli_real_escape_string($con, $_POST['phone']);
                        $message = mysqli_real_escape_string($con, $_POST['message']);

                        if (strlen($name) < 5) {
                            $msg .= "Name must be more than 5 characters.<br>";
                            $status = "NOTOK";
                        }
                        if (strlen($email) < 9 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $msg .= "Valid email is required.<br>";
                            $status = "NOTOK";
                        }
                        if (strlen($message) < 10) {
                            $msg .= "Message must be more than 10 characters.<br>";
                            $status = "NOTOK";
                        }
                        if (strlen($phone) < 8) {
                            $msg .= "Phone must be more than 8 characters.<br>";
                            $status = "NOTOK";
                        }

                        if($status == "OK") {
                            $recipient = "awolu_faith@live.com";
                            $formcontent = "Engineering Inquiry - Portfolio Page\n\nName: $name\nEmail: $email\nPhone: $phone\nMessage: $message";
                            $subject = "New Engineering Project Inquiry - Portfolio Page";
                            $mailheader = "From: noreply@vogue.com \r\n";
                            $mailheader .= "Reply-To: $email \r\n";
                            $result = mail($recipient, $subject, $formcontent, $mailheader);
                            
                            if($result) {
                                $errormsg = "
                                <div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    <i class='fas fa-check-circle mr-2'></i> Engineering Inquiry Sent Successfully! Our team will contact you within 24 hours.
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
                            } else {
                                $errormsg = "
                                <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                    <i class='fas fa-exclamation-triangle mr-2'></i> There was an error sending your message. Please try again or call us directly.
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
                            }
                        } else {
                            $errormsg = "
                            <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                <i class='fas fa-exclamation-triangle mr-2'></i> $msg
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                            </div>";
                        }
                    }
                    ?>
                    
                    <?php
                    if($_SERVER['REQUEST_METHOD'] == 'POST') {
                        print $errormsg;
                    }
                    ?>

                    <form action="" method="post" enctype="multipart/form-data" id="contactForm">
                        <h3 style="color: var(--dark); font-size: 1.5rem; font-weight: 700; margin-bottom: 30px; text-align: center;">Discuss Your Project</h3>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required="required">
                                </div>

                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address" required="required">
                                </div>
                                
                                <div class="form-group">
                                    <input type="text" class="form-control" name="phone" placeholder="Phone Number" required="required">
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea class="form-control" name="message" placeholder="Tell us about your project requirements..." required="required" rows="5"></textarea>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn-submit" name="save">
                                    <i class="fas fa-paper-plane mr-2"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== Contact Area End ======-->

<!--====== Call To Action Area Start ======-->
<section class="section cta-area ptb_100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <!-- Section Heading -->
                <div class="section-heading text-center m-0" data-aos="zoom-in">
                    <span class="spec-badge light">START YOUR ENGINEERING PROJECT</span>
                    <h2 class="text-white"><?php print $enquiry_title; ?></h2>
                    <p class="text-white d-none d-sm-block mt-4"><?php print $enquiry_text; ?></p>
                    
                    <div class="d-flex justify-content-center mt-5" style="gap: 20px; flex-wrap: wrap;">
                        <a href="#contact" class="btn-primary-eng" style="background: var(--gradient-secondary); width: auto; display: inline-block;">Request Engineering Consultation</a>
                        <a href="#" class="btn-outline-eng white">Download Portfolio PDF</a>
                    </div>
                    
                    <!-- Engineering trust badges -->
                    <div class="trust-badges">
                        <span class="trust-badge"><i class="fas fa-check-circle"></i> PE Certified</span>
                        <span class="trust-badge"><i class="fas fa-check-circle"></i> ISO 9001:2024</span>
                        <span class="trust-badge"><i class="fas fa-check-circle"></i> Licensed & Insured</span>
                        <span class="trust-badge"><i class="fas fa-check-circle"></i> 24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== Call To Action Area End ======-->

<!-- Back to Top Button -->
<button id="backToTop">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
// Initialize AOS animations
AOS.init({
    duration: 1000,
    once: true,
    offset: 100,
    easing: 'ease-in-out'
});

// Hide loading spinner
window.addEventListener('load', function() {
    document.getElementById('loadingSpinner').style.display = 'none';
});

// Back to top button functionality
const backToTop = document.getElementById('backToTop');

window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
        backToTop.style.display = 'block';
        backToTop.style.animation = 'slideDown 0.5s ease';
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

// Initialize Owl Carousel for testimonials
$(document).ready(function(){
    $('.client-reviews').owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        smartSpeed: 1000,
        responsive: {
            0: {
                items: 1,
                margin: 15
            },
            768: {
                items: 2,
                margin: 20
            },
            992: {
                items: 3,
                margin: 30
            }
        }
    });
});

// Portfolio filter functionality
$('.filter-btn').click(function() {
    // Remove active class from all buttons
    $('.filter-btn').removeClass('active');
    
    // Add active class to clicked button
    $(this).addClass('active');
    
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

// Animated counter for statistics
function animateStats() {
    $('.stat-number').each(function() {
        let $this = $(this);
        let text = $this.text();
        let countTo = parseInt(text.replace('+', '').replace('%', ''));
        let hasPlus = text.includes('+');
        let hasPercent = text.includes('%');
        
        $({ count: 0 }).animate({
            count: countTo
        }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                let displayCount = Math.floor(this.count);
                if (hasPlus) {
                    $this.text(displayCount + '+');
                } else if (hasPercent) {
                    $this.text(displayCount + '%');
                } else {
                    $this.text(displayCount);
                }
            },
            complete: function() {
                if (hasPlus) {
                    $this.text(countTo + '+');
                } else if (hasPercent) {
                    $this.text(countTo + '%');
                } else {
                    $this.text(countTo);
                }
            }
        });
    });
}

// Trigger counter animation when stats bar comes into view
$(window).on('scroll', function() {
    let statsBar = $('.stats-bar');
    if (statsBar.length) {
        let statsTop = statsBar.offset().top;
        let scrollTop = $(window).scrollTop();
        let windowHeight = $(window).height();
        
        if (scrollTop + windowHeight > statsTop + 100 && !statsBar.hasClass('animated')) {
            statsBar.addClass('animated');
            animateStats();
        }
    }
});

// Form validation
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    let name = document.querySelector('input[name="name"]');
    let email = document.querySelector('input[name="email"]');
    let phone = document.querySelector('input[name="phone"]');
    let message = document.querySelector('textarea[name="message"]');
    let isValid = true;
    
    // Remove existing error styles
    [name, email, phone, message].forEach(field => {
        if (field) field.style.borderColor = 'var(--border-color)';
    });
    
    // Validate name
    if (name.value.trim().length < 5) {
        name.style.borderColor = 'var(--error)';
        name.focus();
        isValid = false;
        showValidationMessage('Name must be at least 5 characters long');
    }
    
    // Validate email
    else if (email.value.trim().length < 9 || !email.value.includes('@') || !email.value.includes('.')) {
        email.style.borderColor = 'var(--error)';
        email.focus();
        isValid = false;
        showValidationMessage('Please enter a valid email address');
    }
    
    // Validate phone
    else if (phone.value.trim().length < 8) {
        phone.style.borderColor = 'var(--error)';
        phone.focus();
        isValid = false;
        showValidationMessage('Phone number must be at least 8 characters long');
    }
    
    // Validate message
    else if (message.value.trim().length < 10) {
        message.style.borderColor = 'var(--error)';
        message.focus();
        isValid = false;
        showValidationMessage('Message must be at least 10 characters long');
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});

// Show validation message
function showValidationMessage(msg) {
    let existingMsg = document.querySelector('.validation-message');
    if (existingMsg) {
        existingMsg.remove();
    }
    
    let alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-danger validation-message';
    alertDiv.style.cssText = 'position: fixed; top: 100px; right: 20px; z-index: 10000; max-width: 300px; animation: slideDown 0.3s ease;';
    alertDiv.innerHTML = `
        <i class="fas fa-exclamation-triangle mr-2"></i>
        ${msg}
        <button type="button" class="btn-close" style="float: right; background: transparent; border: none; color: white;" onclick="this.parentElement.remove()">×</button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.remove();
        }
    }, 5000);
}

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

// Add active class to navigation based on scroll
window.addEventListener('scroll', function() {
    let sections = document.querySelectorAll('section');
    let navLinks = document.querySelectorAll('.nav-link');
    
    sections.forEach(section => {
        let top = window.scrollY;
        let offset = section.offsetTop - 100;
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
</script>

<?php include "footer.php"; ?>