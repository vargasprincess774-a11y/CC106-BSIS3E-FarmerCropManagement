<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Crops') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
    <a href="{{ route('crops.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">
        + Add New Crop
    </a>
</div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('crops.create') }}" class="px-4 py-2 bg-green-600 text-white rounded mb-4 inline-block">
                    + Add New Crop
                </a>

                @if($crops->count() == 0)
                    <p>No crops added yet. Start by adding your first crop!</p>
                @else
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2 text-left">Name</th>
                                <th class="border p-2 text-left">Variety</th>
                                <th class="border p-2 text-left">Planting Date</th>
                                <th class="border p-2 text-left">Harvest Date</th>
                                <th class="border p-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($crops as $crop)
                                <tr>
                                    <td class="border p-2">{{ $crop->name }}</td>
                                    <td class="border p-2">{{ $crop->variety }}</td>
                                    <td class="border p-2">{{ $crop->planting_date }}</td>
                                    <td class="border p-2">{{ $crop->harvest_date }}</td>
                                    <td class="border p-2">
                                        <a href="{{ route('crops.show', $crop) }}" class="text-blue-600 mr-2">View</a>
                                        <a href="{{ route('crops.edit', $crop) }}" class="text-yellow-600 mr-2">Edit</a>
                                        <form method="POST" action="{{ route('crops.destroy', $crop) }}" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600" onclick="return confirm('Sure delete this crop?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>