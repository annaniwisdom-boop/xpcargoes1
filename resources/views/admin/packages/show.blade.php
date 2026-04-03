@extends('layouts.admin')

@section('title', 'Packages')

@section('content')

    <div>
        <div class="mb-8">
            <a href="{{ route('admin.packages.index') }}" class="text-[#2563EB] hover:text-[#1E3A8A] text-sm">
                ← Back to Packages
            </a>
            <h1 class="text-3xl font-bold text-[#1E3A8A] mt-2">Package Details</h1>
        </div>

        <!-- Package Info -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-[#1E3A8A]">{{ $package->tracking_code }}</h2>
                    <p class="text-gray-500">Created {{ $package->created_at->format('M d, Y - h:i A') }}</p>
                </div>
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

            <div class="grid md:grid-cols-3 gap-6">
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
                    <label class="block text-sm text-gray-500 mb-1">Dimensions (L x W x H)</label>
                    <p class="text-lg font-semibold text-gray-800">{{ $package->length }} x {{ $package->width }} x {{ $package->height }} cm</p>
                </div>
            </div>
        </div>

        <!-- Tracking Timeline -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h3 class="text-xl font-semibold text-[#1E3A8A] mb-6">Tracking Timeline</h3>
            
            <div class="space-y-6">
                @forelse($trackingLogs as $index => $log)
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
                @empty
                <p class="text-gray-500">No tracking logs available.</p>
                @endforelse
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-4">
            <a href="{{ route('admin.packages.edit', $package->id) }}" class="px-6 py-3 bg-[#2563EB] hover:bg-[#1E3A8A] text-white font-semibold rounded-lg transition-colors">
                Edit Package
            </a>
            <a href="{{ route('admin.packages.receipt', $package->id) }}" target="_blank" class="px-6 py-3 bg-[#F97316] hover:bg-orange-600 text-white font-semibold rounded-lg transition-colors">
                Download Receipt (PDF)
            </a>
            <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-800 text-white font-semibold rounded-lg transition-colors" onclick="return confirm('Are you sure you want to delete this package?')">
                    Delete Package
                </button>
            </form>
        </div>
    </div>
@endsection