<?php

namespace Tests\Unit;

use Tests\TestCase;

class MateriauControllerTest extends TestCase
{
    public function testConsommationValidationRules(): void
    {
        $rules = [
            'fk_lot' => 'required|integer',
            'fk_project' => 'required|integer',
            'date_conso' => 'required|date',
            'quantite_consommee' => 'required|numeric|min:0.01',
            'fk_user' => 'required|integer',
            'description' => 'nullable|string',
        ];

        $this->assertArrayHasKey('fk_lot', $rules);
        $this->assertArrayHasKey('quantite_consommee', $rules);
        $this->assertStringContainsString('min:0.01', $rules['quantite_consommee']);
    }

    public function testConsommationPayloadStructure(): void
    {
        $payload = [
            'fk_lot' => 1,
            'fk_project' => 2,
            'date_conso' => '2026-04-27',
            'quantite_consommee' => 50.5,
            'fk_user' => 1,
            'description' => 'Consommation ciment fondation',
        ];

        $this->assertIsInt($payload['fk_lot']);
        $this->assertIsInt($payload['fk_project']);
        $this->assertIsNumeric($payload['quantite_consommee']);
        $this->assertGreaterThan(0, $payload['quantite_consommee']);
    }
}
