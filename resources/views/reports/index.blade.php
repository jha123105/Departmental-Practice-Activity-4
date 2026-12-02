<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Mural Inspection Reports') }}</h2>
            <a href="{{ route('inspections.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition shadow">&larr; Return to Inspections</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                
                <form action="{{ route('reports.index') }}" method="GET" class="flex flex-wrap gap-4 items-end mb-6 bg-gray-50 p-4 rounded border border-gray-200">
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Site Type</label>
                        <select name="site_type" class="border p-2 rounded w-40 focus:ring focus:ring-blue-200">
                            <option value="">All Sites</option>
                            @foreach(['Park','School','Public Market','Community Center'] as $site)
                                <option value="{{ $site }}" {{ request('site_type') == $site ? 'selected' : '' }}>{{ $site }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Priority</label>
                        <select name="priority" class="border p-2 rounded w-40 focus:ring focus:ring-blue-200">
                            <option value="">All Priorities</option>
                            @foreach(['Routine','Scheduled','Urgent'] as $p)
                                <option value="{{ $p }}" {{ request('priority') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1 text-gray-700">Mural Code</label>
                        <input type="text" name="mural_code" value="{{ request('mural_code') }}" placeholder="e.g. MUR-001" class="border p-2 rounded w-40 focus:ring focus:ring-blue-200">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-bold transition shadow">Apply Filters</button>
                    <a href="{{ route('reports.index') }}" class="text-gray-500 hover:text-gray-800 underline pb-2 font-medium">Reset</a>
                </form>

                <div class="flex gap-3 mb-4">
                    <a href="{{ route('reports.pdf', request()->query()) }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded font-bold shadow transition">Export to PDF</a>
                    <a href="{{ route('reports.excel', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded font-bold shadow transition">Export to Excel (CSV)</a>
                </div>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-100 border-b border-gray-300">
                            <tr>
                                <th class="p-4 font-bold text-gray-700">Mural Code</th>
                                <th class="p-4 font-bold text-gray-700">Mural Name</th>
                                <th class="p-4 font-bold text-gray-700">Site Type</th>
                                <th class="p-4 font-bold text-gray-700">Date</th>
                                <th class="p-4 font-bold text-gray-700">Condition</th>
                                <th class="p-4 font-bold text-gray-700">Affected (%)</th>
                                <th class="p-4 font-bold text-gray-700">Priority</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($inspections as $i)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-semibold">{{ $i->mural_code }}</td>
                                    <td class="p-4 text-gray-600">{{ $i->mural_name }}</td>
                                    <td class="p-4 text-gray-600">{{ $i->site_type }}</td>
                                    <td class="p-4 text-gray-600">{{ \Carbon\Carbon::parse($i->inspection_date)->format('M d, Y') }}</td>
                                    <td class="p-4 text-gray-600">{{ $i->condition }}</td>
                                    <td class="p-4 text-gray-600">{{ $i->affected_area_percent }}%</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $i->follow_up_priority == 'Urgent' ? 'bg-red-100 text-red-800' : ($i->follow_up_priority == 'Scheduled' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                            {{ $i->follow_up_priority }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-8 text-center text-gray-500 font-medium">No inspections found matching your filters.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
