<?php

namespace App\Http\Controllers;

use App\Models\Rice;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    public function index() {
        $riceItems = Rice::all();
        return view('rice.index', compact('riceItems'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
        ]);
        Rice::create($validated);
        return back()->with('success', 'Rice added!');
    }

    public function update(Request $request, Rice $rice) {
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);
        $rice->update($validated);
        return back();
    }

    public function destroy(Rice $rice) {
        $rice->delete();
        return back();
    }
}