<?php

namespace Luhnify\ValidationSdk\Tests;

use PHPUnit\Framework\TestCase;
use Luhnify\ValidationSdk\ValidationClient;
use Luhnify\ValidationSdk\Exceptions\DocumentValidationException;
use Luhnify\ValidationSdk\Exceptions\ApiUsageLimitExceededException;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

class ValidationClientTest extends TestCase
{
    private string $apiKey = 'TEST_SECRET_KEY';

    /**
     * @test
     */
    public function it_successfully_validates_a_document_200(): void
    {
        $mock = new MockHandler([
            new Response(200, ['X-API-Calls-Remaining' => '99'], '{"valid": true, "message": "Document is valid."}')
        ]);

        $handlerStack = HandlerStack::create($mock);

        $client = new ValidationClient($this->apiKey, ['handler' => $handlerStack]);

        $result = $client->validateDocument('es', 'dni', '12345678Z');

        $this->assertTrue($result['valid']);
        $this->assertEquals("Document is valid.", $result['message']);
    }

    /**
     * @test
     */
    public function it_throws_usage_limit_exception_403(): void
    {
        $this->expectException(ApiUsageLimitExceededException::class);
        $mock = new MockHandler([
            new Response(403, [], '{"message": "Daily usage limit exceeded."}')
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new ValidationClient($this->apiKey, ['handler' => $handlerStack]);

        $client->validateDocument('es', 'dni', '99999999X');
    }

    /**
     * @test
     */
    public function it_throws_document_validation_exception_422(): void
    {
        $this->expectException(DocumentValidationException::class);
        $mock = new MockHandler([
            new Response(422, [], '{"valid": true, "message": "The document does not meet the required format or integrity.", "errors": "The number field format is invalid.", "expected_format": "12345678Z"}')
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new ValidationClient($this->apiKey, ['handler' => $handlerStack]);

        $client->validateDocument('es', 'dni', 'INCORRECTO');
    }
}
