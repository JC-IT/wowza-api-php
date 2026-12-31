<?php

declare(strict_types=1);

namespace JCIT\wowza;

use JCIT\wowza\exceptions\AuthTokenException;

class FastlyAuthToken
{
    protected int|null $endTime = null;
    protected string|null $ipAddress = null;
    protected int|null $startTime = null;
    protected string|null $streamId = null;
    protected string|null $vodStreamId = null;

    public function __construct(
        #[\SensitiveParameter] protected string $sharedSecret
    ) {
    }

    public function generateToken(): string
    {
        $data = [
            'vod' => $this->vodStreamId,
            'ip' => $this->ipAddress,
            'st' => $this->startTime,
            'exp' => $this->endTime,
        ];

        $token = '';
        foreach (array_filter($data) as $key => $value) {
            $token .= $key . '=' . $value . '~';
        }

        if (empty($this->sharedSecret)) {
            throw new AuthTokenException('Shared secret must be set.');
        }

        if (empty($this->streamId)) {
            throw new AuthTokenException('Stream id must be set.');
        }

        $digest = $token . 'stream_id=' . $this->streamId;
        $signature = hash_hmac('sha256', $digest, $this->sharedSecret);
        return 'hdnts=' . $token . 'hmac=' . $signature;
    }

    public function setEndTime(int|null $endTime): FastlyAuthToken
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function setIpAddress(string|null $ipAddress): FastlyAuthToken
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    public function setStartTime(int|null $startTime): FastlyAuthToken
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function setStreamId(string|null $streamId): FastlyAuthToken
    {
        $this->streamId = $streamId;
        return $this;
    }

    public function setVodStreamId(string|null $vodStreamId): FastlyAuthToken
    {
        $this->vodStreamId = $vodStreamId;
        return $this;
    }
}
