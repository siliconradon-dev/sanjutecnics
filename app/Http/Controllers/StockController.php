<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use App\Models\FruitBasket;
use App\Models\Item;
use App\Models\Item_categorie;
use App\Models\PoojaProduct;
use App\Models\Stock_update;
use App\Models\Stock_update_fb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class StockController extends Controller
{
    public function stock(Request $request)
    {
        $query = Item::query();

        // Get pagination parameters
        $perPage = $request->get('per_page', 30);
        $search = $request->get('search', '');

        // Category filter
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // Search filter
        if ($search != '') {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'LIKE', "%{$search}%")
                    ->orWhere('item_code', 'LIKE', "%{$search}%");
            });
        }

        // Select fields with proper aliases to match the view expectations
        $query->select('id', 'item_code as code', 'item_name as name', 'quantity', 'quantity as qty')
            ->selectRaw("'item' as type"); // Add a default type value

        // Add pagination
        $items = $query->paginate($perPage)->appends($request->query());
        $categories = Item_categorie::all();

        return view('stock.viewStock', [
            'items' => $items,
            'categories' => $categories,
            'selectedCategory' => $request->category_id ?? '',
            'search' => $search,
            'perPage' => $perPage
        ]);
    }

    public function addStock()
    {
        return view('stock.addStock');
    }

    public function updateStock($id, $type = 'item')
    {
        // Retrieve the specific item by ID
        $item = Item::find($id);

        // Check if the item exists
        if (!$item) {
            return redirect()->back()->with('error', 'Item not found.');
        }

        // Get stock updates from database
        $stockUpdates = Stock_update::where('items_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Pass the item and stock updates to the view
        return view('stock.updateStock', [
            'item' => $item,
            'stockUpdates' => $stockUpdates,
            'type' => $type
        ]);
    }


    public function storeStockUpdate(Request $request)
    {
        // Validate Input
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'note' => 'required|string|max:255',
            'signature' => 'nullable|string', // Make signature optional
        ]);

        // Find Item (Ensure $item_id is passed as hidden input)
        $itemId = $request->input('item_id'); // Assuming you're passing the item's ID
        $item = Item::find($itemId);

        if (!$item) {
            return redirect()->back()->with('error', 'Item not found.');
        }

        // Handle signature - if it's a base64 data URL, save it as a file
        $signaturePath = '';
        if ($request->filled('signature')) {
            $signatureData = $request->input('signature');
            if (strpos($signatureData, 'data:image') === 0) {
                // Extract base64 data
                $base64Data = explode(',', $signatureData)[1];
                $imageData = base64_decode($base64Data);

                // Generate unique filename
                $filename = 'signature_' . time() . '_' . uniqid() . '.png';
                $signaturePath = 'signatures/' . $filename;

                // Ensure directory exists
                $directory = public_path('signatures');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }

                // Save file
                file_put_contents(public_path($signaturePath), $imageData);
            } else {
                $signaturePath = $signatureData; // Assume it's already a file path
            }
        }

        // Update Item Quantity
        $item->quantity += $validated['quantity'];
        $item->save();

        // Create stock update record
        Stock_update::create([
            'user_id' => Auth::id(),
            'items_id' => $itemId,
            'stock' => $validated['quantity'],
            'status' => 1, // You can adjust this based on your needs
            'note' => $validated['note'],
            'signature' => $signaturePath,
        ]);

        // Success Response
        return redirect()->back()->with('success', 'Stock updated successfully.');
    }

    public function updateStockQuantity(Request $request)
    {
        $request->validate([
            'stock_update_id' => 'required|exists:stock_updates,id',
            'quantity' => 'required|integer|min:1',
            'item_id' => 'required',
        ]);

        try {
            DB::beginTransaction();

            // Get the stock update record
            $stockUpdate = Stock_update::findOrFail($request->stock_update_id);
            $oldQuantity = $stockUpdate->stock;
            $newQuantity = $request->quantity;
            $difference = $newQuantity - $oldQuantity;

            // Update the stock update log
            $stockUpdate->stock = $newQuantity;
            $stockUpdate->save();

            $item = Item::findOrFail($request->item_id);
            $item->quantity = $item->quantity + $difference;
            $item->save();

            DB::commit();

            return redirect()->back()->with('success', 'Stock quantity updated successfully! Item quantity adjusted by ' . ($difference >= 0 ? '+' : '') . $difference);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update stock quantity: ' . $e->getMessage());
        }
    }
}
