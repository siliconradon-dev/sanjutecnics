<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Sales_item;
use App\Models\Payment;
use App\Models\Item;
use Illuminate\Support\Facades\Validator;
use App\Models\SalesDuePayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\Sales_item_fb;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Log;


class PaymentController extends Controller
{

    public function store(Request $request)
    {


        try {
            // --- 1. Validation ---
            $validator = Validator::make($request->all(), [
                'warrenty_period' => 'nullable|integer|min:0',
                'warrenty_cnum' => 'nullable|string|max:255',
                'items' => 'required|json',
                'order_discount' => 'nullable|numeric|min:0',
                'selected_price_type' => 'required|in:retail,wholesale',
                'r_amount' => 'required|numeric|min:0',
                'p_type' => 'required',
                'p_status' => 'required',
                'cheque_no' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000',
                'loyalty_points_earned' => 'nullable|numeric|min:0',
                'p_points' => 'nullable|numeric|min:0', // Value Redeemed
                'additional_fees_amount' => 'nullable|numeric|min:0',
                'grand_total' => 'required|numeric',
                'p_amount' => 'required|numeric|min:0', // Cash Portion Collected (from frontend's Paying Amount)
            ], [
                'r_amount.required' => 'Received amount is required.',
                'p_type.required' => 'Payment type is required.',
                'p_status.required' => 'Payment status is required.',
                'p_points.numeric' => 'Payment in points must be a valid number.',
            ]);

            // Handle validation failure
            if ($validator->fails()) {
                Log::warning('Validation failed in PaymentController@store: ' . json_encode($validator->errors()));
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed. Please check the input data.',
                ], 422);
            }

            DB::beginTransaction();

            // --- 2. Retrieve & Prepare Data ---
            $customerId = $request->selectedCustomerId ?? 1;
            $customer = Customer::find($customerId);

            $pointsRedeemed = (float) ($request->p_points ?? 0.00);
            $pointsEarned = (float) ($request->loyalty_points_earned ?? 0.00);

            $grandTotal = (float) $request->grand_total;
            $paidCashAmount = (float) $request->p_amount;

