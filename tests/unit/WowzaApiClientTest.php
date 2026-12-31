<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use JCIT\wowza\exceptions\ApiException;
use JCIT\wowza\WowzaApiClient;

class WowzaApiClientTest extends ClientTestCase
{
    public function testRequest(): void
    {
        $client = $this->createClient($this->createResponse(['live_stream' => ['id' => 'abc']]));
        $client->setAccessToken(' token ')->liveStreams->create(['name' => 'Tést']);

        $request = $this->getRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('https://api.video.wowza.com/api/v2.0/live_streams', (string) $request->getUri());
        $this->assertSame('Bearer token', $request->getHeaderLine('Authorization'));
        $this->assertSame('application/json', $request->getHeaderLine('Content-Type'));
        $this->assertJsonStringEqualsJsonString('{"live_stream": {"name": "Tést"}}', (string) $request->getBody());
        $this->assertSame(200, $client->getLastResponse()?->getStatusCode());
    }

    public function testApiEndpoint(): void
    {
        $client = $this->createClient(new Response(204));
        $client->setApiEndpoint('https://example.com/api/')->liveStreams->delete('abc');

        $this->assertSame('https://example.com/api/v2.0/live_streams/abc', (string) $this->getRequest()->getUri());
    }

    public function testEmptyBody(): void
    {
        $client = $this->createClient(
            $this->createResponse(['playback_token_key' => []]),
            $this->createResponse(['live_stream' => []])
        );
        $client->playbackTokenKeys->create();
        $this->assertSame('{"playback_token_key":{}}', (string) $this->getRequest()->getBody());

        $client->liveStreams->start('abc');
        $this->assertSame('', (string) $this->getRequest(1)->getBody());
    }

    public function testParameters(): void
    {
        $client = $this->createClient($this->createResponse(['stream_targets' => []]));
        $client->streamTargets->list(2, null, [
            'assignable' => true,
            'filter' => [['field' => 'state', 'eq' => 'stopped']],
        ]);

        parse_str($this->getRequest()->getUri()->getQuery(), $query);
        $this->assertSame([
            'page' => '2',
            'assignable' => 'true',
            'filter' => [['field' => 'state', 'eq' => 'stopped']],
        ], $query);
    }

    public function testIdsAreEncoded(): void
    {
        $client = $this->createClient($this->createResponse([]), $this->createResponse((object) []));
        try {
            $client->liveStreams->get('../a?b');
            $this->fail('A list is not a valid response.');
        } catch (ApiException) {
            $this->assertStringEndsWith('/live_streams/..%2Fa%3Fb', (string) $this->getRequest()->getUri());
        }

        $client->qualityOfExperienceAnalytics->rebufferCountDrilldownTrend('a,b');
        $this->assertStringEndsWith('/drilldown_trend/a,b', (string) $this->getRequest(1)->getUri());
    }

    public function testForce(): void
    {
        $client = $this->createClient(new Response(204), new Response(204));
        $client->customStreamTargets->delete('abc');
        $client->wowzaCdnStreamTargets->delete('abc', force: true);

        $this->assertSame('', $this->getRequest()->getUri()->getQuery());
        $this->assertSame('force=true', $this->getRequest(1)->getUri()->getQuery());
    }

    public function testWithoutAccessToken(): void
    {
        $this->expectExceptionObject(new ApiException('You must have set an access token.'));
        (new WowzaApiClient())->liveStreams->get('abc');
    }

    public function testEmptyId(): void
    {
        // Otherwise this would be the URL of the list
        $this->expectExceptionObject(new ApiException('Invalid resource id.'));
        $this->createClient()->liveStreams->get('');
    }

    public function testInvalidData(): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Error encoding parameters into JSON');
        $this->createClient()->liveStreams->create(['name' => "\xB1"]);
    }

    public function testInvalidResponses(): void
    {
        $client = $this->createClient(
            new Response(200, [], 'no json'),
            new Response(200),
            $this->createResponse(['other' => []]),
            $this->createResponse(['token' => null])
        );
        $calls = [
            'Unable to decode the response of Wowza.' => fn () => $client->liveStreams->get('abc'),
            'No response body found.' => fn () => $client->liveStreams->get('abc'),
            "The response does not contain 'live_streams'." => fn () => $client->liveStreams->list(),
            'The response does not contain a token.' => fn () => $client->playbackTokenKeys->token('abc', 1),
        ];
        foreach ($calls as $message => $call) {
            try {
                $call();
                $this->fail("Expected exception: {$message}");
            } catch (ApiException $e) {
                $this->assertSame($message, $e->getMessage());
            }
        }
    }

    public function testConnectionError(): void
    {
        $previous = new ConnectException('Timeout', new Request('GET', 'test'));
        $client = $this->createClient($this->createResponse(['live_streams' => []]), $previous);
        $client->liveStreams->list();

        try {
            $client->liveStreams->list();
            $this->fail('Expected an exception.');
        } catch (ApiException $e) {
            $this->assertSame('Timeout', $e->getMessage());
            $this->assertSame($previous, $e->getPrevious());
            $this->assertFalse($e->hasResponse());
            $this->assertNull($client->getLastResponse());
        }
    }
}
