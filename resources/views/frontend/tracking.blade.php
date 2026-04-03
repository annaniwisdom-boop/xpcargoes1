@extends('layouts.frontend')

@section('title', 'Track Shipment')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-[#1E3A8A] via-[#2563EB] to-[#1E3A8A] py-20 px-4">
        <div class="max-w-xl mx-auto">
            <div class="text-center mb-12">
                <a href="{{ url('/') }}" class="inline-block mb-8">
                    <svg class="mx-auto h-16 w-16" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="white"/>
                        <rect x="25" y="85" width="70" height="10" rx="2" fill="white"/>
                        <circle cx="40" cy="70" r="6" fill="#F97316"/>
                        <circle cx="60" cy="70" r="6" fill="#F97316"/>
                        <circle cx="80" cy="70" r="6" fill="#F97316"/>
                    </svg>
                </a>
                <h1 class="text-3xl font-bold text-white mb-4">Track Your Shipment</h1>
                <p class="text-white/70">Enter your tracking code to get real-time updates</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8">
                @if (session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-600 text-sm">{{ session('error') }}</p>
                    </div>
                @endif

                <form action="{{ route('tracking') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="tracking_code" class="block text-sm font-medium text-gray-700 mb-2">Tracking Code</label>
                        <input type="text" name="tracking_code" id="tracking_code" 
                               placeholder="XPCARGOES_A83KF2" 
                               value="{{ old('tracking_code') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                        <p class="text-xs text-gray-500 mt-2">Format: XPCARGOES_XXXXXX</p>
                    </div>
                    <button type="submit" class="w-full py-3 bg-[#2563EB] hover:bg-[#1E3A8A] text-white font-semibold rounded-lg transition-colors">
                        Track Shipment
                    </button>
                </form>
            </div>

            <div class="text-center mt-8">
                <a href="{{ url('/') }}" class="text-white/70 hover:text-white text-sm">
                    ← Back to Home
                </a>
            </div>
        </div>
    </div>
@endsection