<?php

namespace App\Http\Controllers;

use App\Models\Item_categorie;
use App\Models\PoojaProduct;
use Illuminate\Http\Request;

class PoojaMgmtController extends Controller
{
    //
    public function pooja_mgmt()
    {
        $products = PoojaProduct::all();
        $categories = Item_categorie::all();
        return view('pooja-mgmt.pooja-mgmt', compact('products', 'categories'));
    }

    public function pooja_dash(){
        return view('pooja-mgmt.pooja-dash');
    }

    public function store_product(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'category' => 'required|string',
            'desc' => 'nullable|string',
            'qty' => 'required|integer|min:0',
            'min_qty' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Store product
        $product = new PoojaProduct();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->cost = $request->cost;
        $product->category = $request->category;
        $product->description = $request->desc;
        $product->quantity = $request->qty;
        $product->min_quantity = $request->min_qty;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destination = public_path('upload/products');

            // Create folder if not exists
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // Move uploaded file
            $image->move($destination, $filename);

            // Save relative path to database
            $product->image = 'upload/products/' . $filename;
        }

        $product->save();

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function toggleStatus(Request $request){
        $product = PoojaProduct::where('code', $request->code)->first();

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();

        return response()->json([
            'success' => true,
            'status' => $product->status,
            'message' => 'Status updated successfully'
        ]);
    }

    public function edit_product($id)
    {
        $product = PoojaProduct::findOrFail($id);
        $categories = Item_categorie::all();
        return view('pooja-mgmt.edit-product', compact('product', 'categories'));
    }

    public function update_product(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'category' => 'required|string',
            'desc' => 'nullable|string',
            'qty' => 'nullable|integer|min:0',
            'min_qty' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = PoojaProduct::findOrFail($id);
        $product->name = $request->name;
        $product->price = $request->price;
        $product->cost = $request->cost;
        $product->category = $request->category;
        $product->description = $request->desc;
        $product->quantity = $request->qty;
        $product->min_quantity = $request->min_qty;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Upload new image
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destination = public_path('upload/products');

            // Create folder if not exists
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // Move uploaded file
            $image->move($destination, $filename);

            // Save relative path to database
            $product->image = 'upload/products/' . $filename;
        }

        $product->save();

        return redirect()->route('pooja-mgmt.pooja-mgmt')
            ->with('success', 'Product updated successfully.');
    }


    public function delete_product($id)
    {
        $product = PoojaProduct::findOrFail($id);

        // Delete old image if exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('pooja-mgmt.pooja-mgmt')->with('success', 'Product deleted successfully.');
    }

    public function qr_bar(Request $request)
    {
        $search = $request->input('search');
        $query = PoojaProduct::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('category', 'like', '%' . $search . '%');
        }

        $poojaProducts = $query->orderBy('id', 'desc')->paginate(15);

        return view('pooja-mgmt.qr-bar', compact('poojaProducts', 'search'));
    }

    public function bar_print($id){
        $item = PoojaProduct::findOrFail($id);
        return view('pooja-mgmt.bar-print', compact('item'));
    }

    public function showItemDetails($code){
        // Fetch item details from database based on item code
        $item = PoojaProduct::where('code', $code)->first();

        // Check if item exists
        if (!$item) {
            return abort(404, 'Item not found');
        }

        // Return the item details view with item data
        return view('pooja-mgmt.prod-details', compact('item'));
    }
}
