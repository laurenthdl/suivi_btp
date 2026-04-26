<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DolibarrService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PointageController extends Controller
{
    protected $dolibarr;

    public function __construct(DolibarrService $dolibarr)
    {
        $this->dolibarr = $dolibarr;
    }

    public function index(Request $request): JsonResponse
    {
        $projectId = $request->get('project_id');
        $date = $request->get('date', date('Y-m-d'));

        $pointages = $this->dolibarr->get('pointage', [
            'sqlfilters' => "fk_project:=:".(int)$projectId." AND date_pointage:=:'".$date."'"
        ]);

        return response()->json($pointages);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fk_project' => 'required|integer',
            'fk_user' => 'required|integer',
            'date_pointage' => 'required|date',
            'type_pointage' => 'required|in:matin,apresmidi',
            'presence' => 'required|boolean',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'photo' => 'nullable|string',
            'device_id' => 'nullable|string',
        ]);

        $result = $this->dolibarr->post('pointage', $data);

        return response()->json($result, 201);
    }
}
