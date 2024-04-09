<?php

declare(strict_types=1);

namespace JCIT\wowza;

use JCIT\wowza\exceptions\AuthTokenException;

class FastlyAuthToken
{
    protected int $endTime;
    protected string $ipAddress;
    protected int $startTime;
    protected string $streamId;
    protected string $vodStreamId;

    public function __construct(
        protected string $sharedSecret
    ) {
    }

    public function generateToken(): string
    {
        $data = [
            'vod' => $this->vodStreamId ?? null,
            'ip' => $this->ipAddress ?? null,
            'st' => $this->startTime ?? null,
            'exp' => $this->endTime ?? null,
        ];

        $token = '';
        foreach(array_filter($data) as $key => $value) {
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

    public function setEndTime(int $endTime): FastlyAuthToken
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function setIpAddress(string $ipAddress): FastlyAuthToken
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    public function setStartTime(int $startTime): FastlyAuthToken
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function setStreamId(string $streamId): FastlyAuthToken
    {
        $this->streamId = $streamId;
        return $this;
    }

    public function setVodStreamId(string $vodStreamId): FastlyAuthToken
    {
        $this->vodStreamId = $vodStreamId;
        return $this;
    }
}
