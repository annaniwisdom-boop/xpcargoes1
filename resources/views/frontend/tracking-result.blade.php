@extends('layouts.frontend')

@section('title', 'Tracking Result')

@section('content')
    <div class="min-h-screen bg-[#F9FAFB] py-12 px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <a href="{{ url('/') }}" class="inline-block mb-6">
                    <svg class="mx-auto h-12 w-12" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="#1E3A8A"/>
                        <rect x="25" y="85" width="70" height="10" rx="2" fill="#1E3A8A"/>
                        <circle cx="40" cy="70" r="5" fill="#F97316"/>
                        <circle cx="60" cy="70" r="5" fill="#F97316"/>
                        <circle cx="80" cy="70" r="5" fill="#F97316"/>
                    </svg>
                </a>
                <h1 class="text-3xl font-bold text-[#1E3A8A]">Shipment Details</h1>
            </div>

            <!-- Package Info Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-[#1E3A8A]">Package Information</h2>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        @if($package->status === 'Delivered') bg-green-100 text-green-800
                        @elseif($package->status === 'In Transit') bg-blue-100 text-blue-800
                        @elseif($package->status === 'Held') bg-red-100 text-red-800
                        @elseif($package->status === 'Ready for Pickup') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $package->status }}
                    </span>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Tracking Code</label>
                        <p class="text-lg font-semibold text-[#1E3A8A]">{{ $package->tracking_code }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Type of Goods</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->type_of_goods }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Origin Location</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->origin_location }}</p>
                    </div>
                    @if($package->current_location)
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Current Location</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->current_location }}</p>
                    </div>
                    @endif
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Delivery Mode</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->delivery_mode }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Fees Paid</label>
                        <p class="text-lg font-semibold text-gray-800">${{ number_format($package->fees_paid, 2) }}</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Height</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->height }} cm</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Width</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->width }} cm</p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Length</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $package->length }} cm</p>
                    </div>
                </div>
            </div>

            <!-- Tracking Timeline -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-xl font-semibold text-[#1E3A8A] mb-6">Tracking Timeline</h2>
                
                <div class="space-y-6">
                    @foreach($trackingLogs as $index => $log)
                    <div class="flex items-start">
                        <div class="flex flex-col items-center">
                            <div class="w-4 h-4 rounded-full {{ $index === 0 ? 'bg-[#2563EB]' : 'bg-gray-300' }}"></div>
                            @if(!$loop->last)
                            <div class="w-0.5 h-16 bg-gray-200 mt-2"></div>
                            @endif
                        </div>
                        <div class="ml-6 flex-1">
                            <p class="font-semibold text-gray-800">{{ $log->status }}</p>
                            @if($log->location)
                            <p class="text-sm text-gray-500">{{ $log->location }}</p>
                            @endif
                            <p class="text-xs text-gray-400 mt-1">{{ $log->created_at->format('M d, Y - h:i A') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-8">
                <a href="{{ url('/') }}" class="text-[#2563EB] hover:text-[#1E3A8A] text-sm">
                    ← Back to Home
                </a>
                <span class="mx-2 text-gray-400">|</span>
                <a href="{{ route('tracking') }}" class="text-[#2563EB] hover:text-[#1E3A8A] text-sm">
                    Track Another Package
                </a>
            </div>
        </div>
    </div>
@endsection