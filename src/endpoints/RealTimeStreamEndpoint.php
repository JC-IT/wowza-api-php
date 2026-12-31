<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\RealTimeStream;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<RealTimeStream>
 */
class RealTimeStreamEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'real_time_streams';
    protected const string RESOURCE_KEY = 'real_time_stream';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): RealTimeStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['real_time'], $parameters, $data);
    }

    protected function createResource(stdClass $data): RealTimeStream
    {
        return new RealTimeStream($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['real_time', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): RealTimeStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['real_time', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<RealTimeStream>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['real_time'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): RealTimeStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['real_time', $id], $parameters, $data);
    }

    public function state(string $id): RealTimeStream
    {
        return new RealTimeStream(
            $this->callForData(WowzaApiClient::HTTP_GET, ['real_time', $id, 'state'], key: 'real_time')
        );
    }

    public function stop(string $id): RealTimeStream
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['real_time', $id, 'stop']);
    }
}
