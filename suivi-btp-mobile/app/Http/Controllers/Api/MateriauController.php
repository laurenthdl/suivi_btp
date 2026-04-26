<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DolibarrService;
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

        $result = $this->dolibarr->post('materiau_conso', $data);
        return response()->json($result, 201);
    }
}
