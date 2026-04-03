@extends('layouts.frontend')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center justify-center bg-gradient-to-br from-[#1E3A8A] via-[#2563EB] to-[#1E3A8A]">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>

        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
            <!-- Logo -->
            <div class="mb-8">
                <svg class="mx-auto h-24 w-24" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="60" cy="60" r="55" fill="white" fill-opacity="0.1"/>
                    <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="white"/>
                    <rect x="25" y="85" width="70" height="10" rx="2" fill="white"/>
                    <circle cx="40" cy="70" r="8" fill="#F97316"/>
                    <circle cx="60" cy="70" r="8" fill="#F97316"/>
                    <circle cx="80" cy="70" r="8" fill="#F97316"/>
                </svg>
            </div>

            <!-- Tagline -->
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">
                Fast. Easy. Convenient.
            </h1>
            
            <p class="text-xl text-white/80 mb-8">
                Trusted by businesses worldwide for reliable cargo delivery
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="openTrackingModal()" class="px-8 py-4 bg-[#F97316] hover:bg-orange-600 text-white font-semibold rounded-lg shadow-lg transition-all duration-300 transform hover:scale-105">
                    Track Shipment
                </button>
                <a href="{{ route('login') }}" class="px-8 py-4 bg-white hover:bg-gray-100 text-[#1E3A8A] font-semibold rounded-lg shadow-lg transition-all duration-300 transform hover:scale-105">
                    Admin Login
                </a>
            </div>

            <!-- Stats -->
            <div class="mt-16 grid grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold text-white">50K+</div>
                    <div class="text-white/70">Businesses</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white">1M+</div>
                    <div class="text-white/70">Deliveries</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-white">99.9%</div>
                    <div class="text-white/70">On Time</div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-[#F9FAFB]">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-[#1E3A8A] mb-12">Why Choose XP Cargoes</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-[#2563EB] rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-[#1E3A8A] mb-2">Fast Delivery</h3>
                    <p class="text-gray-600">Express shipping options to get your cargo delivered on time, every time.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-[#2563EB] rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-[#1E3A8A] mb-2">Secure & Insured</h3>
                    <p class="text-gray-600">Full insurance coverage and secure handling for all your valuable shipments.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-[#2563EB] rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-[#1E3A8A] mb-2">Real-Time Tracking</h3>
                    <p class="text-gray-600">Stay updated with live tracking from pickup to final delivery.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#1E3A8A] text-white py-12">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <div class="mb-4">
                <svg class="mx-auto h-16 w-16" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="white"/>
                    <rect x="25" y="85" width="70" height="10" rx="2" fill="white"/>
                    <circle cx="40" cy="70" r="6" fill="#F97316"/>
                    <circle cx="60" cy="70" r="6" fill="#F97316"/>
                    <circle cx="80" cy="70" r="6" fill="#F97316"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold mb-4">XP Cargoes</h3>
            <p class="text-white/70 mb-4">Fast. Easy. Convenient.</p>
            <p class="text-white/50 text-sm">© {{ date('Y') }} XP Cargoes. All rights reserved.</p>
        </div>
    </footer>

    <!-- Tracking Modal -->
    <div id="trackingModal" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 relative">
            <button onclick="closeTrackingModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <h2 class="text-2xl font-bold text-[#1E3A8A] mb-6 text-center">Track Your Shipment</h2>
            
            <form action="{{ route('tracking') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="tracking_code" class="block text-sm font-medium text-gray-700 mb-2">Tracking Code</label>
                    <input type="text" name="tracking_code" id="tracking_code" placeholder="XPCARGOES_XXXXXX" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent" required>
                    <p class="text-xs text-gray-500 mt-2">Format: XPCARGOES_XXXXXX</p>
                </div>
                <button type="submit" class="w-full py-3 bg-[#2563EB] hover:bg-[#1E3A8A] text-white font-semibold rounded-lg transition-colors">
                    Track Shipment
                </button>
            </form>
        </div>
    </div>

    <script>
        function openTrackingModal() {
            document.getElementById('trackingModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeTrackingModal() {
            document.getElementById('trackingModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal on outside click
        document.getElementById('trackingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTrackingModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeTrackingModal();
            }
        });
    </script>
@endsection