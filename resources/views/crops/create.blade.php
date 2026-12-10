<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Crop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('crops.index') }}" class="text-gray-600 mb-4 inline-block">← Back to Crops</a>
                
                <form method="POST" action="{{ route('crops.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Crop Name</label>
                        <input type="text" name="name" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Variety</label>
                        <input type="text" name="variety" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Planting Date</label>
                        <input type="date" name="planting_date" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Harvest Date</label>
                        <input type="date" name="harvest_date" class="w-full border p-2 rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Notes</label>
                        <textarea name="notes" rows="3" class="w-full border p-2 rounded"></textarea>
                    </div>

</textarea>
        <div class="h-12></div>
        <div class="mt-6">
        <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded font-medium">
            Save Crop
        </button>
    </div>

</form>
</x-app-layout>
