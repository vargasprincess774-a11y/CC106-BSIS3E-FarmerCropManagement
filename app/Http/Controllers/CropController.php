<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\Http\Request;

class CropController extends Controller
{
    public function index()
{
    $crops = \App\Models\Crop::all();
    return view('crops.index', compact('crops'));
}


    public function create()
    {
        return view('crops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'variety' => 'required|string|max:255',
            'planting_date' => 'required|date',
            'harvest_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        auth()->user()->crops()->create([
            'name' => $request->name,
            'variety' => $request->variety,
            'planting_date' => $request->planting_date,
            'harvest_date' => $request->harvest_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('crops.index')->with('success', 'Crop added successfully!');
    }

    public function show(Crop $crop)
    {
        $this->authorize('view', $crop);
        return view('crops.show', compact('crop'));
    }

    public function edit(Crop $crop)
    {
        $this->authorize('update', $crop);
        return view('crops.edit', compact('crop'));
    }

    public function update(Request $request, Crop $crop)
    {
        $this->authorize('update', $crop);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'variety' => 'required|string|max:255',
            'planting_date' => 'required|date',
            'harvest_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $crop->update($request->all());
        return redirect()->route('crops.index')->with('success', 'Crop updated successfully!');
    }

    public function destroy(Crop $crop)
    {
        $this->authorize('delete', $crop);
        $crop->delete();
        return redirect()->route('crops.index')->with('success', 'Crop deleted successfully!');
    }
}