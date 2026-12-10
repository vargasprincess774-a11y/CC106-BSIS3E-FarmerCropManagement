<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crop Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('crops.index') }}" class="text-gray-600 mb-4 inline-block">← Back to Crops</a>
                
                <h3 class="text-2xl font-bold mb-4">{{ $crop->name }}</h3>
                
                <div class="space-y-2">
                    <p><strong>Variety:</strong> {{ $crop->variety }}</p>
                    <p><strong>Planting Date:</strong> {{ $crop->planting_date }}</p>
                    <p><strong>Expected Harvest Date:</strong> {{ $crop->harvest_date }}</p>
                    <p><strong>Notes:</strong> {{ $crop->notes ?: 'No notes added.' }}</p>
                </div>

                <div class="mt-6">
                    <a href="{{ route('crops.edit', $crop) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit Crop</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>