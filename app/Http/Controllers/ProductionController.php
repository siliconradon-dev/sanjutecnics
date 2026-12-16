<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductionItem;

class ProductionController extends Controller
{
    //
    public function production()
    {
        $items = ProductionItem::all();
        return view('production.production', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $item = new ProductionItem();
        $item->name = $request->name;
        $item->weight = $request->weight;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destination = public_path('upload/production');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $image->move($destination, $filename);
            $item->image = 'upload/production/' . $filename;
        }

        $item->save();

        return redirect()->route('production.production')->with('success', 'Production item added.');
    }

    public function edit($id)
    {
        $item = ProductionItem::findOrFail($id);
        return view('production.production-edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $item = ProductionItem::findOrFail($id);
        $item->name = $request->name;
        $item->weight = $request->weight;

        if ($request->hasFile('image')) {
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destination = public_path('upload/production');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $image->move($destination, $filename);
            $item->image = 'upload/production/' . $filename;
        }

        $item->save();

        return redirect()->route('production.production')->with('success', 'Production item updated.');
    }

    public function destroy($id)
    {
        $item = ProductionItem::findOrFail($id);
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Production item deleted.']);
    }
}
