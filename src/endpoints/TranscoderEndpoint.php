<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\Transcoder;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<Transcoder>
 */
class TranscoderEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'transcoders';
    protected const string RESOURCE_KEY = 'transcoder';

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['transcoders'], $parameters, $data);
    }

    protected function createResource(stdClass $data): Transcoder
    {
        return new Transcoder($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['transcoders', $id]);
    }

    public function disableAllStreamTargets(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'disable_all_stream_targets']);
    }

    public function enableAllStreamTargets(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'enable_all_stream_targets']);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['transcoders', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<Transcoder>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['transcoders'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['transcoders', $id], $parameters, $data);
    }

    public function reset(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'reset']);
    }

    public function start(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'start']);
    }

    public function startRecording(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'start_recording']);
    }

    public function state(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['transcoders', $id, 'state']);
    }

    public function stop(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'stop']);
    }

    public function stopRecording(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['transcoders', $id, 'stop_recording']);
    }

    public function thumbnailUrl(string $id): Transcoder
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['transcoders', $id, 'thumbnail_url']);
    }
}
