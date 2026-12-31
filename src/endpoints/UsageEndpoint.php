<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * Returns the data as is, since every report has other fields
 */
class UsageEndpoint extends EndpointAbstract
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function account(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'account'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function realTimeStream(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'real_time_streams', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function realTimeStreams(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'real_time_streams'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function realTimeStreamsSummary(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'real_time_streams', 'summary'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function streamTarget(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'stream_targets', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function streamTargets(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'stream_targets'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function streamTargetsSummary(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'stream_targets', 'summary'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function transcoder(string $id, array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'transcoders', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function transcoders(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'transcoders'], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function transcodersSummary(array $parameters = []): stdClass
    {
        return $this->callForData(WowzaApiClient::HTTP_GET, ['usage', 'transcoders', 'summary'], $parameters);
    }
}
