<?php
include "header.php";
$todo = mysqli_real_escape_string($con, $_GET["id"]);
?>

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
    
    .service-detail-thumb {
        margin-bottom: 30px;
    }
    
    .contact-info {
        margin: 15px 0 !important;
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

/* Service Detail Section */
.about-area {
    background: var(--bg-primary);
    padding: 100px 0;
    position: relative;
}

.service-detail-thumb {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.service-detail-thumb::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, var(--primary-color)40, transparent);
    z-index: 1;
    transition: opacity 0.3s ease;
}

.service-detail-thumb:hover::before {
    opacity: 0.8;
}

.service-detail-thumb img {
    width: 100%;
    height: auto;
    transition: transform 0.5s ease;
}

.service-detail-thumb:hover img {
    transform: scale(1.05);
}

.service-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: var(--gradient-primary);
    color: white;
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    z-index: 2;
    box-shadow: var(--shadow-md);
}

.about-content {
    padding-left: 30px;
}

.about-content h2 {
    color: var(--dark);
    font-size: 2.5rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    padding-bottom: 20px;
    margin-bottom: 25px;
}

.about-content h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 80px;
    height: 4px;
    background: var(--gradient-primary);
}

.about-content p {
    color: var(--gray);
    line-height: 1.8;
    font-size: 1.1rem;
    margin-bottom: 30px;
}

