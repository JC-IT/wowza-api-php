<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\LiveStream;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<LiveStream>
 */
class LiveStreamEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'live_streams';
    protected const string RESOURCE_KEY = 'live_stream';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['live_streams'], $parameters, $data);
    }

    protected function createResource(stdClass $data): LiveStream
    {
        return new LiveStream($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['live_streams', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['live_streams', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<LiveStream>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['live_streams'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['live_streams', $id], $parameters, $data);
    }

    public function regenerateConnectionCode(string $id): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['live_streams', $id, 'regenerate_connection_code']);
    }

    public function reset(string $id): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['live_streams', $id, 'reset']);
    }

    public function start(string $id): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['live_streams', $id, 'start']);
    }

    public function state(string $id): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['live_streams', $id, 'state']);
    }

    public function stop(string $id): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['live_streams', $id, 'stop']);
    }

    public function thumbnailUrl(string $id): LiveStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['live_streams', $id, 'thumbnail_url']);
    }
}
