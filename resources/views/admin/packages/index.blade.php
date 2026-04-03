@extends('layouts.admin')

@section('title', 'Packages')

@section('content')

    <div>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-[#1E3A8A]">Packages</h1>
            <a href="{{ route('admin.packages.create') }}" class="px-6 py-3 bg-[#2563EB] hover:bg-[#1E3A8A] text-white font-semibold rounded-lg transition-colors">
                Create New Package
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-600">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#1E3A8A] text-white">
                    <tr>
                        <th class="px-6 py-4 text-left">Tracking Code</th>
                        <th class="px-6 py-4 text-left">Type of Goods</th>
                        <th class="px-6 py-4 text-left">Origin</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Created</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($packages as $package)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-[#2563EB]">{{ $package->tracking_code }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $package->type_of_goods }}</td>
                        <td class="px-6 py-4">{{ $package->origin_location }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($package->status === 'Delivered') bg-green-100 text-green-800
                                @elseif($package->status === 'In Transit') bg-blue-100 text-blue-800
                                @elseif($package->status === 'Held') bg-red-100 text-red-800
                                @elseif($package->status === 'Ready for Pickup') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $package->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $package->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.packages.show', $package->id) }}" class="text-[#2563EB] hover:text-[#1E3A8A] mr-3">View</a>
                            <a href="{{ route('admin.packages.edit', $package->id) }}" class="text-[#2563EB] hover:text-[#1E3A8A] mr-3">Edit</a>
                            <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No packages found. Create your first package!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $packages->links() }}
        </div>
    </div>
@endsection