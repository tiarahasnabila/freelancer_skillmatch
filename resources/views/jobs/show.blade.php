@extends('layouts.freelancer')

@section('title', 'Service Details - ' . $job->title)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        {{-- Header --}}
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">Service Details</h1>
            <div class="flex gap-2">
                <a href="{{ route('freelancer.services.edit', $job->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                    Edit Service
                </a>
                <a href="{{ route('freelancer.services') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-sm font-medium">
                    Back to List
                </a>
            </div>
        </div>

        {{-- Content --}}
        <div class="p-6 space-y-6">
            {{-- Status Banner --}}
            <div class="{{ $job->is_active ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' }} border px-4 py-3 rounded-lg flex items-center gap-2">
                <iconify-icon icon="{{ $job->is_active ? 'material-symbols:check-circle' : 'material-symbols:cancel' }}" class="text-xl"></iconify-icon>
                <span class="font-medium">Status: {{ $job->is_active ? 'Active (Visible to Clients)' : 'Inactive (Hidden)' }}</span>
                <span class="font-medium">Status: {{ $job->is_active ? 'Active (Visible to Clients)' : 'Inactive (Hidden)' }}</span>
            </div>

            {{-- Image & Video Section --}}
            @if($job->image || $job->video_link)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($job->image)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Cover Image</label>
                            <img src="{{ Storage::url($job->image) }}" alt="{{ $job->title }}" class="w-full h-auto rounded-lg shadow-md border border-gray-100 object-cover" style="max-height: 300px;">
                        </div>
                    @endif

                    @if($job->video_link)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Video Preview</label>
                            <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden shadow-md border border-gray-100">
                                @php
                                    $videoUrl = $job->video_link;
                                    $embedUrl = $videoUrl;
                                    if(str_contains($videoUrl, 'youtube.com/watch?v=')) {
                                        $videoId = explode('v=', $videoUrl)[1];
                                        $videoId = explode('&', $videoId)[0];
                                        $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                                    } elseif(str_contains($videoUrl, 'youtu.be/')) {
                                        $videoId = explode('youtu.be/', $videoUrl)[1];
                                        $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                                    }
                                @endphp
                                <iframe src="{{ $embedUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-full" style="min-height: 250px; width: 100%;"></iframe>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Left Column --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Service Title</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $job->title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Category</label>
                        <p class="text-gray-800 bg-gray-100 px-3 py-1 rounded-full inline-block text-sm">
                            {{ $job->category ? $job->category->name : 'Uncategorized' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Starting Price</label>
                        <p class="text-xl font-bold text-teal-600">
                            Rp{{ number_format($job->starting_price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Created At</label>
                        <p class="text-gray-700">{{ $job->created_at->format('d M Y, H:i') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Last Updated</label>
                        <p class="text-gray-700">{{ $job->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                    
                    @if($job->project_link)
                    <div>
                         <label class="block text-sm font-medium text-gray-500 mb-1">Project Example</label>
                         <a href="{{ $job->project_link }}" target="_blank" class="text-teal-600 hover:underline break-all">
                             {{ $job->project_link }}
                         </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Description --}}
            <div class="border-t pt-6">
                <label class="block text-sm font-medium text-gray-500 mb-2">Description</label>
                <div class="prose max-w-none text-gray-800">
                    {!! nl2br(e($job->description)) !!}
                </div>
            </div>
            
            {{-- Stats (Optional) --}}
            <div class="border-t pt-6 grid grid-cols-3 gap-4 text-center">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <div class="text-2xl font-bold text-gray-800">{{ $job->offers()->count() }}</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wide">Total Offers</div>
                </div>
                {{-- Can add more stats here if available --}}
            </div>
        </div>
    </div>
</div>
@endsection
