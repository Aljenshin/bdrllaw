@extends('layouts.app')

@section('title', 'About Us - BDRL Legal Services')

@section('content')
    
    <section class="bg-justice-statue relative overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-32 h-32 bg-gold opacity-10 rounded-full animate-pulse"></div>
            <div class="absolute top-40 right-20 w-24 h-24 bg-white opacity-5 rounded-full animate-bounce"></div>
            <div class="absolute bottom-20 left-1/4 w-20 h-20 bg-gold opacity-15 rounded-full animate-ping"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 relative-content">
            <div class="text-center text-white">
                <!-- Enhanced title with gradient text effect -->
                <h1 class="text-4xl lg:text-6xl font-bold mb-8 animate-fade-in-up">
                    <span class="bg-gradient-to-r from-gold via-yellow-300 to-gold bg-clip-text text-transparent">
                        About BDRL LAW
                    </span>
                </h1>
                
                <!-- Enhanced subtitle with better typography -->
                <p class="text-xl lg:text-2xl text-gray-100 max-w-4xl mx-auto leading-relaxed animate-fade-in-up-delay">
                    Dedicated to providing exceptional legal services with integrity, professionalism, and client-focused approach
                </p>
                
                <!-- Decorative elements -->
                <div class="flex justify-center mt-8 space-x-4">
                    <div class="w-3 h-3 bg-gold rounded-full animate-bounce"></div>
                    <div class="w-3 h-3 bg-gold rounded-full animate-bounce" style="animation-delay: 0.2s;"></div>
                    <div class="w-3 h-3 bg-gold rounded-full animate-bounce" style="animation-delay: 0.4s;"></div>
                </div>
            </div>
        </div>
    </section>

   
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- About Header -->
            <div class="text-center mb-16 relative-content">
                <!-- Decorative line above title -->
                <div class="w-24 h-1 bg-gradient-to-r from-transparent via-gold to-transparent mx-auto mb-6"></div>
                
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6 relative">
                    About BDRL Law
                    <!-- Subtle underline effect -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-16 h-0.5 bg-gold"></div>
                </h2>
                
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Discover our story, mission, and vision
                </p>
                
                <!-- Decorative line below subtitle -->
                <div class="w-16 h-1 bg-gradient-to-r from-transparent via-gold to-transparent mx-auto mt-6"></div>
            </div>

            <!-- About Sections -->
            <div class="about-filter-enabled">
                <!-- Our Story Section -->
                <div id="our-story" class="about-group mb-20">
                    <div class="text-center mb-12">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-book text-3xl text-blue-600"></i>
                        </div>
                        <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Our Story</h2>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                            Discover the journey that led to the establishment of BDRL Law
                        </p>
                    </div>
                    
                    <div class="max-w-4xl mx-auto">
                        <div class="card-elegant rounded-2xl p-10 shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 relative overflow-hidden">
                            <!-- Decorative background pattern -->
                            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-gold/5 to-transparent rounded-full -translate-y-16 translate-x-16"></div>
                            
                            <!-- Enhanced icon with background -->
                            <div class="text-center mb-8">
                                <div class="w-20 h-20 bg-gradient-to-br from-gold to-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg transform rotate-3 hover:rotate-0 transition-transform duration-300">
                                    <i class="fas fa-book text-3xl text-white"></i>
                                </div>
                            </div>
                            
                            <h3 class="text-3xl font-playfair font-semibold mb-6 text-center text-gray-800">Our Story</h3>
                            
                            <div class="space-y-6 text-gray-700 leading-relaxed">
                                <p class="text-lg">
                                    BDRL Law was established with a vision to provide comprehensive legal solutions 
                                    to individuals and businesses across the Philippines. Our firm combines years of legal 
                                    expertise with a deep commitment to client satisfaction and ethical practice.
                                </p>
                                <p class="text-lg">
                                    We understand that legal matters can be complex and stressful. That's why we approach 
                                    every case with compassion, attention to detail, and unwavering dedication to achieving 
                                    the best possible outcomes for our clients.
                                </p>
                                <p class="text-lg">
                                    Our team of experienced lawyers specializes in various areas of law, ensuring that 
                                    we can provide expert guidance for any legal matter you may face.
                                </p>
                            </div>
                            
                            <!-- Enhanced feature list -->
                            <div class="mt-8 space-y-4">
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gold/5 transition-colors duration-300">
                                    <i class="fas fa-graduation-cap text-gold mr-4 text-xl"></i>
                                    <span class="text-gray-700 font-medium">Years of legal expertise</span>
                                </div>
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gold/5 transition-colors duration-300">
                                    <i class="fas fa-handshake text-gold mr-4 text-xl"></i>
                                    <span class="text-gray-700 font-medium">Deep commitment to client satisfaction</span>
                                </div>
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gold/5 transition-colors duration-300">
                                    <i class="fas fa-balance-scale text-gold mr-4 text-xl"></i>
                                    <span class="text-gray-700 font-medium">Ethical practice and professionalism</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mission Section -->
                <div id="mission" class="about-group mb-20 hidden" style="display: none;">
                    <div class="text-center mb-12">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-bullseye text-3xl text-green-600"></i>
                        </div>
                        <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Our Mission</h2>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                            Our commitment to providing exceptional legal services
                        </p>
                    </div>
                    
                    <div class="max-w-4xl mx-auto">
                        <div class="card-elegant rounded-xl p-8">
                            <div class="text-gold text-4xl mb-4">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <h3 class="text-2xl font-playfair font-semibold mb-4">Our Mission</h3>
                            <p class="text-gray-700 leading-relaxed mb-6">
                                To provide comprehensive, compassionate, and results-driven legal services that protect the rights,
                                interests, and well-being of individuals, families, businesses, and communities. We are committed to
                                delivering expert counsel across diverse practice areas—guided by integrity, professionalism, and a
                                dedication to justice—ensuring that every client receives personalized solutions tailored to their
                                unique legal needs.
                            </p>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <i class="fas fa-balance-scale text-gold mr-3"></i>
                                    <span class="text-gray-600">Guided by integrity and professionalism</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-users text-gold mr-3"></i>
                                    <span class="text-gray-600">Protecting rights and interests</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-star text-gold mr-3"></i>
                                    <span class="text-gray-600">Personalized solutions for unique needs</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vision Section -->
                <div id="vision" class="about-group mb-20 hidden" style="display: none;">
                    <div class="text-center mb-12">
                        <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-eye text-3xl text-purple-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h2>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                            Our aspirations for the future of legal services
                        </p>
                    </div>
                    
                    <div class="max-w-4xl mx-auto">
                        <div class="card-elegant rounded-xl p-8">
                            <div class="text-gold text-4xl mb-4">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3 class="text-2xl font-playfair font-semibold mb-4">Our Vision</h3>
                            <p class="text-gray-700 leading-relaxed mb-6">
                                To be the most trusted and respected legal service provider in the Philippines, recognized for our
                                unwavering commitment to justice, exceptional client care, and innovative legal strategies. We aspire
                                to empower our clients, uphold the rule of law, and make legal solutions accessible, efficient, and
                                impactful for all.
                            </p>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <i class="fas fa-rocket text-gold mr-3"></i>
                                    <span class="text-gray-600">Innovative legal strategies</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-globe text-gold mr-3"></i>
                                    <span class="text-gray-600">Most trusted legal service provider</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-heart text-gold mr-3"></i>
                                    <span class="text-gray-600">Empowering clients and communities</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                console.log('About page script starting...');
                (function() {
                    var groupIds = ['our-story','mission','vision'];
                    console.log('Group IDs:', groupIds);

                    function showAll() {
                        groupIds.forEach(function(id){
                            var el = document.getElementById(id);
                            if (el) el.classList.remove('hidden');
                        });
                    }

                    function filterTo(hash) {
                        var id = (hash || '').replace('#','');
                        console.log('filterTo called with hash:', hash, 'id:', id);
                        
                        if (!id || groupIds.indexOf(id) === -1) {
                            console.log('No valid hash, showing default state (Our Story only)');
                                                    // Default state: show only Our Story
                        groupIds.forEach(function(gid){
                            var el = document.getElementById(gid);
                            if (!el) return;
                            if (gid === 'our-story') {
                                el.classList.remove('hidden');
                                el.style.display = '';
                                console.log('Showing:', gid);
                            } else {
                                el.classList.add('hidden');
                                el.style.display = 'none';
                                console.log('Hiding:', gid);
                            }
                        });
                            return;
                        }
                        
                        console.log('Filtering to:', id);
                        groupIds.forEach(function(gid){
                            var el = document.getElementById(gid);
                            if (!el) return;
                            if (gid === id) {
                                el.classList.remove('hidden');
                                el.style.display = '';
                                console.log('Showing:', gid);
                            } else {
                                el.classList.add('hidden');
                                el.style.display = 'none';
                                console.log('Hiding:', gid);
                            }
                        });
                    }

                    function applyFromHash(scrollIntoView) {
                        console.log('applyFromHash called with scrollIntoView:', scrollIntoView);
                        console.log('Current hash:', window.location.hash);
                        filterTo(window.location.hash);
                        var id = (window.location.hash || '').replace('#','');
                        if (scrollIntoView && id) {
                            var target = document.getElementById(id);
                            if (target) {
                                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }
                    }

                    document.addEventListener('DOMContentLoaded', function(){
                        console.log('DOMContentLoaded event fired');
                        console.log('Initial hash:', window.location.hash);
                        
                        // Log initial state of elements
                        groupIds.forEach(function(id){
                            var el = document.getElementById(id);
                            if (el) {
                                console.log('Initial state of', id + ':', el.classList.contains('hidden') ? 'hidden' : 'visible');
                            }
                        });
                        
                        // Apply hash if present, otherwise show default state
                        applyFromHash(false);
                        
                        // Log final state after applying hash/default
                        setTimeout(function() {
                            console.log('Final state after applyFromHash:');
                            groupIds.forEach(function(id){
                                var el = document.getElementById(id);
                                if (el) {
                                    console.log('Final state of', id + ':', el.classList.contains('hidden') ? 'hidden' : 'visible');
                                }
                            });
                        }, 100);
                    });
                    
                    window.addEventListener('hashchange', function(){
                        console.log('Hash changed to:', window.location.hash);
                        applyFromHash(true);
                    });
                    
                    console.log('About page script setup complete');
                })();
            </script>

            
            <div class="bg-gradient-to-br from-white to-gray-50 py-24 rounded-3xl mb-20 shadow-2xl border border-gray-100 relative overflow-hidden">
                <!-- Decorative background elements -->
                <div class="absolute top-0 left-0 w-64 h-64 bg-gradient-to-br from-gold/5 to-transparent rounded-full -translate-x-32 -translate-y-32"></div>
                <div class="absolute bottom-0 right-0 w-48 h-48 bg-gradient-to-tl from-gold/5 to-transparent rounded-full translate-x-24 translate-y-24"></div>
                
                <div class="text-center mb-16 relative z-10">
                    <h2 class="text-4xl lg:text-5xl font-bold text-gray-800 mb-6">Our Values</h2>
                    <p class="text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                        The principles that guide our practice and define our commitment to excellence
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative z-10">
                    <div class="group text-center p-6 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                        <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-balance-scale text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Integrity</h3>
                        <p class="text-gray-700 leading-relaxed font-medium">We maintain the highest ethical standards in all our legal practices and client relationships.</p>
                    </div>

                    <div class="group text-center p-6 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                        <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-users text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Client-Focused</h3>
                        <p class="text-gray-700 leading-relaxed font-medium">Our clients' needs and interests are always our top priority in every case we handle.</p>
                    </div>

                    <div class="group text-center p-6 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                        <div class="w-24 h-24 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-award text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Excellence</h3>
                        <p class="text-gray-700 leading-relaxed font-medium">We strive for excellence in every aspect of our legal services and client representation.</p>
                    </div>

                    <div class="group text-center p-6 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                        <div class="w-24 h-24 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-handshake text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Trust</h3>
                        <p class="text-gray-700 leading-relaxed font-medium">We build lasting relationships based on trust, transparency, and mutual respect.</p>
                    </div>
                </div>
            </div>

            
            <div class="bg-white py-20 rounded-2xl mb-20 shadow-lg">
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

          
            <div class="bg-white rounded-2xl p-12 shadow-lg">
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

