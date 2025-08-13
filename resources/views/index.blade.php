@extends('layouts.app')

@section('title', 'BDRL Law - Professional Legal Services')

@section('content')
    <!-- Hero Section with Enhanced Design -->
    <section class="bg-home-hero relative overflow-hidden min-h-screen flex items-center">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div class="scroll-fade-in">
                    <h1 class="text-5xl lg:text-7xl font-playfair font-bold text-white mb-6 leading-tight">
                        Expert Legal 
                        <span class="gradient-text">Solutions</span>
                    </h1>
                    <p class="text-xl lg:text-2xl text-gray-200 mb-8 leading-relaxed">
                        Professional legal services with integrity, dedication, and proven results. 
                        Your trusted partner in legal matters.
                    </p>
                    
                    <!-- Experience Badge -->
                    <div class="experience-badge inline-block mb-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold">15+</div>
                            <div class="text-sm">Years of Experience</div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('contact') }}" class="btn-elegant px-8 py-4 rounded-full text-lg font-semibold text-center">
                            <i class="fas fa-gavel mr-2"></i>Free Consultation
                        </a>
                        <a href="{{ route('services') }}" class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-8 py-4 rounded-full text-lg font-semibold text-center hover:bg-opacity-30 transition duration-300">
                            <i class="fas fa-briefcase mr-2"></i>Our Services
                        </a>
                    </div>
                </div>
                
                <!-- Hero Visual -->
                <div class="scroll-fade-in float-animation">
                    <div class="relative">
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-2xl p-8 border border-white border-opacity-20">
                            <div class="text-center">
                                <i class="fas fa-balance-scale text-6xl text-gold mb-4"></i>
                                <h3 class="text-2xl font-playfair font-semibold text-white mb-2">Justice & Excellence</h3>
                                <p class="text-gray-200">Committed to upholding the law with integrity and professionalism</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center scroll-fade-in">
                    <div class="stats-counter mb-2" data-target="500">0</div>
                    <p class="text-gray-600 font-medium">Cases Won</p>
                </div>
                <div class="text-center scroll-fade-in">
                    <div class="stats-counter mb-2" data-target="1500">0</div>
                    <p class="text-gray-600 font-medium">Happy Clients</p>
                </div>
                <div class="text-center scroll-fade-in">
                    <div class="stats-counter mb-2" data-target="15">0</div>
                    <p class="text-gray-600 font-medium">Years Experience</p>
                </div>
                <div class="text-center scroll-fade-in">
                    <div class="stats-counter mb-2" data-target="95">0</div>
                    <p class="text-gray-600 font-medium">Success Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold mb-4">Our Practice Areas</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Comprehensive legal services tailored to meet your specific needs
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="card-elegant rounded-xl p-8 scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-4">Family Law</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Annulment & Legal Separation</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Child Custody & Support</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Adoption & Guardianship</li>
                    </ul>
                </div>
                
                <div class="card-elegant rounded-xl p-8 scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-4">Labor Cases</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Unlawful Termination</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Workplace Harassment</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Employee Compensation</li>
                    </ul>
                </div>
                
                <div class="card-elegant rounded-xl p-8 scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-4">Corporate Law</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Business Incorporation</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Contract Drafting</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Corporate Disputes</li>
                    </ul>
                </div>
                
                <div class="card-elegant rounded-xl p-8 scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-4">Criminal Cases</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>BP22 & Estafa</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>VAWC & Cybercrime</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Criminal Defense</li>
                    </ul>
                </div>
                
                <div class="card-elegant rounded-xl p-8 scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-4">Property Law</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Property Transfer</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Estate Planning</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Land Disputes</li>
                    </ul>
                </div>
                
                <div class="card-elegant rounded-xl p-8 scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-4">Other Services</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Collections Cases</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Immigration & Visa</li>
                        <li class="flex items-center"><i class="fas fa-check text-gold mr-2"></i>Notarial Services</li>
                    </ul>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('services') }}" class="btn-elegant px-8 py-4 rounded-full text-lg font-semibold">
                    <i class="fas fa-arrow-right mr-2"></i>View All Services
                </a>
            </div>
        </div>
    </section>

    <!-- TABANG TORNEY Section -->
    <section id="tabang-torney" class="py-20 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <div class="inline-block mb-6">
                    <div class="bg-white rounded-full p-4 shadow-lg">
                        <div class="text-gold text-3xl font-bold">TABANG TORNEY</div>
                    </div>
                </div>
                <h2 class="text-4xl font-playfair font-bold mb-4">Common Legal Questions</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Get quick answers to frequently asked legal questions
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="card-elegant rounded-xl p-6 scroll-fade-in">
                    <div class="text-gold text-2xl mb-4">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-3">Labor Law</h3>
                    <p class="text-gray-600 mb-4">"Pilay akong madawat nga holiday pay sa Labor Day?"</p>
                    <a href="{{ route('contact') }}" class="text-gold hover:text-yellow-600 font-medium">Get Answer →</a>
                </div>
                
                <div class="card-elegant rounded-xl p-6 scroll-fade-in">
                    <div class="text-gold text-2xl mb-4">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-3">Property Law</h3>
                    <p class="text-gray-600 mb-4">"Unsa ang mga legal nga kinahanglanon sa pagbaligya sa kabtangan?"</p>
                    <a href="{{ route('contact') }}" class="text-gold hover:text-yellow-600 font-medium">Get Answer →</a>
                </div>
                
                <div class="card-elegant rounded-xl p-6 scroll-fade-in">
                    <div class="text-gold text-2xl mb-4">
                        <i class="fas fa-passport"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-3">Immigration</h3>
                    <p class="text-gray-600 mb-4">"Unsaon nako pagkuha og visa para makapuyo sa Pilipinas?"</p>
                    <a href="{{ route('contact') }}" class="text-gold hover:text-yellow-600 font-medium">Get Answer →</a>
                </div>
                
                <div class="card-elegant rounded-xl p-6 scroll-fade-in">
                    <div class="text-gold text-2xl mb-4">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-3">Family Law</h3>
                    <p class="text-gray-600 mb-4">"Unsa ang proseso sa annulment sa marriage?"</p>
                    <a href="{{ route('contact') }}" class="text-gold hover:text-yellow-600 font-medium">Get Answer →</a>
                </div>
                
                <div class="card-elegant rounded-xl p-6 scroll-fade-in">
                    <div class="text-gold text-2xl mb-4">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-3">Criminal Law</h3>
                    <p class="text-gray-600 mb-4">"Unsa ang penalty sa BP22 o bouncing check?"</p>
                    <a href="{{ route('contact') }}" class="text-gold hover:text-yellow-600 font-medium">Get Answer →</a>
                </div>
                
                <div class="card-elegant rounded-xl p-6 scroll-fade-in">
                    <div class="text-gold text-2xl mb-4">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-3">Corporate Law</h3>
                    <p class="text-gray-600 mb-4">"Unsaon nako pag-incorporate sa akong business?"</p>
                    <a href="{{ route('contact') }}" class="text-gold hover:text-yellow-600 font-medium">Get Answer →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold mb-4">Our Legal Team</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Meet our experienced lawyers dedicated to serving your legal needs
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="card-elegant rounded-xl p-6 text-center scroll-fade-in">
                    <div class="w-24 h-24 bg-gold rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-tie text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-2">Atty. Bagol</h3>
                    <p class="text-gold text-sm mb-3">Senior Partner</p>
                    <p class="text-gray-600 text-sm">Specializes in Corporate Law and Civil Litigation</p>
                </div>
                
                <div class="card-elegant rounded-xl p-6 text-center scroll-fade-in">
                    <div class="w-24 h-24 bg-gold rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-tie text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-2">Atty. Deveraturda</h3>
                    <p class="text-gold text-sm mb-3">Partner</p>
                    <p class="text-gray-600 text-sm">Expert in Family Law and Labor Cases</p>
                </div>
                
                <div class="card-elegant rounded-xl p-6 text-center scroll-fade-in">
                    <div class="w-24 h-24 bg-gold rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-tie text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-2">Atty. Roa</h3>
                    <p class="text-gold text-sm mb-3">Partner</p>
                    <p class="text-gray-600 text-sm">Specializes in Criminal Defense and Property Law</p>
                </div>
                
                <div class="card-elegant rounded-xl p-6 text-center scroll-fade-in">
                    <div class="w-24 h-24 bg-gold rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user-tie text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-playfair font-semibold mb-2">Atty. Lugay</h3>
                    <p class="text-gold text-sm mb-3">Partner</p>
                    <p class="text-gray-600 text-sm">Expert in Immigration and Business Law</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold mb-4">What Our Clients Say</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Trusted by clients for our dedication and successful outcomes
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="testimonial-card scroll-fade-in">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gold rounded-full flex items-center justify-center text-white font-semibold mr-4">
                            JM
                        </div>
                        <div>
                            <h4 class="font-semibold">Juan Martinez</h4>
                            <div class="flex text-gold">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Professional service and excellent results. They helped me win my labor case and get the compensation I deserved."</p>
                </div>
                
                <div class="testimonial-card scroll-fade-in">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gold rounded-full flex items-center justify-center text-white font-semibold mr-4">
                            MS
                        </div>
                        <div>
                            <h4 class="font-semibold">Maria Santos</h4>
                            <div class="flex text-gold">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">"The team at BDRL Law made my annulment process smooth and less stressful. Highly recommended!"</p>
                </div>
                
                <div class="testimonial-card scroll-fade-in">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gold rounded-full flex items-center justify-center text-white font-semibold mr-4">
                            RC
                        </div>
                        <div>
                            <h4 class="font-semibold">Roberto Cruz</h4>
                            <div class="flex text-gold">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Expert legal advice for my business incorporation. They guided me through every step professionally."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- News & Updates Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold mb-4">News & Updates</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Stay informed with the latest legal news and updates
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="card-elegant rounded-xl overflow-hidden scroll-fade-in">
                    <div class="h-48 bg-gradient-to-br from-gold to-yellow-600 flex items-center justify-center">
                        <i class="fas fa-newspaper text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="text-gold text-sm mb-2">December 15, 2024</div>
                        <h3 class="text-lg font-playfair font-semibold mb-3">New Labor Law Amendments</h3>
                        <p class="text-gray-600 mb-4">Recent changes in labor laws that affect employee rights and benefits...</p>
                        <a href="#" class="text-gold hover:text-yellow-600 font-medium">Read More →</a>
                    </div>
                </div>
                
                <div class="card-elegant rounded-xl overflow-hidden scroll-fade-in">
                    <div class="h-48 bg-gradient-to-br from-gold to-yellow-600 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="text-gold text-sm mb-2">December 10, 2024</div>
                        <h3 class="text-lg font-playfair font-semibold mb-3">Free Legal Consultation Day</h3>
                        <p class="text-gray-600 mb-4">Join us for our monthly free legal consultation event...</p>
                        <a href="#" class="text-gold hover:text-yellow-600 font-medium">Read More →</a>
                    </div>
                </div>
                
                <div class="card-elegant rounded-xl overflow-hidden scroll-fade-in">
                    <div class="h-48 bg-gradient-to-br from-gold to-yellow-600 flex items-center justify-center">
                        <i class="fas fa-award text-white text-4xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="text-gold text-sm mb-2">December 5, 2024</div>
                        <h3 class="text-lg font-playfair font-semibold mb-3">BDRL Law Wins Award</h3>
                        <p class="text-gray-600 mb-4">Our firm recognized for excellence in family law practice...</p>
                        <a href="#" class="text-gold hover:text-yellow-600 font-medium">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold mb-4">Our Mission & Vision</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Discover what drives us and where we're headed
                </p>
            </div>
            
            <!-- Tab Navigation -->
            <div class="flex justify-center mb-12">
                <div class="bg-white rounded-full p-2 flex shadow-lg">
                    <button id="mission-tab" class="tab-button active px-8 py-3 rounded-full font-semibold transition-all duration-300" onclick="showTab('mission')">
                        <i class="fas fa-bullseye mr-2"></i>Mission
                    </button>
                    <button id="vision-tab" class="tab-button px-8 py-3 rounded-full font-semibold transition-all duration-300" onclick="showTab('vision')">
                        <i class="fas fa-eye mr-2"></i>Vision
                    </button>
                </div>
            </div>
            
            <!-- Tab Content -->
            <div class="max-w-4xl mx-auto">
                <!-- Mission Content -->
                <div id="mission-content" class="tab-content active">
                    <div class="card-elegant rounded-xl p-8">
                        <div class="text-gold text-4xl mb-4">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3 class="text-xl font-playfair font-semibold mb-4">Our Mission</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            To provide exceptional legal services with integrity, dedication, and unwavering commitment to justice. 
                            We strive to be the trusted legal partner for individuals and businesses, ensuring their rights are protected 
                            and their legal needs are met with the highest standards of professionalism and ethical practice.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-balance-scale text-gold mr-3"></i>
                                <span class="text-gray-600">Upholding the law with fairness and integrity</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-users text-gold mr-3"></i>
                                <span class="text-gray-600">Dedicated to serving our clients' best interests</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-star text-gold mr-3"></i>
                                <span class="text-gray-600">Delivering outstanding legal solutions</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Vision Content -->
                <div id="vision-content" class="tab-content hidden">
                    <div class="card-elegant rounded-xl p-8">
                        <div class="text-gold text-4xl mb-4">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3 class="text-xl font-playfair font-semibold mb-4">Our Vision</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            To be the leading law firm in the region, recognized for our innovative legal solutions, 
                            exceptional client service, and commitment to community development. We envision a future 
                            where access to quality legal services is available to all, and where justice prevails 
                            through our dedicated advocacy and professional excellence.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-rocket text-gold mr-3"></i>
                                <span class="text-gray-600">Embracing modern legal practices and technology</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-globe text-gold mr-3"></i>
                                <span class="text-gray-600">Setting standards in legal excellence</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-heart text-gold mr-3"></i>
                                <span class="text-gray-600">Building stronger communities through justice</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-20 bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold mb-4">Why Choose BDRL Law</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    We stand out for our commitment to excellence and client satisfaction
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-3">Quick Response</h3>
                    <p class="text-gray-300">We respond to your inquiries within 24 hours</p>
                </div>
                
                <div class="text-center scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-3">Confidentiality</h3>
                    <p class="text-gray-300">Your privacy and case details are strictly protected</p>
                </div>
                
                <div class="text-center scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-3">Personal Approach</h3>
                    <p class="text-gray-300">We treat each client with personal attention and care</p>
                </div>
                
                <div class="text-center scroll-fade-in">
                    <div class="text-gold text-4xl mb-4">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="text-xl font-playfair font-semibold mb-3">Proven Results</h3>
                    <p class="text-gray-300">High success rate in various legal cases</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 bg-gradient-to-r from-gold to-yellow-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="scroll-fade-in">
                <h2 class="text-4xl font-playfair font-bold text-white mb-6">Ready to Get Started?</h2>
                <p class="text-xl text-white mb-8 max-w-3xl mx-auto">
                    Contact us today for a free consultation and let us help you with your legal needs
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="bg-white text-gold px-8 py-4 rounded-full text-lg font-semibold hover:bg-gray-100 transition duration-300">
                        <i class="fas fa-phone mr-2"></i>Contact Us Now
                    </a>
                    <a href="{{ route('services') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-full text-lg font-semibold hover:bg-white hover:text-gold transition duration-300">
                        <i class="fas fa-info-circle mr-2"></i>Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
