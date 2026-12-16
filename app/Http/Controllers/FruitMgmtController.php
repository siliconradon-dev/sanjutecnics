<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use App\Models\FruitBasket;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FruitMgmtController extends Controller
{
    //
    public function fruit_mgmt()
    {
        $fruits = Fruit::all();
        return view('fruit-mgmt.fruit-mgmt', compact('fruits'));
    }

    public function create_fruit()
    {
        $fruits = Fruit::all();
        return view('fruit-mgmt.create-fruit', compact('fruits'));
    }

    public function create_basket()
    {
        $fruits = Fruit::all();
        return view('fruit-mgmt.create-basket', compact('fruits'));
    }

    public function store_fruit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string',
            'desc' => 'nullable|string',
            'qty' => 'required|integer|min:0',
            'min_qty' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fruit = new Fruit();
        $fruit->name = $request->name;
        $fruit->price = $request->price;
        $fruit->category = $request->category;
        $fruit->description = $request->desc;
        $fruit->quantity = $request->qty;
        $fruit->min_quantity = $request->min_qty;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destination = public_path('upload/fruits');

            // Create folder if not exists
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // Move uploaded file
            $image->move($destination, $filename);

            // Save relative path to database
            $fruit->image = 'upload/fruits/' . $filename;
        }

        $fruit->save();

        return redirect()->route('fruit-mgmt.create-fruit')->with('success', 'Fruit created successfully.');
    }

    public function edit_fruit($id)
    {
        $fruit = Fruit::findOrFail($id);
        return view('fruit-mgmt.edit-fruit', compact('fruit'));
    }

    public function update_fruit(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string',
            'desc' => 'nullable|string',
            'qty' => 'nullable|integer|min:0',
            'min_qty' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fruit = Fruit::findOrFail($id);
        $fruit->name = $request->name;
        $fruit->price = $request->price;
        $fruit->category = $request->category;
        $fruit->description = $request->desc;
        $fruit->quantity = $request->qty;
        $fruit->min_quantity = $request->min_qty;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($fruit->image && file_exists(public_path($fruit->image))) {
                unlink(public_path($fruit->image));
            }

            // Upload new image
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $destination = public_path('upload/fruits');

            // Create folder if not exists
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // Move uploaded file
            $image->move($destination, $filename);

            // Save relative path to database
            $fruit->image = 'upload/fruits/' . $filename;
        }

        $fruit->save();

        return redirect()->route('fruit-mgmt.create-fruit')
            ->with('success', 'Fruit updated successfully.');
    }


    public function delete_fruit($id)
    {
        $fruit = Fruit::findOrFail($id);

        // Delete old image if exists
        if ($fruit->image && file_exists(public_path($fruit->image))) {
            unlink(public_path($fruit->image));
        }

        $fruit->delete();

        return redirect()->route('fruit-mgmt.create-fruit')->with('success', 'Fruit deleted successfully.');
    }

    // basket methods

    public function store_basket(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'qty' => 'required|integer|min:1',
                'category' => 'nullable|string|max:255',
                'desc' => 'nullable|string',
                'fruits' => 'required|array|min:1',
                'fruits.*.id' => 'required|integer|exists:fruits,id',
                'fruits.*.quantity' => 'required|numeric|min:0.5',
                'total_fruit_cost' => 'required|numeric|min:0',
            ]);

            $basket = FruitBasket::create([
                'name' => $request->name,
                'price' => $request->price,
                'qty' => $request->qty,
                'category' => $request->category,
                'description' => $request->desc,
                'total_fruit_cost' => $request->total_fruit_cost,
            ]);

            // Attach fruits to pivot table with quantities
            foreach ($request->fruits as $fruit) {
                DB::table('fruit_basket_fruit')->insert([
                    'fruit_basket_id' => $basket->id,
                    'fruit_id' => $fruit['id'],
                    'quantity' => $fruit['quantity'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Return response (for AJAX)
            return response()->json([
                'success' => true,
                'message' => 'Fruit basket created successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function view_baskets(Request $request)
    {
        $search = $request->input('search');

        $fruitBaskets = FruitBasket::with('fruits')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('fruits', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->get(); // get all results (no pagination)

        return view('fruit-mgmt.view-baskets', compact('fruitBaskets', 'search'));
    }

    public function qr_bar(Request $request)
    {
        // Get search and entries-per-page values from query parameters
        $search = $request->input('search');
        $entries = $request->input('entries', 15); // default to 15 if not set

        // Query with optional search filter
        $fruitBaskets = FruitBasket::with('fruits')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('fruits', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->paginate($entries)
            ->appends(['search' => $search, 'entries' => $entries]); // keep params in pagination links

        return view('fruit-mgmt.qr-bar', compact('fruitBaskets', 'search', 'entries'));
    }

    public function bar_print($id)
    {
        $item = FruitBasket::findOrFail($id);
        return view('fruit-mgmt.bar-print', compact('item'));
    }

    public function showItemDetails($code)
    {
        // Fetch item details from database based on item code
        $item = FruitBasket::with('fruits')->where('code', $code)->first();

        // Check if item exists
        if (!$item) {
            return abort(404, 'Item not found');
        }

        // Return the item details view with item data
        return view('fruit-mgmt.prod-details', compact('item'));
    }

    public function toggleStatus(Request $request)
    {
        $basket = FruitBasket::where('code', $request->code)->first();

        if (!$basket) {
            return response()->json(['success' => false, 'message' => 'Basket not found'], 404);
        }

        $basket->status = $basket->status === 'active' ? 'inactive' : 'active';
        $basket->save();

        return response()->json([
            'success' => true,
            'status' => $basket->status,
            'message' => 'Status updated successfully'
        ]);
    }

    public function toggleFruitStatus(Request $request)
    {
        $fruit = Fruit::findOrFail($request->code);

        if (!$fruit) {
            return response()->json(['success' => false, 'message' => 'Fruit not found'], 404);
        }

        $fruit->status = $fruit->status === 'active' ? 'inactive' : 'active';
        $fruit->save();

        return response()->json([
            'success' => true,
            'status' => $fruit->status,
            'message' => 'Status updated successfully'
        ]);
    }
}
