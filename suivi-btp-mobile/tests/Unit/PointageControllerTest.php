<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\QrCodeParser;
use App\Services\SyncManager;
use Illuminate\Validation\Validator;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;

class PointageControllerTest extends TestCase
{
    protected function getValidatorFactory(): Factory
    {
        $loader = new ArrayLoader();
        $translator = new Translator($loader, 'fr');
        return new Factory($translator);
    }

    protected function getPointageRules(): array
    {
        return [
            'fk_project' => 'required|integer',
            'fk_user' => 'required|integer',
            'date_pointage' => 'required|date',
            'type_pointage' => 'required|in:matin,apresmidi',
            'presence' => 'required|boolean',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'photo' => 'nullable|string',
            'device_id' => 'nullable|string',
        ];
    }

    /**
     * Test validation des règles : type_pointage ∈ {matin, apresmidi}
     */
    public function testValidationTypePointageAccepteMatinEtApresMidi(): void
    {
        $factory = $this->getValidatorFactory();

        $validRules = $this->getPointageRules();
        $validator = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => true,
                'latitude' => 5.345678,
                'longitude' => -4.012345,
                'photo' => null,
                'device_id' => null,
            ],
            $validRules
        );
        $this->assertTrue($validator->passes(), 'Le type_pointage "matin" devrait être valide');

        $validator2 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'apresmidi',
                'presence' => true,
                'latitude' => 5.345678,
                'longitude' => -4.012345,
                'photo' => null,
                'device_id' => null,
            ],
            $validRules
        );
        $this->assertTrue($validator2->passes(), 'Le type_pointage "apresmidi" devrait être valide');

        $validator3 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'soir',
                'presence' => true,
            ],
            $validRules
        );
        $this->assertFalse($validator3->passes(), 'Le type_pointage "soir" devrait être invalide');
    }

    /**
     * Test validation des règles : presence ∈ {0,1} (boolean)
     */
    public function testValidationPresenceAccepteBoolean(): void
    {
        $factory = $this->getValidatorFactory();
        $rules = $this->getPointageRules();

        $validator = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => true,
            ],
            $rules
        );
        $this->assertTrue($validator->passes(), 'presence=true devrait être valide');

        $validator2 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => false,
            ],
            $rules
        );
        $this->assertTrue($validator2->passes(), 'presence=false devrait être valide');

        $validator3 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => 0,
            ],
            $rules
        );
        $this->assertTrue($validator3->passes(), 'presence=0 devrait être valide');

        $validator4 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => 1,
            ],
            $rules
        );
        $this->assertTrue($validator4->passes(), 'presence=1 devrait être valide');

        $validator5 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => 'peut-etre',
            ],
            $rules
        );
        $this->assertTrue($validator5->fails(), 'presence="peut-etre" devrait être invalide');
    }

    /**
     * Test validation des règles : latitude/longitude numeric
     */
    public function testValidationLatLongNumeric(): void
    {
        $factory = $this->getValidatorFactory();
        $rules = $this->getPointageRules();

        $validator = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => true,
                'latitude' => 5.345678,
                'longitude' => -4.012345,
            ],
            $rules
        );
        $this->assertTrue($validator->passes());

        $validator2 = $factory->make(
            [
                'fk_project' => 1,
                'fk_user' => 2,
                'date_pointage' => '2026-04-27',
                'type_pointage' => 'matin',
                'presence' => true,
                'latitude' => '5.345.678',
                'longitude' => 'abc',
            ],
            $rules
        );
        $this->assertFalse($validator2->passes(), 'latitude et longitude non-numériques devraient être invalides');
        $errors = $validator2->errors()->toArray();
        $this->assertArrayHasKey('latitude', $errors);
        $this->assertArrayHasKey('longitude', $errors);
    }

    /**
     * Test structure payload pointage : tous les champs requis présents et typés
     */
    public function testPayloadPointageStructure(): void
    {
        $factory = $this->getValidatorFactory();
        $rules = $this->getPointageRules();

        $payload = [
            'fk_project' => 1,
            'fk_user' => 2,
            'date_pointage' => '2026-04-27',
            'type_pointage' => 'matin',
            'presence' => true,
            'latitude' => 5.345678,
            'longitude' => -4.012345,
            'photo' => 'data:image/jpeg;base64,...',
            'device_id' => 'Mozilla/5.0',
        ];

        $validator = $factory->make($payload, $rules);
        $this->assertTrue($validator->passes(), 'Le payload complet devrait être valide');

        $this->assertIsInt($payload['fk_project']);
        $this->assertIsInt($payload['fk_user']);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $payload['date_pointage']);
        $this->assertContains($payload['type_pointage'], ['matin', 'apresmidi']);
        $this->assertIsBool($payload['presence']);
        $this->assertIsNumeric($payload['latitude']);
        $this->assertIsNumeric($payload['longitude']);
    }

    /**
     * Test QR Code parsing : NumChantier-Date-Lot12345
     */
    public function testQrCodeParsingChantierLot(): void
    {
        $qrData = 'NumChantier-Date-Lot12345';

        $result = QrCodeParser::parseChantierQr($qrData);

        $this->assertIsArray($result);
        $this->assertEquals('NumChantier', $result['chantier_ref']);
        $this->assertEquals('Date', $result['date']);
        $this->assertEquals('12345', $result['lot']);
        $this->assertEquals($qrData, $result['full_ref']);
    }

    /**
     * Test QR Code parsing avec format CH standard
     */
    public function testQrCodeParsingChantierStandard(): void
    {
        $qrData = 'CH-2026-001-20260415-Lot00001';

        $result = QrCodeParser::parseChantierQr($qrData);

        $this->assertIsArray($result);
        $this->assertEquals('CH-2026-001', $result['chantier_ref']);
        $this->assertEquals('20260415', $result['date']);
        $this->assertEquals('00001', $result['lot']);
    }

    /**
     * Test QR Code parsing invalide
     */
    public function testQrCodeParsingInvalideRetourneNull(): void
    {
        $this->assertNull(QrCodeParser::parseChantierQr(''));
        $this->assertNull(QrCodeParser::parseChantierQr('trop-court'));
    }

    /**
     * Test offline save : vérifier que SyncManager reçoit le pointage quand API échoue
     */
    public function testOfflineSavePointage(): void
    {
        $syncManager = new SyncManager();
        SyncManager::reset();

        $pointage = [
            'fk_project' => 1,
            'fk_user' => 2,
            'date_pointage' => '2026-04-27',
            'type_pointage' => 'matin',
            'presence' => true,
            'latitude' => 5.345678,
            'longitude' => -4.012345,
        ];

        $this->assertEquals(0, $syncManager->countPending(), 'Aucun item avant sauvegarde');

        $syncManager->savePending('pointages', $pointage);

        $this->assertEquals(1, $syncManager->countPending(), 'Un item en attente après sauvegarde');

        $items = $syncManager->getPending();
        $this->assertCount(1, $items);
        $this->assertEquals('pointages', $items[0]['_type']);
        $this->assertEquals(1, $items[0]['fk_project']);
        $this->assertEquals('matin', $items[0]['type_pointage']);
        $this->assertArrayHasKey('_timestamp', $items[0], 'Timestamp interne ajouté');
        $this->assertArrayHasKey('_id', $items[0], 'ID interne ajouté');
    }
}
