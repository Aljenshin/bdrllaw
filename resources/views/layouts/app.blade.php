<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BDRL Law - Bagol Deveraturda Roa Lugay')</title>
    <meta name="description" content="Professional legal services in Family Law, Labor Cases, Corporate Law, Criminal Cases, and Property Law. Expert lawyers serving your legal needs.">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
        
        /* Dark mode styles */
        .dark-mode {
            background-color: #1a1a1a !important;
            color: #e5e5e5 !important;
        }
        
        .dark-mode .nav-elegant {
            background: rgba(26, 26, 26, 0.95) !important;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3) !important;
        }
        
        .dark-mode .nav-link-elegant {
            color: #e5e5e5 !important;
        }
        
        .dark-mode .nav-link-elegant:hover {
            color: #d4af37 !important;
        }
        
        .dark-mode .dropdown-panel {
            background: #2a2a2a !important;
            border: 1px solid rgba(212, 175, 55, 0.4) !important;
        }
        
        .dark-mode .dropdown-panel a h5 {
            color: #e5e5e5 !important;
        }
        
        .dark-mode .dropdown-panel a p {
            color: #b0b0b0 !important;
        }
        
        .dark-mode .bg-gray-50 {
            background-color: #1a1a1a !important;
        }
        
        .dark-mode .bg-white {
            background-color: #2a2a2a !important;
        }
        
        .dark-mode .text-gray-900 {
            color: #e5e5e5 !important;
        }
        
        .dark-mode .text-gray-600 {
            color: #b0b0b0 !important;
        }
        
        .dark-mode .text-gray-700 {
            color: #d0d0d0 !important;
        }
        
        .dark-mode .card-elegant {
            background: #2a2a2a !important;
            border: 1px solid rgba(212, 175, 55, 0.2) !important;
        }
        
        .dark-mode .bg-section-light {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 50%, #0f0f0f 100%) !important;
        }
        
        .dark-mode .bg-section-dark {
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2a2a2a 100%) !important;
        }
        
        .dark-mode .glass-card {
            background: rgba(42, 42, 42, 0.8) !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
        }
        
        .dark-mode .mobile-menu {
            background: #2a2a2a !important;
            border-top: 1px solid rgba(212, 175, 55, 0.3) !important;
        }
        
        .dark-mode .mobile-menu a {
            color: #e5e5e5 !important;
        }
        
        .dark-mode .mobile-menu a:hover {
            color: #d4af37 !important;
        }
        
        .dark-mode .bg-gold {
            background-color: #d4af37 !important;
        }
        
        .dark-mode .text-gold {
            color: #d4af37 !important;
        }
        
        .dark-mode .border-gold {
            border-color: #d4af37 !important;
        }
        
        .dark-mode .logo-container {
            background: #2a2a2a !important;
            border: 2px solid rgba(212, 175, 55, 0.4) !important;
        }
        
        .dark-mode .stats-counter {
            color: #e5e5e5 !important;
        }
        
        .dark-mode .experience-badge {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(184, 134, 11, 0.2)) !important;
            border: 1px solid rgba(212, 175, 55, 0.5) !important;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
            position: relative;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23d4af37" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23d4af37" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="%23d4af37" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        /* Background Images with Grey Overlays */
        .bg-justice-statue {
            background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }
        
        .bg-justice-statue::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(17, 24, 39, 0.6); /* Lighter overlay for better text clarity */
            z-index: 1;
        }
        
        .bg-scales-justice {
            background-image: url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-scales-justice::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(55, 65, 81, 0.7); /* Darker grey overlay */
            z-index: 1;
        }
        
        .bg-legal-books {
            background-image: url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-legal-books::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(55, 65, 81, 0.7); /* Darker grey overlay */
            z-index: 1;
        }
        
        .bg-courtroom {
            background-image: url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-courtroom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(55, 65, 81, 0.75); /* Darker grey overlay */
            z-index: 1;
        }
        
        /* New background styles for other pages - NO OVERLAY for maximum text clarity */
        .bg-home-hero {
            background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-services-hero {
            background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-services-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(17, 24, 39, 0.6); /* Light overlay for better text clarity */
            z-index: 1;
        }
        
        .bg-cases-hero {
            background-image: url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-contact-hero {
            background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        /* Ensure content is above background overlays */
        .relative-content {
            position: relative;
            z-index: 10;
        }
        
        .nav-elegant {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .nav-link-elegant {
            position: relative;
            font-weight: 500;
            color: #374151;
            transition: all 0.3s ease;
        }
        
        .nav-link-elegant:hover {
            color: #d4af37;
        }
        
        .nav-link-elegant::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -8px;
            left: 50%;
            background: linear-gradient(90deg, #d4af37, #b8860b);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link-elegant:hover::after {
            width: 100%;
        }

        /* Dropdown panel */
        .dropdown-panel {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 0; /* Remove gap */
            width: 24rem; /* w-96 */
            background: #ffffff;
            border: 1px solid rgba(212, 175, 55, 0.25);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
            transition: all .3s ease;
            z-index: 60;
        }
        
        /* Create invisible bridge to prevent dropdown from closing */
        .dropdown-panel::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 0;
            right: 0;
            height: 20px;
            background: transparent;
        }
        
        /* Show dropdown on hover */
        .group:hover > .dropdown-panel {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
        
        /* Keep dropdown open when hovering over the dropdown itself */
        .dropdown-panel:hover {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
        
        /* Make dropdown items easier to click */
        .dropdown-panel a {
            padding: 12px 16px;
            transition: all 0.2s ease;
            display: block;
        }
        
        .dropdown-panel a:hover {
            background-color: rgba(212, 175, 55, 0.1);
            transform: translateX(4px);
        }
        
        .btn-elegant {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }
        
        .btn-elegant:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        }
        
        .card-elegant {
            background: white;
            border: 1px solid rgba(212, 175, 55, 0.1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .card-elegant:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: rgba(212, 175, 55, 0.3);
        }
        
        /* Enhanced section backgrounds */
        .bg-section-light {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
        }
        
        .bg-section-dark {
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%);
        }
        
        /* Glass morphism effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        /* Enhanced button styles */
        .btn-enhanced {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-enhanced::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-enhanced:hover::before {
            left: 100%;
        }
        
        .btn-enhanced:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        }
        
        .text-gold { color: #d4af37; }
        .bg-gold { background-color: #d4af37; }
        .border-gold { border-color: #d4af37; }

        /* Gradient helpers for gold, used with Tailwind CDN */
        .from-gold {
            --tw-gradient-from: #d4af37;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgb(212 175 55 / 0));
        }
        .via-gold {
            --tw-gradient-stops: var(--tw-gradient-from), #d4af37, var(--tw-gradient-to, rgb(212 175 55 / 0));
        }
        .to-gold { --tw-gradient-to: #d4af37; }

        /* Gradient text utility used in views */
        .gradient-text {
            background: linear-gradient(90deg, #d4af37, #b8860b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 2rem 0;
        }
        
        .logo-container {
            background: white;
            border: 2px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .logo-container:hover {
            border-color: rgba(212, 175, 55, 0.6);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Fallback for Tailwind aspect ratio utilities used in views */
        .aspect-w-16.aspect-h-9 { aspect-ratio: 16 / 9; }

        /* Stats counter visual style */
        .stats-counter {
            font-size: 2.25rem; /* text-4xl */
            line-height: 1.2;
            font-weight: 800; /* extra-bold */
            color: #111827; /* gray-900 */
        }
        .stats-section .text-gray-600 { font-size: 0.95rem; }

        /* Simple reveal animations used in views */
        .scroll-fade-in { opacity: 0; transform: translateY(16px); transition: opacity .6s ease, transform .6s ease; }
        .scroll-fade-in.is-visible { opacity: 1; transform: translateY(0); }
        .float-animation { animation: floatY 6s ease-in-out infinite; }
        @keyframes floatY { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        
        /* Enhanced About page animations */
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out;
        }
        
        .animate-fade-in-up-delay {
            animation: fadeInUp 1s ease-out 0.3s both;
        }
        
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
        
        /* Enhanced shadows */
        .shadow-3xl {
            box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
        }
        
        /* Smooth transitions for all elements */
        * {
            transition: all 0.3s ease;
        }

        /* Decorative badge used on hero */
        .experience-badge {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.15), rgba(184, 134, 11, 0.15));
            border: 1px solid rgba(212, 175, 55, 0.35);
            border-radius: 12px;
            padding: 12px 16px;
        }
    </style>
</head>
<body class="bg-gray-50 font-inter">
    <!-- Navigation -->
    <nav class="nav-elegant fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="flex-shrink-0 logo-container">
                        <img class="h-14 w-auto" src="/Pic/logo.jpg" alt="BDRL Law Logo">
                    </div>
                    <div class="ml-4">
                        <h1 class="text-xl font-playfair font-semibold text-gray-900">BDRL. LAW</h1>
                        <p class="text-sm text-gray-600 font-medium">Bagol Deveraturda Roa Lugay</p>
                    </div>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('home') }}" class="nav-link-elegant px-3 py-2 text-sm">Home</a>

                        <div class="relative group">
                            <a href="{{ route('about') }}" class="nav-link-elegant px-3 py-2 text-sm inline-flex items-center">
                                About
                                <i class="fas fa-chevron-down text-[10px] ml-1"></i>
                            </a>
                            <div class="dropdown-panel">
                                <div class="p-4">
                                    <a href="{{ route('about') }}#our-story" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Our Story</h5>
                                        <p class="text-xs text-gray-600 mt-1">Discover the journey that led to the establishment of BDRL Law.</p>
                                    </a>
                                    <div class="section-divider"></div>
                                    <a href="{{ route('about') }}#mission" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Mission</h5>
                                        <p class="text-xs text-gray-600 mt-1">Comprehensive, compassionate, and results-driven legal services protecting rights and well-being.</p>
                                    </a>
                                    <div class="section-divider"></div>
                                    <a href="{{ route('about') }}#vision" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Vision</h5>
                                        <p class="text-xs text-gray-600 mt-1">To be the most trusted legal service provider in the Philippines, delivering impactful solutions.</p>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="relative group">
                            <a href="{{ route('services') }}" class="nav-link-elegant px-3 py-2 text-sm inline-flex items-center">
                                Services
                                <i class="fas fa-chevron-down text-[10px] ml-1"></i>
                            </a>
                            <div class="dropdown-panel">
                                <div class="p-4 grid grid-cols-1 gap-3">
                                    <a href="{{ route('services') }}#family-law" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Family Law</h5>
                                        <p class="text-xs text-gray-600 mt-1">Annulment, custody, adoption, support, and more</p>
                                    </a>
                                    <a href="{{ route('services') }}#labor-cases" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Labor Cases</h5>
                                        <p class="text-xs text-gray-600 mt-1">Unlawful termination, harassment, compensation</p>
                                    </a>
                                    <a href="{{ route('services') }}#corporate-law" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Corporate Law</h5>
                                        <p class="text-xs text-gray-600 mt-1">Incorporation, contracts, permits, shareholder matters</p>
                                    </a>
                                    <a href="{{ route('services') }}#criminal-cases" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Criminal Cases</h5>
                                        <p class="text-xs text-gray-600 mt-1">BP22, estafa, VAWC, cybercrime, and more</p>
                                    </a>
                                    <a href="{{ route('services') }}#property-law" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Property Law</h5>
                                        <p class="text-xs text-gray-600 mt-1">Transfer, title, wills, ejectment</p>
                                    </a>
                                    <a href="{{ route('services') }}#other-services" class="block">
                                        <h5 class="text-sm font-semibold text-gray-900">Other Services</h5>
                                        <p class="text-xs text-gray-600 mt-1">Collections, immigration, notarial, mediation</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                                                 <a href="{{ route('cases') }}" class="nav-link-elegant px-3 py-2 text-sm">Cases</a>
                         <a href="{{ route('contact') }}" class="btn-elegant px-6 py-2 rounded-full text-sm">Contact Us</a>
                         
                         <!-- Dark Mode Toggle -->
                         <button id="darkModeToggle" class="nav-link-elegant px-3 py-2 text-sm inline-flex items-center transition-all duration-300 hover:text-gold">
                             <i id="darkModeIcon" class="fas fa-moon text-gold"></i>
                         </button>
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="mobile-menu-button bg-gray-100 inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-gold hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gold">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div class="mobile-menu hidden md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t border-gold">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-gold block px-3 py-2 text-base font-medium">Home</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-gold block px-3 py-2 text-base font-medium">About</a>
                <a href="{{ route('about') }}#our-story" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Our Story</a>
                <a href="{{ route('about') }}#mission" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Mission</a>
                <a href="{{ route('about') }}#vision" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Vision</a>
                <a href="{{ route('services') }}" class="text-gray-700 hover:text-gold block px-3 py-2 text-base font-medium">Services</a>
                <a href="{{ route('services') }}#family-law" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Family Law</a>
                <a href="{{ route('services') }}#labor-cases" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Labor Cases</a>
                <a href="{{ route('services') }}#corporate-law" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Corporate Law</a>
                <a href="{{ route('services') }}#criminal-cases" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Criminal Cases</a>
                <a href="{{ route('services') }}#property-law" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Property Law</a>
                <a href="{{ route('services') }}#other-services" class="text-gray-600 hover:text-gold block px-6 py-1 text-sm">• Other Services</a>
                                 <a href="{{ route('cases') }}" class="text-gray-700 hover:text-gold block px-3 py-2 text-base font-medium">Cases</a>
                 <a href="{{ route('contact') }}" class="btn-elegant block px-3 py-2 text-base font-medium rounded-full text-center">Contact Us</a>
                 
                 <!-- Mobile Dark Mode Toggle -->
                 <button id="mobileDarkModeToggle" class="text-gray-700 hover:text-gold block px-3 py-2 text-base font-medium w-full text-left">
                     <i id="mobileDarkModeIcon" class="fas fa-moon text-gold mr-2"></i>
                     <span>Dark Mode</span>
                 </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center mb-6">
                        <img class="h-12 w-auto mr-4" src="/Pic/logo.jpg" alt="BDRL Law Logo">
                        <div>
                            <h3 class="text-xl font-playfair font-semibold">BDRL LEGAL SERVICES</h3>
                            <p class="text-gold text-sm">Professional Legal Solutions</p>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6 max-w-md">
                        Providing exceptional legal services with integrity, professionalism, and dedication to our clients' success.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gold rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gold rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gold rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-playfair font-semibold mb-6 text-gold">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-gold transition duration-300">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-gold transition duration-300">About Us</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-300 hover:text-gold transition duration-300">Services</a></li>
                        <li><a href="{{ route('cases') }}" class="text-gray-300 hover:text-gold transition duration-300">Cases</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-gold transition duration-300">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-playfair font-semibold mb-6 text-gold">Contact Info</h4>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-gold mt-1 mr-3"></i>
                            <p class="text-gray-300 text-sm">Unit A-106 City Times Square 2, Mantawi Drive, Tipolo, Mandaue City, Philippines</p>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-gold mr-3"></i>
                            <p class="text-gray-300 text-sm">+63 969 174 2626</p>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-gold mr-3"></i>
                            <p class="text-gray-300 text-sm">info@bdrllaw.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section-divider"></div>
            
            <div class="text-center">
                <p class="text-gray-400 text-sm">
                    © 2024 BAGOL• DEVERATURDA • ROA • LUGAY LEGAL SERVICES. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
                 // Dark mode functionality
         (function() {
             var darkModeToggle = document.getElementById('darkModeToggle');
             var mobileDarkModeToggle = document.getElementById('mobileDarkModeToggle');
             var darkModeIcon = document.getElementById('darkModeIcon');
             var mobileDarkModeIcon = document.getElementById('mobileDarkModeIcon');
             var body = document.body;
             
             // Check for saved dark mode preference or default to light mode
             var isDarkMode = localStorage.getItem('darkMode') === 'true';
             
             // Apply dark mode if it was previously enabled
             if (isDarkMode) {
                 body.classList.add('dark-mode');
                 updateIcons(true);
             }
             
             function toggleDarkMode() {
                 body.classList.toggle('dark-mode');
                 var isDark = body.classList.contains('dark-mode');
                 localStorage.setItem('darkMode', isDark);
                 updateIcons(isDark);
             }
             
             function updateIcons(isDark) {
                 if (isDark) {
                     darkModeIcon.className = 'fas fa-sun text-gold';
                     mobileDarkModeIcon.className = 'fas fa-sun text-gold';
                 } else {
                     darkModeIcon.className = 'fas fa-moon text-gold';
                     mobileDarkModeIcon.className = 'fas fa-moon text-gold';
                 }
             }
             
             // Add event listeners
             if (darkModeToggle) {
                 darkModeToggle.addEventListener('click', toggleDarkMode);
             }
             
             if (mobileDarkModeToggle) {
                 mobileDarkModeToggle.addEventListener('click', toggleDarkMode);
             }
         })();
         
         // Mobile menu toggle (guard against missing elements)
         (function() {
             var btn = document.querySelector('.mobile-menu-button');
             var menu = document.querySelector('.mobile-menu');
             if (btn && menu) {
                 btn.addEventListener('click', function() {
                     menu.classList.toggle('hidden');
                 });
             }
         })();

        // IntersectionObserver for reveal animations and counter start
        (function() {
            var revealEls = document.querySelectorAll('.scroll-fade-in');
            var counters = document.querySelectorAll('.stats-counter');

            var onIntersect = function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            };

            if ('IntersectionObserver' in window) {
                var revealObserver = new IntersectionObserver(onIntersect, { threshold: 0.15 });
                revealEls.forEach(function(el) { revealObserver.observe(el); });
            } else {
                // Fallback: show immediately
                revealEls.forEach(function(el) { el.classList.add('is-visible'); });
            }

            // Count-up logic when counters become visible
            function animateCounter(el) {
                if (el.getAttribute('data-done')) return;
                var target = parseInt(el.getAttribute('data-target') || '0', 10);
                var duration = 1500; // ms
                var start = 0;
                var startTime = null;

                function format(n) { return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','); }

                function step(timestamp) {
                    if (!startTime) startTime = timestamp;
                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    var value = Math.floor(progress * (target - start) + start);
                    el.textContent = format(value);
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = format(target);
                        el.setAttribute('data-done', '1');
                    }
                }

                requestAnimationFrame(step);
            }

            function watchCounters() {
                if ('IntersectionObserver' in window) {
                    var counterObserver = new IntersectionObserver(function(entries, obs) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                animateCounter(entry.target);
                                obs.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.4 });
                    counters.forEach(function(c) { counterObserver.observe(c); });
                } else {
                    counters.forEach(animateCounter);
                }
            }

            if (counters.length) watchCounters();
        })();
    </script>
</body>
</html>
