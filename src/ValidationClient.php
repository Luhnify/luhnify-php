<?php

namespace Luhnify\ValidationSdk;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ClientException;
use Luhnify\ValidationSdk\Exceptions\ApiException;
use Luhnify\ValidationSdk\Exceptions\ApiUsageLimitExceededException;
use Luhnify\ValidationSdk\Exceptions\DocumentValidationException;

class ValidationClient
{
    private const string BASE_URL = 'https://api.luhnify.com/v1';

    private GuzzleClient $httpClient;
    private string $apiKey;

    public function __construct(string $apiKey, array $config = [])
    {
        $this->apiKey = $apiKey;
        $defaultConfig = array_merge([
            'base_uri' => self::BASE_URL,
            'headers' => ['Accept' => 'application/json'],
            'timeout' => 5.0,
        ], $config);

        $this->httpClient = new GuzzleClient($defaultConfig);
    }

    public function validateDocument(string $countryCode, string $documentType, string $documentNumber): array
    {
        try {
            $response = $this->httpClient->post('validate', [
                'headers' => [
                    'Accept' => 'application/json',
                    'X-API-KEY' => $this->apiKey
                ],
                'json' => [
                    'country_code' => $countryCode,
                    'document_type' => $documentType,
                    'document_number' => $documentNumber,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            $remaining = (int)$response->getHeaderLine('X-API-Calls-Remaining');
            $data['api_calls_remaining'] = $remaining;

            return $data;

        } catch (ClientException $e) {
            $statusCode = $e->getResponse()->getStatusCode();
            $responseBody = json_decode($e->getResponse()->getBody()->getContents(), true);
            $errorMessage = $responseBody['message'] ?? 'Unknown API Error';

            switch ($statusCode) {
                case 403:
                    throw new ApiUsageLimitExceededException($errorMessage, 403);
                case 422:
                    $errorMessage = $responseBody['message'] ?? 'Validation failed.';
                    $errorDetails = $responseBody['errors'] ?? null;
                    $expectedFormat = $responseBody['expected_format'] ?? null;
                    throw new DocumentValidationException($errorMessage, 422, $errorDetails, $expectedFormat);
                default:
                    throw new ApiException($errorMessage, $statusCode);
            }
        } catch (\Exception $e) {
            throw new ApiException("Network or unexpected error: " . $e->getMessage(), 500);
        }
    }
}
