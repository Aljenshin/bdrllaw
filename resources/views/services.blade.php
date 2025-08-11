@extends('layouts.app')

@section('title', 'Our Services - BDRL Legal Services')

@section('content')
    <!-- Hero Section -->
    <section class="hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center text-white">
                <h1 class="text-4xl lg:text-6xl font-bold mb-6">Our Legal Services</h1>
                <p class="text-xl lg:text-2xl text-gray-200 max-w-3xl mx-auto">
                    Comprehensive legal solutions across multiple practice areas to protect your rights and interests
                </p>
            </div>
        </div>
    </section>

    <!-- Services Detail -->
    <section class="py-20 bg-white service-filter-enabled">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-end mb-6">
                <button id="services-show-all" class="hidden text-sm text-gray-600 hover:text-gold font-medium">
                    <i class="fas fa-th-large mr-1"></i>Show All Services
                </button>
            </div>
            <!-- Family Law -->
            <div id="family-law" class="service-group mb-20">
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-heart text-3xl text-blue-600"></i>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Family Law</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Expert legal guidance for all family-related matters with compassion and understanding
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Annulment of Marriage</h3>
                        <p class="text-gray-600">Legal process to declare a marriage null and void from the beginning</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Legal Separation</h3>
                        <p class="text-gray-600">Court-ordered separation while maintaining marital status</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Adoption</h3>
                        <p class="text-gray-600">Legal process to establish parent-child relationship</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Support</h3>
                        <p class="text-gray-600">Child and spousal support arrangements and modifications</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Guardianship</h3>
                        <p class="text-gray-600">Legal guardianship for minors and incapacitated persons</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Child Custody & Visitation</h3>
                        <p class="text-gray-600">Custody arrangements and visitation rights determination</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Pre-Nuptial Agreements</h3>
                        <p class="text-gray-600">Legal contracts before marriage to protect assets</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Post-Nuptial Agreements</h3>
                        <p class="text-gray-600">Legal agreements after marriage to define property rights</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Support Modification</h3>
                        <p class="text-gray-600">Modification of existing support orders based on changed circumstances</p>
                    </div>
                </div>
            </div>

            <!-- Labor Cases -->
            <div id="labor-cases" class="service-group mb-20">
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-briefcase text-3xl text-green-600"></i>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Labor Cases</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Protecting workers' rights and resolving employment disputes effectively
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Collective Bargaining</h3>
                        <p class="text-gray-600">Negotiation between employers and labor unions</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Labor Disputes</h3>
                        <p class="text-gray-600">Resolution of conflicts between employers and employees</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Unlawful Termination</h3>
                        <p class="text-gray-600">Legal action for wrongful dismissal cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Workplace Harassment</h3>
                        <p class="text-gray-600">Addressing harassment and discrimination in the workplace</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Employee Compensation</h3>
                        <p class="text-gray-600">Claims for work-related injuries and benefits</p>
                    </div>
                </div>
            </div>

            <!-- Corporate Law -->
            <div id="corporate-law" class="service-group mb-20">
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-building text-3xl text-purple-600"></i>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Corporate Law</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Comprehensive business legal services to help your company grow and succeed
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Incorporation</h3>
                        <p class="text-gray-600">Business registration and corporate formation</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Intra-Corporate Dispute</h3>
                        <p class="text-gray-600">Resolution of conflicts within corporate structures</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Contract Drafting & Review</h3>
                        <p class="text-gray-600">Professional contract preparation and legal review</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Business Permits & Licensing</h3>
                        <p class="text-gray-600">Assistance with regulatory compliance and permits</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Shareholder Agreements</h3>
                        <p class="text-gray-600">Legal agreements between company shareholders</p>
                    </div>
                </div>
            </div>

            <!-- Criminal Cases -->
            <div id="criminal-cases" class="service-group mb-20">
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-3xl text-red-600"></i>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Criminal Cases</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Strong defense representation to protect your rights in criminal proceedings
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">BP22 (Bouncing Checks)</h3>
                        <p class="text-gray-600">Defense against bouncing check law violations</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Estafa (Swindling)</h3>
                        <p class="text-gray-600">Defense against fraud and swindling charges</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Bigamy/Adultery</h3>
                        <p class="text-gray-600">Legal representation in marital offense cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">VAWC</h3>
                        <p class="text-gray-600">Violence Against Women and Children cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Cybercrime Offenses</h3>
                        <p class="text-gray-600">Defense in cybercrime and online offense cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Falsification</h3>
                        <p class="text-gray-600">Defense against document falsification charges</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Theft & Robbery</h3>
                        <p class="text-gray-600">Defense in theft and robbery cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Physical Injuries & Homicide</h3>
                        <p class="text-gray-600">Defense in assault and homicide cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Illegal Possession of Firearms</h3>
                        <p class="text-gray-600">Defense in firearms-related cases</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Self-Defense Cases</h3>
                        <p class="text-gray-600">Legal defense for self-defense situations</p>
                    </div>
                </div>
            </div>

            <!-- Property Law -->
            <div id="property-law" class="service-group mb-20">
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-home text-3xl text-yellow-600"></i>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Property Law</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Expert legal services for all property and real estate matters
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Transfer of Property</h3>
                        <p class="text-gray-600">Legal assistance in property transfer transactions</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Settlement & Partition</h3>
                        <p class="text-gray-600">Division and settlement of inherited properties</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Last Will & Testament</h3>
                        <p class="text-gray-600">Preparation and execution of wills</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Title Verification</h3>
                        <p class="text-gray-600">Verification of property titles and ownership</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Deed of Sale Preparation</h3>
                        <p class="text-gray-600">Professional preparation of sale documents</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Land Title Transfer</h3>
                        <p class="text-gray-600">Assistance in land title transfer and registration</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Ejectment Cases</h3>
                        <p class="text-gray-600">Legal proceedings for property eviction</p>
                    </div>
                </div>
            </div>

            <!-- Other Services -->
            <div id="other-services" class="service-group mb-20">
                <div class="text-center mb-12">
                    <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-cogs text-3xl text-indigo-600"></i>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Other Services</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Additional legal services to meet your diverse legal needs
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Collections Cases</h3>
                        <p class="text-gray-600">Legal assistance in debt collection matters</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Immigration & Visa</h3>
                        <p class="text-gray-600">Immigration law and visa processing assistance</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Notarial Services</h3>
                        <p class="text-gray-600">Document notarization and authentication</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Mediation & Arbitration</h3>
                        <p class="text-gray-600">Alternative dispute resolution services</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Consumer Protection</h3>
                        <p class="text-gray-600">Protection of consumer rights and small claims</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function() {
            var groupIds = ['family-law','labor-cases','corporate-law','criminal-cases','property-law','other-services'];
            var showAllBtn = document.getElementById('services-show-all');

            function showAll() {
                groupIds.forEach(function(id){
                    var el = document.getElementById(id);
                    if (el) el.classList.remove('hidden');
                });
                if (showAllBtn) showAllBtn.classList.add('hidden');
            }

            function filterTo(hash) {
                var id = (hash || '').replace('#','');
                if (!id || groupIds.indexOf(id) === -1) {
                    showAll();
                    return;
                }
                groupIds.forEach(function(gid){
                    var el = document.getElementById(gid);
                    if (!el) return;
                    if (gid === id) {
                        el.classList.remove('hidden');
                    } else {
                        el.classList.add('hidden');
                    }
                });
                if (showAllBtn) showAllBtn.classList.remove('hidden');
            }

            function applyFromHash(scrollIntoView) {
                filterTo(window.location.hash);
                var id = (window.location.hash || '').replace('#','');
                if (scrollIntoView && id) {
                    var target = document.getElementById(id);
                    if (target) {
                        // Smoothly ensure the selected group is at the top
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', function(){
                applyFromHash(false);
            });
            window.addEventListener('hashchange', function(){
                applyFromHash(true);
            });
            if (showAllBtn) {
                showAllBtn.addEventListener('click', function(){
                    history.pushState('', document.title, window.location.pathname + window.location.search);
                    showAll();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        })();
    </script>

    <!-- Call to Action -->
    <section class="py-20 bg-blue-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Contact us today for a free consultation. Our experienced lawyers are ready to help you with your legal needs.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-4 px-8 rounded-lg transition duration-300">
                    <i class="fas fa-phone mr-2"></i>Schedule Consultation
                </a>
                <a href="tel:+63XXXXXXXXX" class="border-2 border-white text-white hover:bg-white hover:text-blue-900 font-bold py-4 px-8 rounded-lg transition duration-300">
                    <i class="fas fa-phone mr-2"></i>Call Now
                </a>
            </div>
        </div>
    </section>
@endsection
