@extends('layouts.admin')

@section('title', 'Packages')

@section('content')

    <div>
        <div class="mb-8">
            <a href="{{ route('admin.packages.index') }}" class="text-[#2563EB] hover:text-[#1E3A8A] text-sm">
                ← Back to Packages
            </a>
            <h1 class="text-3xl font-bold text-[#1E3A8A] mt-2">Edit Package</h1>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('admin.packages.update', $package->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Tracking Code (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tracking Code</label>
                        <input type="text" value="{{ $package->tracking_code }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100" readonly>
                    </div>

                    <div>
                        <label for="length" class="block text-sm font-medium text-gray-700 mb-2">Length (cm)</label>
                        <input type="number" name="length" id="length" step="0.01" value="{{ old('length', $package->length) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label for="width" class="block text-sm font-medium text-gray-700 mb-2">Width (cm)</label>
                        <input type="number" name="width" id="width" step="0.01" value="{{ old('width', $package->width) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label for="height" class="block text-sm font-medium text-gray-700 mb-2">Height (cm)</label>
                        <input type="number" name="height" id="height" step="0.01" value="{{ old('height', $package->height) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label for="type_of_goods" class="block text-sm font-medium text-gray-700 mb-2">Type of Goods</label>
                        <input type="text" name="type_of_goods" id="type_of_goods" value="{{ old('type_of_goods', $package->type_of_goods) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label for="origin_location" class="block text-sm font-medium text-gray-700 mb-2">Origin Location</label>
                        <input type="text" name="origin_location" id="origin_location" value="{{ old('origin_location', $package->origin_location) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label for="current_location" class="block text-sm font-medium text-gray-700 mb-2">Current Location (Optional)</label>
                        <input type="text" name="current_location" id="current_location" value="{{ old('current_location', $package->current_location) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent">
                    </div>

                    <div>
                        <label for="delivery_mode" class="block text-sm font-medium text-gray-700 mb-2">Delivery Mode</label>
                        <select name="delivery_mode" id="delivery_mode" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                required>
                            <option value="Home Delivery" {{ $package->delivery_mode === 'Home Delivery' ? 'selected' : '' }}>Home Delivery</option>
                            <option value="Pickup" {{ $package->delivery_mode === 'Pickup' ? 'selected' : '' }}>Pickup</option>
                            <option value="Express Delivery" {{ $package->delivery_mode === 'Express Delivery' ? 'selected' : '' }}>Express Delivery</option>
                            <option value="Standard Delivery" {{ $package->delivery_mode === 'Standard Delivery' ? 'selected' : '' }}>Standard Delivery</option>
                        </select>
                    </div>

                    <div>
                        <label for="fees_paid" class="block text-sm font-medium text-gray-700 mb-2">Fees Paid ($)</label>
                        <input type="number" name="fees_paid" id="fees_paid" step="0.01" value="{{ old('fees_paid', $package->fees_paid) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" id="status" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2563EB] focus:border-transparent"
                                required>
                            <option value="Registered" {{ $package->status === 'Registered' ? 'selected' : '' }}>Registered</option>
                            <option value="Approved by Courier" {{ $package->status === 'Approved by Courier' ? 'selected' : '' }}>Approved by Courier</option>
                            <option value="In Transit" {{ $package->status === 'In Transit' ? 'selected' : '' }}>In Transit</option>
                            <option value="Held" {{ $package->status === 'Held' ? 'selected' : '' }}>Held</option>
                            <option value="Ready for Pickup" {{ $package->status === 'Ready for Pickup' ? 'selected' : '' }}>Ready for Pickup</option>
                            <option value="Delivered" {{ $package->status === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex gap-4">
                    <button type="submit" class="px-8 py-3 bg-[#2563EB] hover:bg-[#1E3A8A] text-white font-semibold rounded-lg transition-colors">
                        Update Package
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-lg transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection