<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit;

use Codeception\Test\Unit;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use JCIT\wowza\WowzaApiClient;
use Psr\Http\Message\RequestInterface;

abstract class ClientTestCase extends Unit
{
    /** @var array<int, array<mixed>>|\ArrayAccess<int, array<mixed>> */
    private array|\ArrayAccess $history = [];

    protected function createClient(Response|\Throwable ...$responses): WowzaApiClient
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler(array_values($responses)));
        $stack->push(Middleware::history($this->history));

        return (new WowzaApiClient(new Client(['handler' => $stack])))->setAccessToken('test-token');
    }

    protected function createResponse(mixed $data, int $status = 200): Response
    {
        return new Response($status, [], json_encode($data, JSON_THROW_ON_ERROR));
    }

    protected function getRequest(int $index = 0): RequestInterface
    {
        $request = $this->history[$index]['request'] ?? null;
        $this->assertInstanceOf(RequestInterface::class, $request);

        return $request;
    }
}