/* Service Features */
.service-features {
    margin-top: 40px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    padding: 15px;
    background: var(--light-gray);
    border-radius: 8px;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.feature-item:hover {
    transform: translateX(5px);
    background: var(--white);
    border-left-color: var(--primary-color);
    box-shadow: var(--shadow-md);
}

.feature-icon {
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.feature-item:hover .feature-icon {
    transform: rotate(360deg);
}

.feature-text h4 {
    color: var(--dark);
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.feature-text p {
    color: var(--gray);
    font-size: 0.9rem;
    margin-bottom: 0;
}

/* Technical Specs */
.tech-specs {
    background: var(--white);
    border-radius: 12px;
    padding: 30px;
    box-shadow: var(--shadow-md);
    margin-top: 40px;
    border: 1px solid var(--border-color);
}

.tech-specs h4 {
    color: var(--dark);
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 20px;
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 10px;
}

.specs-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.spec-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.spec-item i {
    color: var(--primary-color);
    font-size: 1.2rem;
}

.spec-item span {
    color: var(--gray);
    font-size: 0.95rem;
}

.spec-item strong {
    color: var(--dark);
    margin-left: 5px;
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

/* Contact Section */
.contact-area {
    background: var(--bg-secondary);
    position: relative;
    padding: 100px 0;
}

.section-heading {
    margin-bottom: 40px;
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

/* Contact Info Cards */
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
    position: relative;
    overflow: hidden;
}

.contact-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--gradient-primary);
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
    transform: translateY(-2px);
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

/* Alert styles */
.alert-success {
    background: var(--success) !important;
    color: white !important;
    border: none !important;
    border-radius: 8px !important;
    animation: pulse 0.5s ease;
    padding: 15px !important;
}

.alert-danger {
    background: var(--error) !important;
    color: white !important;
    border: none !important;
    border-radius: 8px !important;
    animation: pulse 0.5s ease;
    padding: 15px !important;
}

.btn-close {
    color: white !important;
    opacity: 0.8;
    transition: opacity 0.3s ease;
    background: transparent;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    float: right;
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

/* Engineering Certifications */
.cert-badges {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.cert-badge {
    text-align: center;
    padding: 10px;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow-sm);
    min-width: 80px;
}

.cert-badge i {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.cert-badge span {
    display: block;
    color: var(--gray);
    font-size: 0.7rem;
    font-weight: 600;
}
</style>

<!-- Loading Spinner -->
<div id="loadingSpinner" 
     style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: var(--white); z-index: 99999; display: flex; 
            align-items: center; justify-content: center;">
    <div class="loader"></div>
</div>

<?php
$rt = mysqli_query($con, "SELECT * FROM service WHERE id='$todo'");
$tr = mysqli_fetch_array($rt);
$service_title = $tr['service_title'];
$service_detail = $tr['service_detail'];
$upadated_at = $tr['upadated_at'];
$ufile = $tr['ufile'];

// Generate random engineering specs based on service
$engineering_specs = [
    ['ANSI Compliant', 'ISO Certified'],
    ['FEA Analysis', 'CAD/CAM'],
    ['Structural Integrity', 'Load Testing'],
    ['Thermal Analysis', 'Fluid Dynamics'],
    ['Material Science', 'Quality Control'],
    ['Project Management', 'Site Supervision']
];

$random_specs = $engineering_specs[array_rand($engineering_specs)];
?>

<!-- ***** Breadcrumb Area Start - Blue Background as in index.php ***** -->
<section class="section breadcrumb-area d-flex align-items-center blueprint-bg" data-aos="fade-down">
    <!-- Engineering grid overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb Content -->
                <div class="breadcrumb-content d-flex flex-column align-items-center text-center" data-aos="fade-up" data-aos-delay="100">
                    <span class="spec-badge light" data-aos="zoom-in">ENGINEERING SERVICE DETAILS</span>
                    <h2 class="text-white text-uppercase mb-3" data-aos="fade-up" data-aos-delay="200">Service Details</h2>
                    <ol class="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                        <li class="breadcrumb-item"><a class="text-uppercase" href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-uppercase" href="services.php">Services</a></li>
                        <li class="breadcrumb-item active"><?php echo substr($service_title, 0, 20); ?>...</li>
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

<!-- ***** Service Detail Area Start ***** -->
<section class="section about-area ptb_100">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-12 col-lg-6">
                <!-- Service Detail Thumb -->
                <div class="service-detail-thumb text-center" data-aos="fade-right" data-aos-duration="1000">
                    <span class="service-badge">FEATURED SERVICE</span>
                    <img src="dashboard/uploads/services/<?php print $ufile; ?>" alt="<?php print $service_title; ?>">
                    
                    <!-- Engineering specs overlay -->
                    <div style="position: absolute; bottom: 20px; left: 20px; background: rgba(255,255,255,0.95); padding: 15px 20px; border-radius: 8px; box-shadow: var(--shadow-lg); z-index: 2; animation: float 6s ease-in-out infinite;">
                        <div style="display: flex; gap: 20px;">
                            <div>
                                <span class="gradient-text" style="font-size: 1.2rem; font-weight: 700;">ISO 9001</span>
                                <span style="color: var(--gray); display: block; font-size: 0.7rem;">Certified</span>
                            </div>
                            <div>
                                <span class="gradient-text" style="font-size: 1.2rem; font-weight: 700;">PE</span>
                                <span style="color: var(--gray); display: block; font-size: 0.7rem;">Approved</span>
                            </div>
                            <div>
                                <span class="gradient-text" style="font-size: 1.2rem; font-weight: 700;">OSHA</span>
                                <span style="color: var(--gray); display: block; font-size: 0.7rem;">Compliant</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-lg-6">
                <!-- Service Detail Content -->
                <div class="about-content section-heading text-center text-lg-left pl-md-4 mt-5 mt-lg-0 mb-0" data-aos="fade-left" data-aos-duration="1000">
                    <span class="spec-badge" data-aos="zoom-in" data-aos-delay="200">ENGINEERING SERVICE</span>
                    <h2 class="mb-3" data-aos="fade-up" data-aos-delay="300"><?php print $service_title; ?></h2>
                    
                    <!-- Technical specifications -->
                    <div class="d-flex mb-4" style="gap: 20px; flex-wrap: wrap;">
                        <span style="background: var(--light-gray); padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; color: var(--primary-color);">
                            <i class="fas fa-calendar-alt mr-2"></i> Updated: <?php echo date('M Y', strtotime($upadated_at)); ?>
                        </span>
                        <span style="background: var(--light-gray); padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; color: var(--secondary-color);">
                            <i class="fas fa-hard-hat mr-2"></i> Service ID: ENG-<?php echo str_pad($todo, 4, '0', STR_PAD_LEFT); ?>
                        </span>
                    </div>
                    
                    <p class="mb-4" data-aos="fade-up" data-aos-delay="400"><?php print $service_detail; ?></p>
                    
                    <!-- Engineering Features -->
                    <div class="service-features">
                        <div class="row">
                            <div class="col-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h4>Engineering Excellence</h4>
                                        <p>Precision & Accuracy</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h4>Timely Delivery</h4>
                                        <p>On Schedule</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h4>Quality Assured</h4>
                                        <p>ISO Certified</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <div class="feature-text">
                                        <h4>24/7 Support</h4>
                                        <p>Expert Assistance</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Technical Specifications -->
                    <div class="tech-specs" data-aos="fade-up" data-aos-delay="500">
                        <h4><i class="fas fa-cog mr-2" style="color: var(--primary-color);"></i> Technical Specifications</h4>
                        <div class="specs-grid">
                            <div class="spec-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $random_specs[0]; ?></span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $random_specs[1]; ?></span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-certificate"></i>
                                <span>PE <strong>Certified</strong></span>
                            </div>
                            <div class="spec-item">
                                <i class="fas fa-ruler-combined"></i>
                                <span>Precision <strong>±0.01mm</strong></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Request Quote Button -->
                    <div class="mt-4" data-aos="fade-up" data-aos-delay="600">
                        <a href="#contact" class="btn-primary-eng" style="background: var(--gradient-secondary);">
                            <i class="fas fa-calculator mr-2"></i> Request Engineering Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Service Detail Area End ***** -->

<!--====== Contact Area Start ======-->
<section id="contact" class="contact-area ptb_100">
    <div class="container">
        <div class="row">
            <div class="col-12">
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
                        <!-- Contact Info - Phone -->
                        <li class="contact-info text-center p-5 m-3" data-aos="zoom-in" data-aos-delay="100">
                            <span><i class="fas fa-mobile-alt fa-3x"></i></span>
                            <span style="color: var(--gray); display: block; font-size: 0.9rem; margin-top: 10px;">24/7 Engineering Support</span>
                            <a class="d-block my-2" href="tel:<?php print $phone1 ?>">
                                <h3 style="font-size: 1.5rem;"><?php print $phone1 ?></h3>
                            </a>
                        </li>
                        
                        <!-- Contact Info - Email -->
                        <li class="contact-info text-center p-5 m-3" data-aos="zoom-in" data-aos-delay="200">
                            <span><i class="fas fa-envelope-open-text fa-3x"></i></span>
                            <span style="color: var(--gray); display: block; font-size: 0.9rem; margin-top: 10px;">Technical Inquiries</span>
                            <a class="d-block my-2" href="mailto:<?php print $email1 ?>">
                                <h3 style="font-size: 1.5rem;"><?php print $email1 ?></h3>
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Engineering Certifications -->
                    <div class="cert-badges">
                        <div class="cert-badge">
                            <i class="fas fa-certificate"></i>
                            <span>ISO 9001</span>
                        </div>
                        <div class="cert-badge">
                            <i class="fas fa-shield-alt"></i>
                            <span>OSHA</span>
                        </div>
                        <div class="cert-badge">
                            <i class="fas fa-trophy"></i>
                            <span>PE Certified</span>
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
                            $formcontent = "Engineering Inquiry - Service Details Page\n\nService: $service_title\nName: $name\nEmail: $email\nPhone: $phone\nMessage: $message";
                            $subject = "New Engineering Project Inquiry - $service_title";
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
                        <h3 style="color: var(--dark); font-size: 1.8rem; font-weight: 700; margin-bottom: 30px; text-align: center;">
                            <span class="gradient-text">Inquire About This Service</span>
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" placeholder="Your Full Name *" required="required">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address *" required="required">
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="phone" placeholder="Phone Number *" required="required">
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select class="form-control" style="height: 50px;">
                                        <option>Select Project Type</option>
                                        <option>Structural Engineering</option>
                                        <option>Mechanical Engineering</option>
                                        <option>Electrical Engineering</option>
                                        <option>Civil Engineering</option>
                                        <option>Project Management</option>
                                        <option>General Inquiry</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea class="form-control" name="message" placeholder="Tell us about your engineering project requirements..." required="required" rows="5"></textarea>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="custom-control custom-checkbox mb-4 text-left">
                                    <input type="checkbox" class="custom-control-input" id="engineeringTerms" required>
                                    <label class="custom-control-label" for="engineeringTerms" style="color: var(--gray);">
                                        I agree to the <a href="#" style="color: var(--primary-color);">Engineering Terms & Conditions</a> and privacy policy.
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn-submit" name="save">
                                    <i class="fas fa-paper-plane mr-2"></i> Send Engineering Inquiry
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
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: var(--grid-pattern); opacity: 0.1; pointer-events: none;"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <!-- Section Heading -->
                <div class="section-heading text-center m-0" data-aos="zoom-in">
                    <span class="spec-badge light">READY TO START YOUR PROJECT?</span>
                    <h2 class="text-white"><?php print $enquiry_title; ?></h2>
                    <p class="text-white d-none d-sm-block mt-4"><?php print $enquiry_text; ?></p>
                    
                    <div class="d-flex justify-content-center mt-5" style="gap: 20px; flex-wrap: wrap;">
                        <a href="#contact" class="btn-primary-eng" style="background: var(--gradient-secondary); width: auto; display: inline-block;">Request Engineering Consultation</a>
                        <a href="services.php" class="btn-outline-eng white">View All Services</a>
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