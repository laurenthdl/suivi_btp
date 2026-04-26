<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DolibarrService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

class DolibarrServiceTest extends TestCase
{
    protected function getServiceWithMock(array $responses): DolibarrService
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client([
            'handler' => $handlerStack,
            'base_uri' => 'http://test/api/',
            'headers' => ['DOLAPIKEY' => 'test-key'],
        ]);

        $service = new DolibarrService();
        $reflection = new \ReflectionClass($service);
        $clientProp = $reflection->getProperty('client');
        $clientProp->setAccessible(true);
        $clientProp->setValue($service, $client);

        return $service;
    }

    public function testGetReturnsParsedJson(): void
    {
        $service = $this->getServiceWithMock([
            new Response(200, [], json_encode(['id' => 1, 'name' => 'Test'])),
        ]);

        $result = $service->get('test');
        $this->assertEquals(['id' => 1, 'name' => 'Test'], $result);
    }

    public function testGetReturnsErrorOnFailure(): void
    {
        $service = $this->getServiceWithMock([
            new Response(500, [], 'Server Error'),
        ]);

        $result = $service->get('test');
        $this->assertArrayHasKey('error', $result);
    }

    public function testPostReturnsParsedJson(): void
    {
        $service = $this->getServiceWithMock([
            new Response(201, [], json_encode(['id' => 42])),
        ]);

        $result = $service->post('pointage', ['data' => 'test']);
        $this->assertEquals(['id' => 42], $result);
    }

    public function testPostReturnsErrorOnFailure(): void
    {
        $service = $this->getServiceWithMock([
            new Response(400, [], 'Bad Request'),
        ]);

        $result = $service->post('pointage', []);
        $this->assertArrayHasKey('error', $result);
    }
}
