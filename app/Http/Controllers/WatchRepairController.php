<?php

namespace App\Http\Controllers;

use App\Models\WatchRepair;
use App\Models\Setting;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\BatteryType;
use App\Models\MovementType;
use App\Models\CircuitType;
use App\Models\CoilType;
use App\Models\Brand;
use App\Models\StrapType;

class WatchRepairController extends Controller
{
    public function index(Request $request)
    {
        $query = WatchRepair::with('createdBy');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('job_no', 'LIKE', "%{$search}%")
                    ->orWhere('customer_name', 'LIKE', "%{$search}%")
                    ->orWhere('customer_mobile', 'LIKE', "%{$search}%")
                    ->orWhere('item_description', 'LIKE', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pagination
        $perPage = $request->get('per_page', 30);
        $repairs = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        // Get customers for the select dropdown
        $customers = Customer::select('id', 'customer_name', 'contact_number')
            ->orderBy('customer_name')
            ->get();

        $batteryTypes = BatteryType::orderBy('name')->get();
        $movementTypes = MovementType::orderBy('name')->get();
        $circuitTypes = CircuitType::orderBy('name')->get();
        $coilTypes = CoilType::orderBy('name')->get();
        $strapTypes = StrapType::orderBy('name')->get();

        // Get brands data for brand modal
        $brands = Brand::orderBy('name')->get();

        return view('watch-repair.index', compact('repairs', 'customers', 'batteryTypes', 'movementTypes', 'circuitTypes', 'coilTypes', 'brands', 'strapTypes'))
            ->with('search', $request->search ?? '')
            ->with('perPage', $perPage)
            ->with('selectedStatus', $request->status ?? '');
    }

    // public function create()
    // {
    //     return view('watch-repair.create');
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_no' => 'nullable|string|max:20|unique:watch_repairs',
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
            'item_description' => 'required|string',
            'repair_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'job_fee' => 'required|numeric|min:0',
            'advance_fee' => 'nullable|numeric|min:0',
            'status' => 'required|in:Pending,Complete,Impossible',
            'completion_date' => 'nullable|date',
        ]);

        // Handle customer creation/lookup
        $customer = Customer::where('contact_number', $validated['customer_mobile'])->first();

        if (!$customer) {
            // Create new customer if mobile number doesn't exist
            $customer = Customer::create([
                'customer_name' => $validated['customer_name'],
                'contact_number' => $validated['customer_mobile'],
                'address_line_1' => '',
                'due_amount' => 0,
                'status_id' => 1, // Assuming 1 is active status
                'user_id' => Auth::id()
            ]);
        } else {
            // Update customer name if it was changed
            if ($customer->customer_name !== $validated['customer_name']) {
                $customer->update(['customer_name' => $validated['customer_name']]);
            }
        }


        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

            // Create directory if it doesn't exist
            $uploadPath = public_path('uploads/wr-images');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Move the file
            $image->move($uploadPath, $imageName);
            $validated['image'] = 'uploads/wr-images/' . $imageName;
        }

        // Generate job number if not provided
        if (empty($validated['job_no'])) {
            $validated['job_no'] = WatchRepair::generateJobNo();
        }

        $validated['advance_fee'] = $validated['advance_fee'] ?? 0;

        // Set start date
        $validated['start_date'] = Carbon::today();
        $validated['created_by'] = Auth::id();

        WatchRepair::create($validated);

        return redirect()->route('watch-repair.index')->with('success', 'Mobile repair job created successfully!');
    }

    public function show(WatchRepair $watchRepair)
    {
        $settings = Setting::all();
        return view('watch-repair.show', compact('watchRepair'));
    }

    public function edit(WatchRepair $watchRepair)
    {
        // Get customers for the select dropdown
        $customers = Customer::select('id', 'customer_name', 'contact_number')
            ->orderBy('customer_name')
            ->get();

        $batteryTypes = BatteryType::orderBy('name')->get();
        $movementTypes = MovementType::orderBy('name')->get();
        $circuitTypes = CircuitType::orderBy('name')->get();
        $coilTypes = CoilType::orderBy('name')->get();
        $strapTypes = StrapType::orderBy('name')->get();

        // Get brands data for brand modal
        $brands = Brand::orderBy('name')->get();

        return view('watch-repair.edit', compact('watchRepair', 'customers', 'batteryTypes', 'movementTypes', 'circuitTypes', 'coilTypes', 'brands', 'strapTypes'));
    }

    public function update(Request $request, WatchRepair $watchRepair)
    {
        $validated = $request->validate([
            'job_no' => 'required|string|max:20|unique:watch_repairs,job_no,' . $watchRepair->id,
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
            'item_description' => 'required|string',
            'repair_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'job_fee' => 'required|numeric|min:0',
            'advance_fee' => 'nullable|numeric|min:0',
            'status' => 'required|in:Pending,Complete,Impossible',
            'completion_date' => 'nullable|date',
        ]);

        // Handle customer creation/lookup (similar to store method)
        $customer = Customer::where('contact_number', $validated['customer_mobile'])->first();

        if (!$customer) {
            // Create new customer if mobile number doesn't exist
            Customer::create([
                'customer_name' => $validated['customer_name'],
                'contact_number' => $validated['customer_mobile'],
                'address_line_1' => '',
                'due_amount' => 0,
                'status_id' => 1,
                'user_id' => Auth::id()
            ]);
        } else {
            // Update customer name if it was changed
            if ($customer->customer_name !== $validated['customer_name']) {
                $customer->update(['customer_name' => $validated['customer_name']]);
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($watchRepair->image && file_exists(public_path($watchRepair->image))) {
                unlink(public_path($watchRepair->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

            // Create directory if it doesn't exist
            $uploadPath = public_path('uploads/wr-images');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Move the file
            $image->move($uploadPath, $imageName);
            $validated['image'] = 'uploads/wr-images/' . $imageName;
        }

        $validated['advance_fee'] = $validated['advance_fee'] ?? 0;

        $watchRepair->update($validated);

        return redirect()->route('watch-repair.index')->with('success', 'Mobile repair job updated successfully!');
    }

    public function destroy(WatchRepair $watchRepair)
    {
        // Delete image if exists
        if ($watchRepair->image && file_exists(public_path($watchRepair->image))) {
            unlink(public_path($watchRepair->image));
        }

        $watchRepair->delete();

        return redirect()->route('watch-repair.index')->with('success', 'Mobile repair job deleted successfully!');
    }

    public function markAsReturned(WatchRepair $watchRepair)
    {
        try {
            $watchRepair->update([
                'status' => 'Returned',
                'completion_date' => now(),
                'advance_fee' => $watchRepair->job_fee // Mark as fully paid
            ]);

            return redirect()->back()->with('success', 'Mobile repair marked as returned and fully paid successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to mark as returned: ' . $e->getMessage());
        }
    }
}
