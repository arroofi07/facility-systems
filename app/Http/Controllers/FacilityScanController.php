<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Services\BarcodeService;
use Illuminate\Http\Request;

class FacilityScanController extends Controller
{
    public function __construct(
        protected BarcodeService $barcodeService
    ) {}

    public function index()
    {
        return view('facilities.scanner');
    }

    public function scan(string $code)
    {
        $facility = $this->barcodeService->findByCode($code);

        if ($facility) {
            return redirect()->route('facilities.show', $facility);
        }

        return redirect()->route('facilities.scanner')
            ->with('error', "Fasilitas dengan kode '{$code}' tidak ditemukan.");
    }

    public function lookup(string $code)
    {
        $facility = $this->barcodeService->findByCode($code);

        if ($facility) {
            $facility->load(['category', 'location']);

            return response()->json([
                'found' => true,
                'facility' => [
                    'id' => $facility->id,
                    'name' => $facility->name,
                    'asset_code' => $facility->asset_code,
                    'qr_code' => $facility->qr_code,
                    'barcode' => $facility->barcode,
                    'condition' => $facility->condition->value,
                    'condition_label' => $facility->condition->label(),
                    'condition_class' => $facility->condition->badgeClass(),
                    'category' => $facility->category->name,
                    'location' => $facility->location?->name,
                    'location_code' => $facility->location?->code,
                    'url' => route('facilities.show', $facility),
                ],
            ]);
        }

        return response()->json([
            'found' => false,
            'code' => $code,
            'message' => 'Fasilitas tidak ditemukan',
            'create_url' => auth()->user()->isAdmin()
                ? route('facilities.create', ['barcode' => $code])
                : null,
        ]);
    }
}
