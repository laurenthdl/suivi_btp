<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SyncManager;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SyncController extends Controller
{
    protected SyncManager $syncManager;

    public function __construct(SyncManager $syncManager)
    {
        $this->syncManager = $syncManager;
    }

    public function status(): JsonResponse
    {
        return response()->json([
            'is_online' => $this->syncManager->isOnline(),
            'pending_count' => $this->syncManager->countPending(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => 'required|in:pointages,consos',
            'data' => 'required|array',
        ]);

        $this->syncManager->savePending($data['type'], $data['data']);

        return response()->json([
            'saved' => true,
            'pending_count' => $this->syncManager->countPending(),
        ], 201);
    }

    public function sync(Request $request): JsonResponse
    {
        $sender = function (array $item) {
            $endpoint = $item['_type'] === 'pointages' ? 'pointage' : 'materiau_conso';
            // Dans une vraie application, appel API ici
            return ['status' => 'sent', 'endpoint' => $endpoint];
        };

        $result = $this->syncManager->syncAll($sender);

        return response()->json($result);
    }

    public function setMode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'online' => 'required|boolean',
        ]);

        $this->syncManager->setOnline($data['online']);

        return response()->json(['is_online' => $this->syncManager->isOnline()]);
    }
}
