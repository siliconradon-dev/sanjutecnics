<?php

namespace App\Http\Controllers;

use App\Models\BatteryType;
use App\Models\MovementType;
use App\Models\CircuitType;
use App\Models\CoilType;
use App\Models\Brand;
use App\Models\StrapType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WatchComponentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $perPage = $request->get('per_page', 30);
        $componentType = $request->get('component_type', 'battery');

        // Initialize component model based on type
        switch ($componentType) {
            case 'movement':
                $model = MovementType::class;
                $title = 'Display / Screen Types';
                break;
            case 'circuit':
                $model = CircuitType::class;
                $title = 'IC / Board Types';
                break;
            case 'coil':
                $model = CoilType::class;
                $title = 'Flex / Coil Types';
                break;
            case 'brand':
                $model = Brand::class;
                $title = 'Phone Brands';
                break;
            case 'strap':
                $model = StrapType::class;
                $title = 'Back Glass / Frame Types';
                break;
            default:
                $model = BatteryType::class;
                $title = 'Battery Types';
                $componentType = 'battery';
                break;
        }

        // Query with search
        $query = $model::query();
        if ($search) {
            // not case sensitive search
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        $components = $query->paginate($perPage)->appends($request->query());

        return view('watch-repair.components.index', compact(
            'components', 'search', 'perPage', 'componentType', 'title'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'component_type' => 'required|in:battery,movement,circuit,coil,brand,strap'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $componentType = $request->component_type;
        
        // Get the appropriate model
        switch ($componentType) {
            case 'movement':
                $model = new MovementType();
                break;
            case 'circuit':
                $model = new CircuitType();
                break;
            case 'coil':
                $model = new CoilType();
                break;
            case 'brand':
                $model = new Brand();
                $fieldName = 'brand_name';
                break;
            case 'strap':
                $model = new StrapType();
                break;
            default:
                $model = new BatteryType();
                break;
        }

        // Check for duplicates
        $existingCount = $model::where('name', $request->name)->count();
        if ($existingCount > 0) {
            return redirect()->back()
                ->withErrors(['name' => 'This component type already exists.'])
                ->withInput();
        }

        $model->fill($request->only(['name']));
        $model->save();

        return redirect()->route('watch-components.index', ['component_type' => $componentType])
            ->with('success', ucfirst($componentType) . ' type added successfully!');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'component_type' => 'required|in:battery,movement,circuit,coil,brand,strap'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $componentType = $request->component_type;
        
        // Get the appropriate model
        switch ($componentType) {
            case 'movement':
                $component = MovementType::findOrFail($id);
                break;
            case 'circuit':
                $component = CircuitType::findOrFail($id);
                break;
            case 'coil':
                $component = CoilType::findOrFail($id);
                break;
            case 'brand':
                $component = Brand::findOrFail($id);
                break;
            case 'strap':
                $component = StrapType::findOrFail($id);
                break;
            default:
                $component = BatteryType::findOrFail($id);
                break;
        }

        // Check for duplicates (excluding current record)
        $modelClass = get_class($component);
        $existingCount = $modelClass::where('name', $request->name)
            ->where('id', '!=', $id)
            ->count();
            
        if ($existingCount > 0) {
            return redirect()->back()
                ->withErrors(['name' => 'This component type already exists.'])
                ->withInput();
        }

        $component->update($request->only(['name']));

        return redirect()->route('watch-components.index', ['component_type' => $componentType])
            ->with('success', ucfirst($componentType) . ' type updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $componentType = $request->get('component_type', 'battery');
        
        // Get the appropriate model
        switch ($componentType) {
            case 'movement':
                $component = MovementType::findOrFail($id);
                break;
            case 'circuit':
                $component = CircuitType::findOrFail($id);
                break;
            case 'coil':
                $component = CoilType::findOrFail($id);
                break;
            case 'brand':
                $component = Brand::findOrFail($id);
                break;
            case 'strap':
                $component = StrapType::findOrFail($id);
                break;
            default:
                $component = BatteryType::findOrFail($id);
                break;
        }

        $component->delete();

        return redirect()->route('watch-components.index', ['component_type' => $componentType])
            ->with('success', ucfirst($componentType) . ' type deleted successfully!');
    }

    public function getComponentsData()
    {
        return response()->json([
            'battery_types' => BatteryType::orderBy('name')->get(),
            'movement_types' => MovementType::orderBy('name')->get(),
            'circuit_types' => CircuitType::orderBy('name')->get(),
            'coil_types' => CoilType::orderBy('name')->get(),
            'strap_types' => StrapType::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get()
        ]);
    }
}