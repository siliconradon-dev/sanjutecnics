<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Sales_item;
use App\Models\Stock_update;

class ReportsController extends Controller
{

    public function reports()
    {
        return view('reports.reports');
    }

    public function getStockReport()
    {
        $items = Item::with('salesItems')->get();

        $reportData = $items->map(function ($item) {
            $startingStock = $item->start_qty ?? 0;
            $purchasedStock = $startingStock + Stock_update::where('items_id', $item->id)->sum('stock');
            $soldStock = $item->salesItems ? $item->salesItems->sum('quantity') : 0;
            $endingStock = $item->quantity ?? 0;
            $stockValue = $endingStock * ($item->purchase_price ?? 0);
            $soldStockValue = $soldStock * ($item->retail_price ?? 0);

            return [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'starting_stock' => $startingStock,
                'purchased_stock' => $purchasedStock,
                'sold_stock' => $soldStock,
                'ending_stock' => $endingStock,
                'retail_price' => $item->retail_price ?? 0,
                'wholesale_price' => $item->wholesale_price ?? 0,
                'purchase_price' => $item->purchase_price ?? 0,
                'stock_value' => $stockValue,
                'price_per_item' => $item->purchase_price ?? 0,
                'sold_stock_value' => $soldStockValue,
                'date' => $item->created_at ? $item->created_at->toDateString() : 'N/A',
            ];
        });

        $totalStockValue = $reportData->sum('stock_value');
        $totalPricePerItem = $reportData->sum('price_per_item');
        $totalSoldStockValue = $reportData->sum('sold_stock_value');

        return view('reports.stockReport', compact('reportData', 'totalStockValue', 'totalPricePerItem', 'totalSoldStockValue'));
    }

    public function filter(Request $request)
    {
        $query = Item::query();

        if ($request->filled('item_name')) {
            $query->where('item_name', 'like', '%' . $request->item_name . '%');
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $items = $query->with('salesItems')->get();

        $reportData = $items->map(function ($item) {
            $startingStock = $item->start_qty ?? 0;
            $purchasedStock = $startingStock + Stock_update::where('items_id', $item->id)->sum('stock');
            $soldStock = $item->salesItems ? $item->salesItems->sum('quantity') : 0;
            $endingStock = $item->quantity ?? 0;
            $stockValue = $endingStock * ($item->purchase_price ?? 0);
            $soldStockValue = $soldStock * ($item->retail_price ?? 0);

            return [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'starting_stock' => $startingStock,
                'purchased_stock' => $purchasedStock,
                'sold_stock' => $soldStock,
                'ending_stock' => $endingStock,
                'retail_price' => $item->retail_price ?? 0,
                'wholesale_price' => $item->wholesale_price ?? 0,
                'purchase_price' => $item->purchase_price ?? 0,
                'stock_value' => $stockValue,
                'price_per_item' => $item->purchase_price ?? 0,
                'sold_stock_value' => $soldStockValue,
                'date' => $item->created_at ? $item->created_at->toDateString() : 'N/A',
            ];
        });

        $totalStockValue = $reportData->sum('stock_value');
        $totalPricePerItem = $reportData->sum('price_per_item');
        $totalSoldStockValue = $reportData->sum('sold_stock_value');

        return view('reports.stockReport', compact('reportData', 'totalStockValue', 'totalPricePerItem', 'totalSoldStockValue'));
    }
}
