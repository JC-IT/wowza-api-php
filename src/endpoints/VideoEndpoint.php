<?php

declare(strict_types=1);

namespace JCIT\wowza\endpoints;

use JCIT\wowza\resources\Collection;
use JCIT\wowza\resources\Video;
use JCIT\wowza\WowzaApiClient;
use stdClass;

/**
 * @extends ResourceEndpointAbstract<Video>
 */
class VideoEndpoint extends ResourceEndpointAbstract
{
    protected const string COLLECTION_KEY = 'videos';
    protected const string RESOURCE_KEY = 'video';

    /**
     * Creates a new video from parts of one or more videos or live streams
     *
     * @param array<string, mixed> $data
     */
    public function clip(array $data): Video
    {
        return $this->createResource(
            $this->callForData(WowzaApiClient::HTTP_POST, ['clipping'], body: ['clipping' => $data], key: 'video')
        );
    }

    /**
     * The result contains the upload_url when the input method is DIRECT
     *
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function create(array $data = [], array $parameters = []): Video
    {
        return $this->callForResource(WowzaApiClient::HTTP_POST, ['videos'], $parameters, $data);
    }

    protected function createResource(stdClass $data): Video
    {
        return new Video($data);
    }

    public function delete(string $id): void
    {
        $this->call(WowzaApiClient::HTTP_DELETE, ['videos', $id]);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function get(string $id, array $parameters = []): Video
    {
        return $this->callForResource(WowzaApiClient::HTTP_GET, ['videos', $id], $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     * @return Collection<Video>
     */
    public function list(int $page = 1, ?int $perPage = null, array $parameters = []): Collection
    {
        return $this->callForCollection(['videos'], $page, $perPage, $parameters);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function patch(string $id, array $data = [], array $parameters = []): Video
    {
        return $this->callForResource(WowzaApiClient::HTTP_PATCH, ['videos', $id], $parameters, $data);
    }

    /**
     * Replaces the file and keeps the metadata, playback URLs and embed codes
     *
     * @param array<string, mixed> $data
     * @param array<string, mixed> $parameters
     */
    public function replace(string $id, array $data = [], array $parameters = []): Video
    {
        return $this->callForResource(WowzaApiClient::HTTP_PUT, ['videos', $id], $parameters, $data);
    }
}
