<?php

declare(strict_types=1);

namespace App\Services;

class StockManager
{
    public const STOCK_ALERT_THRESHOLD = 0.20;

    /**
     * Vérifie le statut du stock : ok, alert, ou epuise
     */
    public static function checkStockStatus(float $quantiteRestante, float $quantiteInitiale): string
    {
        if ($quantiteRestante <= 0) {
            return 'epuise';
        }

        if ($quantiteRestante < $quantiteInitiale * self::STOCK_ALERT_THRESHOLD) {
            return 'alert';
        }

        return 'ok';
    }

    /**
     * Vérifie si le lot est encore disponible
     */
    public static function isLotDisponible(float $quantiteRestante): bool
    {
        return $quantiteRestante > 0;
    }

    /**
     * Valide que la date de consommation est postérieure ou égale à la date de réception
     */
    public static function validerChronologie(string $dateConso, string $dateReception): bool
    {
        return strtotime($dateConso) >= strtotime($dateReception);
    }
}
