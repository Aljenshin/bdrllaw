@extends('layouts.app')

@section('title', 'Contact Us - BDRL Legal Services')

@section('content')

    <section class="hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center text-white">
                <h1 class="text-4xl lg:text-6xl font-bold mb-6">Contact Us</h1>
                <p class="text-xl lg:text-2xl text-gray-200 max-w-3xl mx-auto">
                    Get in touch with our legal experts for a free consultation
                </p>
            </div>
        </div>
    </section>

    
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Send Us a Message</h2>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                <input type="text" id="name" name="name" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Your full name">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="your.email@example.com">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="+63 XXX XXX XXXX">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                            <input type="text" id="subject" name="subject" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Brief description of your legal matter">
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="case_type" class="block text-sm font-medium text-gray-700 mb-2">Type of Case</label>
                            <select id="case_type" name="case_type" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select case type</option>
                                <option value="Family Law">Family Law</option>
                                <option value="Labor Cases">Labor Cases</option>
                                <option value="Corporate Law">Corporate Law</option>
                                <option value="Criminal Cases">Criminal Cases</option>
                                <option value="Property Law">Property Law</option>
                                <option value="Other Services">Other Services</option>
                            </select>
                            @error('case_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea id="message" name="message" rows="6" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="Please describe your legal matter in detail..."></textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <button type="submit" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg transition duration-300">
                                <i class="fas fa-paper-plane mr-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>

                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Get in Touch</h2>
                    
                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Office Address</h3>
                                <p class="text-gray-600">
                                    [Unit A-106 City Times Square 2, Mantawi Drive, Tipolo, Mandaue City, Philippines, 6014]<br>
                                    [City, Cebu]<br>
                                    Philippines
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-phone text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Phone Numbers</h3>
                                <div class="space-y-2">
                                    <p class="text-gray-600">
                                        <a href="tel:+639691742626" class="hover:text-blue-600 transition duration-300">
                                            +63 969 174 2626
                                        </a>
                                    </p>
                                    <p class="text-gray-600">
                                        <a href="tel:+639159454127" class="hover:text-blue-600 transition duration-300">
                                            +63 915 945 4127
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-envelope text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Email Address</h3>
                                <p class="text-gray-600">
                                    <a href="mailto:info@bdrllaw.com" class="hover:text-blue-600 transition duration-300">
                                        info@bdrllaw.com
                                    </a>
                                </p>
                            </div>
                        </div>

                        <!-- Office Hours -->
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Office Hours</h3>
                                <div class="space-y-1 text-gray-600">
                                    <p>Monday - Friday: 8:00 AM - 6:00 PM</p>
                                    <p>Saturday: 9:00 AM - 3:00 PM</p>
                                    <p>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-exclamation-triangle text-red-600 mr-3"></i>
                                <h3 class="text-lg font-semibold text-red-900">Emergency Contact</h3>
                            </div>
                            <p class="text-red-700 mb-3">
                                For urgent legal matters outside office hours, please call our emergency hotline:
                            </p>
                            <a href="tel:+639159454127" class="text-red-600 font-semibold hover:text-red-800 transition duration-300">
                                +63 915 945 4127
                            </a>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="mt-12">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition duration-300">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-700 rounded-full flex items-center justify-center text-white hover:bg-blue-800 transition duration-300">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition duration-300">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Find Our Office</h2>
                <p class="text-xl text-gray-600">Visit us at our office for a personal consultation</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                    
                    <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt text-4xl text-gray-400 mb-4"></i>
                            <a href="https://www.google.com/maps/place/City+Time+Square/@10.3250529,123.9329632,18z/data=!4m6!3m5!1s0x33a999a99882122d:0xaea9cd42061f24f5!8m2!3d10.3264884!4d123.9329339!16s%2Fg%2F11b5pj2tzq?entry=ttu&g_ep=EgoyMDI1MDgwNi4wIKXMDSoASAFQAw%3D%3D" 
                               target="_blank" 
                               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 mb-4">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                View on Google Maps
                            </a>
                            <p class="text-sm text-gray-500">Unit A-106 City Times Square 2, Mantawi Drive, Tipolo, Mandaue City, Philippines, 6014</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
