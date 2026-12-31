<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\WowzaStreamSource;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<WowzaStreamSource>
 */
class WowzaStreamSourceEndpoint extends ResourceEndpointAbstract
{
    protected const string RESOURCE_KEY = 'stream_source_wowza';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): WowzaStreamSource
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['stream_sources', 'wowza'], $parameters, $data);
    }

    protected function createResource(stdClass $data): WowzaStreamSource
    {
        return new WowzaStreamSource($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['stream_sources', 'wowza', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): WowzaStreamSource
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['stream_sources', 'wowza', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): WowzaStreamSource
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['stream_sources', 'wowza', $id], $parameters, $data);
    }
}
