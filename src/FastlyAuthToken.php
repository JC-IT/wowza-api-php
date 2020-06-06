<?php

namespace JCIT\wowza;

use JCIT\wowza\exceptions\AuthTokenException;

/**
 * Class FastlyAuthToken
 * @package JCIT\wowza
 */
class FastlyAuthToken
{
    /**
     * @var int
     */
    protected $endTime;

    /**
     * @var string
     */
    protected $ipAddress;

    /**
     * @var string
     */
    protected $sharedSecret;

    /**
     * @var int
     */
    protected $startTime;

    /**
     * @var string
     */
    protected $streamId;

    /**
     * @var string
     */
    protected $vodStreamId;

    /**
     * FastlyAuthToken constructor.
     * @param string $sharedSecret
     */
    public function __construct(string $sharedSecret)
    {
        $this->sharedSecret = $sharedSecret;
    }

    /**
     * @return string
     * @throws AuthTokenException
     */
    public function generateToken(): string
    {
        $data = [
            'vod' => $this->vodStreamId,
            'ip' => $this->ipAddress,
            'st' => $this->startTime,
            'exp' => $this->endTime,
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

    /**
     * @param int $endTime
     * @return FastlyAuthToken
     */
    public function setEndTime(int $endTime): FastlyAuthToken
    {
        $this->endTime = $endTime;
        return $this;
    }

    /**
     * @param string $ipAddress
     * @return FastlyAuthToken
     */
    public function setIpAddress(string $ipAddress): FastlyAuthToken
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    /**
     * @param int $startTime
     * @return FastlyAuthToken
     */
    public function setStartTime(int $startTime): FastlyAuthToken
    {
        $this->startTime = $startTime;
        return $this;
    }

    /**
     * @param string $streamId
     * @return FastlyAuthToken
     */
    public function setStreamId(string $streamId): FastlyAuthToken
    {
        $this->streamId = $streamId;
        return $this;
    }

    /**
     * @param string $vodStreamId
     * @return FastlyAuthToken
     */
    public function setVodStreamId(string $vodStreamId): FastlyAuthToken
    {
        $this->vodStreamId = $vodStreamId;
        return $this;
    }
}