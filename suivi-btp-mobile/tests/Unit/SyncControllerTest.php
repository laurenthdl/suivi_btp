<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\SyncManager;

class SyncControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        SyncManager::reset();
    }

    protected function tearDown(): void
    {
        SyncManager::reset();
        parent::tearDown();
    }

    /**
     * Test pending count après offline save
     */
    public function testPendingCountAfterOfflineSave(): void
    {
        $syncManager = new SyncManager();

        $this->assertSame(0, $syncManager->countPending(), 'Aucun item en attente au départ');

        // Sauvegarde offline d'un pointage
        $syncManager->savePending('pointages', [
            'fk_project' => 1,
            'fk_user' => 2,
            'date_pointage' => '2026-04-27',
            'type_pointage' => 'matin',
            'presence' => true,
        ]);

        $this->assertSame(1, $syncManager->countPending(), 'Un pointage en attente');

        // Sauvegarde offline d'une consommation
        $syncManager->savePending('consos', [
            'fk_lot' => 5,
            'fk_project' => 1,
            'date_conso' => '2026-04-27',
            'quantite_consommee' => 10,
            'fk_user' => 2,
        ]);

        $this->assertSame(2, $syncManager->countPending(), 'Deux items en attente');
    }

    /**
     * Test synchro : vérifier que syncAll traite tous les items
     */
    public function testSyncAllTraiteTousLesItems(): void
    {
        $syncManager = new SyncManager();

        $syncManager->savePending('pointages', ['fk_project' => 1]);
        $syncManager->savePending('pointages', ['fk_project' => 2]);
        $syncManager->savePending('consos', ['fk_lot' => 5]);

        $this->assertSame(3, $syncManager->countPending());

        $sender = function (array $item) {
            return ['status' => 'sent'];
        };

        $result = $syncManager->syncAll($sender);

        $this->assertSame(3, $result['success'], '3 items traités avec succès');
        $this->assertSame(0, $result['failed'], 'Aucun échec');
        $this->assertSame(0, $syncManager->countPending(), 'Aucun item restant');
    }

    /**
     * Test sync success : erreurs supprimées du localStorage
     */
    public function testSyncSuccessSupprimeDuLocalStorage(): void
    {
        $syncManager = new SyncManager();

        $syncManager->savePending('pointages', ['fk_project' => 1]);
        $pending = $syncManager->getPending();
        $this->assertCount(1, $pending);
        $id = $pending[0]['_id'];

        $syncManager->clearPending('pointages', $id);

        $this->assertSame(0, $syncManager->countPending());
        $this->assertCount(0, $syncManager->getPending());
    }

    /**
     * Test sync failure : items restent dans localStorage
     */
    public function testSyncFailureGardeDansLocalStorage(): void
    {
        $syncManager = new SyncManager();

        $syncManager->savePending('pointages', ['fk_project' => 1]);
        $syncManager->savePending('consos', ['fk_lot' => 5]);

        $this->assertSame(2, $syncManager->countPending());

        $sender = function (array $item) {
            return ['error' => 'API unavailable'];
        };

        $result = $syncManager->syncAll($sender);

        $this->assertSame(0, $result['success']);
        $this->assertSame(2, $result['failed']);
        $this->assertSame(2, $syncManager->countPending(), 'Les items doivent rester en attente');
    }

    /**
     * Test mode offline : détection proactive de navigator.onLine
     * (simulé via setOnline/isOnline du SyncManager)
     */
    public function testModeOfflineDetection(): void
    {
        $syncManager = new SyncManager();

        // Par défaut, online
        $this->assertTrue($syncManager->isOnline(), 'État initial : online');

        // Passage en offline (simule la détection côté client)
        $syncManager->setOnline(false);
        $this->assertFalse($syncManager->isOnline(), 'État offline');

        // Retour online
        $syncManager->setOnline(true);
        $this->assertTrue($syncManager->isOnline(), 'État online restauré');
    }

    /**
     * Test sync partiel : succès + échec mélangés
     */
    public function testSyncPartialFailureGardeItemsEnEchec(): void
    {
        $syncManager = new SyncManager();

        $syncManager->savePending('pointages', ['fk_project' => 1]);
        $syncManager->savePending('consos', ['fk_lot' => 5]);

        $sender = function (array $item) {
            if ($item['_type'] === 'pointages') {
                return ['status' => 'sent'];
            }
            return ['error' => 'Failed'];
        };

        $result = $syncManager->syncAll($sender);

        $this->assertSame(1, $result['success']);
        $this->assertSame(1, $result['failed']);
        $this->assertSame(1, $syncManager->countPending());

        $remaining = $syncManager->getPending();
        $this->assertSame('consos', $remaining[0]['_type']);
    }

    /**
     * Test sync avec exception : l'item reste en attente
     */
    public function testSyncAvecExceptionGardeItem(): void
    {
        $syncManager = new SyncManager();
        $syncManager->savePending('consos', ['fk_lot' => 1]);

        $sender = function (array $item) {
            throw new \RuntimeException('Network error');
        };

        $result = $syncManager->syncAll($sender);

        $this->assertSame(0, $result['success']);
        $this->assertSame(1, $result['failed']);
        $this->assertSame(1, $syncManager->countPending());
    }

    /**
     * Test getPending trié par timestamp décroissant
     */
    public function testGetPendingTrieParTimestamp(): void
    {
        $syncManager = new SyncManager();

        $syncManager->savePending('pointages', ['fk_project' => 1]);
        sleep(1);
        $syncManager->savePending('consos', ['fk_lot' => 1]);

        $pending = $syncManager->getPending();
        $this->assertCount(2, $pending);
        $this->assertSame('Consommation', $pending[0]['_typeLabel']);
        $this->assertSame('Pointage', $pending[1]['_typeLabel']);
    }
}
