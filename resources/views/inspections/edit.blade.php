<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Inspection</h2></x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">
                @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div> @endif
                <form action="{{ route('inspections.update', $inspection) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div><label class="block font-bold mb-1">Mural Code</label><input type="text" name="mural_code" value="{{ old('mural_code', $inspection->mural_code) }}" class="w-full border p-2 rounded" required></div>
                        <div><label class="block font-bold mb-1">Mural Name</label><input type="text" name="mural_name" value="{{ old('mural_name', $inspection->mural_name) }}" class="w-full border p-2 rounded" required></div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div><label class="block font-bold mb-1">Site Type</label>
                            <select name="site_type" class="w-full border p-2 rounded" required>
                                @foreach(['Park','School','Public Market','Community Center'] as $site)
                                    <option value="{{ $site }}" {{ $inspection->site_type == $site ? 'selected' : '' }}>{{ $site }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="block font-bold mb-1">Inspection Date</label><input type="date" name="inspection_date" value="{{ old('inspection_date', $inspection->inspection_date) }}" max="{{ date('Y-m-d') }}" class="w-full border p-2 rounded" required></div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div><label class="block font-bold mb-1">Condition</label>
                            <select name="condition" class="w-full border p-2 rounded" required>
                                @foreach(['Good','Faded','Peeling','Damaged'] as $cond)
                                    <option value="{{ $cond }}" {{ $inspection->condition == $cond ? 'selected' : '' }}>{{ $cond }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="block font-bold mb-1">Affected Area (%)</label><input type="number" name="affected_area_percent" value="{{ old('affected_area_percent', $inspection->affected_area_percent) }}" min="0" max="100" class="w-full border p-2 rounded" required></div>
                    </div>
                    <div class="mb-6"><label class="block font-bold mb-1">Inspection Notes</label><textarea name="inspection_notes" rows="3" class="w-full border p-2 rounded" required>{{ old('inspection_notes', $inspection->inspection_notes) }}</textarea></div>
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded shadow transition">Update Inspection</button>
                    <a href="{{ route('inspections.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
