<?php

namespace App\Http\Controllers;

use App\Enums\FacilityCondition;
use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilityHistory;
use App\Models\Location;
use App\Services\BarcodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function __construct(
        protected BarcodeService $barcodeService
    ) {}

    public function index(Request $request)
    {
        $query = Facility::with(['category', 'location']);

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        // Filter by condition
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('asset_code', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $perPage = in_array($request->input('per_page'), [10, 25, 50, 100]) ? $request->input('per_page') : 15;
        $facilities = $query->latest()->paginate($perPage)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('code')->get();
        $conditions = FacilityCondition::cases();

        return view('facilities.index', compact('facilities', 'categories', 'locations', 'conditions'));
    }

    public function create()
    {
        $this->authorize('create', Facility::class);

        $categories = Category::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('code')->get();
        $conditions = FacilityCondition::activeConditions();

        return view('facilities.create', compact('categories', 'locations', 'conditions'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Facility::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'condition' => 'required|in:excellent,good,fair,poor,damaged',
            'acquisition_date' => 'nullable|date|before_or_equal:today',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'barcode' => 'nullable|string|max:100|unique:facilities,barcode',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('facilities', 'public');
        }

        $facility = Facility::create($validated);

        // Record history
        FacilityHistory::create([
            'facility_id' => $facility->id,
            'user_id' => auth()->id(),
            'action' => 'created',
            'new_value' => $facility->name,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('facilities.show', $facility)
            ->with('success', 'Facility added successfully.');
    }

    public function show(Facility $facility)
    {
        $facility->load(['category', 'location', 'createdBy', 'updatedBy', 'histories.user']);

        $qrCodeSvg = $this->barcodeService->generateQrCodeSvg($facility->qr_code, 150);

        return view('facilities.show', compact('facility', 'qrCodeSvg'));
    }

    public function edit(Facility $facility)
    {
        $this->authorize('update', $facility);

        $categories = Category::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('code')->get();
        $conditions = FacilityCondition::activeConditions();

        return view('facilities.edit', compact('facility', 'categories', 'locations', 'conditions'));
    }

    public function update(Request $request, Facility $facility)
    {
        $this->authorize('update', $facility);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'condition' => 'required|in:excellent,good,fair,poor,damaged,disposed',
            'acquisition_date' => 'nullable|date|before_or_equal:today',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'barcode' => 'nullable|string|max:100|unique:facilities,barcode,' . $facility->id,
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:5120',
        ]);

        // Track changes for history
        $changes = [];
        foreach (['name', 'condition', 'location_id'] as $field) {
            if (isset($validated[$field]) && $facility->$field != $validated[$field]) {
                $changes[$field] = [
                    'old' => $facility->$field,
                    'new' => $validated[$field],
                ];
            }
        }

        if ($request->hasFile('image')) {
            if ($facility->image) {
                Storage::disk('public')->delete($facility->image);
            }
            $validated['image'] = $request->file('image')->store('facilities', 'public');
        }

        $facility->update($validated);

        // Record history for significant changes
        foreach ($changes as $field => $change) {
            $action = $field === 'location_id' ? 'moved' : ($field === 'condition' ? 'condition_changed' : 'updated');
            FacilityHistory::create([
                'facility_id' => $facility->id,
                'user_id' => auth()->id(),
                'action' => $action,
                'field_changed' => $field,
                'old_value' => is_object($change['old']) ? $change['old']->value : $change['old'],
                'new_value' => is_object($change['new']) ? $change['new']->value : $change['new'],
                'ip_address' => $request->ip(),
            ]);
        }

        return redirect()->route('facilities.show', $facility)
            ->with('success', 'Facility updated successfully.');
    }

    public function destroy(Facility $facility)
    {
        $this->authorize('delete', $facility);

        if ($facility->image) {
            Storage::disk('public')->delete($facility->image);
        }

        $facility->delete();

        return redirect()->route('facilities.index')
            ->with('success', 'Facility deleted successfully.');
    }

    public function updateCondition(Request $request, Facility $facility)
    {
        $this->authorize('updateCondition', $facility);

        $validated = $request->validate([
            'condition' => 'required|in:excellent,good,fair,poor,damaged,disposed',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldCondition = $facility->condition;

        $facility->update(['condition' => $validated['condition']]);

        FacilityHistory::create([
            'facility_id' => $facility->id,
            'user_id' => auth()->id(),
            'action' => 'condition_changed',
            'field_changed' => 'condition',
            'old_value' => $oldCondition->value,
            'new_value' => $validated['condition'],
            'notes' => $validated['notes'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Condition updated successfully.',
                'condition' => $validated['condition'],
            ]);
        }

        return back()->with('success', 'Facility condition updated successfully.');
    }

    public function printLabel(Facility $facility)
    {
        $this->authorize('printLabel', $facility);

        $qrCodeSvg = $this->barcodeService->generateQrCodeSvg($facility->qr_code, 120);

        return view('facilities.label', compact('facility', 'qrCodeSvg'));
    }

    public function printBulkLabels(Request $request)
    {
        $query = Facility::with(['category', 'location'])->active();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $facilities = $query->orderBy('name')->get();

        $facilities->each(function ($facility) {
            $facility->qr_code_svg = $this->barcodeService->generateQrCodeSvg($facility->qr_code, 80);
        });

        return view('facilities.bulk-labels', compact('facilities'));
    }

    public function generateBarcode(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
        ]);

        $category = Category::findOrFail($request->category_id);
        $barcode = $this->barcodeService->generateFacilityCode($category);

        return response()->json(['barcode' => $barcode]);
    }
}
