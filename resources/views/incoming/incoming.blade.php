@extends('layouts.app')

@section('header')

<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">
                    Incoming Documents
                </h1>
            </div>
        </div>
    </div>
</div>

@endsection

@section('content')

<!-- Success Message -->
@if (session('success'))
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    </div>
@endif

<!-- Error Messages -->
@if ($errors->any())
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- CENTER WRAPPER -->
<div class="flex justify-center w-full py-6">

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 w-full max-w-7xl">

        <!-- Table Wrapper -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-gray-700 border-collapse">


                    <!-- Table Head -->
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Document No.</th>
                            <th class="px-6 py-4">Document Title</th>
                            <th class="px-6 py-4">Sender Unit</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Receiving Unit</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody>
                        @forelse ($documents as $document)
                        <tr class="hover:bg-gray-50 transition border-b border-gray-100">

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-900">
                                {{ $document->document_number }}
                            </td>

                            <!-- Sender Unit -->
                            <td class="px-6 py-4">
                                {{ $document->senderUnit->name ?? '-' }}
                            </td>

                            <!-- Title -->
                            <td class="px-6 py-4">
                                {{ $document->title }}
                            </td>

                            <!-- Type -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ $document->document_type }}
                                </span>
                            </td>

                            <!-- Receiving Unit -->
                            <td class="px-6 py-4">
                                {{ $document->receivingUnit->name ?? '-' }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if($document->status == 'incoming')
                                    <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-semibold">
                                        Pending
                                    </span>
                                @elseif($document->status == 'received')
                                    <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                        Received
                                    </span>
                                @elseif($document->status == 'rejected')
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                        Rejected
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-50 text-gray-700 text-xs font-semibold">
                                        {{ ucfirst($document->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $document->created_at->format('M d, Y h:i A') }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-center">
                                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.5rem; max-width: 200px; margin: 0 auto;">
                                    
                                    <!-- View Button -->
                                    <a href="{{ route('documents.view', ['id' => $document->id]) }}"
                                       class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition text-xs font-semibold text-center">
                                        View
                                    </a>

                                    <!-- Download Button -->
                                    @if ($document->file_path)
                                        <a href="{{ route('documents.download', ['id' => $document->id]) }}"
                                           class="px-3 py-1.5 rounded-md bg-green-100 text-green-700 hover:bg-green-200 transition text-xs font-semibold text-center">
                                            Download
                                        </a>
                                    @else
                                        <div class="px-3 py-1.5 rounded-md bg-gray-50 text-gray-400 text-xs font-semibold text-center cursor-not-allowed">
                                            No File
                                        </div>
                                    @endif

                                    <!-- Receive Button -->
                                    @if($document->receiving_unit_id == auth()->user()->unit_id && $document->status == 'incoming')
                                        <form action="{{ route('documents.receive', ['id' => $document->id]) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button
                                                type="submit"
                                                onclick="return confirm('Mark this document as received?')"
                                                class="w-full px-3 py-1.5 rounded-md bg-indigo-600 text-white hover:bg-indigo-700 transition text-xs font-semibold">
                                                Receive
                                            </button>
                                        </form>

                                        <!-- Reject Button -->
                                        <form action="{{ route('documents.reject', ['id' => $document->id]) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button
                                                type="submit"
                                                onclick="return confirm('Are you sure you want to reject this document?')"
                                                class="w-full px-3 py-1.5 rounded-md bg-red-600 text-white hover:bg-red-700 transition text-xs font-semibold">
                                                Reject
                                            </button>
                                        </form>
                                    @else
                                        <!-- Empty cells for alignment when no Receive/Reject buttons -->
                                        <div></div>
                                        <div></div>
                                    @endif

                                </div>
                            </td>

                        </tr>
                        @empty

                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="text-lg">📄</span>
                                        <span>No incoming documents found</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- FLOATING UPLOAD BUTTON + MODAL -->
<div x-data="{ 
    open: false, 
    documentNumber: '',
    async openModal() {
        this.open = true;
        await this.fetchDocumentNumber();
    },
    async fetchDocumentNumber() {
        try {
            const response = await fetch('{{ route('documents.next-number') }}');
            const data = await response.json();
            this.documentNumber = data.document_number;
        } catch (error) {
            console.error('Error fetching document number:', error);
        }
    }
}">

    <!-- FLOATING BUTTON -->
    <button
        @click="openModal()"
        type="button"
        style="
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            background-color: #0B1F3A;
            color: #ffffff;
            padding: 14px 22px;
            border-radius: 9999px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.35);
            font-weight: 600;
        "
    >
        ＋ Document
    </button>

    <!-- MODAL BACKDROP + MODAL (CENTERED) -->
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 z-[10000] flex items-center justify-center p-4"
        style="background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);"
    >

        <!-- MODAL CARD (PERFECTLY CENTERED - SQUARE) -->
        <div
            @click.stop
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="bg-white rounded-5xl shadow-2xl overflow-y-auto"
            style="width: 500px; max-height: 90vh; border-radius: 2rem;"
        >

            <!-- HEADER -->
            <div class="flex items-center justify-between px-2 py-2 border-b bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-l font-semibold text-gray-800 mb-0.5 px-4">
                    Upload New Document
                </h2>

                <button
                    @click="open = false"
                    type="button"
                    class="w-9 h-9 flex items-center justify-center rounded-full 
                           hover:bg-gray-200 text-gray-500 hover:text-gray-700 transition duration-200 mb-0.5 px-4"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- FORM -->
            <form
                action="{{ route('documents.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="px-6 py-4 space-y-2.5"
            >
            @csrf

            <!-- Document Number (Auto-generated, Read-only) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Document Number <span class="text-red-500">*</span>
                </label>
                <input
                    name="document_number"
                    x-model="documentNumber"
                    required
                    readonly
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           bg-gray-50 text-gray-600 cursor-not-allowed
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200"
                    placeholder="Loading..."
                >
                <p class="text-xs text-gray-500 mt-1">Auto-generated document number</p>
            </div>

            <!-- Document Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Document Title <span class="text-red-500">*</span>
                </label>
                <input
                    name="title"
                    required
                    placeholder="Enter descriptive title"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200
                           hover:border-gray-400"
                >
            </div>

            <!-- Receiving Unit -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Receiving Unit <span class="text-red-500">*</span>
                </label>
                <select
                    name="receiving_unit_id"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200
                           hover:border-gray-400"
                >
                    <option value="">Select Receiving Unit</option>
                    @foreach($units as $unit)
                        @if($unit->id != auth()->user()->unit_id)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endif
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">You cannot send to your own unit</p>
            </div>

            <!-- Document Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Document Type <span class="text-red-500">*</span>
                </label>
                <select
                    name="document_type"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200
                           hover:border-gray-400"
                >
                    <option value="">Select document type</option>
                    <option>Birth Certificate</option>
                    <option>Marriage Certificate</option>
                    <option>Clearance</option>
                    <option>Memorandum</option>
                    <option>Letter</option>
                    <option>Report</option>
                    <option>Others</option>
                </select>
            </div>

            <!-- File Upload -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Attach File <span class="text-red-500">*</span>
                </label>

                <div class="relative">
                    <input
                        type="file"
                        name="file"
                        required
                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        class="block w-full text-sm text-gray-600
                               file:mr-4 file:rounded-lg file:border-0
                               file:bg-blue-50 file:text-blue-700
                               file:px-4 file:py-2 file:text-sm file:font-semibold
                               hover:file:bg-blue-100 transition duration-200
                               border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               cursor-pointer"
                    >
                </div>
                <p class="text-xs text-gray-500 mt-1">Accepted: PDF, DOC, DOCX, JPG, PNG (Max: 10MB)</p>
            </div>

            <!-- FOOTER -->
            <div class="flex justify-end gap-3 pt-4 border-t">

                <button
                    type="button"
                    @click="open = false"
                    class="px-6 py-2.5 rounded-lg border-2 border-gray-300
                           text-gray-700 hover:bg-gray-50 transition duration-200 
                           font-semibold text-sm"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-lg text-white font-semibold text-sm
                           shadow-lg hover:shadow-xl transition duration-200
                           transform hover:-translate-y-0.5"
                    style="background-color:#0B1F3A;"
                >
                    Upload
                </button>

            </div>
            </form>

        </div>
    </div>

</div>

<!-- Add this to your CSS or in a style tag -->
<style>
    [x-cloak] { 
        display: none !important; 
    }
</style>

@endsection