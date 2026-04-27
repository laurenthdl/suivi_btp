<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\QrCodeParser;
use App\Services\StockManager;
use Illuminate\Validation\Validator;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;

class MateriauControllerTest extends TestCase
{
    protected function getValidatorFactory(): Factory
    {
        $loader = new ArrayLoader();
        $translator = new Translator($loader, 'fr');
        return new Factory($translator);
    }

    protected function getConsommationRules(): array
    {
        return [
            'fk_lot' => 'required|integer',
            'fk_project' => 'required|integer',
            'date_conso' => 'required|date',
            'quantite_consommee' => 'required|numeric|min:0.01',
            'fk_user' => 'required|integer',
            'description' => 'nullable|string',
        ];
    }

    /**
     * Test validation conso : fk_lot, fk_project, date_conso, quantite_consommée > 0
     */
    public function testValidationConsoChampsRequis(): void
    {
        $factory = $this->getValidatorFactory();
        $rules = $this->getConsommationRules();

        $validator = $factory->make(
            [
                'fk_lot' => 1,
                'fk_project' => 2,
                'date_conso' => '2026-04-27',
                'quantite_consommee' => '50.5',
                'fk_user' => 1,
                'description' => 'Consommation ciment fondation',
            ],
            $rules
        );
        $this->assertTrue($validator->passes(), 'Payload complet devrait être valide');

        $validator2 = $factory->make(
            [
                'fk_project' => 2,
                'date_conso' => '2026-04-27',
                'quantite_consommee' => '50.5',
                'fk_user' => 1,
            ],
            $rules
        );
        $this->assertFalse($validator2->passes(), 'Payload sans fk_lot devrait être invalide');
        $this->assertArrayHasKey('fk_lot', $validator2->errors()->toArray());
    }

    /**
     * Test validation conso : quantite_consommée > 0
     */
    public function testValidationConsoQuantiteStrictementPositive(): void
    {
        $factory = $this->getValidatorFactory();
        $rules = $this->getConsommationRules();

        $validator = $factory->make(
            [
                'fk_lot' => 1,
                'fk_project' => 2,
                'date_conso' => '2026-04-27',
                'quantite_consommee' => 0,
                'fk_user' => 1,
            ],
            $rules
        );
        $this->assertFalse($validator->passes(), 'Quantité = 0 devrait être invalide');
        $this->assertArrayHasKey('quantite_consommee', $validator->errors()->toArray());

        $validator2 = $factory->make(
            [
                'fk_lot' => 1,
                'fk_project' => 2,
                'date_conso' => '2026-04-27',
                'quantite_consommee' => '-5',
                'fk_user' => 1,
            ],
            $rules
        );
        $this->assertFalse($validator2->passes(), 'Quantité négative devrait être invalide');

        $validator3 = $factory->make(
            [
                'fk_lot' => 1,
                'fk_project' => 2,
                'date_conso' => '2026-04-27',
                'quantite_consommee' => '0.01',
                'fk_user' => 1,
            ],
            $rules
        );
        $this->assertTrue($validator3->passes(), 'Quantité = 0.01 devrait être valide');
    }

    /**
     * Test stock bas : alerte quand quantite_restante < 20%
     */
    public function testStockBasAlerte(): void
    {
        $quantiteInitiale = 100;
        $quantiteRestante = 15; // 15% < 20%

        $status = StockManager::checkStockStatus($quantiteRestante, $quantiteInitiale);

        $this->assertEquals('alert', $status, 'Stock < 20% devrait être en alerte');
    }

    /**
     * Test stock OK : quand quantite_restante >= 20%
     */
    public function testStockOk(): void
    {
        $quantiteInitiale = 100;
        $quantiteRestante = 25; // 25% >= 20%

        $status = StockManager::checkStockStatus($quantiteRestante, $quantiteInitiale);

        $this->assertEquals('ok', $status, 'Stock >= 20% devrait être OK');
    }

    /**
     * Test lot épuisé : erreur quand quantite_restante = 0
     */
    public function testLotEpuise(): void
    {
        $status = StockManager::checkStockStatus(0, 100);
        $this->assertEquals('epuise', $status, 'Stock = 0 devrait être épuisé');

        $statusNegatif = StockManager::checkStockStatus(-5, 100);
        $this->assertEquals('epuise', $statusNegatif, 'Stock < 0 devrait être épuisé');

        $this->assertFalse(StockManager::isLotDisponible(0), 'Lot avec 0 unité ne devrait pas être disponible');
    }

    /**
     * Test lot disponible : quantite_restante > 0
     */
    public function testLotDisponible(): void
    {
        $this->assertTrue(StockManager::isLotDisponible(5), 'Lot avec 5 unités devrait être disponible');
        $this->assertTrue(StockManager::isLotDisponible(100), 'Lot avec 100 unités devrait être disponible');
    }

    /**
     * Test format QR Code lot : REF = CH-2026-001-20260415-LOT00001
     */
    public function testQrCodeLotFormat(): void
    {
        $ref = 'CH-2026-001-20260415-LOT00001';

        $result = QrCodeParser::parseLotQr($ref);

        $this->assertIsArray($result);
        $this->assertEquals('CH-2026-001', $result['chantier_ref']);
        $this->assertEquals('2026-04-15', $result['date_reception']);
        $this->assertEquals('LOT00001', $result['lot_ref']);
        $this->assertEquals($ref, $result['full_ref']);
    }

    /**
     * Test format QR Code lot invalide
     */
    public function testQrCodeLotFormatInvalide(): void
    {
        $this->assertNull(QrCodeParser::parseLotQr('INVALID-REF'));
        $this->assertNull(QrCodeParser::parseLotQr('CH-2026-001-20260415'));
        $this->assertNull(QrCodeParser::parseLotQr(''));
    }

    /**
     * Test génération de référence lot
     */
    public function testGenerationLotRef(): void
    {
        $ref = QrCodeParser::generateLotRef('CH-2026-001', '2026-04-15', 1);
        $this->assertEquals('CH-2026-001-20260415-LOT00001', $ref);

        $ref2 = QrCodeParser::generateLotRef('CH-2026-001', '2026-04-15', 42);
        $this->assertEquals('CH-2026-001-20260415-LOT00042', $ref2);
    }

    /**
     * Test chronologie : consommation datée après réception
     */
    public function testChronologieConsoApresReception(): void
    {
        $this->assertTrue(
            StockManager::validerChronologie('2026-04-27', '2026-04-15'),
            'Consommation le 27/04 après réception le 15/04 devrait être valide'
        );
    }

    /**
     * Test chronologie : consommation le même jour que réception
     */
    public function testChronologieConsoMemeJour(): void
    {
        $this->assertTrue(
            StockManager::validerChronologie('2026-04-27', '2026-04-27'),
            'Consommation le même jour que réception devrait être valide'
        );
    }

    /**
     * Test chronologie : consommation datée avant réception = invalide
     */
    public function testChronologieConsoAvantReceptionInvalide(): void
    {
        $this->assertFalse(
            StockManager::validerChronologie('2026-04-10', '2026-04-15'),
            'Consommation le 10/04 avant réception le 15/04 devrait être invalide'
        );
    }
}
