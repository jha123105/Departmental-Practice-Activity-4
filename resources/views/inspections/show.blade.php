<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Inspection Details</h2></x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-3xl font-bold mb-1">{{ $inspection->mural_name }}</h3>
                        <p class="text-lg text-gray-600">{{ $inspection->mural_code }} | {{ $inspection->site_type }}</p>
                    </div>
                    <span class="px-4 py-2 text-sm font-bold rounded {{ $inspection->follow_up_priority == 'Urgent' ? 'bg-red-200 text-red-800' : ($inspection->follow_up_priority == 'Scheduled' ? 'bg-yellow-200 text-yellow-800' : 'bg-green-200 text-green-800') }}">
                        {{ $inspection->follow_up_priority }} Priority
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded border">
                        <span class="block text-sm font-bold text-gray-500">Inspection Date</span>
                        <span class="text-lg">{{ \Carbon\Carbon::parse($inspection->inspection_date)->format('F d, Y') }}</span>
                    </div>
                    <div class="bg-gray-50 p-4 rounded border">
                        <span class="block text-sm font-bold text-gray-500">Condition</span>
                        <span class="text-lg">{{ $inspection->condition }} ({{ $inspection->affected_area_percent }}% affected)</span>
                    </div>
                </div>

                <div class="mb-8">
                    <span class="block text-sm font-bold text-gray-500 mb-1">Inspection Notes</span>
                    <p class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded border">{{ $inspection->inspection_notes }}</p>
                </div>
                
                <a href="{{ route('inspections.index') }}" class="bg-gray-800 text-white px-6 py-2 rounded shadow transition hover:bg-gray-900">Back to List</a>
            </div>
        </div>
    </div>
</x-app-layout>
