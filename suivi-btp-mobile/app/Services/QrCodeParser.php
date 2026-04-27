<?php

namespace App\Services;

class QrCodeParser
{
    /**
     * Parse un QR Code chantier au format NumChantier-Date-LotXXXXX
     * Exemple: CH-2026-001-20260415-Lot12345
     */
    public static function parseChantierQr(string $qrData): ?array
    {
        $parts = explode('-', $qrData);
        if (count($parts) < 3) {
            return null;
        }

        $lotPart = end($parts);
        if (!str_starts_with($lotPart, 'Lot')) {
            return null;
        }

        $lotNumber = substr($lotPart, 3);
        $date = $parts[count($parts) - 2];
        $chantierRef = implode('-', array_slice($parts, 0, -2));

        return [
            'chantier_ref' => $chantierRef,
            'date' => $date,
            'lot' => $lotNumber,
            'full_ref' => $qrData,
        ];
    }

    /**
     * Parse un QR Code lot au format CH-YYYY-NNN-YYYYMMDD-LOTXXXXX
     * Exemple: CH-2026-001-20260415-LOT00001
     */
    public static function parseLotQr(string $qrData): ?array
    {
        $pattern = '/^(CH-\d{4}-\d{3})-(\d{8})-(LOT\d{5})$/';
        if (!preg_match($pattern, $qrData, $matches)) {
            return null;
        }

        $dateStr = $matches[2];
        $dateReception = substr($dateStr, 0, 4) . '-' . substr($dateStr, 4, 2) . '-' . substr($dateStr, 6, 2);

        return [
            'chantier_ref' => $matches[1],
            'date_reception' => $dateReception,
            'lot_ref' => $matches[3],
            'full_ref' => $qrData,
        ];
    }

    /**
     * Génère une référence de lot selon le format standard
     */
    public static function generateLotRef(string $chantierRef, string $date, int $lotNumber): string
    {
        $dateStr = str_replace('-', '', $date);
        $lotNum = str_pad((string) $lotNumber, 5, '0', STR_PAD_LEFT);
        return "{$chantierRef}-{$dateStr}-LOT{$lotNum}";
    }
}