            // --- 3. Deduct Redeemed Points (If Applicable) ---
            if ($customer && $customerId != 1 && $pointsRedeemed > 0) {
                $currentPoints = (float) $customer->loyalty_points;

                if ($currentPoints < $pointsRedeemed) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient loyalty points available for redemption. Only ' . number_format($currentPoints, 2) . ' available.',
                    ], 422);
                }

                $customer->loyalty_points -= $pointsRedeemed; // DEDUCT POINTS
                $customer->save();
            }

            // --- 4. Create Sale Record ---
            $sale = Sale::create([
                'sales_code' => 'SALE-' . strtoupper(uniqid()),
                'customers_id' => $customerId,
                'users_id' => auth()->id() ?? 1,
                'warranty_period' => $request->warrenty_period,
                'warranty_card_no' => $request->warrenty_cnum,
            ]);

            $items = json_decode($request->items, true);
            if (empty($items)) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'No valid items provided.'], 422);
            }

            // --- 5. Process Items and Stock ---
            $selectedPriceType = $request->selected_price_type ?? 'retail'; // 'retail' or 'wholesale'

            foreach ($items as $item) {
                $itemModel = Item::find($item['id']);
                if (!$itemModel || $itemModel->quantity < $item['addQuantity']) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Stock or Item error for: ' . ($itemModel->item_name ?? $item['id'])], 422);
                }

                Sales_item::create([
                    'sales_id' => $sale->id,
                    'items_id' => $item['id'],
                    'quantity' => $item['addQuantity'],
                    'discount' => $item['discount'] ?? 0,
                    'discount_type' => "FIXED",
                    'price' => $selectedPriceType === "retail" ? $item['retail_price'] : $item['wholesale_price'],
                ]);

                $itemModel->quantity -= $item['addQuantity'];
                $itemModel->save();
            }

            $totalPaidValue = $paidCashAmount + $pointsRedeemed;
            $dueAmount = max(0, $grandTotal - $totalPaidValue);

            $payment = new Payment();
            $payment->users_id = auth()->id() ?? 1;
            $payment->sales_id = $sale->id;
            $payment->paid_amount = $totalPaidValue;

            $payment->received_amount = $request->r_amount;
            $payment->change_return_amount = $request->r_amount - $paidCashAmount; // Cash received - Cash portion collected
            $payment->sub_total = $request->t_amount;
            $payment->grand_total = $grandTotal;
            $payment->due_amount = $dueAmount;
            $payment->cheque_no = $request->cheque_no;
            $payment->payment_type = $request->p_type;
            $payment->cheque_date = $request->cheque_date;
            $payment->discount = $request->discount + $request->order_discount;
            $payment->sales_note = $request->notes;

            // Set payment status
            if (round($dueAmount, 2) <= 0) {
                $payment->payment_status = 'PAID';
            } else {
                $payment->payment_status = 'DUE';
            }

            $payment->save();

            // --- UPDATE CUSTOMER DUE AMOUNT ---
            if ($customer && $customerId != 1 && $dueAmount > 0) {
                $customer->due_amount += $dueAmount;
                $customer->save();
            }

            // --- CREATE SALES DUE PAYMENT RECORD ---
            if ($dueAmount > 0) {
                SalesDuePayment::create([
                    'sale_id' => $sale->id,
                    'amount_paid' => $totalPaidValue,
                    'payment_type' => $request->p_type,
                    'cheque_number' => $request->cheque_no,
                    'cheque_date' => $request->cheque_date,
                ]);
            }

            // --- 8. Add Earned Points ---
            if ($customer && $customerId != 1 && $pointsEarned > 0) {
                $customer->loyalty_points += $pointsEarned; // ADD NEWLY EARNED POINTS
                $customer->save();
            }

            DB::commit();

            // Retrieve user name
            $user = User::find($payment->users_id);

            // Return a success response (ensure JS correctly handles these keys)
            return response()->json([
                'success' => true,
                'message' => 'Payment and Sale successfully recorded. Points handled.',
                'sales_code' => $sale->sales_code,
                'due_amount' => $dueAmount,
                'paid_amount' => $totalPaidValue, // Returning only cash portion for JS to calculate change correctly
                'points_paid' => $pointsRedeemed, // Mapped to JS: 'points_paid_redeemed'
                'points_earned' => $pointsEarned,   // Mapped to JS: 'points_earned_new'
                'payment_type' => $request->p_type,
                'customer_name' => $customer ? $customer->customer_name : 'N/A',
                'user_name' => $user ? $user->name : 'N/A',
                'discount' => $request->discount + $request->order_discount,
                'sub_total' => $request->t_amount,
                'received_amount' => $request->r_amount,
                'loyalty_points_earned' => $pointsEarned,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            // Returning the detailed error to help diagnose issues in the browser console
            Log::error('Error processing sale: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An internal server error occurred while processing the sale. Error: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Due paymant
    public function duePay($id)
    {
        // Retrieve the payment data along with the related customer data
        $payment = Payment::with(['sale.customer'])->find($id);

        if (!$payment) {
            return redirect()->route('sales.index')->with('error', 'Payment not found');
        }

        $customer = $payment->sale->customer;

        // Get the current logged-in user's name
        $userName = Auth::user()->name;

        // Retrieve the customer_id from the related customer model
        $customerId = $customer->id;

        // Pass payment, customer data, customer_id, and the logged-in user's name to the view
        return view('sales.salesPayment', [
            'payment' => $payment,
            'customer' => $customer,
            'userName' => $userName,  // Sending the logged-in user's name
            'customerId' => $customerId,  // Sending the customer_id
        ]);
    }






    public function updatePayment(Request $request)
    {
        // Validate the request
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_type' => 'required|in:CASH,CARD,CHEQUE,CREDIT,BANkTRANSFER',
        ]);

        try {
            DB::beginTransaction();

            // Get the payment record by ID
            $payment = Payment::find($request->payment_id);

            if (!$payment) {
                throw new \Exception('Payment record not found');
            }

            // Validate that the amount paid does not exceed the due amount
            if ($request->amount_paid > ($payment->grand_total - $payment->paid_amount)) {
                return redirect()->back()->with('error', 'The payment amount exceeds the due amount.');
            }

            // Update payment columns
            $payment->paid_amount += $request->amount_paid;
            $payment->pay_due_amount += $request->amount_paid;

            // Change payment status only if due amount becomes zero
            if ($payment->grand_total - $payment->paid_amount == 0) {
                $payment->payment_status = 'PAID';
            }

            $payment->save();

            // Update customer due amount
            $sale = $payment->sale;
            if ($sale && $sale->customer && $sale->customers_id != 1) {
                $customer = $sale->customer;
                $customer->due_amount = max(0, $customer->due_amount - $request->amount_paid);
                $customer->save();
            }

            // Create a record in SalesDuePayment table
            SalesDuePayment::create([
                'sale_id' => $payment->sales_id,
                'amount_paid' => $request->amount_paid,
                'payment_type' => $request->payment_type,
                'cheque_number' => $request->cheque_number,
                'cheque_date' => $request->cheque_date,
            ]);

            DB::commit();

            // Optionally generate a receipt here

            return redirect()->back()->with('success', 'Payment updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();

            // Log exception for debugging
            Log::error('Payment update failed: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Failed to update payment: ' . $e->getMessage()])
                ->withInput();
        }
    }



    public function viewDetails($id)
    {
        // Fetch payment with all related data using eager loading
        $payment = Payment::with([
            'sale.customer',
            'sale.salesItems.item',
            'sale.salesReturnItems',
            'user'
        ])->findOrFail($id);

        // Get all due payments for this sale
        $duePayments = SalesDuePayment::where('sale_id', $payment->sales_id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate total returned items value
        $totalReturned = $payment->sale->salesReturnItems->sum('return_quantity');

        // Calculate payment statistics
        $stats = [
            'total_paid' => $payment->paid_amount,
            'total_returns' => $totalReturned,
            'remaining_due' => $payment->grand_total - $payment->paid_amount,
            'original_amount' => $payment->grand_total,
        ];

        // Prepare items for receipt (for JS)
        $items = $payment->sale->salesItems->map(function ($item) {
            return [
                'item_code' => $item->item->item_code ?? '',
                'item_name' => $item->item->item_name ?? '',
                'item_description' => $item->item->description ?? '',
                'retail_price' => (float) $item->item->retail_price,
                'wholesale_price' => (float) $item->item->wholesale_price,
                'discount' => (float) $item->discount,
                'addQuantity' => (int) $item->quantity,
            ];
        });

        // Data to expose to JS
        $receiptData = [
            'items' => $items,
            'pricingType' => $payment->sale->pricing_type,
            'saleCode' => $payment->sale->sales_code,
            'dueAmount' => $stats['remaining_due'],
            'paidAmount' => $payment->paid_amount,
            'change_return_amount' => $payment->change_return_amount,
            'received_amount' => $payment->received_amount,
            'paymentType' => $payment->payment_type,
            'customerName' => $payment->sale->customer->customer_name ?? 'Customer',
            'userName' => $payment->user->name ?? 'Cashier',
            'discount' => $payment->discount ?? 0,
            'total' => $payment->grand_total,
            'settings' => [
                'name' => Setting::where('key', 'company_name')->value('value'),
                'phone' => Setting::where('key', 'company_phone')->value('value'),
                'email' => Setting::where('key', 'company_email')->value('value'),
            ]
        ];

        // dd($receiptData); // Debugging line to check receipt data

        return view('sales.salePaymentDetails', compact(
            'payment',
            'duePayments',
            'stats',
            'receiptData' // 🔹 send to blade
        ));
    }
}
