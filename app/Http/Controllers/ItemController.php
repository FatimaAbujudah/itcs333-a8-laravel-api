<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // TODO: implement the five REST actions per the README contract.

    public function index()
    {
        return response()->json(['data' => Item::all()], 200);
    }

    public function store(Request $request)
    {
                $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    public function show(string $id)
    {
        return response()->json(Item::findOrFail($id), 200);

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $item->update($validated);

        return response()->json($item, 200);
    }

    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}
