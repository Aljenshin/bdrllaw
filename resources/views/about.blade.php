@extends('layouts.app')

@section('title', 'About Us - BDRL Legal Services')

@section('content')
    
    <section class="hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center text-white">
                <h1 class="text-4xl lg:text-6xl font-bold mb-6">About BDRL LAW</h1>
                <p class="text-xl lg:text-2xl text-gray-200 max-w-3xl mx-auto">
                    Dedicated to providing exceptional legal services with integrity, professionalism, and client-focused approach
                </p>
            </div>
        </div>
    </section>

   
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6">Our Story</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        BDRL Law was established with a vision to provide comprehensive legal solutions 
                        to individuals and businesses across the Philippines. Our firm combines years of legal 
                        expertise with a deep commitment to client satisfaction and ethical practice.
                    </p>
                    <p class="text-lg text-gray-600 mb-6">
                        We understand that legal matters can be complex and stressful. That's why we approach 
                        every case with compassion, attention to detail, and unwavering dedication to achieving 
                        the best possible outcomes for our clients.
                    </p>
                    <p class="text-lg text-gray-600">
                        Our team of experienced lawyers specializes in various areas of law, ensuring that 
                        we can provide expert guidance for any legal matter you may face.
                    </p>
                </div>
                <!--<div class="relative">
                    <img src="/Pic/wlogo.jpg" alt="BDRL Legal Services Office" class="w-full h-auto rounded-lg shadow-2xl">
                    <div class="absolute -bottom-6 -left-6 bg-blue-600 text-white p-6 rounded-lg">
                        <div class="text-3xl font-bold">15+</div>
                        <div class="text-sm">Years of Experience</div>
                    </div>
                </div>-->
            </div>

            <!-- Mission & Vision -->
            <div class="mb-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div id="mission" class="card-elegant rounded-xl p-8">
                        <h3 class="text-2xl font-playfair font-semibold mb-4">Mission</h3>
                        <p class="text-gray-700 leading-relaxed">
                            To provide comprehensive, compassionate, and results-driven legal services that protect the rights,
                            interests, and well-being of individuals, families, businesses, and communities. We are committed to
                            delivering expert counsel across diverse practice areas—guided by integrity, professionalism, and a
                            dedication to justice—ensuring that every client receives personalized solutions tailored to their
                            unique legal needs.
                        </p>
                    </div>
                    <div id="vision" class="card-elegant rounded-xl p-8">
                        <h3 class="text-2xl font-playfair font-semibold mb-4">Vision</h3>
                        <p class="text-gray-700 leading-relaxed">
                            To be the most trusted and respected legal service provider in the Philippines, recognized for our
                            unwavering commitment to justice, exceptional client care, and innovative legal strategies. We aspire
                            to empower our clients, uphold the rule of law, and make legal solutions accessible, efficient, and
                            impactful for all.
                        </p>
                    </div>
                </div>
            </div>

            
            <div class="mb-20">
                <div class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Our Values</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        The principles that guide our practice and define our commitment to excellence
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-balance-scale text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Integrity</h3>
                        <p class="text-gray-600">We maintain the highest ethical standards in all our legal practices and client relationships.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users text-3xl text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Client-Focused</h3>
                        <p class="text-gray-600">Our clients' needs and interests are always our top priority in every case we handle.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-award text-3xl text-purple-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Excellence</h3>
                        <p class="text-gray-600">We strive for excellence in every aspect of our legal services and client representation.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-handshake text-3xl text-yellow-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Trust</h3>
                        <p class="text-gray-600">We build lasting relationships based on trust, transparency, and mutual respect.</p>
                    </div>
                </div>
            </div>

            
            <div class="mb-20">
                <div class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Our Practice Areas</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Comprehensive legal services across multiple practice areas
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-heart text-2xl text-blue-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Family Law</h3>
                        <p class="text-gray-600">Compassionate legal guidance for family matters including divorce, custody, and adoption.</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-briefcase text-2xl text-green-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Labor Law</h3>
                        <p class="text-gray-600">Protecting workers' rights and resolving employment disputes effectively.</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-building text-2xl text-purple-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Corporate Law</h3>
                        <p class="text-gray-600">Comprehensive business legal services for companies of all sizes.</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-shield-alt text-2xl text-red-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Criminal Defense</h3>
                        <p class="text-gray-600">Strong defense representation to protect your rights in criminal proceedings.</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-home text-2xl text-yellow-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Property Law</h3>
                        <p class="text-gray-600">Expert legal services for all property and real estate matters.</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-cogs text-2xl text-indigo-600"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Other Services</h3>
                        <p class="text-gray-600">Additional legal services including immigration, notarial, and mediation.</p>
                    </div>
                </div>
            </div>

          
            <div class="bg-blue-50 rounded-2xl p-12">
                <div class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Why Choose BDRL Legal Services?</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        We provide exceptional legal services with a commitment to excellence and client satisfaction
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-graduation-cap text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Expert Legal Team</h3>
                        <p class="text-gray-600">Our lawyers are highly qualified and experienced in their respective practice areas.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Timely Results</h3>
                        <p class="text-gray-600">We work efficiently to achieve the best possible outcomes in a timely manner.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-comments text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Clear Communication</h3>
                        <p class="text-gray-600">We keep you informed throughout the legal process with clear, regular updates.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-dollar-sign text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Transparent Pricing</h3>
                        <p class="text-gray-600">Clear and fair pricing with no hidden fees or unexpected costs.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-headset text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">24/7 Support</h3>
                        <p class="text-gray-600">Emergency legal support available when you need it most.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-trophy text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Proven Track Record</h3>
                        <p class="text-gray-600">Successful outcomes and satisfied clients across all practice areas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-20 bg-blue-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">Ready to Work With Us?</h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Contact us today for a free consultation. Our experienced lawyers are ready to help you with your legal needs.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-4 px-8 rounded-lg transition duration-300">
                    <i class="fas fa-phone mr-2"></i>Schedule Consultation
                </a>
                <a href="{{ route('services') }}" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 font-bold py-4 px-8 rounded-lg transition duration-300">
                    <i class="fas fa-gavel mr-2"></i>View Services
                </a>
            </div>
        </div>
    </section>
@endsection
