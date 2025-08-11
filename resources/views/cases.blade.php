@extends('layouts.app')

@section('title', 'Our Cases - BDRL Legal Services')

@section('content')
    <!-- Hero Section -->
    <section class="hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center text-white">
                <h1 class="text-4xl lg:text-6xl font-bold mb-6">Our Cases</h1>
                <p class="text-xl lg:text-2xl text-gray-200 max-w-3xl mx-auto">
                    Successful outcomes and notable cases handled by our experienced legal team
                </p>
            </div>
        </div>
    </section>

    <!-- Cases Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Notable Cases</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    A selection of our most significant cases demonstrating our expertise and commitment to client success
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Case 1 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-heart text-blue-600"></i>
                            </div>
                            <div>
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Family Law</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Complex Child Custody Case</h3>
                        <p class="text-gray-600 mb-4">
                            Successfully represented a parent in a complex child custody dispute involving international relocation.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Outcome: Favorable</span>
                            <span class="text-sm text-gray-500">2023</span>
                        </div>
                    </div>
                </div>

                <!-- Case 2 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-briefcase text-green-600"></i>
                            </div>
                            <div>
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Labor Law</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Wrongful Termination Defense</h3>
                        <p class="text-gray-600 mb-4">
                            Defended an employee against wrongful termination claims, securing full reinstatement and back pay.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Outcome: Successful</span>
                            <span class="text-sm text-gray-500">2023</span>
                        </div>
                    </div>
                </div>

                <!-- Case 3 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-building text-purple-600"></i>
                            </div>
                            <div>
                                <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded">Corporate Law</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Business Merger Negotiation</h3>
                        <p class="text-gray-600 mb-4">
                            Facilitated a successful merger between two major companies, handling all legal aspects and negotiations.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Outcome: Completed</span>
                            <span class="text-sm text-gray-500">2023</span>
                        </div>
                    </div>
                </div>

                <!-- Case 4 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-shield-alt text-red-600"></i>
                            </div>
                            <div>
                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Criminal Defense</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Criminal Defense Victory</h3>
                        <p class="text-gray-600 mb-4">
                            Successfully defended a client against serious criminal charges, resulting in case dismissal.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Outcome: Dismissed</span>
                            <span class="text-sm text-gray-500">2023</span>
                        </div>
                    </div>
                </div>

                <!-- Case 5 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-home text-yellow-600"></i>
                            </div>
                            <div>
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">Property Law</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Property Dispute Resolution</h3>
                        <p class="text-gray-600 mb-4">
                            Resolved a complex property dispute involving multiple heirs and significant assets.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Outcome: Settled</span>
                            <span class="text-sm text-gray-500">2023</span>
                        </div>
                    </div>
                </div>

                <!-- Case 6 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-cogs text-indigo-600"></i>
                            </div>
                            <div>
                                <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded">Other Services</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Immigration Case Success</h3>
                        <p class="text-gray-600 mb-4">
                            Successfully processed visa applications and resolved immigration issues for multiple clients.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Outcome: Approved</span>
                            <span class="text-sm text-gray-500">2023</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Our Success Statistics</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Numbers that reflect our commitment to excellence and client satisfaction
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">500+</div>
                    <div class="text-lg text-gray-600">Cases Handled</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">95%</div>
                    <div class="text-lg text-gray-600">Success Rate</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">15+</div>
                    <div class="text-lg text-gray-600">Years Experience</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-yellow-600 mb-2">1000+</div>
                    <div class="text-lg text-gray-600">Happy Clients</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 bg-blue-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">Need Legal Representation?</h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Let our experienced team handle your legal matters with the same dedication and expertise.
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
