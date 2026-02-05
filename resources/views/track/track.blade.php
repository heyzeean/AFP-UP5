@extends('layouts.app')

@section('header')
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">
                    Track Document
                </h1>
                <p class="text-sm text-gray-600 mt-1">Search and track documents by number or title</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')

<style>
    /* Timeline Styles */
    .timeline-container {
        position: relative;
        padding-left: 50px;
    }

    .timeline-container::before {
        content: '';
        position: absolute;
        left: 18px;
        top: 12px;
        bottom: 12px;
        width: 2px;
        background: #cbd5e1;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 24px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -42px;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 4px solid white;
        z-index: 10;
    }

    .timeline-dot.blue {
        background: #2563eb;
        box-shadow: 0 0 0 2px #2563eb;
    }

    .timeline-dot.green {
        background: #10b981;
        box-shadow: 0 0 0 2px #10b981;
    }

    .timeline-dot.red {
        background: #ef4444;
        box-shadow: 0 0 0 2px #ef4444;
    }

    .timeline-dot.yellow {
        background: #f59e0b;
        box-shadow: 0 0 0 2px #f59e0b;
    }

    .timeline-content {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        transition: all 0.2s;
    }

    .timeline-content:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .timeline-status {
        font-size: 18px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .timeline-date {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    .timeline-detail {
        font-size: 14px;
        color: #64748b;
    }

    .timeline-detail strong {
        color: #0f172a;
        font-weight: 500;
    }
</style>

<!-- Search Section -->
<div class="flex justify-center w-full py-6">
    <div class="w-full max-w-7xl px-6">
        
        <!-- Search Box -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <form method="GET" action="{{ route('track.index') }}" class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Enter document number</label>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $searchQuery ?? '' }}"
                        placeholder="Search here..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                               outline-none text-sm transition duration-200
                               hover:border-gray-400"
                        autofocus
                    >
                </div>
                <button 
                    type="submit"
                    class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 
                           transition text-sm font-semibold shadow-sm hover:shadow-md
                           flex items-center gap-2 self-end"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search
                </button>
            </form>
        </div>

        <!-- Results Section -->
        @if(isset($searchQuery) && $searchQuery)
            @if($documents->count() > 0)
                @foreach($documents as $document)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                    
                    <!-- Document Header -->
                    <div class="px-6 py-5 border-b bg-white">
                        <div class="flex items-start justify-between">
                            <div>
                                <h2 class="text-2xl font-semibold text-gray-900">{{ $document->document_number }}</h2>
                                <div class="grid grid-cols-3 gap-6 mt-4">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Type</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $document->document_type }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">From</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $document->senderUnit->name ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">To</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $document->receivingUnit->name ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('documents.view', ['id' => $document->id]) }}"
                                   class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm font-medium">
                                    View Details
                                </a>
                                @if ($document->file_path)
                                    <a href="{{ route('documents.download', ['id' => $document->id]) }}"
                                       class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition text-sm font-medium">
                                        Download
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="px-6 py-8">
                        <div class="timeline-container">
                            
                            <!-- Document Created -->
                            <div class="timeline-item">
                                <div class="timeline-dot blue"></div>
                                <div class="timeline-content">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="timeline-status text-gray-900">Created</h3>
                                        <span class="timeline-date">{{ $document->created_at->format('Y-m-d H:i:s') }}</span>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="timeline-detail">
                                            <strong>at</strong> {{ $document->senderUnit->name ?? '-' }}
                                        </p>
                                        <p class="timeline-detail">
                                            <strong>by</strong> {{ $document->senderUnit->name ?? 'System' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Sent -->
                            <div class="timeline-item">
                                <div class="timeline-dot blue"></div>
                                <div class="timeline-content">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="timeline-status text-gray-900">Sent</h3>
                                        <span class="timeline-date">{{ $document->created_at->format('Y-m-d H:i:s') }}</span>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="timeline-detail">
                                            <strong>to</strong> {{ $document->receivingUnit->name ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Status -->
                            @if($document->status == 'received')
                                <div class="timeline-item">
                                    <div class="timeline-dot green"></div>
                                    <div class="timeline-content">
                                        <div class="flex items-center justify-between mb-3">
                                            <h3 class="timeline-status text-green-700">Received</h3>
                                            <span class="timeline-date">{{ $document->updated_at->format('Y-m-d H:i:s') }}</span>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="timeline-detail">
                                                <strong>at</strong> {{ $document->receivingUnit->name ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @elseif($document->status == 'rejected')
                                <div class="timeline-item">
                                    <div class="timeline-dot red"></div>
                                    <div class="timeline-content">
                                        <div class="flex items-center justify-between mb-3">
                                            <h3 class="timeline-status text-red-700">Rejected</h3>
                                            <span class="timeline-date">{{ $document->updated_at->format('Y-m-d H:i:s') }}</span>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="timeline-detail">
                                                <strong>at</strong> {{ $document->receivingUnit->name ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="timeline-item">
                                    <div class="timeline-dot yellow"></div>
                                    <div class="timeline-content">
                                        <div class="flex items-center justify-between mb-3">
                                            <h3 class="timeline-status text-yellow-700">Pending</h3>
                                            <span class="timeline-date">Awaiting action</span>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="timeline-detail">
                                                <strong>at</strong> {{ $document->receivingUnit->name ?? '-' }}
                                            </p>
                                            <p class="timeline-detail">Waiting to be received</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                </div>
                @endforeach
            @else
                <!-- No Results -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12">
                    <div class="flex flex-col items-center gap-4 text-center">
                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No documents found</h3>
                            <p class="text-gray-600">
                                No document found with tracking number "<strong>{{ $searchQuery }}</strong>"
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <!-- Initial State -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12">
                <div class="flex flex-col items-center gap-4 text-center">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Track Your Documents</h3>
                        <p class="text-gray-600 max-w-md">
                            Enter a tracking number in the search box above to view the complete journey and status of your document.
                        </p>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection