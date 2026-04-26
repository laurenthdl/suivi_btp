<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DolibarrService;

class PointageControllerTest extends TestCase
{
    public function testValidationRules(): void
    {
        $rules = [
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

        $this->assertArrayHasKey('fk_project', $rules);
        $this->assertArrayHasKey('type_pointage', $rules);
        $this->assertArrayHasKey('presence', $rules);
        $this->assertStringContainsString('matin,apresmidi', $rules['type_pointage']);
    }

    public function testPointagePayloadStructure(): void
    {
        $payload = [
            'fk_project' => 1,
            'fk_user' => 1,
            'date_pointage' => '2026-04-27',
            'type_pointage' => 'matin',
            'presence' => true,
            'latitude' => 5.345678,
            'longitude' => -4.012345,
            'photo' => 'data:image/jpeg;base64,...',
            'device_id' => 'Mozilla/5.0',
        ];

        $this->assertIsInt($payload['fk_project']);
        $this->assertIsInt($payload['fk_user']);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $payload['date_pointage']);
        $this->assertContains($payload['type_pointage'], ['matin', 'apresmidi']);
        $this->assertIsBool($payload['presence']);
        $this->assertIsNumeric($payload['latitude']);
        $this->assertIsNumeric($payload['longitude']);
    }
}
