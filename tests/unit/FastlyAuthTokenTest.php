<?php

declare(strict_types=1);

namespace JCIT\wowza\tests\unit;

use Codeception\Test\Unit;
use JCIT\wowza\exceptions\AuthTokenException;
use JCIT\wowza\FastlyAuthToken;

class FastlyAuthTokenTest extends Unit
{
    public function testGenerateToken(): void
    {
        $token = (new FastlyAuthToken('secret'))
            ->setStreamId('stream')
            ->setIpAddress('127.0.0.1')
            ->setStartTime(1000)
            ->setEndTime(2000)
            ->setVodStreamId('vod');

        $data = 'vod=vod~ip=127.0.0.1~st=1000~exp=2000~';
        $signature = hash_hmac('sha256', $data . 'stream_id=stream', 'secret');
        $this->assertSame("hdnts={$data}hmac={$signature}", $token->generateToken());
    }

    public function testOnlyStreamId(): void
    {
        $this->assertSame(
            'hdnts=hmac=' . hash_hmac('sha256', 'stream_id=stream', 'secret'),
            (new FastlyAuthToken('secret'))->setStreamId('stream')->generateToken()
        );
    }

    public function testWithoutSecret(): void
    {
        $this->expectExceptionObject(new AuthTokenException('Shared secret must be set.'));
        (new FastlyAuthToken(''))->setStreamId('stream')->generateToken();
    }

    public function testWithoutStreamId(): void
    {
        $this->expectExceptionObject(new AuthTokenException('Stream id must be set.'));
        (new FastlyAuthToken('secret'))->generateToken();
    }
}
