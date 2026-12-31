<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit\exceptions;

use GuzzleHttp\Psr7\Response;
use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\tests\unit\ClientTestCase;

class ApiExceptionTest extends ClientTestCase
{
    public function testApiError(): void
    {
        $client = $this->createClient($this->createResponse(['meta' => [
            'status' => 404,
            'code' => 'ERR-404-RecordNotFound',
            'title' => 'Record Not Found Error',
            'message' => 'The requested resource could not be found.',
            'description' => '',
            'links' => [],
        ]], 404));

        try {
            $client->liveStreams->get('abc');
            $this->fail('Expected an exception.');
        } catch (ApiException $e) {
            $this->assertSame(
                'Error executing API call (404: Record Not Found Error): The requested resource could not be found.',
                $e->getMessage()
            );
            $this->assertSame(404, $e->getCode());
            $this->assertSame('ERR-404-RecordNotFound', $e->getErrorCode());
            $this->assertTrue($e->hasResponse());
            $this->assertSame(404, $e->getResponse()?->getStatusCode());
        }
    }

    /**
     * @dataProvider otherErrors
     */
    public function testOtherErrors(string $body, string $message): void
    {
        $exception = ApiException::createFromResponse(new Response(502, [], $body));

        $this->assertSame($message, $exception->getMessage());
        $this->assertSame(502, $exception->getCode());
        $this->assertNull($exception->getErrorCode());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function otherErrors(): array
    {
        return [
            'empty' => ['', 'Error executing API call (502: Bad Gateway)'],
            'html' => ['<html></html>', 'Error executing API call (502: Bad Gateway)'],
            'list' => ['[]', 'Error executing API call (502: Bad Gateway)'],
            'without meta' => ['{"message": "Test"}', 'Error executing API call (502: Bad Gateway): Test'],
        ];
    }
}
