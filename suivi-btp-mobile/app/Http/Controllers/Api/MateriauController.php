<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DolibarrService;
use App\Services\StockManager;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MateriauController extends Controller
{
    protected $dolibarr;

    public function __construct(DolibarrService $dolibarr)
    {
        $this->dolibarr = $dolibarr;
    }

    public function lots(Request $request): JsonResponse
    {
        $productId = $request->get('product_id');
        $filters = [];
        if ($productId) {
            $filters['sqlfilters'] = "fk_product:=:".(int)$productId;
        }
        $lots = $this->dolibarr->get('materiau_lot', $filters);
        return response()->json($lots);
    }

    public function consommer(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fk_lot' => 'required|integer',
            'fk_project' => 'required|integer',
            'date_conso' => 'required|date',
            'quantite_consommee' => 'required|numeric|min:0.01',
            'fk_user' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $lotId = $data['fk_lot'];
        $lot = $this->dolibarr->get("materiau_lot/{$lotId}");

        if (isset($lot['error']) || empty($lot)) {
            return response()->json(['error' => 'Lot non trouvé'], 404);
        }

        $quantiteRestante = $lot['quantite_restante'] ?? 0;
        $quantiteInitiale = $lot['quantite_initiale'] ?? 0;
        $dateReception = $lot['date_reception'] ?? '1970-01-01';

        if (!StockManager::isLotDisponible($quantiteRestante)) {
            return response()->json([
                'error' => 'Lot épuisé',
                'stock_status' => 'epuise',
            ], 422);
        }

        if (!StockManager::validerChronologie($data['date_conso'], $dateReception)) {
            return response()->json([
                'error' => 'La consommation doit être datée après la réception',
            ], 422);
        }

        $result = $this->dolibarr->post('materiau_conso', $data);

        $stockStatus = StockManager::checkStockStatus($quantiteRestante, $quantiteInitiale);

        return response()->json(array_merge($result, [
            'stock_status' => $stockStatus,
        ]), 201);
    }
}
