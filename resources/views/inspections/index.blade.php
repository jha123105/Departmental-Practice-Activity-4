<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Inspection Records</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                @if(session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
                <div class="flex justify-between mb-4">
                    <a href="{{ route('inspections.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow">Add Inspection</a>
                    <a href="{{ route('reports.index') }}" class="bg-purple-600 text-white px-4 py-2 rounded shadow">View Reports</a>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 border-b"><tr><th class="p-3">Date</th><th class="p-3">Mural</th><th class="p-3">Site Type</th><th class="p-3">Condition</th><th class="p-3">Priority</th><th class="p-3">Actions</th></tr></thead>
                    <tbody>
                        @forelse($inspections as $i)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ \Carbon\Carbon::parse($i->inspection_date)->format('M d, Y') }}</td>
                                <td class="p-3 font-semibold">{{ $i->mural_code }} - {{ $i->mural_name }}</td>
                                <td class="p-3">{{ $i->site_type }}</td>
                                <td class="p-3">{{ $i->condition }} ({{ $i->affected_area_percent }}%)</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 text-xs font-bold rounded {{ $i->follow_up_priority == 'Urgent' ? 'bg-red-200 text-red-800' : ($i->follow_up_priority == 'Scheduled' ? 'bg-yellow-200 text-yellow-800' : 'bg-green-200 text-green-800') }}">
                                        {{ $i->follow_up_priority }}
                                    </span>
                                </td>
                                <td class="p-3 space-x-2">
                                    <a href="{{ route('inspections.show', $i) }}" class="text-blue-500 hover:underline">View</a>
                                    <a href="{{ route('inspections.edit', $i) }}" class="text-yellow-500 hover:underline">Edit</a>
                                    <form action="{{ route('inspections.destroy', $i) }}" method="POST" class="inline" onsubmit="return confirm('Delete this inspection?')">
                                        @csrf @method('DELETE') <button class="text-red-500 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-3 text-center text-gray-500">No inspections found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
