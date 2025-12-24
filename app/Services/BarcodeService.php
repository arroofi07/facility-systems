<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Facility;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Picqer\Barcode\BarcodeGeneratorPNG;

class BarcodeService
{
    /**
     * Generate unique system code for a facility
     */
    public function generateFacilityCode(Category $category): string
    {
        $prefix = $category->code_prefix;
        $year = date('Y');

        $lastCode = Facility::where('qr_code', 'like', "FAC-{$prefix}-{$year}-%")
            ->orderBy('qr_code', 'desc')
            ->value('qr_code');

        if ($lastCode) {
            $lastSequence = (int) substr($lastCode, -6);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }

        return sprintf("FAC-%s-%s-%06d", $prefix, $year, $newSequence);
    }

    /**
     * Generate QR Code as base64 image
     */
    public function generateQrCodeBase64(string $code, int $size = 200): string
    {
        $qrCode = QrCode::format('png')
            ->size($size)
            ->errorCorrection('H')
            ->generate($code);

        return 'data:image/png;base64,' . base64_encode($qrCode);
    }

    /**
     * Generate QR Code as SVG string
     */
    public function generateQrCodeSvg(string $code, int $size = 200): string
    {
        return QrCode::size($size)
            ->errorCorrection('H')
            ->generate($code);
    }

    /**
     * Generate barcode image (Code128) as base64
     */
    public function generateBarcodeBase64(string $code): string
    {
        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($code, $generator::TYPE_CODE_128, 2, 60);

        return 'data:image/png;base64,' . base64_encode($barcode);
    }

    /**
     * Find facility by any code (barcode or QR)
     */
    public function findByCode(string $code): ?Facility
    {
        return Facility::where('qr_code', $code)
            ->orWhere('barcode', $code)
            ->orWhere('asset_code', $code)
            ->first();
    }

    /**
     * Validate if a barcode is unique
     */
    public function isBarcodeUnique(string $barcode, ?int $excludeId = null): bool
    {
        $query = Facility::where('barcode', $barcode);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }
}
