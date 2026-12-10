<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Crop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('crops.index') }}" class="text-gray-600 mb-4 inline-block">← Back to Crops</a>
                
                <form method="POST" action="{{ route('crops.update', $crop) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Crop Name</label>
                        <input type="text" name="name" value="{{ $crop->name }}" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Variety</label>
                        <input type="text" name="variety" value="{{ $crop->variety }}" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Planting Date</label>
                        <input type="date" name="planting_date" value="{{ $crop->planting_date }}" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Harvest Date</label>
                        <input type="date" name="harvest_date" value="{{ $crop->harvest_date }}" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Notes</label>
                        <textarea name="notes" rows="3" class="w-full border p-2 rounded">{{ $crop->notes }}</textarea>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update Crop</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>